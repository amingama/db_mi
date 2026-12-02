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
        if (!Schema::hasColumn('funcionarios', 'kargo_actual')) {
            Schema::table('funcionarios', function (Blueprint $table) {
                $table->string('kargo_actual')->nullable()->after('lokalizasaun_edifisiu');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('funcionarios', 'kargo_actual')) {
            Schema::table('funcionarios', function (Blueprint $table) {
                $table->dropColumn('kargo_actual');
            });
        }
    }
};
