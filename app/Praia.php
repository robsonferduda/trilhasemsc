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
}
