<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add synchronized Data Emmisaun & Data Valido to funcionarios
        Schema::table('funcionarios', function (Blueprint $table) {
            if (!Schema::hasColumn('funcionarios', 'data_emmisaun')) {
                $table->date('data_emmisaun')->nullable()->after('klasifikasaun_servisu');
            }
            if (!Schema::hasColumn('funcionarios', 'data_valido')) {
                $table->date('data_valido')->nullable()->after('data_emmisaun');
            }
        });

        // Sub-form table for Sistema Jerasaun ID Card Funsionáriu
        if (!Schema::hasTable('funcionario_id_cards')) {
            Schema::create('funcionario_id_cards', function (Blueprint $table) {
                $table->id();
                $table->string('funcionario_id'); // References funcionarios.numero_id
                $table->date('data_mai_trata')->nullable();
                $table->string('foti_ona', 20)->default('Lae'); // Radio: Sim | Lae
                $table->date('data_simu')->nullable();
                $table->string('razao_trata_id', 50)->nullable(); // Dropdown: Foun | Renova | Lakon
                $table->date('data_emmisaun')->nullable();
                $table->date('data_valido')->nullable();
                $table->string('operador_mudanca')->default('admin');
                $table->timestamps();

                $table->index('funcionario_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('funcionario_id_cards');

        Schema::table('funcionarios', function (Blueprint $table) {
            if (Schema::hasColumn('funcionarios', 'data_valido')) {
                $table->dropColumn('data_valido');
            }
            if (Schema::hasColumn('funcionarios', 'data_emmisaun')) {
                $table->dropColumn('data_emmisaun');
            }
        });
    }
};
