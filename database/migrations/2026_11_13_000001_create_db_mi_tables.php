<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update users table
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->unique()->after('name');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('password');
            }
            if (!Schema::hasColumn('users', 'employee_id')) {
                $table->string('employee_id')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('Ativu')->after('employee_id');
            }
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('status');
            }
            if (!Schema::hasColumn('users', 'last_login_at')) {
                $table->dateTime('last_login_at')->nullable()->after('avatar');
            }
        });

        // funcionarios
        Schema::create('funcionarios', function (Blueprint $table) {
            $table->id();
            $table->string('numero_id')->unique();
            $table->string('titlu')->nullable();
            $table->string('naran_kompletu');
            $table->string('sexo')->default('MANE');
            $table->date('data_moris')->nullable();
            $table->integer('idade')->nullable();
            $table->string('fatin_moris')->nullable();
            $table->string('municipio_moris')->nullable();
            $table->string('posto_moris')->nullable();
            $table->string('suco_moris')->nullable();
            $table->string('aldeia_moris')->nullable();
            $table->string('hela_fatin')->nullable();
            $table->string('municipio_hela')->nullable();
            $table->string('posto_hela')->nullable();
            $table->string('suco_hela')->nullable();
            $table->string('aldeia_hela')->nullable();
            $table->string('nacionalidade')->default('Timorense');
            $table->string('religiao')->default('Katolika');
            $table->string('estado_civil')->default('Kazadu');
            $table->integer('oan_mane')->default(0);
            $table->integer('oan_feto')->default(0);
            $table->integer('total_oan')->default(0);
            $table->string('status_servisu')->default('Ativu');
            $table->string('fatin_servisu')->default('Díli');
            $table->string('distrito_servisu')->default('Díli');
            $table->date('data_nomeacao')->nullable();
            $table->date('data_comesa_servisu')->nullable();
            $table->date('data_remata_servisu')->nullable();
            $table->string('estrutura')->nullable();
            $table->string('diresaun_geral')->nullable();
            $table->string('diresaun_nacional')->nullable();
            $table->string('departamento')->nullable();
            $table->string('seksaun')->nullable();
            $table->string('cargo')->nullable();
            $table->string('categoria')->nullable();
            $table->string('relasaun_juridiku')->default('Permanente');
            $table->string('nivel')->nullable();
            $table->string('grau')->nullable();
            $table->string('escalao')->nullable();
            $table->decimal('vencimento_salario', 10, 2)->default(0);
            $table->decimal('vencimento_cargo', 10, 2)->default(0);
            $table->string('habilitacao_literaria')->nullable();
            $table->string('espesialidade')->nullable();
            $table->string('numero_mobile')->nullable();
            $table->string('numero_telefone')->nullable();
            $table->string('email')->nullable();
            $table->string('grupo_sanguineo')->default('O');
            $table->string('banco')->default('BNU Timor');
            $table->string('numero_rekening_banco')->nullable();
            $table->string('no_cartao_eleitoral')->nullable();
            $table->string('no_bilhete_identidade')->nullable();
            $table->string('no_unique_id')->nullable();
            $table->string('no_payroll')->nullable();
            $table->string('fotografia')->nullable();
            $table->text('observacao')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
        });

        // colocacoes
        Schema::create('colocacoes', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('numero')->nullable();
            $table->string('modifikasaun')->nullable();
            $table->string('ministerio')->nullable();
            $table->string('diresaun_geral')->nullable();
            $table->string('diresaun_nacional')->nullable();
            $table->string('departamento')->nullable();
            $table->string('seksaun')->nullable();
            $table->string('municipio_servisu')->nullable();
            $table->date('data_ministerio')->nullable();
            $table->date('data_diresaun_geral')->nullable();
            $table->date('data_diresaun_nacional')->nullable();
            $table->date('data_departamento')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // funcoes
        Schema::create('funcoes', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('numero')->nullable();
            $table->string('alteracao')->nullable();
            $table->string('categoria_alteracao')->nullable();
            $table->string('no_acto')->nullable();
            $table->string('categoria_acto')->nullable();
            $table->string('relasaun_juridiko')->nullable();
            $table->string('grau')->nullable();
            $table->string('eskalaun')->nullable();
            $table->string('indice')->nullable();
            $table->decimal('suplementu', 10, 2)->default(0);
            $table->date('data_hahu')->nullable();
            $table->date('data_remata')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // escaloes_avaliacoes
        Schema::create('escaloes_avaliacoes', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('numero')->nullable();
            $table->string('nivel_actual')->nullable();
            $table->string('tipo_avaliasaun')->nullable();
            $table->date('periodu_hahu')->nullable();
            $table->date('periodu_remata')->nullable();
            $table->date('homologacao')->nullable();
            $table->string('categoria')->nullable();
            $table->string('ministerio')->nullable();
            $table->string('ano_avaliasaun')->nullable();
            $table->string('scalao_actual')->nullable();
            $table->string('ano_actual')->nullable();
            $table->integer('pontos')->nullable();
            $table->string('kualidade')->nullable();
            $table->string('status_actual')->nullable();
            $table->string('avaliacao')->nullable();
            $table->boolean('visto')->default(false);
            $table->date('data_progresaun')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // cursos_formacoes
        Schema::create('cursos_formacoes', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('tipo_treino');
            $table->date('data_hahu')->nullable();
            $table->date('data_ikus')->nullable();
            $table->string('durante')->nullable();
            $table->string('fatin_treino')->nullable();
            $table->boolean('sertifikadu')->default(false);
            $table->integer('participantes')->default(0);
            $table->string('no_curso')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // dados_familias
        Schema::create('dados_familias', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('nome_familia');
            $table->date('data_moris')->nullable();
            $table->string('sexo')->nullable();
            $table->integer('idade')->nullable();
            $table->string('relasaun_familia');
            $table->string('tipo_documentos')->nullable();
            $table->string('numero_identidade')->nullable();
            $table->date('emetido')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // arquivos_eletronicos
        Schema::create('arquivos_eletronicos', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('numero')->nullable();
            $table->string('arquivo_path');
            $table->string('grupo')->nullable();
            $table->string('sub_grupo')->nullable();
            $table->date('emissao')->nullable();
            $table->date('validade')->nullable();
            $table->string('no_identificacao')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // informacoes_legais
        Schema::create('informacoes_legais', function (Blueprint $table) {
            $table->id();
            $table->string('no_registo')->nullable();
            $table->text('caption');
            $table->string('arquivo_path')->nullable();
            $table->string('arquivo_pdf')->nullable();
            $table->text('obs')->nullable();
            $table->date('data_registo')->nullable();
            $table->string('utilizador')->default('admin');
            $table->timestamps();
        });

        // contactos_emergencia
        Schema::create('contactos_emergencia', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('naran_kontaktu');
            $table->string('numero_mobile')->nullable();
            $table->string('relasaun')->nullable();
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // tabela_salarios_escaloes
        Schema::create('tabela_salarios_escaloes', function (Blueprint $table) {
            $table->id();
            $table->string('grau');
            $table->string('escalao');
            $table->decimal('vencimento', 10, 2)->default(0);
        });

        // promocoes_gerais
        Schema::create('promocoes_gerais', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('grau')->nullable();
            $table->string('habilitacao_academica')->nullable();
            $table->integer('pontos_ha')->default(0);
            $table->string('cargo_chefias')->nullable();
            $table->string('durante')->nullable();
            $table->integer('pontos_cc')->default(0);
            $table->string('lugar')->nullable();
            $table->integer('pontos_l')->default(0);
            $table->string('area_remotas')->nullable();
            $table->integer('pontos_ar')->default(0);
            $table->string('promosaun_ikus')->nullable();
            $table->string('plano_promosaun')->nullable();
            $table->string('status_promocao_geral')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promocoes_gerais');
        Schema::dropIfExists('tabela_salarios_escaloes');
        Schema::dropIfExists('contactos_emergencia');
        Schema::dropIfExists('informacoes_legais');
        Schema::dropIfExists('arquivos_eletronicos');
        Schema::dropIfExists('dados_familias');
        Schema::dropIfExists('cursos_formacoes');
        Schema::dropIfExists('escaloes_avaliacoes');
        Schema::dropIfExists('funcoes');
        Schema::dropIfExists('colocacoes');
        Schema::dropIfExists('funcionarios');
    }
};
