<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Regiao extends Model
{
    use SoftDeletes;

    protected $table = 'regiao_reg';
    protected $primaryKey = 'cd_regiao_reg';
    protected $dates = ['deleted_at'];

    public function praias()
    {
        return $this->hasMany(Praia::class, 'cd_regiao_reg', 'cd_regiao_reg');
    }
}
