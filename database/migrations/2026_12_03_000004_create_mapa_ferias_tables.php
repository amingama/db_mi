<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // National & Official Holidays Table (Mapa Férias)
        if (!Schema::hasTable('ferias_feriados')) {
            Schema::create('ferias_feriados', function (Blueprint $table) {
                $table->id();
                $table->string('naran_feriado', 200);
                $table->date('data_feriado');
                $table->string('tipo_feriado', 80)->default('Nasionál'); // Nasionál | Espesiál Governu | Relijiozu
                $table->text('deskrisaun')->nullable();
                $table->timestamps();

                $table->index('data_feriado');
            });
        }

        // Annual Leave Table linked to funcionarios PK
        if (!Schema::hasTable('mapa_ferias')) {
            Schema::create('mapa_ferias', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('funsionariu_id');
                $table->date('loron_hahu');
                $table->date('data_remata');
                $table->integer('total_loron')->default(0);
                $table->date('data_hahu_servico')->nullable();
                $table->decimal('total_loron_licenca', 8, 2)->default(0);
                $table->decimal('restu_loron_licenca', 8, 2)->default(0);
                $table->text('observasaun')->nullable();
                $table->string('created_by', 150)->nullable();
                $table->string('updated_by', 150)->nullable();
                $table->timestamps();

                $table->foreign('funsionariu_id')
                    ->references('id')
                    ->on('funcionarios')
                    ->onDelete('cascade');

                $table->index('funsionariu_id');
                $table->index('loron_hahu');
                $table->index('data_remata');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mapa_ferias');
        Schema::dropIfExists('ferias_feriados');
    }
};
