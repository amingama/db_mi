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
            if (!Schema::hasColumn('funcionarios', 'criador')) {
                $table->string('criador', 150)->nullable()->after('observacao');
            }
            if (!Schema::hasColumn('funcionarios', 'altera_husi')) {
                $table->string('altera_husi', 150)->nullable()->after('criador');
            }
        });

        // Set default values for existing records using existing operador_mudanca
        DB::table('funcionarios')->whereNull('criador')->update([
            'criador' => DB::raw("COALESCE(operador_mudanca, 'Sistema')"),
            'altera_husi' => DB::raw("COALESCE(operador_mudanca, 'Sistema')"),
        ]);
    }

    public function down(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            if (Schema::hasColumn('funcionarios', 'altera_husi')) {
                $table->dropColumn('altera_husi');
            }
            if (Schema::hasColumn('funcionarios', 'criador')) {
                $table->dropColumn('criador');
            }
        });
    }
};
