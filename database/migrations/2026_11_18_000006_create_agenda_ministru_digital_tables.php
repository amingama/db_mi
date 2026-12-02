<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations for AGENDA MINISTRU DO INTERIOR.
     */
    public function up(): void
    {
        // 1. Kategoria Agenda
        Schema::create('minister_agenda_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->string('color', 50)->default('primary');
            $table->string('icon', 50)->default('bi-calendar-event');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });

        // 2. Agenda Prinsipál
        Schema::create('minister_agendas', function (Blueprint $table) {
            $table->id();
            $table->string('agenda_number', 50)->unique(); // ez. AG-2026-000001
            $table->string('title');
            $table->string('slug')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('category_name', 150)->nullable();
            $table->text('description')->nullable();
            $table->date('activity_date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('location');
            $table->string('location_maps_url', 500)->nullable();
            $table->text('objective')->nullable();
            $table->text('entities_involved')->nullable(); // Instituisaun / Entidade
            $table->text('participants')->nullable(); // Partisipante sira
            $table->string('responsible_person')->nullable(); // Responsável atividade
            $table->unsignedBigInteger('departamento_id')->nullable();
            $table->string('department_name')->nullable();
            
            // Prioridade & Konfidensialidade
            $table->enum('priority', ['normal', 'alta', 'urgente'])->default('normal');
            $table->enum('confidentiality', ['public', 'internal_mi', 'confidential_cabinet'])->default('internal_mi');
            
            // Status tuir PRD
            $table->enum('status', [
                'draft', 
                'published', 
                'confirmed', 
                'rescheduled', 
                'postponed', 
                'cancelled', 
                'completed'
            ])->default('draft');
            
            $table->text('status_notes')->nullable(); // Motivu mudansa, adia, kansela
            $table->text('additional_notes')->nullable();
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('category_id')->references('id')->on('minister_agenda_categories')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');

            $table->index(['activity_date', 'status']);
            $table->index('confidentiality');
        });

        // 3. Upload Dokumentu ka Anexu
        Schema::create('minister_agenda_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agenda_id');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamps();

            $table->foreign('agenda_id')->references('id')->on('minister_agendas')->onDelete('cascade');
            $table->foreign('uploaded_by')->references('id')->on('users')->onDelete('set null');
        });

        // 4. Sistema Notifikasaun Agenda
        Schema::create('minister_agenda_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agenda_id');
            $table->unsignedBigInteger('user_id')->nullable(); // Null = Notifikasaun jerál ba utilizadór hotu
            $table->string('title');
            $table->text('message');
            $table->string('type', 50); // published, rescheduled, postponed, cancelled, completed, updated
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->foreign('agenda_id')->references('id')->on('minister_agendas')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['user_id', 'is_read']);
        });

        // 5. Audit Log (Istóriku Atividade & Mudansa)
        Schema::create('minister_agenda_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agenda_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('action', 50); // create, update, publish, reschedule, postpone, cancel, complete, delete
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->text('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->foreign('agenda_id')->references('id')->on('minister_agendas')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });

        // 6. Kontrolu Role & Permission Espesiál ba Agenda
        Schema::create('minister_agenda_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->boolean('can_manage')->default(false); // Bele kria, edita, publika no jere
            $table->boolean('can_view_confidential')->default(false); // Bele haree agenda konfidensiál / gabinete
            $table->boolean('can_view_draft')->default(false); // Bele haree draft seidauk publika
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Seed 10 Kategoria Padraun tuir PRD
        $now = now();
        $categories = [
            [
                'name' => 'Reuniaun Oficial',
                'slug' => 'reuniaun-oficial',
                'color' => 'primary',
                'icon' => 'bi-people-fill',
                'description' => 'Reuniaun ofisiál Ministru ho estrutura interna ka entidade estatais.',
                'order_index' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Vizita Servisu',
                'slug' => 'vizita-servisu',
                'color' => 'info',
                'icon' => 'bi-geo-alt-fill',
                'description' => 'Vizita servisu ba komandu, postu fronteira, munisípiu ka instalasaun MI.',
                'order_index' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Enkontru ho Autoridade',
                'slug' => 'enkontru-ho-autoridade',
                'color' => 'success',
                'icon' => 'bi-briefcase-fill',
                'description' => 'Enkontru ho membru governu, líder nasionál ka autoridade judisiál.',
                'order_index' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Viajen Servisu',
                'slug' => 'viajen-servisu',
                'color' => 'warning',
                'icon' => 'bi-airplane-fill',
                'description' => 'Misaun no viajen servisu ofisiál iha rai-laran ka rai-li\'ur.',
                'order_index' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Serimónia Oficial',
                'slug' => 'serimonia-oficial',
                'color' => 'danger',
                'icon' => 'bi-award-fill',
                'description' => 'Serimónia komemorativa, graduasaun, posse ka eventu ofisiál Estadu.',
                'order_index' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Konferénsia',
                'slug' => 'konferensia',
                'color' => 'purple',
                'icon' => 'bi-megaphone-fill',
                'description' => 'Konferénsia imprensa, semináriu, workshop ka palestra nasionál/internasionál.',
                'order_index' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Inaugurasaun',
                'slug' => 'inaugurasaun',
                'color' => 'teal',
                'icon' => 'bi-building-fill-check',
                'description' => 'Inaugurasaun edifísiu, infraestrutura, fasilidade ka postu foun.',
                'order_index' => 7,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Audénsia',
                'slug' => 'audensia',
                'color' => 'indigo',
                'icon' => 'bi-chat-square-quote-fill',
                'description' => 'Audénsia diplomátika, embaixadór, parseiru internasionál ka sosiedade sivil.',
                'order_index' => 8,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Atividade Komunitária',
                'slug' => 'atividade-komunitaria',
                'color' => 'orange',
                'icon' => 'bi-heart-fill',
                'description' => 'Eventu sosiál, asisténsia umanitária no diélogu komunitáriu.',
                'order_index' => 9,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Atividade Seluk',
                'slug' => 'atividade-seluk',
                'color' => 'secondary',
                'icon' => 'bi-three-dots',
                'description' => 'Atividade institusionál seluk ne\'ebé la enkuadra iha kategoria leten.',
                'order_index' => 10,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('minister_agenda_categories')->insert($categories);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('minister_agenda_permissions');
        Schema::dropIfExists('minister_agenda_audit_logs');
        Schema::dropIfExists('minister_agenda_notifications');
        Schema::dropIfExists('minister_agenda_attachments');
        Schema::dropIfExists('minister_agendas');
        Schema::dropIfExists('minister_agenda_categories');
    }
};
