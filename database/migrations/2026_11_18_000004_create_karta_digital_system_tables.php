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
        // 1. External Institutions (Ministries IX Gov, Embassies, Organizations)
        Schema::create('correspondence_external_institutions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->default('ministry'); // ministry, embassy, other
            $table->string('name', 255);
            $table->string('code', 50)->nullable();
            $table->string('leader_title', 100)->nullable(); // Ministro, Ministra, Embaixador, etc.
            $table->string('leader_name', 200)->nullable();
            $table->string('country', 100)->nullable(); // for embassies
            $table->string('diplomatic_rank', 100)->nullable();
            $table->text('address')->nullable();
            $table->string('email', 150)->nullable();
            $table->string('phone', 100)->nullable();
            $table->string('website', 200)->nullable();
            $table->enum('status', ['Ativu', 'Inativu'])->default('Ativu');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->index('type');
            $table->index('status');
        });

        // 2. Digital Folders (Internal MI units & External institutions, by Year)
        Schema::create('correspondence_folders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('folder_type', 50)->default('custom'); // internal_dg, internal_dn, internal_dep, internal_sec, external_ministry, external_embassy, year, custom
            $table->unsignedBigInteger('diresaun_geral_id')->nullable();
            $table->unsignedBigInteger('diresaun_nacional_id')->nullable();
            $table->unsignedBigInteger('departamento_id')->nullable();
            $table->unsignedBigInteger('seccao_id')->nullable();
            $table->unsignedBigInteger('external_institution_id')->nullable();
            $table->integer('year')->nullable();
            $table->string('sub_type', 30)->nullable(); // karta_tama, karta_sai, arquivu
            $table->string('name', 255);
            $table->string('path', 500)->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index('parent_id');
            $table->index('folder_type');
            $table->index('year');
        });

        // 3. User Permissions for Karta Digital (Super Admin assignment to Admins & Users)
        Schema::create('correspondence_user_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('role_type', 40)->default('staff'); // superadmin, admin_dg, admin_dn, admin_dep, admin_sec, staff
            $table->unsignedBigInteger('diresaun_geral_id')->nullable();
            $table->unsignedBigInteger('diresaun_nacional_id')->nullable();
            $table->unsignedBigInteger('departamento_id')->nullable();
            $table->unsignedBigInteger('seccao_id')->nullable();
            
            // Granular permissions
            $table->boolean('can_view_menu')->default(true);
            $table->boolean('view_correspondence')->default(true);
            $table->boolean('create_incoming')->default(false);
            $table->boolean('create_outgoing')->default(false);
            $table->boolean('edit_correspondence')->default(false);
            $table->boolean('approve_outgoing')->default(false);
            $table->boolean('distribute_incoming')->default(false);
            $table->boolean('archive_correspondence')->default(false);
            $table->boolean('manage_folders')->default(false);
            $table->boolean('view_reports')->default(false);
            $table->boolean('manage_permissions')->default(false);

            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('authorized_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('role_type');
            $table->index('is_active');
        });

        // 4. Folder Specific Permissions (optional fine-grained folder control)
        Schema::create('correspondence_folder_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('folder_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('role_type', 40)->nullable();
            $table->boolean('can_view')->default(true);
            $table->boolean('can_upload')->default(false);
            $table->boolean('can_archive')->default(false);
            $table->boolean('can_delete')->default(false);
            $table->timestamps();

            $table->index('folder_id');
            $table->index('user_id');
        });

        // 5. Incoming Correspondence (Karta Tama)
        Schema::create('correspondence_incoming', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number', 80)->unique(); // Internal registry code: KT/MI/2026/0001
            $table->string('original_reference_number', 150)->nullable(); // Sender's reference number
            $table->date('document_date');
            $table->date('received_date');
            $table->time('received_time')->nullable();
            $table->string('subject', 500);
            $table->enum('type', ['interna', 'externa'])->default('interna');
            $table->string('category', 50)->default('administrativu'); // administrativu, informasaun, pedidu, konvite, despaxu, komunikasaun_ofisial, urjente, seluk
            $table->enum('priority', ['baixa', 'normal', 'alta', 'urjente'])->default('normal');
            $table->enum('confidentiality', ['publiku', 'internu', 'konfidensial', 'sekretu'])->default('internu');
            
            // Sender details
            $table->string('sender_type', 40)->default('external_ministry'); // internal_unit, external_ministry, external_embassy, other
            $table->unsignedBigInteger('sender_institution_id')->nullable();
            $table->string('sender_institution_name', 255)->nullable();
            $table->string('sender_name', 200)->nullable();
            $table->string('sender_position', 150)->nullable();
            $table->unsignedBigInteger('sender_unit_dg_id')->nullable();
            $table->unsignedBigInteger('sender_unit_dn_id')->nullable();
            $table->unsignedBigInteger('sender_unit_dep_id')->nullable();
            $table->unsignedBigInteger('sender_unit_sec_id')->nullable();

            // Destination details inside MI
            $table->unsignedBigInteger('target_dg_id')->nullable();
            $table->unsignedBigInteger('target_dn_id')->nullable();
            $table->unsignedBigInteger('target_dep_id')->nullable();
            $table->unsignedBigInteger('target_sec_id')->nullable();
            $table->unsignedBigInteger('target_user_id')->nullable();
            $table->string('target_name', 200)->nullable();
            $table->string('target_position', 150)->nullable();

            $table->unsignedBigInteger('registered_by');
            $table->unsignedBigInteger('folder_id')->nullable();
            $table->text('description')->nullable();
            $table->text('observations')->nullable();
            
            $table->string('status', 40)->default('registado'); // registado, pendente_distribuisaun, distribuido, em_disposicao, respondido, arquivado, anulado
            $table->text('anulado_reason')->nullable();
            $table->unsignedBigInteger('anulado_by')->nullable();
            $table->timestamp('anulado_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('type');
            $table->index('category');
            $table->index('priority');
            $table->index('status');
            $table->index('document_date');
            $table->index('received_date');
            $table->index('folder_id');
        });

        // 6. Outgoing Correspondence (Karta Sai)
        Schema::create('correspondence_outgoing', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number', 80)->unique(); // Internal code: KS/MI/2026/0001
            $table->date('document_date');
            $table->string('subject', 500);
            $table->enum('type', ['interna', 'externa'])->default('interna');
            $table->string('category', 50)->default('administrativu');
            $table->enum('priority', ['baixa', 'normal', 'alta', 'urjente'])->default('normal');
            $table->enum('confidentiality', ['publiku', 'internu', 'konfidensial', 'sekretu'])->default('internu');

            // Creator & Sender unit inside MI
            $table->unsignedBigInteger('creator_user_id');
            $table->unsignedBigInteger('creator_funcionario_id')->nullable();
            $table->unsignedBigInteger('sender_dg_id')->nullable();
            $table->unsignedBigInteger('sender_dn_id')->nullable();
            $table->unsignedBigInteger('sender_dep_id')->nullable();
            $table->unsignedBigInteger('sender_sec_id')->nullable();
            $table->string('sender_name', 200)->nullable();
            $table->string('sender_position', 150)->nullable();

            // Destination details
            $table->string('destination_type', 40)->default('internal_unit'); // internal_unit, external_ministry, external_embassy, other
            $table->unsignedBigInteger('external_institution_id')->nullable();
            $table->string('recipient_institution_name', 255)->nullable();
            $table->string('recipient_name', 200)->nullable();
            $table->string('recipient_position', 150)->nullable();
            $table->text('recipient_address')->nullable();
            $table->string('recipient_email', 150)->nullable();
            $table->string('recipient_phone', 100)->nullable();

            $table->text('description')->nullable();
            $table->text('observations')->nullable();
            $table->unsignedBigInteger('folder_id')->nullable();

            // Approval workflow status
            $table->integer('current_approval_level')->default(1);
            $table->unsignedBigInteger('current_approver_user_id')->nullable();
            $table->unsignedBigInteger('final_approved_by')->nullable();
            $table->timestamp('final_approved_at')->nullable();
            $table->string('signed_document_path', 500)->nullable();

            $table->date('sent_date')->nullable();
            $table->time('sent_time')->nullable();
            $table->unsignedBigInteger('sent_by')->nullable();

            $table->string('status', 40)->default('draft'); // draft, pendente_aprovacao, em_aprovacao, aprovado, rejeitado, precisa_correcao, pronto_enviar, enviado, arquivado, anulado
            $table->text('rejection_reason')->nullable();
            $table->text('correction_notes')->nullable();
            $table->text('anulado_reason')->nullable();
            $table->unsignedBigInteger('anulado_by')->nullable();
            $table->timestamp('anulado_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('type');
            $table->index('category');
            $table->index('priority');
            $table->index('status');
            $table->index('document_date');
            $table->index('creator_user_id');
            $table->index('folder_id');
        });

        // 7. Outgoing Recipients (Supporting multi-destinatário)
        Schema::create('correspondence_recipients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('outgoing_id');
            $table->string('recipient_type', 40)->default('internal'); // internal, external_ministry, external_embassy, other
            $table->unsignedBigInteger('diresaun_geral_id')->nullable();
            $table->unsignedBigInteger('diresaun_nacional_id')->nullable();
            $table->unsignedBigInteger('departamento_id')->nullable();
            $table->unsignedBigInteger('seccao_id')->nullable();
            $table->unsignedBigInteger('external_institution_id')->nullable();
            $table->string('institution_name', 255)->nullable();
            $table->string('name', 200)->nullable();
            $table->string('position', 150)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('status', 30)->default('pendente'); // pendente, enviado, recebido
            $table->timestamp('received_at')->nullable();
            $table->timestamps();

            $table->index('outgoing_id');
        });

        // 8. Approvals Chain for Outgoing Correspondence
        Schema::create('correspondence_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('outgoing_id');
            $table->integer('level')->default(1); // 1=Chefe Secção, 2=Chefe Dept, 3=Diretor Nacional, 4=Diretor Geral, 5=Ministro/Autoridade Final
            $table->string('role_label', 100);
            $table->unsignedBigInteger('approver_user_id')->nullable();
            $table->unsignedBigInteger('approver_funcionario_id')->nullable();
            $table->string('approver_name', 200)->nullable();
            $table->string('approver_position', 150)->nullable();
            $table->string('status', 30)->default('pendente'); // pendente, aprovado, rejeitado, precisa_correcao
            $table->timestamp('action_date')->nullable();
            $table->text('comments')->nullable();
            $table->string('signature_token', 100)->nullable();
            $table->timestamps();

            $table->index('outgoing_id');
            $table->index('approver_user_id');
            $table->index('status');
        });

        // 9. Distributions of Incoming Correspondence
        Schema::create('correspondence_distributions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('incoming_id');
            $table->unsignedBigInteger('from_user_id');
            $table->string('from_unit_label', 200)->nullable();
            
            $table->unsignedBigInteger('to_dg_id')->nullable();
            $table->unsignedBigInteger('to_dn_id')->nullable();
            $table->unsignedBigInteger('to_dep_id')->nullable();
            $table->unsignedBigInteger('to_sec_id')->nullable();
            $table->unsignedBigInteger('to_user_id')->nullable();
            $table->string('to_unit_label', 200)->nullable();

            $table->dateTime('distribution_date');
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('distribuido'); // distribuido, recebido, em_tratamento, concluido
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamps();

            $table->index('incoming_id');
            $table->index('to_user_id');
            $table->index('status');
        });

        // 10. Dispositions (Despaxu / Instrusaun ba Karta Tama)
        Schema::create('correspondence_dispositions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('incoming_id');
            $table->unsignedBigInteger('author_user_id');
            $table->string('author_name', 200);
            $table->string('author_position', 150)->nullable();

            $table->unsignedBigInteger('to_dg_id')->nullable();
            $table->unsignedBigInteger('to_dn_id')->nullable();
            $table->unsignedBigInteger('to_dep_id')->nullable();
            $table->unsignedBigInteger('to_sec_id')->nullable();
            $table->unsignedBigInteger('to_user_id')->nullable();
            $table->string('to_recipient_label', 255)->nullable();

            $table->text('instructions'); // Despaxu / Instrusaun
            $table->date('deadline')->nullable();
            $table->dateTime('disposition_date');
            $table->text('response_notes')->nullable();
            $table->string('progress_status', 30)->default('pendente'); // pendente, em_progresso, concluido
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index('incoming_id');
            $table->index('author_user_id');
            $table->index('to_user_id');
            $table->index('progress_status');
        });

        // 11. Attachments (PDF, DOCX, JPG, PNG)
        Schema::create('correspondence_attachments', function (Blueprint $table) {
            $table->id();
            $table->string('correspondence_type', 30); // incoming, outgoing, disposition
            $table->unsignedBigInteger('correspondence_id');
            $table->string('file_name', 255);
            $table->string('original_name', 255);
            $table->string('file_path', 500);
            $table->string('file_type', 20)->nullable(); // pdf, docx, jpg, png
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->default(0); // bytes
            $table->boolean('is_confidential')->default(false);
            $table->unsignedBigInteger('uploaded_by');
            $table->timestamps();

            $table->index(['correspondence_type', 'correspondence_id'], 'corr_att_type_id_idx');
        });

        // 12. Internal Notifications
        Schema::create('correspondence_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('correspondence_type', 30)->nullable();
            $table->unsignedBigInteger('correspondence_id')->nullable();
            $table->string('title', 255);
            $table->text('message');
            $table->string('action_url', 500)->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_read'], 'corr_notif_user_read_idx');
        });

        // 13. Audit Logs & Security Trail
        Schema::create('correspondence_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name', 200)->nullable();
            $table->string('user_role', 100)->nullable();
            $table->string('action', 50); // create, edit, approve, reject, request_correction, distribute, disposition, download, archive, annul, permission_change
            $table->string('correspondence_type', 40)->nullable(); // incoming, outgoing, folder, permission, institution
            $table->unsignedBigInteger('correspondence_id')->nullable();
            $table->text('description');
            $table->string('ip_address', 50)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('user_id');
            $table->index('action');
            $table->index(['correspondence_type', 'correspondence_id'], 'corr_audit_type_id_idx');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('correspondence_audit_logs');
        Schema::dropIfExists('correspondence_notifications');
        Schema::dropIfExists('correspondence_attachments');
        Schema::dropIfExists('correspondence_dispositions');
        Schema::dropIfExists('correspondence_distributions');
        Schema::dropIfExists('correspondence_approvals');
        Schema::dropIfExists('correspondence_recipients');
        Schema::dropIfExists('correspondence_outgoing');
        Schema::dropIfExists('correspondence_incoming');
        Schema::dropIfExists('correspondence_folder_permissions');
        Schema::dropIfExists('correspondence_user_permissions');
        Schema::dropIfExists('correspondence_folders');
        Schema::dropIfExists('correspondence_external_institutions');
    }
};
