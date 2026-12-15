<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAltitudeToTrilhaDetalhes extends Migration
{
    public function up()
    {
        Schema::table('trilha_detalhes_trd', function (Blueprint $table) {
            if (!Schema::hasColumn('trilha_detalhes_trd', 'nu_altitude_trd')) {
                $table->integer('nu_altitude_trd')->nullable()->after('nu_distancia_trd');
            }
        });
    }

    public function down()
    {
        Schema::table('trilha_detalhes_trd', function (Blueprint $table) {
            if (Schema::hasColumn('trilha_detalhes_trd', 'nu_altitude_trd')) {
                $table->dropColumn('nu_altitude_trd');
            }
        });
    }
}
