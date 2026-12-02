<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            $table->decimal('subsidio_transporte', 10, 2)->nullable()->default(0)->after('vencimento_cargo');
            $table->decimal('subsidio_alimentacao', 10, 2)->nullable()->default(0)->after('subsidio_transporte');
            $table->decimal('subsidio_fenlae', 10, 2)->nullable()->default(0)->after('subsidio_alimentacao');
            $table->decimal('subsidio_oan', 10, 2)->nullable()->default(0)->after('subsidio_fenlae');
            $table->decimal('adicional', 10, 2)->nullable()->default(0)->after('subsidio_oan');
            $table->decimal('total_vencimento', 10, 2)->nullable()->default(0)->after('adicional');
        });
    }

    public function down(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            $table->dropColumn([
                'subsidio_transporte',
                'subsidio_alimentacao',
                'subsidio_fenlae',
                'subsidio_oan',
                'adicional',
                'total_vencimento',
            ]);
        });
    }
};
