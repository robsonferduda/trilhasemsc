<?php

namespace App\Console\Commands;

use App\Services\Balneabilidade\BalneabilidadeSyncService;
use Illuminate\Console\Command;

class SyncBalneabilidadePraias extends Command
{
    protected $signature = 'praias:sync-balneabilidade {praia? : URL da praia, por exemplo praia-da-joaquina}';

    protected $description = 'Atualiza a balneabilidade das praias a partir do IMA-SC';

    public function handle()
    {
        $slug = $this->argument('praia');
        $this->info($slug
            ? 'Atualizando a balneabilidade de ' . $slug . '...'
            : 'Atualizando a balneabilidade das praias...');

        try {
            $service = new BalneabilidadeSyncService();
            $resultado = $service->sync($slug, function ($message) {
                $this->line($message);
            });
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return 1;
        }

        if ($slug && $resultado['total'] === 0) {
            $this->error('Nenhuma praia encontrada com esta URL.');
            return 1;
        }

        $this->info(sprintf(
            'Concluído: %d praia(s), %d ponto(s), %d erro(s).',
            $resultado['sucesso'],
            $resultado['pontos'],
            $resultado['erro']
        ));

        return $resultado['erro'] > 0 && $resultado['sucesso'] === 0 ? 1 : 0;
    }
}
