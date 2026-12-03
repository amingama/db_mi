<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add optional supervisaun column on funcionarios if missing (reusing data_comesa_servisu, data_remata_servisu, data_emmisaun, data_valido)
        Schema::table('funcionarios', function (Blueprint $table) {
            if (!Schema::hasColumn('funcionarios', 'supervisaun')) {
                $table->string('supervisaun', 255)->nullable()->after('kargo_actual');
            }
        });

        if (!Schema::hasTable('kontratu_funsionariu')) {
            Schema::create('kontratu_funsionariu', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('funsionariu_id');
                $table->string('klasifikasaun_servisu', 150)->nullable();
                $table->string('template_type', 50)->default('termu_certu'); // termu_certu | ajente
                $table->date('data_emmisaun')->nullable();
                $table->date('data_valido')->nullable();
                $table->date('data_komesa_servisu')->nullable();
                $table->date('data_remata_servisu')->nullable();
                $table->date('data_renova')->nullable();
                $table->string('razao_renova_kontratu', 50)->default('Foun'); // Foun | Renova | Lakon
                $table->string('supervisaun', 255)->nullable();
                $table->decimal('total_vencimentu_por_mes', 10, 2)->default(0);
                $table->string('status_kontratu', 40)->default('Pendente'); // Ativu | Atu Remata | Remata | Pendente
                $table->text('observasaun')->nullable();
                $table->string('criador', 150)->nullable();
                $table->string('altera_husi', 150)->nullable();
                $table->timestamps();

                $table->foreign('funsionariu_id')
                    ->references('id')
                    ->on('funcionarios')
                    ->onDelete('cascade');

                $table->index('funsionariu_id');
                $table->index('status_kontratu');
                $table->index('template_type');
            });
        }

        if (!Schema::hasTable('kontratu_funsionariu_historia')) {
            Schema::create('kontratu_funsionariu_historia', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('kontratu_funsionariu_id');
                $table->date('data_renova')->nullable();
                $table->date('data_komesa_servisu')->nullable();
                $table->date('data_remata_servisu')->nullable();
                $table->string('razao_renova_kontratu', 50)->default('Foun');
                $table->date('data_emmisaun')->nullable();
                $table->date('data_valido')->nullable();
                $table->text('observasaun')->nullable();
                $table->string('criador', 150)->nullable();
                $table->timestamps();

                $table->foreign('kontratu_funsionariu_id')
                    ->references('id')
                    ->on('kontratu_funsionariu')
                    ->onDelete('cascade');

                $table->index('kontratu_funsionariu_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kontratu_funsionariu_historia');
        Schema::dropIfExists('kontratu_funsionariu');

        Schema::table('funcionarios', function (Blueprint $table) {
            if (Schema::hasColumn('funcionarios', 'supervisaun')) {
                $table->dropColumn('supervisaun');
            }
        });
    }
};
