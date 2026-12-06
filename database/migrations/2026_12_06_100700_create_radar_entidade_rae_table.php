<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadarEntidadeRaeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('radar_entidade_rae')) {
            return;
        }

        Schema::create('radar_entidade_rae', function (Blueprint $table) {
            $table->bigIncrements('id_radar_entidade_rae');
            $table->string('ds_tipo_rae', 20);
            $table->string('nm_entidade_rae', 180);
            $table->string('ds_nome_fold_rae', 180);
            $table->integer('id_trilha_tri')->nullable();
            $table->integer('id_unidade_conservacao_unc')->nullable();
            $table->char('fl_ativo_rae', 1)->default('S');
            $table->timestamps();

            $table->unique(['ds_tipo_rae', 'ds_nome_fold_rae'], 'radar_entidade_tipo_fold_uidx');
            $table->index('id_trilha_tri', 'radar_entidade_trilha_idx');
            $table->index('id_unidade_conservacao_unc', 'radar_entidade_uc_idx');
            $table->index('fl_ativo_rae', 'radar_entidade_ativo_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('radar_entidade_rae');
    }
}
