<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('escaloes_avaliacoes', function (Blueprint $table) {
            if (!Schema::hasColumn('escaloes_avaliacoes', 'cargo_actual')) {
                $table->string('cargo_actual', 150)->nullable()->after('categoria');
            }
            if (!Schema::hasColumn('escaloes_avaliacoes', 'grau_actual')) {
                $table->string('grau_actual', 50)->nullable()->after('cargo_actual');
            }
            if (!Schema::hasColumn('escaloes_avaliacoes', 'escalao_actual')) {
                $table->string('escalao_actual', 50)->nullable()->after('scalao_actual');
            }
            if (!Schema::hasColumn('escaloes_avaliacoes', 'escalao_tinan_oin')) {
                $table->string('escalao_tinan_oin', 50)->nullable()->after('escalao_actual');
            }
            if (!Schema::hasColumn('escaloes_avaliacoes', 'plano_tinan_oin')) {
                $table->string('plano_tinan_oin', 50)->nullable()->after('status_actual');
            }
            if (!Schema::hasColumn('escaloes_avaliacoes', 'ano_tinan_oin')) {
                $table->string('ano_tinan_oin', 50)->nullable()->after('plano_tinan_oin');
            }
        });
    }

    public function down(): void
    {
        Schema::table('escaloes_avaliacoes', function (Blueprint $table) {
            $table->dropColumn([
                'cargo_actual',
                'grau_actual',
                'escalao_actual',
                'escalao_tinan_oin',
                'plano_tinan_oin',
                'ano_tinan_oin',
            ]);
        });
    }
};
