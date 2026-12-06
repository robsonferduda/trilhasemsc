<?php

namespace App;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RadarFonte extends Model
{
    protected $table = 'radar_fonte_raf';
    protected $primaryKey = 'id_radar_fonte_raf';

    protected $fillable = [
        'nm_fonte_raf',
        'ds_url_raf',
        'ds_url_coleta_raf',
        'ds_tipo_raf',
        'nu_periodicidade_min_raf',
        'fl_ativo_raf',
        'fl_filtro_raf',
        'nu_prioridade_raf',
        'dt_ultima_coleta_raf',
        'ds_ultimo_status_raf',
    ];

    protected $dates = [
        'dt_ultima_coleta_raf',
        'created_at',
        'updated_at',
    ];

    public $timestamps = true;

    public function noticias()
    {
        return $this->hasMany(RadarNoticia::class, 'id_radar_fonte_raf', 'id_radar_fonte_raf');
    }

    public function coletas()
    {
        return $this->hasMany(RadarColeta::class, 'id_radar_fonte_raf', 'id_radar_fonte_raf');
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeAtivas($query)
    {
        return $query->where('fl_ativo_raf', 'S');
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeOrdenadas($query)
    {
        return $query->orderBy('nu_prioridade_raf')->orderBy('id_radar_fonte_raf');
    }

    /**
     * @return bool
     */
    public function usaFiltro()
    {
        return $this->fl_filtro_raf === 'S';
    }
}
