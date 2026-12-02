<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Notice Categories (Kategoria Informasaun)
        if (!Schema::hasTable('notice_categories')) {
            Schema::create('notice_categories', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->string('icon', 60)->default('bi-bell-fill');
                $table->string('color', 30)->default('#0d6efd');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            // Seed default 8 categories
            DB::table('notice_categories')->insert([
                [
                    'code' => 'ANUNSIU_OFISIAL',
                    'name' => 'ANÚNSIU OFISIÁL',
                    'description' => 'Anúnsiu ofisiál husi instituisaun Ministério do Interior.',
                    'icon' => 'bi-megaphone-fill',
                    'color' => '#0d6efd',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'KOMUNIKADU',
                    'name' => 'KOMUNIKADU',
                    'description' => 'Komunikadu importante ba públiku no funsionáriu sira.',
                    'icon' => 'bi-file-earmark-text-fill',
                    'color' => '#0b3c68',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'AVIZU',
                    'name' => 'AVIZU',
                    'description' => 'Avizu no atensaun ba funsionáriu sira.',
                    'icon' => 'bi-exclamation-triangle-fill',
                    'color' => '#dc3545',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'REUNIAUN',
                    'name' => 'REUNIAUN',
                    'description' => 'Informasaun no konvokatóriu kona-ba reuniaun.',
                    'icon' => 'bi-people-fill',
                    'color' => '#6f42c1',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'ATIVIDADE',
                    'name' => 'ATIVIDADE',
                    'description' => 'Programa no atividade servisu instituisaun nian.',
                    'icon' => 'bi-calendar-event-fill',
                    'color' => '#0dcaf0',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'FORMASAUN',
                    'name' => 'FORMASAUN',
                    'description' => 'Oportunidade formasaun, workshop no kapasitasaun.',
                    'icon' => 'bi-mortarboard-fill',
                    'color' => '#198754',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'FERIADU',
                    'name' => 'FERIADU',
                    'description' => 'Informasaun kona-ba feriadu nasionál, toleránsia de pontu no loron deskansu.',
                    'icon' => 'bi-sun-fill',
                    'color' => '#fd7e14',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'code' => 'INFORMASAUN_JERAL',
                    'name' => 'INFORMASAUN JERAL',
                    'description' => 'Informasaun jerál seluk ne\'ebé relevante.',
                    'icon' => 'bi-info-circle-fill',
                    'color' => '#6c757d',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // 2. Notices (Papan Informasaun Digital)
        if (!Schema::hasTable('notices')) {
            Schema::create('notices', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->constrained('notice_categories')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('titulo');
                $table->text('resumo')->nullable();
                $table->longText('konteudu');
                $table->string('importance_level', 20)->default('NORMAL'); // NORMAL, IMPORTANTE, URJENTE, KRÍTIKU
                $table->string('status', 20)->default('Publika'); // Publika, Rascunhu, Arkivadu
                $table->string('autor_naran')->nullable();
                $table->string('departamentu')->nullable();
                $table->string('pozisaun')->nullable();
                $table->string('target_audience')->default('Hotu-hotu');
                $table->date('data_publikasaun')->nullable();
                $table->time('oras_publikasaun')->nullable();
                $table->date('data_hahu_validade')->nullable();
                $table->date('data_remata_validade')->nullable();
                $table->string('featured_image')->nullable();
                $table->boolean('is_pinned')->default(false);
                $table->unsignedInteger('views_count')->default(0);
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();

                $table->index('status');
                $table->index('importance_level');
                $table->index('data_publikasaun');
                $table->index('data_remata_validade');
            });
        }

        // 3. Notice Attachments (Arkivu Anexo)
        if (!Schema::hasTable('notice_attachments')) {
            Schema::create('notice_attachments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('notice_id')->constrained('notices')->cascadeOnDelete();
                $table->string('file_path');
                $table->string('file_name');
                $table->unsignedBigInteger('file_size')->default(0);
                $table->string('file_type', 30)->nullable();
                $table->timestamps();
            });
        }

        // 4. Notice Reads (Rastreador Lee Anúnsiu)
        if (!Schema::hasTable('notice_reads')) {
            Schema::create('notice_reads', function (Blueprint $table) {
                $table->id();
                $table->foreignId('notice_id')->constrained('notices')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->timestamp('read_at')->useCurrent();
                $table->timestamps();

                $table->unique(['notice_id', 'user_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notice_reads');
        Schema::dropIfExists('notice_attachments');
        Schema::dropIfExists('notices');
        Schema::dropIfExists('notice_categories');
    }
};
