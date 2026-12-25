<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrdemToPraiaPra extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('praia_pra') || Schema::hasColumn('praia_pra', 'nu_ordem_pra')) {
            return;
        }

        Schema::table('praia_pra', function (Blueprint $table) {
            $table->unsignedSmallInteger('nu_ordem_pra')->nullable()->after('nm_praia_pra');
        });
    }

    public function down()
    {
        if (Schema::hasTable('praia_pra') && Schema::hasColumn('praia_pra', 'nu_ordem_pra')) {
            Schema::table('praia_pra', function (Blueprint $table) {
                $table->dropColumn('nu_ordem_pra');
            });
        }
    }
}
