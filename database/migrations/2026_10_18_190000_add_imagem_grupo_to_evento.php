<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImagemGrupoToEvento extends Migration
{
    public function up()
    {
        Schema::table('evento_eve', function (Blueprint $table) {
            if (!Schema::hasColumn('evento_eve', 'ds_imagem_grupo_eve')) {
                $table->string('ds_imagem_grupo_eve')->nullable()->after('ds_imagem_horizontal_eve');
            }
        });
    }

    public function down()
    {
        Schema::table('evento_eve', function (Blueprint $table) {
            if (Schema::hasColumn('evento_eve', 'ds_imagem_grupo_eve')) {
                $table->dropColumn('ds_imagem_grupo_eve');
            }
        });
    }
}
