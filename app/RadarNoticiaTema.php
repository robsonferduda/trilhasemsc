<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RadarNoticiaTema extends Model
{
    protected $table = 'radar_noticia_tema_rnt';
    protected $primaryKey = 'id_radar_noticia_tema_rnt';

    protected $fillable = [
        'id_radar_noticia_ran',
        'id_radar_tema_rat',
        'nu_confianca_rnt',
        'ds_origem_rnt',
    ];

    public $timestamps = true;

    public function noticia()
    {
        return $this->belongsTo(RadarNoticia::class, 'id_radar_noticia_ran', 'id_radar_noticia_ran');
    }

    public function tema()
    {
        return $this->belongsTo(RadarTema::class, 'id_radar_tema_rat', 'id_radar_tema_rat');
    }
}
