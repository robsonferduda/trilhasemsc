<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Praia extends Model
{
    use SoftDeletes;

    protected $table = 'praia_pra';
    protected $primaryKey = 'cd_praia_pra';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'cd_regiao_reg',
        'nm_praia_pra',
        'nu_ordem_pra',
        'ds_url_pra',
        'txt_descricao_pra',
        'ds_youtube_pra',
        'nm_imagem_pra',
        'fl_mapeada_pra',
    ];
    protected $casts = [
        'fl_mapeada_pra' => 'boolean',
    ];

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
}
