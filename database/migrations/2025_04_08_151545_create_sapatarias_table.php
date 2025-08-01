<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSapatariasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sapatarias', function (Blueprint $table) {
            $table->id();  // Auto-incrementing ID (primary key)
            $table->string('nomeCliente');  // Nome do cliente (String)
            $table->integer('telefoneCliente');  // Telefone do cliente (Integer)
            $table->float('sinal');  // Sinal (Float)
            $table->float('valorTotal');  // Valor Total (Float)
            $table->string('descricao');  // Descrição (String)
            $table->date('dataEntrega');  // Data de entrega (Date)
            $table->date('dataEmissao');  // Data de emissão (Date)
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sapatarias');
    }
}
