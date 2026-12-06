<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RadarNoticiaEntidade extends Model
{
    protected $table = 'radar_noticia_entidade_rne';
    protected $primaryKey = 'id_radar_noticia_entidade_rne';

    protected $fillable = [
        'id_radar_noticia_ran',
        'id_radar_entidade_rae',
        'nu_confianca_rne',
        'ds_origem_rne',
    ];

    public $timestamps = true;

    public function noticia()
    {
        return $this->belongsTo(RadarNoticia::class, 'id_radar_noticia_ran', 'id_radar_noticia_ran');
    }

    public function entidade()
    {
        return $this->belongsTo(RadarEntidade::class, 'id_radar_entidade_rae', 'id_radar_entidade_rae');
    }
}
