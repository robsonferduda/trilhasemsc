<?php

namespace App\Services;

class RetrospectivaCard
{
    public static function lista(array $dados)
    {
        $slides = [
            ['id' => 'capa', 'titulo' => 'Capa'],
            ['id' => 'numeros', 'titulo' => 'Números'],
        ];

        if (!empty($dados['percurso'])) {
            $slides[] = ['id' => 'percurso', 'titulo' => 'Percurso'];
        }

        if (!empty($dados['destaque'])) {
            $slides[] = ['id' => 'guia', 'titulo' => 'Guia'];
        }

        foreach (self::itens($dados) as $indice => $item) {
            $slides[] = [
                'id' => 'trilha-'.$indice,
                'titulo' => $item['trilha'],
            ];
        }

        $slides[] = ['id' => 'fim', 'titulo' => 'Fechamento'];

        return $slides;
    }

    public static function png(array $dados, $slide = 'capa')
    {
        $imagem = imagecreatetruecolor(1080, 1920);
        imagealphablending($imagem, true);

        $cores = [
            'laranja' => imagecolorallocate($imagem, 224, 120, 38),
            'branco' => imagecolorallocate($imagem, 255, 255, 255),
            'creme' => imagecolorallocate($imagem, 255, 241, 230),
            'escuro' => imagecolorallocate($imagem, 26, 32, 44),
            'cinza' => imagecolorallocate($imagem, 74, 85, 104),
        ];
        $fontes = [
            'regular' => dirname(__DIR__, 2).'/resources/fonts/DejaVuSans.ttf',
            'negrito' => dirname(__DIR__, 2).'/resources/fonts/DejaVuSans-Bold.ttf',
        ];

        imagefilledrectangle($imagem, 0, 0, 1080, 1920, $cores['laranja']);

        if ($slide === 'numeros') {
            self::numeros($imagem, $cores, $fontes, $dados);
        } elseif ($slide === 'percurso') {
            self::percurso($imagem, $cores, $fontes, $dados);
        } elseif ($slide === 'guia') {
            self::guia($imagem, $cores, $fontes, $dados);
        } elseif ($slide === 'fim') {
            self::fim($imagem, $cores, $fontes, $dados);
        } elseif (preg_match('/^trilha-(\d+)$/', $slide, $encontrado)) {
            $itens = self::itens($dados);
            $indice = (int) $encontrado[1];
            if (!isset($itens[$indice])) {
                imagedestroy($imagem);
                return null;
            }
            self::trilha($imagem, $cores, $fontes, $itens[$indice]);
        } else {
            self::capa($imagem, $cores, $fontes, $dados);
        }

        self::centro($imagem, $fontes['negrito'], 28, 1820, $cores['branco'], 'Trilhas em SC', 1080);

        ob_start();
        imagepng($imagem);
        $png = ob_get_clean();
        imagedestroy($imagem);

        return $png;
    }

    private static function itens(array $dados)
    {
        $itens = [];
        foreach ($dados['linha'] as $grupo) {
            foreach ($grupo['itens'] as $item) {
                $itens[] = $item;
                if (count($itens) >= 8) {
                    return $itens;
                }
            }
        }

        return $itens;
    }

    private static function capa($imagem, $cores, $fontes, $dados)
    {
        $total = (int) $dados['total'];
        $rotulo = $total === 1 ? 'trilha realizada' : 'trilhas realizadas';

        self::centro($imagem, $fontes['regular'], 28, 620, $cores['creme'], 'TRILHAS COM GUIA', 1080);
        self::centro($imagem, $fontes['negrito'], 140, 820, $cores['branco'], (string) $dados['ano'], 1080);
        self::bloco($imagem, $fontes['negrito'], 48, 900, $cores['branco'], $dados['nome'], 920);
        self::centro($imagem, $fontes['regular'], 34, 1120, $cores['creme'], $total.' '.$rotulo, 1080);
    }

    private static function numeros($imagem, $cores, $fontes, $dados)
    {
        $total = (int) $dados['total'];
        $cards = [
            [$total, $total === 1 ? 'trilha' : 'trilhas'],
            [(int) $dados['totalGuias'], (int) $dados['totalGuias'] === 1 ? 'guia' : 'guias'],
            [(int) $dados['totalCidades'], (int) $dados['totalCidades'] === 1 ? 'cidade' : 'cidades'],
        ];

        self::centro($imagem, $fontes['regular'], 28, 250, $cores['creme'], 'SEU ANO EM NÚMEROS', 1080);

        foreach ($cards as $indice => $card) {
            $y = 340 + ($indice * 430);
            self::caixa($imagem, 120, $y, 840, 380, 36, $cores['branco']);
            self::centro($imagem, $fontes['negrito'], 120, $y + 210, $cores['escuro'], (string) $card[0], 840, 120);
            self::centro($imagem, $fontes['regular'], 32, $y + 280, $cores['cinza'], strtoupper($card[1]), 840, 120);
        }
    }

