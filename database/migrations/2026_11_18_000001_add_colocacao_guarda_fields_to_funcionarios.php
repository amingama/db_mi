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
        if (Schema::hasTable('funcionarios')) {
            Schema::table('funcionarios', function (Blueprint $table) {
                if (!Schema::hasColumn('funcionarios', 'categoria_colocacao')) {
                    $table->string('categoria_colocacao', 100)->nullable()->after('seccao');
                }
                if (!Schema::hasColumn('funcionarios', 'municipio_colocacao')) {
                    $table->string('municipio_colocacao', 100)->nullable()->after('categoria_colocacao');
                }
                if (!Schema::hasColumn('funcionarios', 'posto_colocacao')) {
                    $table->string('posto_colocacao', 100)->nullable()->after('municipio_colocacao');
                }
                if (!Schema::hasColumn('funcionarios', 'fatin_colocacao')) {
                    $table->string('fatin_colocacao', 255)->nullable()->after('posto_colocacao');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('funcionarios')) {
            Schema::table('funcionarios', function (Blueprint $table) {
                $columns = ['categoria_colocacao', 'municipio_colocacao', 'posto_colocacao', 'fatin_colocacao'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('funcionarios', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
