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
        // 1. Suggestion Categories
        Schema::create('suggestion_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->string('icon', 50)->default('bi-chat-left-text');
            $table->string('badge_color', 30)->default('primary');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });

        // Seed initial categories
        $now = now();
        DB::table('suggestion_categories')->insert([
            ['code' => 'sugestaun', 'name' => 'Sugestaun', 'icon' => 'bi-lightbulb', 'badge_color' => 'success', 'description' => 'Ideia ka proposta atu hadi\'a servisu', 'is_active' => true, 'order_index' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'kritika', 'name' => 'Krítika Konstrutiva', 'icon' => 'bi-chat-quote', 'badge_color' => 'warning', 'description' => 'Avaliasaun no krítika konstrutiva ba prosesu no servisu', 'is_active' => true, 'order_index' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'reklamasaun', 'name' => 'Reklamasaun', 'icon' => 'bi-exclamation-octagon', 'badge_color' => 'danger', 'description' => 'Reklamasaun kona-ba fallansu ka injustisa ruma', 'is_active' => true, 'order_index' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'preokupasaun', 'name' => 'Preokupasaun', 'icon' => 'bi-exclamation-triangle', 'badge_color' => 'info', 'description' => 'Preokupasaun kona-ba seguransa, bem-estar ka situasaun servisu', 'is_active' => true, 'order_index' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'inovasaun', 'name' => 'Proposta Inovasaun', 'icon' => 'bi-rocket-takeoff', 'badge_color' => 'primary', 'description' => 'Inovasaun dijitál, simplifikasaun ka métodu foun', 'is_active' => true, 'order_index' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'administrativu', 'name' => 'Problema Administrativu', 'icon' => 'bi-file-earmark-x', 'badge_color' => 'secondary', 'description' => 'Burokrasia, dokumentasaun ka obstákulu administrativu', 'is_active' => true, 'order_index' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'ambiente_servisu', 'name' => 'Ambiente Servisu', 'icon' => 'bi-building', 'badge_color' => 'dark', 'description' => 'Fasilidade, infraestrutura, klima no relasaun servisu', 'is_active' => true, 'order_index' => 7, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'lideransa', 'name' => 'Lideransa no Jestaun', 'icon' => 'bi-people', 'badge_color' => 'info', 'description' => 'Feedback no proposta ba jestaun no lideransa institusionál', 'is_active' => true, 'order_index' => 8, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'etika_integridade', 'name' => 'Etika no Integridade', 'icon' => 'bi-shield-check', 'badge_color' => 'danger', 'description' => 'Kestaun étika, transparénsia no integridade profisionál', 'is_active' => true, 'order_index' => 9, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'seluk', 'name' => 'Seluk', 'icon' => 'bi-three-dots', 'badge_color' => 'secondary', 'description' => 'Asuntu seluk ne\'ebé la inklui iha kategoria leten', 'is_active' => true, 'order_index' => 10, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 2. Main Suggestions Table (Strict Anonymity: NO AUTHOR IDENTITY STORED HERE)
        Schema::create('suggestions', function (Blueprint $table) {
            $table->id();
            $table->string('protocol_number', 50)->unique(); // e.g. SC-2026-000001
            $table->string('tracking_token', 64)->unique(); // Secure random token for anonymous 2-way tracking
            $table->string('title', 255);
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('category_name', 100);
            $table->enum('priority', ['normal', 'importante', 'urjente'])->default('normal');
            
            // Recipient Hierarchy (Organigrama MI)
            $table->enum('recipient_level', ['diretor_geral', 'diretor_nacional', 'chefe_departamento', 'chefe_seccao', 'superior'])->default('diretor_geral');
            $table->unsignedBigInteger('diresaun_geral_id')->nullable();
            $table->unsignedBigInteger('diresaun_nacional_id')->nullable();
            $table->unsignedBigInteger('departamento_id')->nullable();
            $table->unsignedBigInteger('seccao_id')->nullable();
            $table->unsignedBigInteger('recipient_user_id')->nullable(); // Target authority User ID
            $table->string('recipient_title', 200)->nullable(); // e.g. "Diretor Jerál Servisu Korporativu"
            
            // Content
            $table->text('description');
            $table->text('solution_proposal')->nullable();
            
            // Status Lifecycle
            $table->enum('status', [
                'submetidu',
                'simu_ona',
                'pendente_analise',
                'em_analise',
                'encaminhadu',
                'pendente_resposta',
                'respondidu',
                'rezolvidu',
                'la_aprova',
                'arkivadu'
            ])->default('submetidu');

            $table->unsignedBigInteger('current_handler_id')->nullable(); // Currently assigned authority User ID
            $table->timestamp('read_at')->nullable();
            $table->timestamp('first_responded_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->boolean('is_anonymous')->default(true);
            $table->timestamps();

            $table->index('protocol_number');
            $table->index('tracking_token');
            $table->index('status');
            $table->index('priority');
            $table->index('recipient_level');
            $table->index('recipient_user_id');
            $table->index('current_handler_id');
        });

        // 3. Isolated Suggestion Author Tokens (ONLY accessible by author to view "My Submissions")
        // Recipients & Superadmin queries NEVER touch or join this table to guarantee absolute privacy!
        Schema::create('suggestion_author_tokens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('suggestion_id');
            $table->string('tracking_token', 64);
            $table->timestamps();

            $table->index('user_id');
            $table->index('suggestion_id');
            $table->index('tracking_token');
            $table->unique(['user_id', 'suggestion_id']);
        });

        // 4. Suggestion Responses (2-Way Anonymous Communication)
        Schema::create('suggestion_responses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('suggestion_id');
            $table->enum('sender_type', ['authority', 'anonymous_author'])->default('authority');
            $table->unsignedBigInteger('authority_user_id')->nullable(); // Null if sent by anonymous author
            $table->string('sender_display_title', 150)->default('ANÓNIMU'); // "Diretor Jerál", "Chefe Departamentu", or "ANÓNIMU"
            $table->enum('response_type', ['resposta_ofisial', 'husu_informasaun', 'klarifikasaun_autor', 'nota_interna'])->default('resposta_ofisial');
            $table->text('message');
            $table->timestamps();

            $table->index('suggestion_id');
            $table->index('sender_type');
        });

        // 5. Suggestion Attachments (Private Storage)
        Schema::create('suggestion_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('suggestion_id');
            $table->unsignedBigInteger('response_id')->nullable();
            $table->enum('uploaded_by_type', ['anonymous_author', 'authority'])->default('anonymous_author');
            $table->string('original_name', 255);
            $table->string('file_path', 500);
            $table->string('file_type', 100);
            $table->unsignedBigInteger('file_size');
            $table->timestamps();

            $table->index('suggestion_id');
            $table->index('response_id');
        });

        // 6. Forwarding & Referral History
        Schema::create('suggestion_forward_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('suggestion_id');
            $table->unsignedBigInteger('from_user_id');
            $table->unsignedBigInteger('to_user_id');
            $table->string('forward_level', 50)->nullable(); // e.g. "Diretor Jerál", "Diretor Nasionál"
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('suggestion_id');
            $table->index('from_user_id');
            $table->index('to_user_id');
        });

        // 7. Audit Log (Actions taken by authority, without recording author identity)
        Schema::create('suggestion_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('suggestion_id');
            $table->unsignedBigInteger('user_id')->nullable(); // Authority user who performed action
            $table->string('action', 50); // e.g. "submetidu", "lee", "encaminhadu", "responde", "rezolvidu", "arkiva"
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('suggestion_id');
            $table->index('action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suggestion_audit_logs');
        Schema::dropIfExists('suggestion_forward_histories');
        Schema::dropIfExists('suggestion_attachments');
        Schema::dropIfExists('suggestion_responses');
        Schema::dropIfExists('suggestion_author_tokens');
        Schema::dropIfExists('suggestions');
        Schema::dropIfExists('suggestion_categories');
    }
};
