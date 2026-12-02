<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 2. Língua (1LINGUA)
        Schema::create('funcionario_linguas', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('tetum_lee')->nullable()->default('DIAK');
            $table->string('tetum_hakerek')->nullable()->default('DIAK');
            $table->string('tetum_koalia')->nullable()->default('DIAK');
            $table->string('bahasa_lee')->nullable()->default('DIAK');
            $table->string('bahasa_hakerek')->nullable()->default('DIAK');
            $table->string('bahasa_koalia')->nullable()->default('DIAK');
            $table->string('portugues_lee')->nullable()->default('MÉDIA');
            $table->string('portugues_hakerek')->nullable()->default('MÉDIA');
            $table->string('portugues_koalia')->nullable()->default('MÉDIA');
            $table->string('ingles_lee')->nullable()->default('MÉDIA');
            $table->string('ingles_hakerek')->nullable()->default('MÉDIA');
            $table->string('ingles_koalia')->nullable()->default('MÉDIA');
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // 3. Habilitações Literárias Detallu (1HABILITSAUN_LITERARIAS_2)
        Schema::create('funcionario_habilitacoes', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('nivel_estudu'); // Primária, Pré-Secundária, Secundária, Diploma, Universidade, Seluk
            $table->string('naran_escola')->nullable();
            $table->string('fatin_escola')->nullable();
            $table->string('spesialidade')->nullable();
            $table->string('ano_hahu')->nullable();
            $table->string('ano_remata')->nullable();
            $table->string('grau_akademiku')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // 4. Karta Kondusaun (1CARTA_CONDUCAO)
        Schema::create('cartas_conducao', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('numero_conducao');
            $table->string('clase_conducao')->default('A2'); // A1, A2, B, C, D
            $table->date('data_validade')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // 5. Pena Disiplinár (1HISTORIA_INDIVIDUAL_NEGATIF / STATUS_PENA)
        Schema::create('penas_disciplinares', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('tipo_pena')->default('Advertência'); // Advertência, Repreensão, Suspensão, Multa, Demissão
            $table->string('infrasaun')->nullable();
            $table->string('no_despacho')->nullable();
            $table->date('data_despacho')->nullable();
            $table->date('periodu_hahu')->nullable();
            $table->date('periodu_remata')->nullable();
            $table->string('status_pena')->default('Ativu'); // Ativu, Cumprido, Cancelado
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // 6. Saláriu Istóriku (STATUS_SALARIO / TIPO_SALARIO)
        Schema::create('funcionario_salarios', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('tipo_salario')->default('Vencimento Mensal');
            $table->decimal('salario_baze', 10, 2)->default(0);
            $table->decimal('vencimento_cargo', 10, 2)->default(0);
            $table->decimal('total_salario', 10, 2)->default(0);
            $table->string('status_salario')->default('Ativu'); // Ativu, Pendente, Prosesu
            $table->date('data_efeito')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // 7. Subsídiu Istóriku (STATUS_SUBSIDIO / TIPO_SUBSIDIO)
        Schema::create('funcionario_subsidios', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('tipo_subsidio'); // Transporte, Alimentasaun, Fen/Laen, Oan, Chefia, Risco
            $table->decimal('montante', 10, 2)->default(0);
            $table->string('status_subsidio')->default('Ativu');
            $table->date('data_efeito')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // 8. Rezignasaun (STATUS_REZIGNASAUN)
        Schema::create('funcionario_rezignasoes', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('tipo_rezignasaun')->default('Pedidu Rasik'); // Pedidu Rasik, Reforma, Demisaun, Falecimentu
            $table->date('data_pedidu')->nullable();
            $table->date('data_efeito')->nullable();
            $table->string('no_despacho')->nullable();
            $table->string('status_rezignasaun')->default('Prosesu'); // Prosesu, Aprovadu, Rejeitadu
            $table->text('motivu')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // 9. Diskontu (STATUS_DISKONTU)
        Schema::create('funcionario_diskontus', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('tipo_diskontu'); // Seguransa Sosiál, Taca/Imposto, Empréstimo, Adiantamento, Seluk
            $table->decimal('montante', 10, 2)->default(0);
            $table->date('data_hahu')->nullable();
            $table->date('data_remata')->nullable();
            $table->string('status_diskontu')->default('Ativu'); // Ativu, Remata, Prosesu
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // 12. Nomeasaun (1NOMEAÇÃO)
        Schema::create('nomeacoes', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('cargo');
            $table->string('no_despacho')->nullable();
            $table->date('data_simu_cargo')->nullable();
            $table->date('data_remata_cargo')->nullable();
            $table->string('status_nomeacao')->default('Ativu');
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // 14. Faltas (TIPO_FALTAS)
        Schema::create('funcionario_faltas', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('tipo_falta')->default('Injustificada'); // Justificada, Injustificada
            $table->date('data_hahu');
            $table->date('data_remata')->nullable();
            $table->integer('total_dias')->default(1);
            $table->string('status_justifikasaun')->default('Pendente'); // Justifikadu, La Justifikadu, Pendente
            $table->text('motivu')->nullable();
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // 15. Lisensa (TIPO_LICENCA)
        Schema::create('funcionario_licencas', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('tipo_licenca'); // Anual, Maternidade, Paternidade, Moras, Estudo, Casamento, No Vencimento
            $table->date('data_hahu');
            $table->date('data_remata')->nullable();
            $table->integer('durasaun_dias')->default(1);
            $table->string('no_despacho')->nullable();
            $table->string('status_licenca')->default('Aprovada'); // Aprovada, Pendente, Gozada, Cancelada
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });

        // 16. Pai ho Inan (1PAI_OU_MÃE)
        Schema::create('funcionario_pais', function (Blueprint $table) {
            $table->id();
            $table->string('funcionario_id');
            $table->string('naran_aman')->nullable();
            $table->string('naran_inan')->nullable();
            $table->string('hela_fatin_aman')->nullable();
            $table->string('hela_fatin_inan')->nullable();
            $table->string('estado_moris_aman')->default('Moris'); // Moris, Mate
            $table->string('estado_moris_inan')->default('Moris'); // Moris, Mate
            $table->text('obs')->nullable();
            $table->string('operador_mudanca')->default('admin');
            $table->timestamps();
            $table->index('funcionario_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('funcionario_pais');
        Schema::dropIfExists('funcionario_licencas');
        Schema::dropIfExists('funcionario_faltas');
        Schema::dropIfExists('nomeacoes');
        Schema::dropIfExists('funcionario_diskontus');
        Schema::dropIfExists('funcionario_rezignasoes');
        Schema::dropIfExists('funcionario_subsidios');
        Schema::dropIfExists('funcionario_salarios');
        Schema::dropIfExists('penas_disciplinares');
        Schema::dropIfExists('cartas_conducao');
        Schema::dropIfExists('funcionario_habilitacoes');
        Schema::dropIfExists('funcionario_linguas');
    }
};
