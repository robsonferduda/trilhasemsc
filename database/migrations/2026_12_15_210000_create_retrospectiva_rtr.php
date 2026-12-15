<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRetrospectivaRtr extends Migration
{
    public function up()
    {
        if (Schema::hasTable('retrospectiva_rtr')) {
            return;
        }

        Schema::create('retrospectiva_rtr', function (Blueprint $table) {
            $table->increments('id_retrospectiva_rtr');
            $table->unsignedInteger('id_trilheiro_tri');
            $table->unsignedSmallInteger('nu_ano_rtr');
            $table->string('ds_token_rtr', 48)->unique();
            $table->boolean('fl_publicada_rtr')->default(false);
            $table->timestamps();

            $table->unique(['id_trilheiro_tri', 'nu_ano_rtr'], 'rtr_trilheiro_ano_unq');
            $table->index('id_trilheiro_tri', 'rtr_trilheiro_idx');
        });
    }

    public function down()
    {
        Schema::dropIfExists('retrospectiva_rtr');
    }
}
