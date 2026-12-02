<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('master_referencias') && !Schema::hasColumn('master_referencias', 'valor_dolar')) {
            Schema::table('master_referencias', function (Blueprint $table) {
                $table->decimal('valor_dolar', 10, 2)->nullable()->default(0)->after('valor');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('master_referencias') && Schema::hasColumn('master_referencias', 'valor_dolar')) {
            Schema::table('master_referencias', function (Blueprint $table) {
                $table->dropColumn('valor_dolar');
            });
        }
    }
};
