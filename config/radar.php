<?php

return [

    'user_agent' => env('RADAR_USER_AGENT', 'RadarTrilhasSC/1.0 (+https://trilhasemsc.com.br)'),
    'timeout' => (int) env('RADAR_HTTP_TIMEOUT', 30),
    'request_delay_ms' => (int) env('RADAR_REQUEST_DELAY_MS', 400),
    'resumo_max' => 1000,

    /*
     * Palavras usadas só nas fontes com fl_filtro_raf = S.
     * Fontes especializadas (Defesa Civil, buscas já recortadas) entram sem este crivo.
     */
    'palavras' => [
        'trilha',
        'trilhas',
        'trekking',
        'montanhismo',
        'ecoturismo',
        'turismo de natureza',
        'parque nacional',
        'parque estadual',
        'unidade de conservação',
        'deslizamento',
        'queda de barreira',
        'cânion',
        'canion',
        'cachoeira',
        'naufragados',
        'lagoinha do leste',
        'quiriri',
        'rio do rastro',
        'morro da igreja',
        'serra do corvo branco',
        'serra do tabuleiro',
        'aparados da serra',
    ],

    'excluir' => [
        'trilha sonora',
        'equigov',
        'trilha de auditoria',
    ],

    /*
     * Município vem de cidade_cde (SC = 42). regiao_reg é só praia de Florianópolis.
     */
    'estado_sc_id' => 42,
    'cidades_min_chars' => 6,
    'cidades_permitidas' => [
        'lages',
        'penha',
        'timbo',
        'mafra',
        'laguna',
    ],
    'cidades_ignorar' => [
        'paraiso',
        'aurora',
        'modelo',
        'painel',
        'vargem',
        'ouro',
    ],
    'cidades_apelidos' => [
        'floripa' => 'Florianópolis',
    ],

    'status' => [
        'nova' => 'Nova',
        'publicada' => 'Publicada',
        'oculta' => 'Oculta',
    ],

    'tema_badges' => [
        'TRILHAS' => 'success',
        'MONTANHISMO' => 'secondary',
        'TURISMO' => 'info',
        'SEGURANCA' => 'danger',
        'AMBIENTAL' => 'success',
        'INFRAESTRUTURA' => 'warning',
        'GESTAO_PUBLICA' => 'primary',
        'EVENTOS' => 'dark',
    ],

    'openai' => [
        'enabled' => filter_var(env('RADAR_OPENAI_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        'timeout' => (int) env('OPENAI_TIMEOUT', 30),
        'url' => env('OPENAI_URL', 'https://api.openai.com/v1/chat/completions'),
    ],

];
