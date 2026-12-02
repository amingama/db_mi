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
        Schema::table('funcionarios', function (Blueprint $table) {
            if (!Schema::hasColumn('funcionarios', 'niss')) {
                $table->string('niss')->nullable()->after('no_payroll');
            }
            if (!Schema::hasColumn('funcionarios', 'iban')) {
                $table->string('iban')->nullable()->after('numero_rekening_banco');
            }
            if (!Schema::hasColumn('funcionarios', 'categoria_transporte')) {
                $table->string('categoria_transporte')->nullable()->after('subsidio_transporte');
            }
            if (!Schema::hasColumn('funcionarios', 'tipo_fatin_servisu')) {
                $table->string('tipo_fatin_servisu')->default('Nasionál')->after('fatin_servisu');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            if (Schema::hasColumn('funcionarios', 'niss')) {
                $table->dropColumn('niss');
            }
            if (Schema::hasColumn('funcionarios', 'iban')) {
                $table->dropColumn('iban');
            }
            if (Schema::hasColumn('funcionarios', 'categoria_transporte')) {
                $table->dropColumn('categoria_transporte');
            }
            if (Schema::hasColumn('funcionarios', 'tipo_fatin_servisu')) {
                $table->dropColumn('tipo_fatin_servisu');
            }
        });
    }
};
