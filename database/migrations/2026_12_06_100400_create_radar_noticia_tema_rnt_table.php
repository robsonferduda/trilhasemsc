<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadarNoticiaTemaRntTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('radar_noticia_tema_rnt')) {
            return;
        }

        Schema::create('radar_noticia_tema_rnt', function (Blueprint $table) {
            $table->bigIncrements('id_radar_noticia_tema_rnt');
            $table->unsignedBigInteger('id_radar_noticia_ran');
            $table->unsignedBigInteger('id_radar_tema_rat');
            $table->unsignedTinyInteger('nu_confianca_rnt')->default(60);
            $table->string('ds_origem_rnt', 20)->default('regra');
            $table->timestamps();

            $table->unique(['id_radar_noticia_ran', 'id_radar_tema_rat'], 'radar_noticia_tema_uidx');
            $table->index('id_radar_tema_rat', 'radar_noticia_tema_tema_idx');

            $table->foreign('id_radar_noticia_ran', 'radar_noticia_tema_noticia_fk')
                ->references('id_radar_noticia_ran')
                ->on('radar_noticia_ran')
                ->onDelete('cascade');
            $table->foreign('id_radar_tema_rat', 'radar_noticia_tema_tema_fk')
                ->references('id_radar_tema_rat')
                ->on('radar_tema_rat');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('radar_noticia_tema_rnt');
    }
}
