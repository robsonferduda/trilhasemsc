<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBalneabilidadePraia extends Migration
{
    public function up()
    {
        if (Schema::hasTable('praia_pra')) {
            Schema::table('praia_pra', function (Blueprint $table) {
                if (!Schema::hasColumn('praia_pra', 'ds_ima_balneario_pra')) {
                    $table->text('ds_ima_balneario_pra')->nullable()->after('nm_imagem_pra');
                }
                if (!Schema::hasColumn('praia_pra', 'nm_ima_municipio_pra')) {
                    $table->string('nm_ima_municipio_pra', 120)->nullable()->after('ds_ima_balneario_pra');
                }
                if (!Schema::hasColumn('praia_pra', 'dh_balneabilidade_pra')) {
                    $table->dateTime('dh_balneabilidade_pra')->nullable()->after('nm_ima_municipio_pra');
                }
            });
        }

        if (!Schema::hasTable('praia_balneabilidade_pba')) {
            Schema::create('praia_balneabilidade_pba', function (Blueprint $table) {
                $table->increments('cd_balneabilidade_pba');
                $table->unsignedInteger('cd_praia_pra');
                $table->string('ds_codigo_ima_pba', 36);
                $table->string('nm_balneario_pba', 255);
                $table->string('nm_ponto_pba', 50);
                $table->string('ds_localizacao_pba', 500)->nullable();
                $table->date('dt_coleta_pba')->nullable();
                $table->string('ds_condicao_pba', 20);
                $table->timestamps();
                $table->unique(['cd_praia_pra', 'ds_codigo_ima_pba'], 'praia_balneabilidade_ponto');
                $table->index('cd_praia_pra');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('praia_balneabilidade_pba');

        if (!Schema::hasTable('praia_pra')) {
            return;
        }

        Schema::table('praia_pra', function (Blueprint $table) {
            if (Schema::hasColumn('praia_pra', 'dh_balneabilidade_pra')) {
                $table->dropColumn('dh_balneabilidade_pra');
            }
            if (Schema::hasColumn('praia_pra', 'nm_ima_municipio_pra')) {
                $table->dropColumn('nm_ima_municipio_pra');
            }
            if (Schema::hasColumn('praia_pra', 'ds_ima_balneario_pra')) {
                $table->dropColumn('ds_ima_balneario_pra');
            }
        });
    }
}
