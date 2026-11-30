<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('itens_projeto', function (Blueprint $table) {
            $table->id();
            

            $table->foreignId('orcamento_id')->constrained('orcamentos')->onDelete('cascade');

            $table->foreignId('tipologia_id')->constrained('tipologias')->onDelete('restrict');
            

            $table->string('ambiente_local', 100)->nullable()->comment('Ex: Sacada, Banheiro Suíte');

            $table->integer('largura_vao');
            $table->integer('altura_vao');
            $table->integer('profundidade_vao')->nullable();
            $table->integer('quantidade')->default(1);
            

            $table->decimal('valor_unitario', 10, 2);
            $table->decimal('valor_subtotal', 10, 2);
            

            $table->string('observacao_item', 255)->nullable()->comment('Ex: Vidro temperado fumê 8mm');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_projeto');
    }
};