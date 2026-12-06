<?php

namespace App\Console\Commands;

use App\Services\Radar\RadarClassificadorService;
use Illuminate\Console\Command;

class RadarClassificar extends Command
{
    protected $signature = 'radar:classificar
                            {--noticia= : ID da notícia em radar_noticia_ran}
                            {--ia : Usa OpenAI depois da regra, se OPENAI_API_KEY estiver definida}';

    protected $description = 'Associa município, tema, lugar e tipo de evento às notícias do Radar';

    public function handle()
    {
        $usarIa = $this->option('ia') ? true : false;
        $this->info($usarIa ? 'Classificando notícias do Radar com OpenAI...' : 'Classificando notícias do Radar por regra...');

        $service = new RadarClassificadorService();
        $resultado = $service->classificarPendentes(function ($message) {
            $this->line($message);
        }, $this->option('noticia'), $usarIa ? true : false);

        $this->info(sprintf(
            'Concluído: %d notícias, %d com tema, %d com município, %d com lugar, %d pela OpenAI.',
            $resultado['total'],
            $resultado['com_tema'],
            $resultado['com_cidade'],
            $resultado['com_entidade'],
            $resultado['ia']
        ));

        return 0;
    }
}
