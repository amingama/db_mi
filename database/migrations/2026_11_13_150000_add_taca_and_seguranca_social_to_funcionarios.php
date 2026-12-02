<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            // Taca: 10% of (total_vencimento - 500) if total_vencimento > 500, else 0
            $table->decimal('taca', 10, 2)->default(0)->after('total_vencimento');
            // Segurança Social: 4% of total_vencimento
            $table->decimal('seguranca_social', 10, 2)->default(0)->after('taca');
        });
    }

    public function down(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            $table->dropColumn(['taca', 'seguranca_social']);
        });
    }
};
