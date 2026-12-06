<?php

namespace App\Services\Radar;

use App\RadarColeta;
use App\RadarFonte;
use App\RadarNoticia;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class RadarColetaService
{
    /** @var RadarHttpClient */
    private $http;

    /** @var RssParser */
    private $parser;

    /** @var UrlNormalizer */
    private $urls;

    /** @var KeywordFilter */
    private $filtro;

    /** @var RadarClassificadorService */
    private $classificador;

    public function __construct(
        RadarHttpClient $http = null,
        RssParser $parser = null,
        UrlNormalizer $urls = null,
        KeywordFilter $filtro = null,
        RadarClassificadorService $classificador = null
    ) {
        $this->http = $http ?: new RadarHttpClient();
        $this->parser = $parser ?: new RssParser();
        $this->urls = $urls ?: new UrlNormalizer();
        $this->filtro = $filtro ?: new KeywordFilter();
        $this->classificador = $classificador ?: new RadarClassificadorService();
    }

    /**
     * @param callable|null $onProgress function(string $message)
     * @param int|null $fonteId
     * @return array{sucesso:int,erro:int,novos:int,duplicados:int,ignorados:int,total:int}
     */
    public function coletar(callable $onProgress = null, $fonteId = null)
    {
        $query = RadarFonte::ativas()->ordenadas();
        if ($fonteId) {
            $query->where('id_radar_fonte_raf', (int) $fonteId);
        }

        $fontes = $query->get();
        $sucesso = 0;
        $erro = 0;
        $novos = 0;
        $duplicados = 0;
        $ignorados = 0;

        foreach ($fontes as $fonte) {
            try {
                $resultado = $this->coletarFonte($fonte, $onProgress);
                $sucesso++;
                $novos += $resultado['novos'];
                $duplicados += $resultado['duplicados'];
                $ignorados += $resultado['ignorados'];
            } catch (Exception $e) {
                $erro++;
                $msg = sprintf('Coleta falhou em %s: %s', $fonte->nm_fonte_raf, $e->getMessage());
                Log::warning($msg);
                $this->progress($msg, $onProgress);
                $this->registrarFalha($fonte, $e->getMessage());
            }

            $this->throttle();
        }

        return [
            'sucesso' => $sucesso,
            'erro' => $erro,
            'novos' => $novos,
            'duplicados' => $duplicados,
            'ignorados' => $ignorados,
            'total' => $fontes->count(),
        ];
    }

    /**
     * @param RadarFonte $fonte
     * @param callable|null $onProgress
     * @return array{encontrados:int,novos:int,duplicados:int,ignorados:int}
     */
    public function coletarFonte(RadarFonte $fonte, callable $onProgress = null)
    {
        if ($fonte->ds_tipo_raf !== 'rss') {
            throw new RuntimeException('Tipo de coleta ainda não suportado: ' . $fonte->ds_tipo_raf);
        }

        $inicio = Carbon::now();
        $xml = $this->http->get($fonte->ds_url_coleta_raf);
        $itens = $this->parser->parse($xml);

        $novos = 0;
        $duplicados = 0;
        $ignorados = 0;

        foreach ($itens as $item) {
            $decisao = $this->persistirItem($fonte, $item);
            if ($decisao === 'novo') {
                $novos++;
            } elseif ($decisao === 'duplicado') {
                $duplicados++;
            } else {
                $ignorados++;
            }
        }

        $fonte->dt_ultima_coleta_raf = Carbon::now();
        $fonte->ds_ultimo_status_raf = 'ok';
        $fonte->save();

        RadarColeta::create([
            'id_radar_fonte_raf' => $fonte->id_radar_fonte_raf,
            'ds_status_rdc' => 'ok',
            'ds_mensagem_rdc' => sprintf(
                '%d encontrados, %d novos, %d duplicados, %d ignorados',
                count($itens),
                $novos,
                $duplicados,
                $ignorados
            ),
            'nu_encontrados_rdc' => count($itens),
            'nu_novos_rdc' => $novos,
            'nu_duplicados_rdc' => $duplicados,
            'nu_ignorados_rdc' => $ignorados,
            'nu_erros_rdc' => 0,
            'dt_inicio_rdc' => $inicio,
            'dt_fim_rdc' => Carbon::now(),
        ]);

        $this->progress(sprintf(
            '%s: %d encontrados, %d novos, %d duplicados, %d ignorados',
            $fonte->nm_fonte_raf,
            count($itens),
            $novos,
            $duplicados,
            $ignorados
        ), $onProgress);

        return [
            'encontrados' => count($itens),
            'novos' => $novos,
            'duplicados' => $duplicados,
            'ignorados' => $ignorados,
        ];
    }

    /**
     * @param RadarFonte $fonte
     * @param array $item
     * @return string novo|duplicado|ignorado
     */
    private function persistirItem(RadarFonte $fonte, array $item)
    {
        $titulo = $this->cortar($item['titulo'], 500);
        $resumo = $this->cortar($item['resumo'], (int) config('radar.resumo_max', 1000));
        $url = $item['url'];
        $urlNormalizada = $this->urls->normalize($url);
        $hashUrl = $this->urls->hash($url);

        if ($urlNormalizada === '' || $hashUrl === '') {
            return 'ignorado';
        }

        if ($fonte->usaFiltro() && !$this->filtro->passa($titulo, $resumo)) {
            return 'ignorado';
        }

        if (RadarNoticia::where('ds_hash_url_ran', $hashUrl)->exists()) {
            return 'duplicado';
        }

        $hashConteudo = hash('sha256', $this->filtro->fold($titulo) . '|' . $this->filtro->fold($resumo));
        if (RadarNoticia::where('ds_hash_conteudo_ran', $hashConteudo)->exists()) {
            return 'duplicado';
        }

        $noticia = RadarNoticia::create([
            'id_radar_fonte_raf' => $fonte->id_radar_fonte_raf,
            'nm_titulo_ran' => $titulo,
            'ds_url_ran' => $this->cortar($url, 2048),
            'ds_url_normalizada_ran' => $this->cortar($urlNormalizada, 2048),
            'ds_hash_url_ran' => $hashUrl,
            'ds_hash_conteudo_ran' => $hashConteudo,
            'dt_publicacao_ran' => $this->dataPublicacao($item['publicado']),
            'ds_resumo_ran' => $resumo !== '' ? $resumo : null,
            'ds_status_ran' => 'nova',
        ]);

        try {
            $this->classificador->classificar($noticia);
        } catch (Exception $e) {
            Log::warning(sprintf(
                'Classificação falhou na notícia #%d: %s',
                $noticia->id_radar_noticia_ran,
                $e->getMessage()
            ));
        }

        return 'novo';
    }

    /**
     * @param RadarFonte $fonte
     * @param string $mensagem
     * @return void
     */
    private function registrarFalha(RadarFonte $fonte, $mensagem)
    {
        $agora = Carbon::now();
        $fonte->dt_ultima_coleta_raf = $agora;
        $fonte->ds_ultimo_status_raf = 'erro';
        $fonte->save();

        RadarColeta::create([
            'id_radar_fonte_raf' => $fonte->id_radar_fonte_raf,
            'ds_status_rdc' => 'erro',
            'ds_mensagem_rdc' => $this->cortar($mensagem, 2000),
            'nu_encontrados_rdc' => 0,
            'nu_novos_rdc' => 0,
            'nu_duplicados_rdc' => 0,
            'nu_ignorados_rdc' => 0,
            'nu_erros_rdc' => 1,
            'dt_inicio_rdc' => $agora,
            'dt_fim_rdc' => $agora,
        ]);
    }

    /**
     * @param string|null $valor
     * @return Carbon|null
     */
    private function dataPublicacao($valor)
    {
        if ($valor === null || trim($valor) === '') {
            return null;
        }

        try {
            return Carbon::parse($valor);
        } catch (Exception $e) {
            $ts = strtotime($valor);
            if ($ts === false) {
                return null;
            }

            return Carbon::createFromTimestamp($ts);
        }
    }

    /**
     * @param string $valor
     * @param int $limite
     * @return string
     */
    private function cortar($valor, $limite)
    {
        $valor = trim((string) $valor);
        if (mb_strlen($valor, 'UTF-8') <= $limite) {
            return $valor;
        }

        return mb_substr($valor, 0, $limite, 'UTF-8');
    }

    /**
     * @param string $message
     * @param callable|null $onProgress
     * @return void
     */
    private function progress($message, callable $onProgress = null)
    {
        if ($onProgress) {
            $onProgress($message);
        }
    }

    /**
     * @return void
     */
    private function throttle()
    {
        $ms = (int) config('radar.request_delay_ms', 400);
        if ($ms > 0) {
            usleep($ms * 1000);
        }
    }
}
