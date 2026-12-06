<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadarNoticiaRanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('radar_noticia_ran')) {
            return;
        }

        Schema::create('radar_noticia_ran', function (Blueprint $table) {
            $table->bigIncrements('id_radar_noticia_ran');
            $table->unsignedBigInteger('id_radar_fonte_raf');
            $table->string('nm_titulo_ran', 500);
            $table->string('ds_url_ran', 2048);
            $table->string('ds_url_normalizada_ran', 2048);
            $table->char('ds_hash_url_ran', 64);
            $table->char('ds_hash_conteudo_ran', 64);
            $table->timestamp('dt_publicacao_ran')->nullable();
            $table->text('ds_resumo_ran')->nullable();
            $table->string('ds_status_ran', 20)->default('nova');
            $table->timestamps();

            $table->unique('ds_hash_url_ran', 'radar_noticia_hash_url_uidx');
            $table->index('ds_hash_conteudo_ran', 'radar_noticia_hash_conteudo_idx');
            $table->index(['id_radar_fonte_raf', 'dt_publicacao_ran'], 'radar_noticia_fonte_data_idx');
            $table->index('ds_status_ran', 'radar_noticia_status_idx');

            $table->foreign('id_radar_fonte_raf', 'radar_noticia_fonte_fk')
                ->references('id_radar_fonte_raf')
                ->on('radar_fonte_raf');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('radar_noticia_ran');
    }
}
