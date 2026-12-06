<?php

namespace App;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RadarEntidade extends Model
{
    protected $table = 'radar_entidade_rae';
    protected $primaryKey = 'id_radar_entidade_rae';

    protected $fillable = [
        'ds_tipo_rae',
        'nm_entidade_rae',
        'ds_nome_fold_rae',
        'id_trilha_tri',
        'id_unidade_conservacao_unc',
        'fl_ativo_rae',
    ];

    public $timestamps = true;

    public function noticias()
    {
        return $this->belongsToMany(
            RadarNoticia::class,
            'radar_noticia_entidade_rne',
            'id_radar_entidade_rae',
            'id_radar_noticia_ran'
        )->withPivot('nu_confianca_rne', 'ds_origem_rne')->withTimestamps();
    }

    public function trilha()
    {
        return $this->belongsTo(Trilha::class, 'id_trilha_tri', 'id_trilha_tri');
    }

    public function unidade()
    {
        return $this->belongsTo(UnidadeConservacao::class, 'id_unidade_conservacao_unc', 'id_unidade_conservacao_unc');
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeAtivas($query)
    {
        return $query->where('fl_ativo_rae', 'S');
    }

    /**
     * @return string
     */
    public function tipoNome()
    {
        $tipos = config('radar.entidades_tipos', []);

        return isset($tipos[$this->ds_tipo_rae]) ? $tipos[$this->ds_tipo_rae] : $this->ds_tipo_rae;
    }

    /**
     * @return string|null
     */
    public function urlCatalogo()
    {
        if ($this->ds_tipo_rae === 'trilha' && $this->trilha && $this->trilha->ds_url_tri && $this->trilha->fl_publicacao_tri === 'S') {
            return url($this->trilha->ds_url_tri);
        }

        if ($this->ds_tipo_rae === 'uc' && $this->unidade && $this->unidade->sigla_unc) {
            return url('unidades-de-conservacao/detalhes/' . $this->unidade->sigla_unc);
        }

        return null;
    }
}
