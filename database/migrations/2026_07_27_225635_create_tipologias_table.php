<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipologias', function (Blueprint $table) {
            $table->id();
            

            $table->string('codigo_ref', 20)->unique(); 
            

            $table->string('nome', 100);
            

            $table->string('descricao', 1000)->nullable();
            

            $table->string('imagem_url', 255)->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipologias');
    }
};