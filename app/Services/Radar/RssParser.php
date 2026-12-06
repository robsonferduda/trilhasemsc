<?php

namespace App\Services\Radar;

class RssParser
{
    /**
     * @param string $xml
     * @return array<int, array{titulo:string,url:string,resumo:string,publicado:?string}>
     */
    public function parse($xml)
    {
        $xml = $this->decode($xml);
        if ($xml === '') {
            return [];
        }

        $itens = $this->extractBlocks($xml, 'item');
        if (!$itens) {
            $itens = $this->extractBlocks($xml, 'entry');
        }

        $saida = [];
        foreach ($itens as $bloco) {
            $titulo = $this->tag($bloco, 'title');
            $url = $this->link($bloco);
            if ($titulo === '' || $url === '') {
                continue;
            }

            $resumo = $this->tag($bloco, 'description');
            if ($resumo === '') {
                $resumo = $this->tag($bloco, 'summary');
            }
            if ($resumo === '') {
                $resumo = $this->tag($bloco, 'content');
            }

            $publicado = $this->tag($bloco, 'pubDate');
            if ($publicado === '') {
                $publicado = $this->tag($bloco, 'published');
            }
            if ($publicado === '') {
                $publicado = $this->tag($bloco, 'updated');
            }
            if ($publicado === '') {
                $publicado = $this->tag($bloco, 'dc:date');
            }

            $saida[] = [
                'titulo' => $this->texto($titulo),
                'url' => $this->texto($url),
                'resumo' => $this->texto($resumo),
                'publicado' => $publicado !== '' ? $publicado : null,
            ];
        }

        return $saida;
    }

    /**
     * @param string $xml
     * @return string
     */
    private function decode($xml)
    {
        $xml = (string) $xml;
        if ($xml === '') {
            return '';
        }

        if (strncmp($xml, "\x1f\x8b", 2) === 0 && function_exists('gzdecode')) {
            $decoded = @gzdecode($xml);
            if ($decoded !== false) {
                $xml = $decoded;
            }
        }

        if (strncmp($xml, "\xef\xbb\xbf", 3) === 0) {
            $xml = substr($xml, 3);
        }

        return $xml;
    }

    /**
     * @param string $xml
     * @param string $tag
     * @return array
     */
    private function extractBlocks($xml, $tag)
    {
        if (!preg_match_all('#<' . $tag . '\b[^>]*>(.*?)</' . $tag . '>#is', $xml, $matches)) {
            return [];
        }

        return $matches[1];
    }

    /**
     * @param string $xml
     * @param string $tag
     * @return string
     */
    private function tag($xml, $tag)
    {
        $quoted = preg_quote($tag, '#');
        if (preg_match('#<' . $quoted . '\b[^>]*><!\[CDATA\[(.*?)\]\]></' . $quoted . '>#is', $xml, $m)) {
            return trim($m[1]);
        }
        if (preg_match('#<' . $quoted . '\b[^>]*>(.*?)</' . $quoted . '>#is', $xml, $m)) {
            return trim($m[1]);
        }

        return '';
    }

    /**
     * @param string $xml
     * @return string
     */
    private function link($xml)
    {
        if (preg_match('#<link\b[^>]*href=["\']([^"\']+)["\'][^>]*/?>#is', $xml, $m)) {
            return trim($m[1]);
        }

        $link = $this->tag($xml, 'link');
        if ($link !== '') {
            return $link;
        }

        return $this->tag($xml, 'guid');
    }

    /**
     * @param string $valor
     * @return string
     */
    private function texto($valor)
    {
        $flags = ENT_QUOTES;
        if (defined('ENT_HTML5')) {
            $flags = ENT_QUOTES | ENT_HTML5;
        }
        $valor = html_entity_decode($valor, $flags, 'UTF-8');
        $valor = preg_replace('#<br\s*/?>#i', "\n", $valor);
        $valor = strip_tags($valor);
        $valor = preg_replace('/[ \t]+/', ' ', $valor);
        $valor = preg_replace("/\n{3,}/", "\n\n", $valor);

        return trim($valor);
    }
}
