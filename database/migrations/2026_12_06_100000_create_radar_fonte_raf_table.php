<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateRadarFonteRafTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('radar_fonte_raf')) {
            Schema::create('radar_fonte_raf', function (Blueprint $table) {
                $table->bigIncrements('id_radar_fonte_raf');
                $table->string('nm_fonte_raf', 150);
                $table->string('ds_url_raf', 500)->nullable();
                $table->string('ds_url_coleta_raf', 2048);
                $table->string('ds_tipo_raf', 20)->default('rss');
                $table->unsignedInteger('nu_periodicidade_min_raf')->default(1440);
                $table->char('fl_ativo_raf', 1)->default('S');
                $table->char('fl_filtro_raf', 1)->default('S');
                $table->unsignedTinyInteger('nu_prioridade_raf')->default(5);
                $table->timestamp('dt_ultima_coleta_raf')->nullable();
                $table->string('ds_ultimo_status_raf', 20)->nullable();
                $table->timestamps();

                $table->index(['fl_ativo_raf', 'nu_prioridade_raf'], 'radar_fonte_ativo_prio_idx');
            });
        }

        if (DB::table('radar_fonte_raf')->count() === 0) {
            $agora = date('Y-m-d H:i:s');
            $fontes = [
                [
                    'nm_fonte_raf' => 'Defesa Civil SC',
                    'ds_url_raf' => 'https://www.defesacivil.sc.gov.br/',
                    'ds_url_coleta_raf' => 'https://www.defesacivil.sc.gov.br/feed',
                    'ds_tipo_raf' => 'rss',
                    'nu_periodicidade_min_raf' => 1440,
                    'fl_ativo_raf' => 'S',
                    'fl_filtro_raf' => 'N',
                    'nu_prioridade_raf' => 1,
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ],
                [
                    'nm_fonte_raf' => 'Google News — trilhas SC',
                    'ds_url_raf' => 'https://news.google.com/',
                    'ds_url_coleta_raf' => 'https://news.google.com/rss/search?q=trilhas+OR+trekking+OR+montanhismo+%22santa+catarina%22&hl=pt-BR&gl=BR&ceid=BR:pt-419',
                    'ds_tipo_raf' => 'rss',
                    'nu_periodicidade_min_raf' => 1440,
                    'fl_ativo_raf' => 'S',
                    'fl_filtro_raf' => 'S',
                    'nu_prioridade_raf' => 2,
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ],
                [
                    'nm_fonte_raf' => 'G1 Santa Catarina',
                    'ds_url_raf' => 'https://g1.globo.com/sc/santa-catarina/',
                    'ds_url_coleta_raf' => 'https://g1.globo.com/rss/g1/sc/',
                    'ds_tipo_raf' => 'rss',
                    'nu_periodicidade_min_raf' => 1440,
                    'fl_ativo_raf' => 'S',
                    'fl_filtro_raf' => 'S',
                    'nu_prioridade_raf' => 3,
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ],
                [
                    'nm_fonte_raf' => 'ND Mais',
                    'ds_url_raf' => 'https://ndmais.com.br/',
                    'ds_url_coleta_raf' => 'https://ndmais.com.br/feed/',
                    'ds_tipo_raf' => 'rss',
                    'nu_periodicidade_min_raf' => 1440,
                    'fl_ativo_raf' => 'S',
                    'fl_filtro_raf' => 'S',
                    'nu_prioridade_raf' => 4,
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ],
                [
                    'nm_fonte_raf' => 'NSC Total',
                    'ds_url_raf' => 'https://www.nsctotal.com.br/',
                    'ds_url_coleta_raf' => 'https://www.nsctotal.com.br/feed',
                    'ds_tipo_raf' => 'rss',
                    'nu_periodicidade_min_raf' => 1440,
                    'fl_ativo_raf' => 'S',
                    'fl_filtro_raf' => 'S',
                    'nu_prioridade_raf' => 5,
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ],
                [
                    'nm_fonte_raf' => 'Google News — riscos e parques SC',
                    'ds_url_raf' => 'https://news.google.com/',
                    'ds_url_coleta_raf' => 'https://news.google.com/rss/search?q=%22trilha+interditada%22+OR+deslizamento+OR+%22queda+de+barreira%22+OR+%22parque+nacional%22+%22santa+catarina%22&hl=pt-BR&gl=BR&ceid=BR:pt-419',
                    'ds_tipo_raf' => 'rss',
                    'nu_periodicidade_min_raf' => 1440,
                    'fl_ativo_raf' => 'S',
                    'fl_filtro_raf' => 'S',
                    'nu_prioridade_raf' => 6,
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ],
            ];

            DB::table('radar_fonte_raf')->insert($fontes);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('radar_fonte_raf');
    }
}
