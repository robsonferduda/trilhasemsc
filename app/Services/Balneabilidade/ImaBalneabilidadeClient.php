<?php

namespace App\Services\Balneabilidade;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use RuntimeException;

class ImaBalneabilidadeClient
{
    /** @var Client */
    private $http;

    public function __construct(Client $http = null)
    {
        $this->http = $http ?: new Client([
            'timeout' => (int) config('balneabilidade.timeout', 30),
            'http_errors' => false,
            'headers' => [
                'User-Agent' => 'TrilhasEmSC/1.0 (+https://trilhasemsc.com.br)',
                'Accept' => 'application/json',
            ],
        ]);
    }

    /**
     * @return array
     */
    public function pontos()
    {
        try {
            $resposta = $this->http->post(config('balneabilidade.mapa_url'), [
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'body' => '{}',
            ]);
        } catch (GuzzleException $e) {
            throw new RuntimeException('Não foi possível consultar a balneabilidade no IMA-SC.');
        }

        if ($resposta->getStatusCode() !== 200) {
            throw new RuntimeException('O IMA-SC respondeu com status ' . $resposta->getStatusCode() . '.');
        }

        $dados = json_decode((string) $resposta->getBody(), true);
        if (!is_array($dados)) {
            throw new RuntimeException('O IMA-SC devolveu um formato inesperado.');
        }

        return $dados;
    }
}
