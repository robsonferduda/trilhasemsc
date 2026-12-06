<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateRadarTemaRatTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('radar_tema_rat')) {
            Schema::create('radar_tema_rat', function (Blueprint $table) {
                $table->bigIncrements('id_radar_tema_rat');
                $table->string('sg_tema_rat', 30);
                $table->string('nm_tema_rat', 80);
                $table->string('ds_tema_rat', 255)->nullable();
                $table->text('ds_palavras_rat');
                $table->unsignedTinyInteger('nu_peso_rat')->default(5);
                $table->char('fl_ativo_rat', 1)->default('S');
                $table->timestamps();

                $table->unique('sg_tema_rat', 'radar_tema_sigla_uidx');
            });
        }

        if (DB::table('radar_tema_rat')->count() === 0) {
            $agora = date('Y-m-d H:i:s');
            foreach ($this->temas() as $tema) {
                DB::table('radar_tema_rat')->insert([
                    'sg_tema_rat' => $tema['sg'],
                    'nm_tema_rat' => $tema['nm'],
                    'ds_tema_rat' => $tema['ds'],
                    'ds_palavras_rat' => json_encode($tema['palavras']),
                    'nu_peso_rat' => $tema['peso'],
                    'fl_ativo_rat' => 'S',
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ]);
            }
        }
    }

    /**
     * @return array
     */
    private function temas()
    {
        return [
            [
                'sg' => 'TRILHAS',
                'nm' => 'Trilhas e roteiros',
                'ds' => 'Notícias sobre trilhas, trekking e roteiros de caminhada',
                'peso' => 8,
                'palavras' => ['trilha', 'trilhas', 'trekking', 'roteiro de caminhada'],
            ],
            [
                'sg' => 'MONTANHISMO',
                'nm' => 'Montanhismo',
                'ds' => 'Escalada, picos e prática de montanha',
                'peso' => 7,
                'palavras' => ['montanhismo', 'escalada', 'cume', 'pico da', 'pico do'],
            ],
            [
                'sg' => 'TURISMO',
                'nm' => 'Turismo de natureza',
                'ds' => 'Visitação, ecoturismo e temporada',
                'peso' => 6,
                'palavras' => ['turismo', 'turista', 'turistas', 'ecoturismo', 'visitante', 'visitantes', 'temporada'],
            ],
            [
                'sg' => 'SEGURANCA',
                'nm' => 'Segurança e ocorrências',
                'ds' => 'Acidentes, deslizamentos, alertas e Defesa Civil',
                'peso' => 9,
                'palavras' => [
                    'deslizamento', 'queda de barreira', 'defesa civil', 'afogamento',
                    'resgate', 'acidente', 'desaparecido', 'temporal', 'temporais',
                    'enchente', 'alagamento', 'alerta',
                ],
            ],
            [
                'sg' => 'AMBIENTAL',
                'nm' => 'Ambiental e conservação',
                'ds' => 'Parques, unidades de conservação e meio ambiente',
                'peso' => 7,
                'palavras' => [
                    'parque nacional', 'parque estadual', 'unidade de conservação',
                    'ibama', 'icmbio', 'educação ambiental', 'queimada', 'desmatamento',
                ],
            ],
            [
                'sg' => 'INFRAESTRUTURA',
                'nm' => 'Infraestrutura e acesso',
                'ds' => 'Estradas, pontes, interdições e acesso a trilhas',
                'peso' => 7,
                'palavras' => ['rodovia', 'estrada', 'ponte', 'interditada', 'interdição', 'interditado', 'queda de barreira'],
            ],
            [
                'sg' => 'GESTAO_PUBLICA',
                'nm' => 'Gestão pública',
                'ds' => 'Governo, prefeitura, leis e políticas públicas',
                'peso' => 5,
                'palavras' => ['governo', 'prefeitura', 'decreto', 'deputado', 'deputados', 'câmara', 'assembleia'],
            ],
            [
                'sg' => 'EVENTOS',
                'nm' => 'Eventos',
                'ds' => 'Corridas, festivais e encontros em trilhas',
                'peso' => 4,
                'palavras' => ['festival', 'corrida de montanha', 'ultramaratona', 'encontro de trilhas'],
            ],
        ];
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('radar_tema_rat');
    }
}
