<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RadarNoticiaCidade extends Model
{
    protected $table = 'radar_noticia_cidade_rnc';
    protected $primaryKey = 'id_radar_noticia_cidade_rnc';

    protected $fillable = [
        'id_radar_noticia_ran',
        'cd_cidade_cde',
        'nu_confianca_rnc',
        'ds_origem_rnc',
    ];

    public $timestamps = true;

    public function noticia()
    {
        return $this->belongsTo(RadarNoticia::class, 'id_radar_noticia_ran', 'id_radar_noticia_ran');
    }

    public function cidade()
    {
        return $this->belongsTo(Cidade::class, 'cd_cidade_cde', 'cd_cidade_cde');
    }
}