    private static function percurso($imagem, $cores, $fontes, $dados)
    {
        $percurso = $dados['percurso'];
        $y = 520;

        self::centro($imagem, $fontes['regular'], 28, $y, $cores['creme'], $percurso['parcial'] ? 'PELO MENOS, NO SEU ANO' : 'NO SEU ANO', 1080);
        $y = 700;

        if (!empty($percurso['kmTexto'])) {
            self::centro($imagem, $fontes['regular'], 32, $y, $cores['creme'], 'VOCÊ ANDOU', 1080);
            $y += 150;
            self::centro($imagem, $fontes['negrito'], 96, $y, $cores['branco'], $percurso['kmTexto'], 1080);
            $y += 180;
        }

        if (!empty($percurso['metrosTexto'])) {
            self::centro($imagem, $fontes['regular'], 32, $y, $cores['creme'], 'E SUBIU', 1080);
            $y += 150;
            self::centro($imagem, $fontes['negrito'], 96, $y, $cores['branco'], $percurso['metrosTexto'], 1080);
            $y += 120;
            if (!empty($percurso['equivalente'])) {
                self::bloco($imagem, $fontes['regular'], 34, $y, $cores['creme'], $percurso['equivalente'], 860);
            }
        }
    }

    private static function guia($imagem, $cores, $fontes, $dados)
    {
        $destaque = $dados['destaque'];
        $quantidade = (int) $destaque['total'];

        self::centro($imagem, $fontes['regular'], 28, 470, $cores['creme'], 'QUEM MAIS TE GUIOU', 1080);
        self::retrato($imagem, isset($destaque['arquivo']) ? $destaque['arquivo'] : null, 540, 780, 400, $cores, $fontes['negrito'], $destaque['nome']);
        $y = self::bloco($imagem, $fontes['negrito'], 56, 1100, $cores['branco'], $destaque['nome'], 900);
        self::centro($imagem, $fontes['regular'], 34, $y + 50, $cores['creme'], $quantidade.' '.($quantidade === 1 ? 'trilha neste ano' : 'trilhas neste ano'), 1080);
    }

    private static function retrato($imagem, $arquivo, $cx, $cy, $diametro, $cores, $fonte, $nome)
    {
        imagefilledellipse($imagem, $cx, $cy, $diametro + 24, $diametro + 24, $cores['branco']);

        $origem = self::abrir($arquivo);
        if ($origem) {
            $largura = imagesx($origem);
            $altura = imagesy($origem);
            $lado = min($largura, $altura);
            $quadrado = imagecreatetruecolor($diametro, $diametro);
            imagecopyresampled(
                $quadrado,
                $origem,
                0,
                0,
                (int) (($largura - $lado) / 2),
                (int) (($altura - $lado) / 2),
                $diametro,
                $diametro,
                $lado,
                $lado
            );
            imagedestroy($origem);

            $raio = $diametro / 2;
            $inicio = (int) ($cx - $raio);
            $topo = (int) ($cy - $raio);
            for ($x = 0; $x < $diametro; $x++) {
                for ($y = 0; $y < $diametro; $y++) {
                    $dx = $x - $raio + 0.5;
                    $dy = $y - $raio + 0.5;
                    if (($dx * $dx) + ($dy * $dy) <= $raio * $raio) {
                        imagesetpixel($imagem, $inicio + $x, $topo + $y, imagecolorat($quadrado, $x, $y));
                    }
                }
            }
            imagedestroy($quadrado);
            return;
        }

        $letra = mb_strtoupper(mb_substr(trim((string) $nome), 0, 1));
        if ($letra === '') {
            $letra = 'G';
        }
        $caixa = imagettfbbox(140, 0, $fonte, $letra);
        $x = (int) ($cx - (($caixa[2] + $caixa[0]) / 2));
        $y = (int) ($cy - (($caixa[7] + $caixa[1]) / 2));
        imagettftext($imagem, 140, 0, $x, $y, $cores['laranja'], $fonte, $letra);
    }

