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
        Schema::create('contatos', function (Blueprint $table) {
            $table->id();
            

            $table->foreignId('cliente_id')
                  ->constrained('clientes')
                  ->onDelete('cascade');
            

            $table->enum('tipo_contato', ['Telefone', 'Celular', 'WhatsApp', 'Email']);
            
            $table->string('valor', 100);
            

            $table->string('descricao', 50)->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contatos');
    }
};