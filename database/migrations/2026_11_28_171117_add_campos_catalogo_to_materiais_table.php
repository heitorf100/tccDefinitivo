<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materiais', function (Blueprint $table) {
            if (!Schema::hasColumn('materiais', 'cor')) {
                $table->string('cor')->nullable();
            }

            if (!Schema::hasColumn('materiais', 'tipo')) {
                $table->string('tipo')->default('Perfil');
            }

            if (!Schema::hasColumn('materiais', 'unidade_medida')) {
                $table->string('unidade_medida')->default('Barra');
            }

            if (!Schema::hasColumn('materiais', 'tamanho_padrao_mm')) {
                $table->integer('tamanho_padrao_mm')->nullable();
            }

            if (!Schema::hasColumn('materiais', 'peso_por_metro')) {
                $table->decimal('peso_por_metro', 8, 3)->nullable();
            }

            if (!Schema::hasColumn('materiais', 'preco_custo')) {
                $table->decimal('preco_custo', 10, 2)->default(0);
            }

            if (!Schema::hasColumn('materiais', 'imagem')) {
                $table->string('imagem')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('materiais', function (Blueprint $table) {
            $colunas = ['cor', 'tamanho_padrao_mm', 'peso_por_metro', 'imagem'];
            foreach ($colunas as $coluna) {
                if (Schema::hasColumn('materiais', $coluna)) {
                    $table->dropColumn($coluna);
                }
            }
        });
    }
};