    private static function abrir($arquivo)
    {
        if (!$arquivo || !is_file($arquivo)) {
            return null;
        }

        $tipo = @exif_imagetype($arquivo);
        if ($tipo === IMAGETYPE_JPEG) {
            $origem = @imagecreatefromjpeg($arquivo);
        } elseif ($tipo === IMAGETYPE_PNG) {
            $origem = @imagecreatefrompng($arquivo);
        } elseif ($tipo === IMAGETYPE_WEBP && function_exists('imagecreatefromwebp')) {
            $origem = @imagecreatefromwebp($arquivo);
        } else {
            return null;
        }

        if (!$origem || !function_exists('exif_read_data') || $tipo !== IMAGETYPE_JPEG) {
            return $origem;
        }

        $exif = @exif_read_data($arquivo);
        $orientacao = isset($exif['Orientation']) ? (int) $exif['Orientation'] : 1;
        if ($orientacao === 3) {
            $girada = imagerotate($origem, 180, 0);
        } elseif ($orientacao === 6) {
            $girada = imagerotate($origem, -90, 0);
        } elseif ($orientacao === 8) {
            $girada = imagerotate($origem, 90, 0);
        } else {
            return $origem;
        }

        if ($girada) {
            imagedestroy($origem);
            return $girada;
        }

        return $origem;
    }

    private static function trilha($imagem, $cores, $fontes, $item)
    {
        self::centro($imagem, $fontes['regular'], 32, 560, $cores['creme'], $item['dia'], 1080);
        $y = self::bloco($imagem, $fontes['negrito'], 64, 680, $cores['branco'], $item['trilha'], 900);
        self::centro($imagem, $fontes['regular'], 34, $y + 80, $cores['branco'], 'com '.$item['guia'], 1080);
        $lugar = trim(($item['cidade'] ? $item['cidade'] : '').(!empty($item['nivel']) ? ' · '.$item['nivel'] : ''));
        if ($lugar !== '') {
            self::centro($imagem, $fontes['regular'], 30, $y + 150, $cores['creme'], $lugar, 1080);
        }
    }

    private static function fim($imagem, $cores, $fontes, $dados)
    {
        self::centro($imagem, $fontes['regular'], 32, 700, $cores['creme'], 'ESSE FOI O SEU ANO', 1080);
        self::centro($imagem, $fontes['negrito'], 140, 900, $cores['branco'], (string) $dados['ano'], 1080);
        self::bloco($imagem, $fontes['negrito'], 42, 1000, $cores['branco'], $dados['nome'], 900);
    }

    private static function bloco($imagem, $fonte, $tamanho, $y, $cor, $texto, $larguraMaxima)
    {
        $linhas = self::quebrar($fonte, $tamanho, $texto, $larguraMaxima);
        foreach ($linhas as $linha) {
            self::centro($imagem, $fonte, $tamanho, $y, $cor, $linha, 1080);
            $y += (int) ($tamanho * 1.25);
        }

        return $y;
    }

    private static function quebrar($fonte, $tamanho, $texto, $larguraMaxima)
    {
        $palavras = preg_split('/\s+/u', trim((string) $texto));
        $linhas = [];
        $atual = '';

        foreach ($palavras as $palavra) {
            $teste = trim($atual.' '.$palavra);
            $caixa = imagettfbbox($tamanho, 0, $fonte, $teste);
            if ($atual !== '' && abs($caixa[2] - $caixa[0]) > $larguraMaxima) {
                $linhas[] = $atual;
                $atual = $palavra;
            } else {
                $atual = $teste;
            }
        }

        if ($atual !== '') {
            $linhas[] = $atual;
        }

        return $linhas ?: [''];
    }

    private static function centro($imagem, $fonte, $tamanho, $y, $cor, $texto, $largura, $origem = 0)
    {
        $caixa = imagettfbbox($tamanho, 0, $fonte, $texto);
        $textoLargura = abs($caixa[2] - $caixa[0]);
        $x = $origem + (int) (($largura - $textoLargura) / 2);
        imagettftext($imagem, $tamanho, 0, $x, $y, $cor, $fonte, $texto);
    }

    private static function caixa($imagem, $x, $y, $largura, $altura, $raio, $cor)
    {
        imagefilledrectangle($imagem, $x + $raio, $y, $x + $largura - $raio, $y + $altura, $cor);
        imagefilledrectangle($imagem, $x, $y + $raio, $x + $largura, $y + $altura - $raio, $cor);
        imagefilledellipse($imagem, $x + $raio, $y + $raio, $raio * 2, $raio * 2, $cor);
        imagefilledellipse($imagem, $x + $largura - $raio, $y + $raio, $raio * 2, $raio * 2, $cor);
        imagefilledellipse($imagem, $x + $raio, $y + $altura - $raio, $raio * 2, $raio * 2, $cor);
        imagefilledellipse($imagem, $x + $largura - $raio, $y + $altura - $raio, $raio * 2, $raio * 2, $cor);
    }
}
