<?php

namespace App\Services\Radar;

class KeywordFilter
{
    /**
     * @param string $titulo
     * @param string $resumo
     * @return bool
     */
    public function passa($titulo, $resumo)
    {
        $texto = RadarTexto::fold($titulo . ' ' . $resumo);

        foreach ((array) config('radar.excluir', []) as $excluida) {
            $excluida = RadarTexto::fold($excluida);
            if ($excluida !== '' && strpos($texto, $excluida) !== false) {
                return false;
            }
        }

        foreach ((array) config('radar.palavras', []) as $palavra) {
            $palavra = RadarTexto::fold($palavra);
            if ($palavra !== '' && RadarTexto::contemTermo($texto, $palavra)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param string $texto
     * @return string
     */
    public function fold($texto)
    {
        return RadarTexto::fold($texto);
    }
}
