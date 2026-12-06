<?php

namespace App\Console\Commands;

use App\Services\Radar\RadarColetaService;
use Illuminate\Console\Command;

class RadarColetar extends Command
{
    protected $signature = 'radar:coletar {--fonte= : ID da fonte em radar_fonte_raf}';

    protected $description = 'Coleta notícias das fontes RSS do Radar de Trilhas SC';

    public function handle()
    {
        $this->info('Iniciando coleta do Radar de Trilhas SC...');

        $service = new RadarColetaService();
        $resultado = $service->coletar(function ($message) {
            $this->line($message);
        }, $this->option('fonte'));

        $this->info(sprintf(
            'Concluído: %d fontes ok, %d erro, %d novos, %d duplicados, %d ignorados.',
            $resultado['sucesso'],
            $resultado['erro'],
            $resultado['novos'],
            $resultado['duplicados'],
            $resultado['ignorados']
        ));

        return $resultado['erro'] > 0 && $resultado['sucesso'] === 0 ? 1 : 0;
    }
}
