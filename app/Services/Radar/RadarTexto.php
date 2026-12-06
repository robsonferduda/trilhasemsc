<?php

namespace App\Services\Radar;

class RadarTexto
{
    /**
     * @param string $texto
     * @return string
     */
    public static function fold($texto)
    {
        $texto = mb_strtolower((string) $texto, 'UTF-8');
        $acentos = [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ñ' => 'n',
        ];

        return strtr($texto, $acentos);
    }

    /**
     * @param string $haystack já em fold
     * @param string $needle já em fold
     * @return bool
     */
    public static function contemTermo($haystack, $needle)
    {
        if ($needle === '') {
            return false;
        }

        if (strpos($needle, ' ') !== false) {
            return strpos($haystack, $needle) !== false;
        }

        return (bool) preg_match('/(?<![a-z0-9])' . preg_quote($needle, '/') . '(?![a-z0-9])/u', $haystack);
    }

    /**
     * Remove prefixos comuns de trilha/parque para casar o nome falado na notícia.
     *
     * @param string $fold
     * @return string
     */
    public static function semPrefixoLugar($fold)
    {
        $padrao = '/^(trilha|trilhas|caminho|circuito|travessia|pico|morro|serra|cachoeira|canion|canyon|parque nacional|parque estadual|parque natural municipal|parque municipal|parque)( do| da| de| dos| das)? /u';
        $novo = preg_replace($padrao, '', (string) $fold, 1);

        return is_string($novo) ? trim($novo) : $fold;
    }
}
