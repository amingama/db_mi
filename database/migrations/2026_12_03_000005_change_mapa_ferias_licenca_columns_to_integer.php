<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mapa_ferias', function (Blueprint $table) {
            $table->integer('total_loron_licenca')->default(0)->change();
            $table->integer('restu_loron_licenca')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('mapa_ferias', function (Blueprint $table) {
            $table->decimal('total_loron_licenca', 8, 2)->default(0)->change();
            $table->decimal('restu_loron_licenca', 8, 2)->default(0)->change();
        });
    }
};
