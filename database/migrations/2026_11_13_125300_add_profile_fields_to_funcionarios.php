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
            if (!Schema::hasColumn('funcionarios', 'alturas')) {
                $table->integer('alturas')->nullable()->after('sexo');
            }
            if (!Schema::hasColumn('funcionarios', 'tinan_servisu')) {
                $table->integer('tinan_servisu')->nullable()->after('data_comesa_servisu');
            }
            if (!Schema::hasColumn('funcionarios', 'klasifikasaun_servisu')) {
                $table->string('klasifikasaun_servisu')->nullable()->after('categoria');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            if (Schema::hasColumn('funcionarios', 'alturas')) {
                $table->dropColumn('alturas');
            }
            if (Schema::hasColumn('funcionarios', 'tinan_servisu')) {
                $table->dropColumn('tinan_servisu');
            }
            if (Schema::hasColumn('funcionarios', 'klasifikasaun_servisu')) {
                $table->dropColumn('klasifikasaun_servisu');
            }
        });
    }
};
