<?php

namespace App\Console\Commands;

use App\Services\Radar\RadarColetaService;
use Illuminate\Console\Command;

class RadarAtualizar extends Command
{
    protected $signature = 'radar:atualizar {--fonte= : ID da fonte em radar_fonte_raf}';

    protected $description = 'Atualiza o Radar: coleta as fontes RSS e classifica as notícias novas';

    public function handle()
    {
        $this->info('Atualizando o Radar de Trilhas SC...');

        $service = new RadarColetaService();
        $resultado = $service->coletar(function ($message) {
            $this->line($message);
        }, $this->option('fonte'));

        $this->info(sprintf(
            'Concluído: %d fontes ok, %d erro, %d novos classificados, %d duplicados, %d ignorados.',
            $resultado['sucesso'],
            $resultado['erro'],
            $resultado['novos'],
            $resultado['duplicados'],
            $resultado['ignorados']
        ));

        return $resultado['erro'] > 0 && $resultado['sucesso'] === 0 ? 1 : 0;
    }
}
