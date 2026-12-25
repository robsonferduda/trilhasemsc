<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Praia extends Model
{
    use SoftDeletes;

    protected $table = 'praia_pra';
    protected $primaryKey = 'cd_praia_pra';
    protected $fillable = [
        'cd_regiao_reg',
        'nm_praia_pra',
        'nu_ordem_pra',
        'ds_url_pra',
        'txt_descricao_pra',
        'ds_youtube_pra',
        'nm_imagem_pra',
        'ds_ima_balneario_pra',
        'nm_ima_municipio_pra',
        'dh_balneabilidade_pra',
        'fl_mapeada_pra',
    ];
    protected $casts = [
        'fl_mapeada_pra' => 'boolean',
    ];
    protected $dates = ['deleted_at', 'dh_balneabilidade_pra'];

    public $timestamps = true;

    public function regiao()
    {
        return $this->belongsTo(Regiao::class, 'cd_regiao_reg', 'cd_regiao_reg');
    }

    public function mapeada()
    {
        return (bool) $this->fl_mapeada_pra;
    }

    public function urlSerie()
    {
        return url('praias-de-floripa-vistas-de-cima/' . $this->ds_url_pra);
    }

    public function youtubeId()
    {
        return self::extrairYoutubeId($this->ds_youtube_pra);
    }

    public static function extrairYoutubeId($valor)
    {
        $valor = trim((string) $valor);
        if ($valor === '') {
            return null;
        }

        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $valor)) {
            return $valor;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([a-zA-Z0-9_-]{11})~', $valor, $partes)) {
            return $partes[1];
        }

        return null;
    }

    public function urlImagem()
    {
        if (!$this->nm_imagem_pra) {
            return null;
        }

        return asset('img/praias/' . $this->nm_imagem_pra);
    }

    public function balneabilidadePontos()
    {
        return $this->hasMany(PraiaBalneabilidade::class, 'cd_praia_pra', 'cd_praia_pra')
            ->orderBy('nm_ponto_pba');
    }

    public function resumoBalneabilidade()
    {
        $pontos = $this->relationLoaded('balneabilidadePontos')
            ? $this->balneabilidadePontos
            : $this->balneabilidadePontos()->get();

        if (!$this->dh_balneabilidade_pra) {
            return [
                'codigo' => 'pendente',
                'rotulo' => 'Consulta ainda não atualizada',
                'classe' => 'is-pendente',
            ];
        }

        if ($pontos->isEmpty()) {
            return [
                'codigo' => 'sem-ponto',
                'rotulo' => 'Sem ponto de coleta do IMA-SC',
                'classe' => 'is-sem-ponto',
            ];
        }

        $proprias = $pontos->filter(function ($ponto) {
            return $ponto->propria();
        })->count();
        $improprias = $pontos->filter(function ($ponto) {
            return $ponto->impropria();
        })->count();
        $suspensas = $pontos->filter(function ($ponto) {
            return $ponto->suspensa();
        })->count();

        if ($improprias > 0 && $proprias > 0) {
            return [
                'codigo' => 'mista',
                'rotulo' => 'Condições diferentes entre os pontos',
                'classe' => 'is-mista',
            ];
        }
        if ($improprias > 0) {
            return [
                'codigo' => 'impropria',
                'rotulo' => $pontos->count() > 1 ? 'Imprópria nos pontos monitorados' : 'Imprópria para banho',
                'classe' => 'is-impropria',
            ];
        }
        if ($proprias > 0 && $suspensas === 0) {
            return [
                'codigo' => 'propria',
                'rotulo' => $pontos->count() > 1 ? 'Própria nos pontos monitorados' : 'Própria para banho',
                'classe' => 'is-propria',
            ];
        }
        if ($suspensas > 0 && $proprias === 0 && $improprias === 0) {
            return [
                'codigo' => 'suspensa',
                'rotulo' => 'Coleta suspensa',
                'classe' => 'is-suspensa',
            ];
        }

        return [
            'codigo' => 'parcial',
            'rotulo' => 'Consulte cada ponto de coleta',
            'classe' => 'is-mista',
        ];
    }

    public function dataColetaBalneabilidade()
    {
        $pontos = $this->relationLoaded('balneabilidadePontos')
            ? $this->balneabilidadePontos
            : $this->balneabilidadePontos()->get();

        $datas = $pontos->pluck('dt_coleta_pba')->filter();
        if ($datas->isEmpty()) {
            return null;
        }

        return \Carbon\Carbon::parse($datas->max());
    }
}
