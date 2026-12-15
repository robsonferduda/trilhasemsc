<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Retrospectiva extends Model
{
    protected $table = 'retrospectiva_rtr';
    protected $primaryKey = 'id_retrospectiva_rtr';

    protected $fillable = [
        'id_trilheiro_tri',
        'nu_ano_rtr',
        'ds_token_rtr',
        'fl_publicada_rtr',
    ];

    protected $casts = [
        'fl_publicada_rtr' => 'boolean',
    ];

    public $timestamps = true;

    public function trilheiro()
    {
        return $this->belongsTo(Trilheiro::class, 'id_trilheiro_tri', 'id_trilheiro_tri');
    }

    /**
     * @param Trilheiro $trilheiro
     * @param int $ano
     * @return self
     */
    public static function doAno(Trilheiro $trilheiro, $ano)
    {
        return static::firstOrNew([
            'id_trilheiro_tri' => $trilheiro->id_trilheiro_tri,
            'nu_ano_rtr' => (int) $ano,
        ]);
    }

    /**
     * @param string $token
     * @return self
     */
    public static function publicadaPorToken($token)
    {
        return static::where('ds_token_rtr', $token)
            ->where('fl_publicada_rtr', true)
            ->firstOrFail();
    }

    public function estaPublicada()
    {
        return (bool) $this->fl_publicada_rtr && !empty($this->ds_token_rtr);
    }

    public function publicar()
    {
        if (empty($this->ds_token_rtr)) {
            $this->ds_token_rtr = Str::random(40);
        }

        $this->fl_publicada_rtr = true;
        $this->save();

        return $this;
    }

    public function despublicar()
    {
        $this->fl_publicada_rtr = false;
        $this->save();

        return $this;
    }

    public function urlPublica()
    {
        if (!$this->estaPublicada()) {
            return null;
        }

        return route('retrospectiva.publica', $this->ds_token_rtr);
    }
}
