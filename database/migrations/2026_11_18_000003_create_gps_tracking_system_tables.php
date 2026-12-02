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
        // 1. Office Geofences Table
        Schema::create('gps_office_geofences', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->integer('radius_meters')->default(100);
            $table->string('address')->nullable();
            $table->text('description')->nullable();
            $table->string('diresaun_geral')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        // 2. Field Work Requests (Official Duty / Servisu Liur) Table
        Schema::create('gps_field_work_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('funcionario_id')->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            
            // Employee info snapshot
            $table->string('naran_kompletu');
            $table->string('numero_id')->nullable();
            $table->string('kargo')->nullable();
            $table->string('diresaun_geral')->nullable();
            $table->string('diresaun_nacional')->nullable();
            $table->string('departamento')->nullable();
            $table->string('seccao')->nullable();
            
            // Field work activity details
            $table->date('data_servisu')->index();
            $table->string('oras_sai_estimadu', 10)->default('09:00');
            $table->string('oras_fila_estimadu', 10)->default('17:00');
            $table->string('destinu');
            $table->string('objetivu_servisu');
            $table->text('deskrisaun_atividade');
            $table->decimal('destinu_latitude', 10, 7)->nullable();
            $table->decimal('destinu_longitude', 10, 7)->nullable();
            $table->integer('destinu_radius')->default(200);

            // Approval workflow
            $table->string('status', 30)->default('Pendente')->index();
            // 'Pendente', 'Aprova', 'Rejeita', 'Em Andamento', 'Kompletu', 'Kansela'
            $table->unsignedBigInteger('superior_id')->nullable()->index();
            $table->string('superior_kargo')->nullable();
            $table->string('superior_naran')->nullable();
            $table->unsignedBigInteger('aprovado_por_user_id')->nullable();
            $table->dateTime('aprovado_em')->nullable();
            $table->text('nota_aprovador')->nullable();

            // Real times
            $table->dateTime('oras_sai_real')->nullable();
            $table->dateTime('oras_fila_real')->nullable();

            $table->timestamps();

            $table->foreign('funcionario_id')->references('id')->on('funcionarios')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });

        // 3. GPS Tracking Sessions Table
        Schema::create('gps_tracking_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('funcionario_id')->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('field_work_request_id')->nullable()->index();
            $table->unsignedBigInteger('office_geofence_id')->nullable()->index();
            
            $table->dateTime('start_time')->index();
            $table->dateTime('end_time')->nullable();
            
            // Status: 'IN OFFICE', 'OUTSIDE OFFICE', 'ON OFFICIAL DUTY', 'RETURNED TO OFFICE', 'LOCATION UNAVAILABLE', 'TRACKING PAUSED', 'COMPLETED'
            $table->string('status', 40)->default('IN OFFICE')->index();
            $table->decimal('current_latitude', 10, 7)->nullable();
            $table->decimal('current_longitude', 10, 7)->nullable();
            $table->decimal('current_accuracy', 8, 2)->nullable();
            $table->decimal('current_speed', 8, 2)->nullable();
            $table->integer('current_battery')->nullable();
            
            $table->boolean('is_inside_office')->default(true);
            $table->boolean('is_at_destination')->default(false);
            $table->decimal('total_distance_km', 8, 3)->default(0);
            
            $table->dateTime('last_ping_at')->nullable()->index();
            $table->dateTime('oras_sai_office')->nullable();
            $table->dateTime('oras_fila_office')->nullable();
            
            $table->boolean('is_active')->default(true)->index();
            $table->string('device_info')->nullable();
            $table->timestamps();

            $table->foreign('funcionario_id')->references('id')->on('funcionarios')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('field_work_request_id')->references('id')->on('gps_field_work_requests')->onDelete('set null');
            $table->foreign('office_geofence_id')->references('id')->on('gps_office_geofences')->onDelete('set null');
        });

        // 4. GPS Location Logs (Breadcrumbs / Route Points) Table
        Schema::create('gps_location_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('session_id')->index();
            $table->unsignedBigInteger('funcionario_id')->index();
            
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('accuracy', 8, 2)->nullable();
            $table->decimal('altitude', 8, 2)->nullable();
            $table->decimal('speed', 8, 2)->nullable();
            $table->decimal('heading', 8, 2)->nullable();
            $table->integer('battery_level')->nullable();
            
            $table->string('status_at_time', 40);
            $table->boolean('is_inside_geofence')->default(true);
            $table->decimal('distance_from_office_meters', 10, 2)->nullable();
            
            $table->dateTime('recorded_at')->index();
            $table->timestamps();

            $table->foreign('session_id')->references('id')->on('gps_tracking_sessions')->onDelete('cascade');
            $table->foreign('funcionario_id')->references('id')->on('funcionarios')->onDelete('cascade');
        });

        // 5. GPS Tracking Permissions Table
        Schema::create('gps_tracking_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role')->nullable();
            $table->unsignedBigInteger('funcionario_id')->nullable();
            $table->boolean('can_view_all')->default(false);
            $table->boolean('can_manage_geofence')->default(false);
            $table->boolean('can_approve_field_work')->default(false);
            $table->boolean('can_export_reports')->default(false);
            $table->timestamps();
        });

        // 6. GPS Tracking Audit Logs Table
        Schema::create('gps_tracking_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('user_name')->nullable();
            $table->string('action', 60)->index();
            $table->unsignedBigInteger('target_funcionario_id')->nullable()->index();
            $table->string('target_funcionario_name')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('details')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gps_tracking_audit_logs');
        Schema::dropIfExists('gps_tracking_permissions');
        Schema::dropIfExists('gps_location_logs');
        Schema::dropIfExists('gps_tracking_sessions');
        Schema::dropIfExists('gps_field_work_requests');
        Schema::dropIfExists('gps_office_geofences');
    }
};
