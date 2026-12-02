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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'diresaun_geral')) {
                $table->string('diresaun_geral', 255)->nullable()->after('employee_id');
            }
            if (!Schema::hasColumn('users', 'diresaun_nacional')) {
                $table->string('diresaun_nacional', 255)->nullable()->after('diresaun_geral');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'diresaun_nacional')) {
                $table->dropColumn('diresaun_nacional');
            }
            if (Schema::hasColumn('users', 'diresaun_geral')) {
                $table->dropColumn('diresaun_geral');
            }
        });
    }
};
