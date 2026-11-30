<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nome_razao', 150);
            $table->string('cpf_cnpj', 20)->unique();
            $table->enum('tipo_pessoa', ['PF', 'PJ']);
            $table->dateTime('data_cadastro')->useCurrent();
            

            $table->timestamps(); 
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};