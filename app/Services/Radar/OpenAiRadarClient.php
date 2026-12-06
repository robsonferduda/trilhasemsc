<?php

namespace App\Services\Radar;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use RuntimeException;

class OpenAiRadarClient
{
    /** @var Client */
    private $http;

    public function __construct(Client $http = null)
    {
        $this->http = $http ?: new Client([
            'timeout' => (int) config('radar.openai.timeout', 30),
            'http_errors' => false,
        ]);
    }

    /**
     * @return bool
     */
    public function disponivel()
    {
        if (!config('radar.openai.enabled')) {
            return false;
        }

        return trim((string) config('radar.openai.api_key')) !== '';
    }

    /**
     * @param string $titulo
     * @param string $resumo
     * @param array $siglas
     * @return array{temas:array,cidades:array}
     */
    public function classificar($titulo, $resumo, array $siglas)
    {
        $siglas = array_values($siglas);
        $payload = [
            'model' => config('radar.openai.model', 'gpt-4o-mini'),
            'temperature' => 0,
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $this->instrucao($siglas),
                ],
                [
                    'role' => 'user',
                    'content' => "Título: " . $titulo . "\nResumo: " . $resumo,
                ],
            ],
        ];

        $data = $this->post($payload);
        $conteudo = '';
        if (isset($data['choices'][0]['message']['content'])) {
            $conteudo = $data['choices'][0]['message']['content'];
        }

        $json = json_decode($conteudo, true);
        if (!is_array($json)) {
            throw new RuntimeException('OpenAI devolveu JSON inválido');
        }

        $temas = [];
        if (isset($json['temas']) && is_array($json['temas'])) {
            foreach ($json['temas'] as $tema) {
                if (is_string($tema) && $tema !== '') {
                    $temas[] = $tema;
                }
            }
        }

        $cidades = [];
        if (isset($json['cidades']) && is_array($json['cidades'])) {
            foreach ($json['cidades'] as $cidade) {
                if (is_string($cidade) && $cidade !== '') {
                    $cidades[] = $cidade;
                }
            }
        }

        return ['temas' => $temas, 'cidades' => $cidades];
    }

    /**
     * @param array $siglas
     * @return string
     */
    private function instrucao(array $siglas)
    {
        return
            "Classifique notícias sobre trilhas e turismo de natureza em Santa Catarina. " .
            "Responda apenas JSON no formato " .
            "{\"temas\":[\"SEGURANCA\"],\"cidades\":[\"Florianópolis\"]}. " .
            "temas permitidos: " . implode(', ', $siglas) . ". " .
            "Use só esses códigos de tema. " .
            "cidades: somente municípios de Santa Catarina citados no texto. " .
            "Se a notícia for estadual ou não citar município, devolva cidades []. " .
            "Não invente município. Não escreva SQL. Não explique.";
    }

    /**
     * @param array $payload
     * @return array
     */
    private function post(array $payload)
    {
        $key = trim((string) config('radar.openai.api_key'));
        if ($key === '') {
            throw new RuntimeException('OPENAI_API_KEY não configurada');
        }

        try {
            $response = $this->http->post(config('radar.openai.url'), [
                'headers' => [
                    'Authorization' => 'Bearer ' . $key,
                    'Content-Type' => 'application/json',
                ],
                'json' => $payload,
            ]);
        } catch (GuzzleException $e) {
            throw new RuntimeException('Falha ao consultar OpenAI: ' . $this->semSegredo($e->getMessage()), 0, $e);
        }

        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        if ($status < 200 || $status >= 300 || !is_array($data)) {
            throw new RuntimeException('OpenAI respondeu HTTP ' . $status);
        }

        return $data;
    }

    /**
     * @param string $mensagem
     * @return string
     */
    private function semSegredo($mensagem)
    {
        $key = trim((string) config('radar.openai.api_key'));
        if ($key === '') {
            return $mensagem;
        }

        return str_replace($key, '[redacted]', $mensagem);
    }
}
