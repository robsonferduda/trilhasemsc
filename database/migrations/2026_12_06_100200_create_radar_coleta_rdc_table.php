<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadarColetaRdcTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('radar_coleta_rdc')) {
            return;
        }

        Schema::create('radar_coleta_rdc', function (Blueprint $table) {
            $table->bigIncrements('id_radar_coleta_rdc');
            $table->unsignedBigInteger('id_radar_fonte_raf')->nullable();
            $table->string('ds_status_rdc', 20);
            $table->text('ds_mensagem_rdc')->nullable();
            $table->unsignedInteger('nu_encontrados_rdc')->default(0);
            $table->unsignedInteger('nu_novos_rdc')->default(0);
            $table->unsignedInteger('nu_duplicados_rdc')->default(0);
            $table->unsignedInteger('nu_ignorados_rdc')->default(0);
            $table->unsignedInteger('nu_erros_rdc')->default(0);
            $table->timestamp('dt_inicio_rdc')->nullable();
            $table->timestamp('dt_fim_rdc')->nullable();
            $table->timestamps();

            $table->index(['id_radar_fonte_raf', 'created_at'], 'radar_coleta_fonte_created_idx');
            $table->index('ds_status_rdc', 'radar_coleta_status_idx');

            $table->foreign('id_radar_fonte_raf', 'radar_coleta_fonte_fk')
                ->references('id_radar_fonte_raf')
                ->on('radar_fonte_raf')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('radar_coleta_rdc');
    }
}
