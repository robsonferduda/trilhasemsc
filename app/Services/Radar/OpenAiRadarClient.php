<?php

namespace App\Services\Radar;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use RuntimeException;

class OpenAiRadarClient
{
    /** @var Client */
    private $http;

    public function __construct(Client $http = null)
    {
        $this->http = $http ?: new Client([
            'timeout' => (int) config('radar.openai.timeout', 30),
            'http_errors' => false,
        ]);
    }

    /**
     * @return bool
     */
    public function disponivel()
    {
        if (!config('radar.openai.enabled')) {
            return false;
        }

        return trim((string) config('radar.openai.api_key')) !== '';
    }

    /**
     * @param string $titulo
     * @param string $resumo
     * @param array $siglas
     * @return array{temas:array,cidades:array,entidades:array,tipo_evento:?string,afeta_atividade:?bool}
     */
    public function classificar($titulo, $resumo, array $siglas)
    {
        $siglas = array_values($siglas);
        $payload = [
            'model' => config('radar.openai.model', 'gpt-4o-mini'),
            'temperature' => 0,
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $this->instrucao($siglas),
                ],
                [
                    'role' => 'user',
                    'content' => "Título: " . $titulo . "\nResumo: " . $resumo,
                ],
            ],
        ];

        $data = $this->post($payload);
        $conteudo = '';
        if (isset($data['choices'][0]['message']['content'])) {
            $conteudo = $data['choices'][0]['message']['content'];
        }

        $json = json_decode($conteudo, true);
        if (!is_array($json)) {
            throw new RuntimeException('OpenAI devolveu JSON inválido');
        }

        $temas = [];
        if (isset($json['temas']) && is_array($json['temas'])) {
            foreach ($json['temas'] as $tema) {
                if (is_string($tema) && $tema !== '') {
                    $temas[] = $tema;
                }
            }
        }

        $cidades = [];
        if (isset($json['cidades']) && is_array($json['cidades'])) {
            foreach ($json['cidades'] as $cidade) {
                if (is_string($cidade) && $cidade !== '') {
                    $cidades[] = $cidade;
                }
            }
        }

        $entidades = [];
        if (isset($json['entidades']) && is_array($json['entidades'])) {
            foreach ($json['entidades'] as $item) {
                if (!is_array($item) || empty($item['nome']) || !is_string($item['nome'])) {
                    continue;
                }
                $tipo = isset($item['tipo']) ? strtolower(trim((string) $item['tipo'])) : 'localidade';
                if (!in_array($tipo, ['trilha', 'uc', 'localidade'], true)) {
                    $tipo = 'localidade';
                }
                $entidades[] = [
                    'nome' => trim($item['nome']),
                    'tipo' => $tipo,
                ];
            }
        }

        $tipoEvento = null;
        if (!empty($json['tipo_evento']) && is_string($json['tipo_evento'])) {
            $tipoEvento = strtolower(trim($json['tipo_evento']));
        }

        $afeta = null;
        if (array_key_exists('afeta_atividade', $json)) {
            $afeta = filter_var($json['afeta_atividade'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        }

        return [
            'temas' => $temas,
            'cidades' => $cidades,
            'entidades' => $entidades,
            'tipo_evento' => $tipoEvento,
            'afeta_atividade' => $afeta,
        ];
    }

    /**
     * @param array $siglas
     * @return string
     */
    private function instrucao(array $siglas)
    {
        $eventos = implode(', ', array_keys(config('radar.tipos_evento', [])));

        return
            "Classifique notícias sobre trilhas e turismo de natureza em Santa Catarina. " .
            "Responda apenas JSON no formato " .
            "{\"temas\":[\"SEGURANCA\"],\"cidades\":[\"Florianópolis\"]," .
            "\"entidades\":[{\"nome\":\"Lagoinha do Leste\",\"tipo\":\"trilha\"}]," .
            "\"tipo_evento\":\"resgate\",\"afeta_atividade\":true}. " .
            "temas permitidos: " . implode(', ', $siglas) . ". Use só esses códigos. " .
            "cidades: somente municípios de Santa Catarina citados. Sem município, cidades []. " .
            "entidades: trilhas, parques/UCs ou localidades de SC citadas. tipo: trilha, uc ou localidade. " .
            "Não invente trilha. Se o lugar não for município, coloque em entidades. " .
            "tipo_evento permitido: " . $eventos . ". " .
            "afeta_atividade: true só se muda a decisão de ir a uma trilha agora (interdição, deslizamento, resgate, queimada, temporal). " .
            "Boletim meteorológico da Defesa Civil: tipo_evento clima e afeta_atividade false. " .
            "Notícia de outro estado: entidades [], afeta_atividade false. " .
            "Não invente município. Não escreva SQL. Não explique.";
    }

    /**
     * @param array $payload
     * @return array
     */
    private function post(array $payload)
    {
        $key = trim((string) config('radar.openai.api_key'));
        if ($key === '') {
            throw new RuntimeException('OPENAI_API_KEY não configurada');
        }

        try {
            $response = $this->http->post(config('radar.openai.url'), [
                'headers' => [
                    'Authorization' => 'Bearer ' . $key,
                    'Content-Type' => 'application/json',
                ],
                'json' => $payload,
            ]);
        } catch (GuzzleException $e) {
            throw new RuntimeException('Falha ao consultar OpenAI: ' . $this->semSegredo($e->getMessage()), 0, $e);
        }

        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        if ($status < 200 || $status >= 300 || !is_array($data)) {
            throw new RuntimeException('OpenAI respondeu HTTP ' . $status);
        }

        return $data;
    }

    /**
     * @param string $mensagem
     * @return string
     */
    private function semSegredo($mensagem)
    {
        $key = trim((string) config('radar.openai.api_key'));
        if ($key === '') {
            return $mensagem;
        }

        return str_replace($key, '[redacted]', $mensagem);
    }
}
