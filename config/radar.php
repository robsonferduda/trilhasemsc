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

    'alertas_dias' => 14,

    'entidades_tipos' => [
        'trilha' => 'Trilha',
        'uc' => 'Unidade de conservação',
        'localidade' => 'Localidade',
    ],

    'entidades_min_chars' => 6,
    'entidades_ignorar' => [
        'trilha',
        'parque',
        'serra',
        'morro',
        'rio',
        'lagoa',
        'pico',
        'praia',
        'canion',
        'cachoeira',
        'santa catarina',
        'estado',
    ],

    /*
     * Lugares citados com frequência que não são município IBGE.
     * Se o nome existir em trilha_tri ou unidade_conservacao_unc, o gazetteer promove para trilha/UC.
     */
    'localidades' => [
        'Quiriri',
        'Rio do Rastro',
        'Serra do Rio do Rastro',
        'Morro da Igreja',
        'Serra do Corvo Branco',
        'Naufragados',
        'Lagoinha do Leste',
        'Aparados da Serra',
        'Itaimbezinho',
        'Pedra Furada',
        'Costão do Santinho',
        'Lagoa do Peri',
        'Guarda do Embaú',
        'Ilha do Campeche',
        'Serra do Tabuleiro',
        'Corvo Branco',
        'Rio Boa Esperança',
        'Cânion Fortaleza',
        'Morro do Cambirela',
    ],

    'tipos_evento' => [
        'interdicao' => [
            'nome' => 'Interdição',
            'afeta' => true,
            'badge' => 'danger',
            'palavras' => ['interdição', 'interditada', 'interditado', 'fechada temporariamente', 'trilha fechada', 'acesso interditado'],
        ],
        'deslizamento' => [
            'nome' => 'Deslizamento',
            'afeta' => true,
            'badge' => 'danger',
            'palavras' => ['deslizamento', 'queda de barreira', 'desmoronamento', 'movimento de massa'],
        ],
        'resgate' => [
            'nome' => 'Resgate / desaparecimento',
            'afeta' => true,
            'badge' => 'danger',
            'palavras' => ['resgate', 'desaparece', 'desaparecido', 'desaparecida', 'buscas', 'extraviado na trilha'],
        ],
        'queimada' => [
            'nome' => 'Queimada',
            'afeta' => true,
            'badge' => 'warning',
            'palavras' => ['queimada', 'incêndio florestal', 'incendio florestal', 'fogo no parque'],
        ],
        'temporal' => [
            'nome' => 'Temporal / alerta',
            'afeta' => true,
            'badge' => 'warning',
            'palavras' => ['temporal', 'vendaval', 'granizo', 'alerta laranja', 'alerta vermelho', 'risco hidrológico'],
        ],
        'clima' => [
            'nome' => 'Clima',
            'afeta' => false,
            'badge' => 'info',
            'palavras' => ['monitoramento meteorológico', 'previsão para os próximos', 'nota meteorológica'],
        ],
        'ocorrencia' => [
            'nome' => 'Ocorrência',
            'afeta' => false,
            'badge' => 'secondary',
            'palavras' => ['acidente', 'queda em trilha', 'ferido em trilha', 'óbito em trilha'],
        ],
        'reportagem' => [
            'nome' => 'Reportagem',
            'afeta' => false,
            'badge' => 'secondary',
            'palavras' => [],
        ],
    ],

    'clima_titulos' => [
        'monitoramento meteorológico',
        'previsão para os próximos',
        'nota meteorológica',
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
