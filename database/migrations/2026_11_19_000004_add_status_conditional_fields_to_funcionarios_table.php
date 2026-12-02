<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            if (!Schema::hasColumn('funcionarios', 'data_status')) {
                $table->date('data_status')->nullable()->after('status_servisu');
            }
            if (!Schema::hasColumn('funcionarios', 'tipo_suspensaun')) {
                $table->string('tipo_suspensaun', 50)->nullable()->after('data_status');
            }
            if (!Schema::hasColumn('funcionarios', 'tipo_inatividade')) {
                $table->string('tipo_inatividade', 50)->nullable()->after('tipo_suspensaun');
            }
            if (!Schema::hasColumn('funcionarios', 'observasaun_status')) {
                $table->text('observasaun_status')->nullable()->after('tipo_inatividade');
            }
        });

        if (!Schema::hasTable('funcionario_status_historicos')) {
            Schema::create('funcionario_status_historicos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('funcionario_id')->constrained('funcionarios')->onDelete('cascade');
                $table->string('status_servisu', 100);
                $table->date('data_status')->nullable();
                $table->date('data_falecidu')->nullable();
                $table->integer('idade_ikus')->nullable();
                $table->string('tipo_suspensaun', 50)->nullable();
                $table->string('tipo_inatividade', 50)->nullable();
                $table->text('observasaun')->nullable();
                $table->string('operador_mudanca', 150)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('funcionario_status_historicos');

        Schema::table('funcionarios', function (Blueprint $table) {
            $table->dropColumn([
                'data_status',
                'tipo_suspensaun',
                'tipo_inatividade',
                'observasaun_status'
            ]);
        });
    }
};
