<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            if (!Schema::hasColumn('funcionarios', 'net_pay')) {
                $table->decimal('net_pay', 12, 2)->default(0)->after('seguranca_social');
            }
        });

        DB::statement("UPDATE funcionarios SET net_pay = ROUND(COALESCE(total_vencimento, 0) - COALESCE(taca, 0) - COALESCE(seguranca_social, 0), 2)");
    }

    public function down(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            if (Schema::hasColumn('funcionarios', 'net_pay')) {
                $table->dropColumn('net_pay');
            }
        });
    }
};
