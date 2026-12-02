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
        Schema::table('master_referencias', function (Blueprint $table) {
            if (!Schema::hasColumn('master_referencias', 'grau')) {
                $table->string('grau', 20)->nullable()->after('codigo');
            }
            if (!Schema::hasColumn('master_referencias', 'escalao')) {
                $table->string('escalao', 50)->nullable()->after('grau');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_referencias', function (Blueprint $table) {
            if (Schema::hasColumn('master_referencias', 'escalao')) {
                $table->dropColumn('escalao');
            }
            if (Schema::hasColumn('master_referencias', 'grau')) {
                $table->dropColumn('grau');
            }
        });
    }
};
