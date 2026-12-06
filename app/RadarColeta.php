<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RadarColeta extends Model
{
    protected $table = 'radar_coleta_rdc';
    protected $primaryKey = 'id_radar_coleta_rdc';

    protected $fillable = [
        'id_radar_fonte_raf',
        'ds_status_rdc',
        'ds_mensagem_rdc',
        'nu_encontrados_rdc',
        'nu_novos_rdc',
        'nu_duplicados_rdc',
        'nu_ignorados_rdc',
        'nu_erros_rdc',
        'dt_inicio_rdc',
        'dt_fim_rdc',
    ];

    protected $dates = [
        'dt_inicio_rdc',
        'dt_fim_rdc',
        'created_at',
        'updated_at',
    ];

    public $timestamps = true;

    public function fonte()
    {
        return $this->belongsTo(RadarFonte::class, 'id_radar_fonte_raf', 'id_radar_fonte_raf');
    }
}
