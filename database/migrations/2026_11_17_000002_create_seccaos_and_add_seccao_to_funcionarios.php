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
        // 1. Create seccaos table
        if (!Schema::hasTable('seccaos')) {
            Schema::create('seccaos', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('departamento_id');
                $table->string('codigo', 50)->nullable();
                $table->string('naran');
                $table->text('descricao')->nullable();
                $table->string('status', 20)->default('Ativu');
                $table->timestamps();

                $table->index('departamento_id');
                $table->foreign('departamento_id')->references('id')->on('departamentos')->onDelete('cascade');
            });
        }

        // 2. Add seccao field to funcionarios table if not exists
        if (Schema::hasTable('funcionarios') && !Schema::hasColumn('funcionarios', 'seccao')) {
            Schema::table('funcionarios', function (Blueprint $table) {
                $table->string('seccao')->nullable()->after('departamento');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('funcionarios') && Schema::hasColumn('funcionarios', 'seccao')) {
            Schema::table('funcionarios', function (Blueprint $table) {
                $table->dropColumn('seccao');
            });
        }

        Schema::dropIfExists('seccaos');
    }
};
