<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PraiasFloripaSeeder extends Seeder
{
    public function run()
    {
        $regioes = [
            'norte' => 'Norte',
            'leste' => 'Leste',
            'sul' => 'Sul',
            'oeste' => 'Oeste',
            'continente' => 'Continente',
        ];

        $ids = [];
        foreach ($regioes as $apelido => $nome) {
            $existente = DB::table('regiao_reg')
                ->where('ds_apelido_regiao_reg', $apelido)
                ->whereNull('deleted_at')
                ->first();

            if ($existente) {
                $ids[$apelido] = $existente->cd_regiao_reg;
                continue;
            }

            $ids[$apelido] = DB::table('regiao_reg')->insertGetId([
                'nm_regiao_reg' => $nome,
                'ds_apelido_regiao_reg' => $apelido,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $praias = [
            ['norte', 1, 'Praia da Daniela', 'praia-da-daniela'],
            ['norte', 2, 'Praia do Forte', 'praia-do-forte'],
            ['norte', 3, 'Jurerê Internacional', 'jurere-internacional'],
            ['norte', 4, 'Jurerê', 'jurere'],
            ['norte', 5, 'Canajurê', 'canajure'],
            ['norte', 6, 'Canasvieiras', 'canasvieiras'],
            ['norte', 7, 'Cachoeira do Bom Jesus', 'cachoeira-do-bom-jesus'],
            ['norte', 8, 'Ponta das Canas', 'ponta-das-canas'],
            ['norte', 9, 'Lagoinha do Norte', 'lagoinha-do-norte'],
            ['norte', 10, 'Praia Brava', 'praia-brava'],
            ['norte', 11, 'Ingleses', 'ingleses'],
            ['norte', 12, 'Santinho', 'santinho'],
            ['leste', 13, 'Moçambique', 'mocambique'],
            ['leste', 14, 'Barra da Lagoa', 'barra-da-lagoa'],
            ['leste', 15, 'Galheta', 'galheta'],
            ['leste', 16, 'Praia Mole', 'praia-mole'],
            ['leste', 17, 'Gravatá', 'gravata'],
            ['leste', 18, 'Joaquina', 'praia-da-joaquina'],
            ['sul', 19, 'Campeche', 'campeche'],
            ['sul', 20, 'Morro das Pedras', 'morro-das-pedras'],
            ['sul', 21, 'Armação', 'armacao'],
            ['sul', 22, 'Matadeiro', 'praia-do-matadeiro'],
            ['sul', 23, 'Lagoinha do Leste', 'lagoinha-do-leste'],
            ['sul', 24, 'Pântano do Sul', 'pantano-do-sul'],
            ['sul', 25, 'Solidão', 'solidao'],
            ['sul', 26, 'Naufragados', 'naufragados'],
            ['sul', 27, 'Caiacangaçu', 'caiacangacu'],
            ['sul', 28, 'Ribeirão da Ilha', 'ribeirao-da-ilha'],
            ['sul', 29, 'Tapera', 'tapera'],
            ['sul', 30, 'Base Aérea', 'base-aerea'],
            ['oeste', 31, 'Santo Antônio de Lisboa', 'santo-antonio-de-lisboa'],
            ['oeste', 32, 'Sambaqui', 'sambaqui'],
            ['oeste', 33, 'Cacupé', 'cacupe'],
            ['oeste', 34, 'José Mendes', 'jose-mendes'],
            ['continente', 35, 'Saudade', 'saudade'],
            ['continente', 36, 'Palmeiras', 'palmeiras'],
            ['continente', 37, 'Bom Abrigo', 'bom-abrigo'],
            ['continente', 38, 'Itaguaçu', 'itaguacu'],
            ['continente', 39, 'Meio', 'meio'],
            ['continente', 40, 'Balneário', 'balneario'],
            ['continente', 41, 'Matadouro', 'matadouro'],
            ['continente', 42, 'Jardim Atlântico', 'jardim-atlantico'],
        ];

        foreach ($praias as $praia) {
            list($apelido, $ordem, $nome, $url) = $praia;
            $atual = DB::table('praia_pra')->where('ds_url_pra', $url)->first();
            if (!$atual && $url === 'praia-da-joaquina') {
                $atual = DB::table('praia_pra')->where('ds_url_pra', 'joaquina')->first();
            }
            $dados = [
                'cd_regiao_reg' => $ids[$apelido],
                'nm_praia_pra' => $nome,
                'ds_url_pra' => $url,
                'nu_ordem_pra' => $ordem,
                'updated_at' => now(),
                'deleted_at' => null,
            ];

            if ($atual) {
                if (in_array($url, ['praia-da-joaquina', 'praia-da-daniela'], true)) {
                    $dados['fl_mapeada_pra'] = 1;
                }
                DB::table('praia_pra')->where('cd_praia_pra', $atual->cd_praia_pra)->update($dados);
                continue;
            }

            $dados['fl_mapeada_pra'] = in_array($url, ['praia-da-joaquina', 'praia-da-daniela'], true) ? 1 : 0;
            $dados['created_at'] = now();
            DB::table('praia_pra')->insert($dados);
        }
    }
}
