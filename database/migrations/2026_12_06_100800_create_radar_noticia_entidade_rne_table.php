<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadarNoticiaEntidadeRneTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('radar_noticia_entidade_rne')) {
            return;
        }

        Schema::create('radar_noticia_entidade_rne', function (Blueprint $table) {
            $table->bigIncrements('id_radar_noticia_entidade_rne');
            $table->unsignedBigInteger('id_radar_noticia_ran');
            $table->unsignedBigInteger('id_radar_entidade_rae');
            $table->unsignedTinyInteger('nu_confianca_rne')->default(80);
            $table->string('ds_origem_rne', 20)->default('regra');
            $table->timestamps();

            $table->unique(['id_radar_noticia_ran', 'id_radar_entidade_rae'], 'radar_noticia_entidade_uidx');
            $table->index('id_radar_entidade_rae', 'radar_noticia_entidade_entidade_idx');

            $table->foreign('id_radar_noticia_ran', 'radar_noticia_entidade_noticia_fk')
                ->references('id_radar_noticia_ran')
                ->on('radar_noticia_ran')
                ->onDelete('cascade');
            $table->foreign('id_radar_entidade_rae', 'radar_noticia_entidade_entidade_fk')
                ->references('id_radar_entidade_rae')
                ->on('radar_entidade_rae')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('radar_noticia_entidade_rne');
    }
}
