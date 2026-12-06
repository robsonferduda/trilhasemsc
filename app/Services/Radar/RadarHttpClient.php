<?php

namespace App\Services\Radar;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use RuntimeException;

class RadarHttpClient
{
    /** @var Client */
    private $http;

    public function __construct(Client $http = null)
    {
        $this->http = $http ?: new Client([
            'timeout' => (int) config('radar.timeout', 30),
            'http_errors' => false,
            'decode_content' => true,
            'headers' => [
                'User-Agent' => config('radar.user_agent'),
                'Accept' => 'application/rss+xml, application/xml, text/xml, */*',
                'Accept-Language' => 'pt-BR,pt;q=0.9',
            ],
        ]);
    }

    /**
     * @param string $url
     * @return string
     */
    public function get($url)
    {
        try {
            $response = $this->http->get($url, [
                'headers' => [
                    'Accept-Encoding' => 'identity',
                ],
            ]);
        } catch (GuzzleException $e) {
            throw new RuntimeException('Falha ao baixar fonte: ' . $e->getMessage(), 0, $e);
        }

        $status = $response->getStatusCode();
        $body = (string) $response->getBody();

        if ($status < 200 || $status >= 300) {
            throw new RuntimeException("Fonte respondeu HTTP {$status}");
        }

        if ($body === '') {
            throw new RuntimeException('Fonte devolveu corpo vazio');
        }

        return $body;
    }
}
