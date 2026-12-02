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
        // 1. Attendance Settings (Configurações Gerais de Presença)
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->string('office_name')->default('Ministério do Interior - Edifísiu Prinsipál');
            $table->decimal('latitude', 10, 7)->default(-8.5568600); // Dili - Ministério do Interior
            $table->decimal('longitude', 10, 7)->default(125.5786600);
            $table->integer('radius_meters')->default(100);
            $table->enum('verification_mode', ['AND', 'OR'])->default('OR');
            $table->boolean('enable_gps')->default(true);
            $table->boolean('enable_camera')->default(true);
            $table->boolean('enable_ip')->default(false);
            $table->boolean('enable_button')->default(true);
            $table->string('timezone')->default('Asia/Dili');
            $table->timestamps();
        });

        // 2. Attendance IP Whitelist
        Schema::create('attendance_ip_addresses', function (Blueprint $table) {
            $table->id();
            $table->string('label')->default('Rede Ofisiál');
            $table->string('ip_address');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 3. Working Days & Standard Hours (Dias & Horários de Serviço)
        Schema::create('working_days', function (Blueprint $table) {
            $table->id();
            $table->string('day_name'); // Segunda-feira, Tersa-feira, etc.
            $table->unsignedTinyInteger('day_of_week'); // 1 = Monday ... 7 = Sunday
            $table->boolean('is_active')->default(true);
            $table->time('clock_in_start')->default('07:00:00');
            $table->time('clock_in_time')->default('08:00:00');
            $table->time('clock_in_end')->default('09:30:00');
            $table->time('clock_out_lunch_start')->default('12:00:00');
            $table->time('clock_out_lunch_time')->default('12:00:00');
            $table->time('clock_out_lunch_end')->default('13:00:00');
            $table->time('clock_in_afternoon_start')->default('13:00:00');
            $table->time('clock_in_afternoon_time')->default('14:00:00');
            $table->time('clock_in_afternoon_end')->default('14:30:00');
            $table->time('clock_out_evening_start')->default('17:00:00');
            $table->time('clock_out_evening_time')->default('17:30:00');
            $table->time('clock_out_evening_end')->default('20:00:00');
            $table->integer('late_tolerance_minutes')->default(15);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        // 4. Public Holidays (Feriados Públicos e Tolerâncias)
        Schema::create('public_holidays', function (Blueprint $table) {
            $table->id();
            $table->string('holiday_name');
            $table->date('holiday_date');
            $table->string('holiday_type')->default('Nasionál'); // Nasionál, Institusionál, Espesiál, Toleránsia de Pontu
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('holiday_date');
        });

        // 5. Attendance Menu Permissions (Autorização de Acesso ao Menu Absénsia pelo Superadmin)
        Schema::create('attendance_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('departamento_name')->nullable();
            $table->boolean('can_view_menu')->default(true);
            $table->boolean('can_clock')->default(true);
            $table->boolean('can_manage_settings')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('authorized_by')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('user_id');
            $table->index('departamento_name');
        });

        // 6. Emergency Meeting & Official Duty Authorization (Autorização Reunião de Emergência / Serviço Oficial)
        Schema::create('emergency_attendance_authorizations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('objective')->nullable();
            $table->string('authorization_type')->default('Emergency Meeting'); // Emergency Meeting, Official Duty
            $table->string('status')->default('Approved'); // Pending, Approved, Active, Completed, Cancelled, Expired
            $table->date('meeting_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location_name');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('radius_meters')->default(100);
            $table->decimal('superadmin_lat', 10, 7)->nullable();
            $table->decimal('superadmin_lng', 10, 7)->nullable();
            $table->decimal('superadmin_gps_accuracy', 8, 2)->nullable();
            $table->unsignedBigInteger('superadmin_id')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('meeting_date');
            $table->index('status');
        });

        // 7. Pivot / Employees assigned to Emergency Authorization
        Schema::create('emergency_authorization_employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('authorization_id');
            $table->string('funcionario_id'); // numero_id
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
            $table->index('authorization_id');
            $table->index('funcionario_id');
        });

        // 8. Special Workday Authorization (Trabalho no Feriado / Fim de Semana)
        Schema::create('special_workday_authorizations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('work_date');
            $table->time('start_time')->default('08:00:00');
            $table->time('end_time')->default('17:30:00');
            $table->text('reason')->nullable();
            $table->string('location_name')->nullable();
            $table->string('verification_method')->nullable();
            $table->string('status')->default('Approved'); // Approved, Pending, Cancelled
            $table->unsignedBigInteger('authorized_by')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('work_date');
        });

        // 9. Pivot / Employees assigned to Special Workday
        Schema::create('special_workday_employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('special_workday_id');
            $table->string('funcionario_id'); // numero_id
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
            $table->index('special_workday_id');
            $table->index('funcionario_id');
        });

        // 10. Attendance Records (Rejistu Absénsia)
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('employee_id'); // numero_id do funcionário
            $table->unsignedBigInteger('funcionario_id')->nullable(); // ID da tabela funcionarios
            $table->date('attendance_date');
            $table->string('attendance_type'); // clock_in_morning, clock_out_lunch, clock_in_afternoon, clock_out_evening
            $table->time('clock_time');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('gps_accuracy', 8, 2)->nullable();
            $table->decimal('distance_from_office', 10, 2)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('photo_path')->nullable();
            $table->string('verification_method')->default('Direct Button'); // GPS, Camera, IP Address, Direct Button, Combo
            $table->string('verification_status')->default('On Time'); // On Time, Late, Early Departure, Emergency Meeting, Special Work, Official Duty, Suspicious
            $table->unsignedBigInteger('authorization_id')->nullable();
            $table->string('device_info')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            // Unique constraint to prevent duplicate clock in/out for the same event on the same day
            $table->unique(['employee_id', 'attendance_date', 'attendance_type'], 'uniq_att_emp_date_type');
            $table->index('attendance_date');
            $table->index(['employee_id', 'attendance_date']);
        });

        // 11. Attendance Audit Logs (Histórico de Auditoria de Presença)
        Schema::create('attendance_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('action');
            $table->text('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_audit_logs');
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('special_workday_employees');
        Schema::dropIfExists('special_workday_authorizations');
        Schema::dropIfExists('emergency_authorization_employees');
        Schema::dropIfExists('emergency_attendance_authorizations');
        Schema::dropIfExists('attendance_permissions');
        Schema::dropIfExists('public_holidays');
        Schema::dropIfExists('working_days');
        Schema::dropIfExists('attendance_ip_addresses');
        Schema::dropIfExists('attendance_settings');
    }
};
