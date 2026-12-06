<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadarNoticiaCidadeRncTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('radar_noticia_cidade_rnc')) {
            return;
        }

        Schema::create('radar_noticia_cidade_rnc', function (Blueprint $table) {
            $table->bigIncrements('id_radar_noticia_cidade_rnc');
            $table->unsignedBigInteger('id_radar_noticia_ran');
            $table->bigInteger('cd_cidade_cde');
            $table->unsignedTinyInteger('nu_confianca_rnc')->default(80);
            $table->string('ds_origem_rnc', 20)->default('regra');
            $table->timestamps();

            $table->unique(['id_radar_noticia_ran', 'cd_cidade_cde'], 'radar_noticia_cidade_uidx');
            $table->index('cd_cidade_cde', 'radar_noticia_cidade_cidade_idx');

            $table->foreign('id_radar_noticia_ran', 'radar_noticia_cidade_noticia_fk')
                ->references('id_radar_noticia_ran')
                ->on('radar_noticia_ran')
                ->onDelete('cascade');
            $table->foreign('cd_cidade_cde', 'radar_noticia_cidade_cidade_fk')
                ->references('cd_cidade_cde')
                ->on('cidade_cde');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('radar_noticia_cidade_rnc');
    }
}
