<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PraiaBalneabilidade extends Model
{
    protected $table = 'praia_balneabilidade_pba';
    protected $primaryKey = 'cd_balneabilidade_pba';
    protected $fillable = [
        'cd_praia_pra',
        'ds_codigo_ima_pba',
        'nm_balneario_pba',
        'nm_ponto_pba',
        'ds_localizacao_pba',
        'dt_coleta_pba',
        'ds_condicao_pba',
    ];
    protected $dates = ['dt_coleta_pba'];

    public function praia()
    {
        return $this->belongsTo(Praia::class, 'cd_praia_pra', 'cd_praia_pra');
    }

    public function propria()
    {
        return $this->ds_condicao_pba === 'PROPRIO';
    }

    public function impropria()
    {
        return $this->ds_condicao_pba === 'IMPROPRIO';
    }

    public function suspensa()
    {
        return $this->ds_condicao_pba === 'SUSPENSO';
    }

    public function rotuloCondicao()
    {
        if ($this->propria()) {
            return 'Própria';
        }
        if ($this->impropria()) {
            return 'Imprópria';
        }
        if ($this->suspensa()) {
            return 'Coleta suspensa';
        }

        return $this->ds_condicao_pba ?: 'Sem classificação';
    }
}
