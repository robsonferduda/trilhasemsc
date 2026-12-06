<?php

namespace App;

use App\Services\Radar\RadarTexto;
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
        'ds_tipo_evento_ran',
        'fl_afeta_atividade_ran',
        'ds_origem_evento_ran',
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

    public function entidades()
    {
        return $this->belongsToMany(
            RadarEntidade::class,
            'radar_noticia_entidade_rne',
            'id_radar_noticia_ran',
            'id_radar_entidade_rae'
        )->withPivot('nu_confianca_rne', 'ds_origem_rne')->withTimestamps();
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

        if (!empty($filtros['entidade'])) {
            $query->whereHas('entidades', function ($entidade) use ($filtros) {
                $entidade->where('radar_entidade_rae.id_radar_entidade_rae', (int) $filtros['entidade']);
            });
        }

        if (!empty($filtros['tipo'])) {
            $query->where('ds_tipo_evento_ran', $filtros['tipo']);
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

    /**
     * @return string
     */
    public function tipoEventoNome()
    {
        $tipos = config('radar.tipos_evento', []);
        if (isset($tipos[$this->ds_tipo_evento_ran]['nome'])) {
            return $tipos[$this->ds_tipo_evento_ran]['nome'];
        }

        return $this->ds_tipo_evento_ran ?: 'Reportagem';
    }

    /**
     * @return string
     */
    public function tipoEventoBadge()
    {
        $tipos = config('radar.tipos_evento', []);
        if (isset($tipos[$this->ds_tipo_evento_ran]['badge'])) {
            return $tipos[$this->ds_tipo_evento_ran]['badge'];
        }

        return 'secondary';
    }

    /**
     * @return bool
     */
    public function ehBoletimClima()
    {
        if ($this->ds_tipo_evento_ran === 'clima') {
            return true;
        }

        $titulo = RadarTexto::fold((string) $this->nm_titulo_ran);
        foreach ((array) config('radar.clima_titulos', []) as $padrao) {
            if ($padrao !== '' && strpos($titulo, RadarTexto::fold($padrao)) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return bool
     */
    public function afetaAtividade()
    {
        return $this->fl_afeta_atividade_ran === 'S';
    }
}
