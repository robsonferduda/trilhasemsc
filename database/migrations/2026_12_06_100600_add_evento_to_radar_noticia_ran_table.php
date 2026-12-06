<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEventoToRadarNoticiaRanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('radar_noticia_ran')) {
            return;
        }

        if (Schema::hasColumn('radar_noticia_ran', 'ds_tipo_evento_ran')) {
            return;
        }

        Schema::table('radar_noticia_ran', function (Blueprint $table) {
            $table->string('ds_tipo_evento_ran', 30)->nullable()->after('ds_status_ran');
            $table->char('fl_afeta_atividade_ran', 1)->default('N')->after('ds_tipo_evento_ran');
            $table->string('ds_origem_evento_ran', 20)->nullable()->after('fl_afeta_atividade_ran');
            $table->index(['ds_tipo_evento_ran', 'fl_afeta_atividade_ran'], 'radar_noticia_evento_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('radar_noticia_ran') || !Schema::hasColumn('radar_noticia_ran', 'ds_tipo_evento_ran')) {
            return;
        }

        Schema::table('radar_noticia_ran', function (Blueprint $table) {
            $table->dropIndex('radar_noticia_evento_idx');
            $table->dropColumn([
                'ds_tipo_evento_ran',
                'fl_afeta_atividade_ran',
                'ds_origem_evento_ran',
            ]);
        });
    }
}
