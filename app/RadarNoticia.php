<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RadarNoticia extends Model
{
    protected $table = 'radar_noticia_ran';
    protected $primaryKey = 'id_radar_noticia_ran';

    protected $fillable = [
        'id_radar_fonte_raf',
        'nm_titulo_ran',
        'ds_url_ran',
        'ds_url_normalizada_ran',
        'ds_hash_url_ran',
        'ds_hash_conteudo_ran',
        'dt_publicacao_ran',
        'ds_resumo_ran',
        'ds_status_ran',
    ];

    protected $dates = [
        'dt_publicacao_ran',
        'created_at',
        'updated_at',
    ];

    public $timestamps = true;

    public function fonte()
    {
        return $this->belongsTo(RadarFonte::class, 'id_radar_fonte_raf', 'id_radar_fonte_raf');
    }

    public function temas()
    {
        return $this->belongsToMany(
            RadarTema::class,
            'radar_noticia_tema_rnt',
            'id_radar_noticia_ran',
            'id_radar_tema_rat'
        )->withPivot('nu_confianca_rnt', 'ds_origem_rnt')->withTimestamps();
    }

    public function cidades()
    {
        return $this->belongsToMany(
            Cidade::class,
            'radar_noticia_cidade_rnc',
            'id_radar_noticia_ran',
            'cd_cidade_cde'
        )->withPivot('nu_confianca_rnc', 'ds_origem_rnc')->withTimestamps();
    }

    /**
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeVisiveis($query)
    {
        return $query->where('ds_status_ran', '<>', 'oculta');
    }

    /**
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $filtros
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFiltrar($query, array $filtros)
    {
        if (!empty($filtros['q'])) {
            $termo = $filtros['q'];
            $query->where(function ($sub) use ($termo) {
                $sub->where('nm_titulo_ran', 'like', '%' . $termo . '%')
                    ->orWhere('ds_resumo_ran', 'like', '%' . $termo . '%');
            });
        }

        if (!empty($filtros['status'])) {
            $query->where('ds_status_ran', $filtros['status']);
        }

        if (!empty($filtros['fonte'])) {
            $query->where('id_radar_fonte_raf', (int) $filtros['fonte']);
        }

        if (!empty($filtros['tema'])) {
            $query->whereHas('temas', function ($tema) use ($filtros) {
                $tema->where('radar_tema_rat.sg_tema_rat', $filtros['tema']);
            });
        }

        if (!empty($filtros['cidade'])) {
            $query->whereHas('cidades', function ($cidade) use ($filtros) {
                $cidade->where('cidade_cde.cd_cidade_cde', (int) $filtros['cidade']);
            });
        }

        return $query;
    }

    /**
     * @return bool
     */
    public function visivelAoPublico()
    {
        return $this->ds_status_ran !== 'oculta';
    }
}
