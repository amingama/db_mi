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
        Schema::table('funcionarios', function (Blueprint $table) {
            if (!Schema::hasColumn('funcionarios', 'data_falecidu')) {
                $table->date('data_falecidu')->nullable()->after('data_moris');
            }
            if (!Schema::hasColumn('funcionarios', 'idade_ikus')) {
                $table->integer('idade_ikus')->nullable()->after('idade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            if (Schema::hasColumn('funcionarios', 'idade_ikus')) {
                $table->dropColumn('idade_ikus');
            }
            if (Schema::hasColumn('funcionarios', 'data_falecidu')) {
                $table->dropColumn('data_falecidu');
            }
        });
    }
};
