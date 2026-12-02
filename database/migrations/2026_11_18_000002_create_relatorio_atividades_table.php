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
        Schema::create('relatorio_atividades', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('funcionario_id')->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            
            // Snapshot of employee identity & organic unit
            $table->string('naran_kompletu');
            $table->string('numero_id')->nullable();
            $table->string('kargo')->nullable();
            $table->string('diresaun_geral')->nullable();
            $table->string('diresaun_nacional')->nullable();
            $table->string('departamento')->nullable();
            $table->string('seccao')->nullable();
            
            // Daily activity details
            $table->date('data_atividade')->index();
            $table->string('hora_entrada', 10)->default('08:00');
            $table->string('hora_sai', 10)->default('17:00');
            $table->longText('deskrisaun_atividade');
            $table->text('rezultadu_progresu');
            $table->text('observasaun')->nullable();
            $table->string('anexo')->nullable();
            
            // Hierarchical approval workflow
            // Status: 'Pendente', 'Aprova', 'Rejeita', 'Revisão'
            $table->string('status', 30)->default('Pendente')->index();
            $table->unsignedBigInteger('superior_id')->nullable()->index();
            $table->string('superior_kargo')->nullable();
            $table->string('superior_naran')->nullable();
            $table->unsignedBigInteger('aprovado_por_user_id')->nullable()->index();
            $table->dateTime('aprovado_em')->nullable();
            $table->text('komentariu_superior')->nullable();
            $table->json('historico_revisao')->nullable();
            
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('funcionario_id')->references('id')->on('funcionarios')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('relatorio_atividades');
    }
};
