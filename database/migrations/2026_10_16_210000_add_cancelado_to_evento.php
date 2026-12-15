<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCanceladoToEvento extends Migration
{
    public function up()
    {
        Schema::table('evento_eve', function (Blueprint $table) {
            if (!Schema::hasColumn('evento_eve', 'fl_cancelado_eve')) {
                $table->boolean('fl_cancelado_eve')->default(false)->after('fl_privado_eve');
            }
        });
    }

    public function down()
    {
        Schema::table('evento_eve', function (Blueprint $table) {
            if (Schema::hasColumn('evento_eve', 'fl_cancelado_eve')) {
                $table->dropColumn('fl_cancelado_eve');
            }
        });
    }
}
