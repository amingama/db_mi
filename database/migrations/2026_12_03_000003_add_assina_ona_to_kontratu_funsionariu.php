<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kontratu_funsionariu', function (Blueprint $table) {
            if (!Schema::hasColumn('kontratu_funsionariu', 'assina_ona')) {
                $table->string('assina_ona', 20)->default('Lae')->after('razao_renova_kontratu');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kontratu_funsionariu', function (Blueprint $table) {
            if (Schema::hasColumn('kontratu_funsionariu', 'assina_ona')) {
                $table->dropColumn('assina_ona');
            }
        });
    }
};
