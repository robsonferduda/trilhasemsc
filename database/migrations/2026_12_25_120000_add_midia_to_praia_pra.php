<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMidiaToPraiaPra extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('praia_pra')) {
            return;
        }

        Schema::table('praia_pra', function (Blueprint $table) {
            if (!Schema::hasColumn('praia_pra', 'ds_youtube_pra')) {
                $table->string('ds_youtube_pra', 255)->nullable()->after('txt_descricao_pra');
            }
            if (!Schema::hasColumn('praia_pra', 'nm_imagem_pra')) {
                $table->string('nm_imagem_pra', 255)->nullable()->after('ds_youtube_pra');
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('praia_pra')) {
            return;
        }

        Schema::table('praia_pra', function (Blueprint $table) {
            if (Schema::hasColumn('praia_pra', 'nm_imagem_pra')) {
                $table->dropColumn('nm_imagem_pra');
            }
            if (Schema::hasColumn('praia_pra', 'ds_youtube_pra')) {
                $table->dropColumn('ds_youtube_pra');
            }
        });
    }
}
