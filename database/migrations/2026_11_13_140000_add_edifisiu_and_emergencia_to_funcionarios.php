<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            if (!Schema::hasColumn('funcionarios', 'lokalizasaun_edifisiu')) {
                $table->string('lokalizasaun_edifisiu')->nullable()->after('distrito_servisu');
            }
            if (!Schema::hasColumn('funcionarios', 'naran_kontaktu_emergencia')) {
                $table->string('naran_kontaktu_emergencia')->nullable()->after('email');
            }
            if (!Schema::hasColumn('funcionarios', 'relasaun_emergencia')) {
                $table->string('relasaun_emergencia')->nullable()->after('naran_kontaktu_emergencia');
            }
            if (!Schema::hasColumn('funcionarios', 'numero_emergencia')) {
                $table->string('numero_emergencia')->nullable()->after('relasaun_emergencia');
            }
        });
    }

    public function down(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            $table->dropColumn([
                'lokalizasaun_edifisiu',
                'naran_kontaktu_emergencia',
                'relasaun_emergencia',
                'numero_emergencia',
            ]);
        });
    }
};
