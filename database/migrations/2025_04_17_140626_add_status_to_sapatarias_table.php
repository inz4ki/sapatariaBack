<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToSapatariasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sapatarias', function (Blueprint $table) {
            $table->string('status')->nullable(); // ou ->default('ativo') se quiser
        });
    }

    public function down()
    {
        Schema::table('sapatarias', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
