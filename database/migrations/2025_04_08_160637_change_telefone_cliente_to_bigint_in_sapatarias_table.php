<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTelefoneClienteToBigintInSapatariasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sapatarias', function (Blueprint $table) {
            $table->bigInteger('telefoneCliente')->change();  // Change column to BIGINT
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sapatarias', function (Blueprint $table) {
            $table->integer('telefoneCliente')->change();
        });
    }
}
