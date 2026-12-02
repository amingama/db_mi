<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabela Apalido
        if (!Schema::hasTable('apalidos')) {
            Schema::create('apalidos', function (Blueprint $table) {
                $table->id();
                $table->string('apalido')->unique();
                $table->timestamps();
            });

            // Seed dadus husi APALIDO.json
            $jsonPath = database_path('access_data/APALIDO.json');
            if (file_exists($jsonPath)) {
                $raw = file_get_contents($jsonPath);
                $rawTrim = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
                $items = json_decode($rawTrim, true);
                if (is_array($items)) {
                    $insertData = [];
                    $seen = [];
                    $now = now();
                    foreach ($items as $item) {
                        $name = trim($item['APALIDO'] ?? '');
                        if ($name !== '' && !isset($seen[$name])) {
                            $seen[$name] = true;
                            $insertData[] = [
                                'apalido' => $name,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                        }
                    }
                    if (!empty($insertData)) {
                        DB::table('apalidos')->insert($insertData);
                    }
                }
            }
        }

        // 2. Fiel foun apalido iha tabela funcionarios
        if (!Schema::hasColumn('funcionarios', 'apalido')) {
            Schema::table('funcionarios', function (Blueprint $table) {
                $table->string('apalido')->nullable()->after('naran_kompletu');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('funcionarios', 'apalido')) {
            Schema::table('funcionarios', function (Blueprint $table) {
                $table->dropColumn('apalido');
            });
        }

        Schema::dropIfExists('apalidos');
    }
};
