<?php

namespace App;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RadarTema extends Model
{
    protected $table = 'radar_tema_rat';
    protected $primaryKey = 'id_radar_tema_rat';

    protected $fillable = [
        'sg_tema_rat',
        'nm_tema_rat',
        'ds_tema_rat',
        'ds_palavras_rat',
        'nu_peso_rat',
        'fl_ativo_rat',
    ];

    public $timestamps = true;

    public function noticias()
    {
        return $this->belongsToMany(
            RadarNoticia::class,
            'radar_noticia_tema_rnt',
            'id_radar_tema_rat',
            'id_radar_noticia_ran'
        )->withPivot('nu_confianca_rnt', 'ds_origem_rnt')->withTimestamps();
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeAtivos($query)
    {
        return $query->where('fl_ativo_rat', 'S');
    }

    /**
     * @return array
     */
    public function palavras()
    {
        $lista = json_decode((string) $this->ds_palavras_rat, true);

        return is_array($lista) ? $lista : [];
    }

    /**
     * @return string
     */
    public function palavrasTexto()
    {
        return implode("\n", $this->palavras());
    }

    /**
     * @param string $texto
     * @return void
     */
    public function definirPalavras($texto)
    {
        $linhas = preg_split('/\r\n|\r|\n/', (string) $texto);
        $palavras = [];
        foreach ($linhas as $linha) {
            $linha = trim($linha);
            if ($linha !== '') {
                $palavras[] = $linha;
            }
        }

        $this->ds_palavras_rat = json_encode(array_values(array_unique($palavras)));
    }
}
