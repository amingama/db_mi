<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('master_referencias')) {
            Schema::create('master_referencias', function (Blueprint $table) {
                $table->id();
                $table->string('tipo', 50)->index(); // apalido, jeneru, titlu, nacionalidade, etc.
                $table->string('codigo', 50)->nullable();
                $table->string('valor', 255);
                $table->text('descricao')->nullable();
                $table->integer('ordem')->default(0)->index();
                $table->string('status', 20)->default('Ativu'); // Ativu, Inativu
                $table->timestamps();

                $table->index(['tipo', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('master_referencias');
    }
};
