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
        if (!Schema::hasTable('security_login_logs')) {
            Schema::create('security_login_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('identifier', 255)->nullable();
                $table->string('event_type', 40); // login_success, login_failed, logout, lockout, inactive_blocked, mfa_failed, mfa_success, session_timeout, password_reset
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 255)->nullable();
                $table->boolean('is_suspicious')->default(false);
                $table->text('details')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['event_type', 'created_at'], 'sll_event_created_idx');
                $table->index(['ip_address', 'created_at'], 'sll_ip_created_idx');
                $table->index(['user_id', 'created_at'], 'sll_user_created_idx');
            });
        }

        if (!Schema::hasTable('security_incidents')) {
            Schema::create('security_incidents', function (Blueprint $table) {
                $table->id();
                $table->string('severity', 20)->default('MEDIUM'); // CRITICAL, HIGH, MEDIUM, LOW, INFO
                $table->string('category', 80);
                $table->string('title', 255);
                $table->text('description');
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('ip_address', 45)->nullable();
                $table->string('status', 25)->default('open'); // open, investigating, resolved
                $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('resolved_at')->nullable();
                $table->text('resolution_notes')->nullable();
                $table->timestamps();

                $table->index(['severity', 'status'], 'si_sev_status_idx');
            });
        }

        if (!Schema::hasTable('security_audit_assessments')) {
            Schema::create('security_audit_assessments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('run_by')->nullable()->constrained('users')->nullOnDelete();
                $table->unsignedSmallInteger('overall_score')->default(0);
                $table->unsignedSmallInteger('pass_count')->default(0);
                $table->unsignedSmallInteger('warning_count')->default(0);
                $table->unsignedSmallInteger('fail_count')->default(0);
                $table->unsignedSmallInteger('not_tested_count')->default(0);
                $table->longText('summary_json');
                $table->timestamp('created_at')->useCurrent();
            });
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'two_factor_enabled')) {
                $table->boolean('two_factor_enabled')->default(false)->after('status');
            }
            if (!Schema::hasColumn('users', 'two_factor_method')) {
                $table->string('two_factor_method', 20)->nullable()->after('two_factor_enabled');
            }
            if (!Schema::hasColumn('users', 'two_factor_secret')) {
                $table->text('two_factor_secret')->nullable()->after('two_factor_method');
            }
            if (!Schema::hasColumn('users', 'two_factor_otp_code')) {
                $table->string('two_factor_otp_code', 255)->nullable()->after('two_factor_secret');
            }
            if (!Schema::hasColumn('users', 'two_factor_otp_expires_at')) {
                $table->timestamp('two_factor_otp_expires_at')->nullable()->after('two_factor_otp_code');
            }
        });

        if (Schema::hasTable('system_backups')) {
            Schema::table('system_backups', function (Blueprint $table) {
                if (!Schema::hasColumn('system_backups', 'is_encrypted')) {
                    $table->boolean('is_encrypted')->default(false)->after('status');
                }
                if (!Schema::hasColumn('system_backups', 'sha256_hash')) {
                    $table->string('sha256_hash', 64)->nullable()->after('is_encrypted');
                }
                if (!Schema::hasColumn('system_backups', 'verified_at')) {
                    $table->timestamp('verified_at')->nullable()->after('sha256_hash');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('security_audit_assessments');
        Schema::dropIfExists('security_incidents');
        Schema::dropIfExists('security_login_logs');

        Schema::table('users', function (Blueprint $table) {
            foreach (['two_factor_enabled', 'two_factor_method', 'two_factor_secret', 'two_factor_otp_code', 'two_factor_otp_expires_at'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        if (Schema::hasTable('system_backups')) {
            Schema::table('system_backups', function (Blueprint $table) {
                foreach (['is_encrypted', 'sha256_hash', 'verified_at'] as $col) {
                    if (Schema::hasColumn('system_backups', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
