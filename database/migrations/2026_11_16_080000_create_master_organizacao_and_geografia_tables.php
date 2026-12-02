<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Diresaun Nasionál
        Schema::create('diresaun_nacionals', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->nullable();
            $table->string('naran');
            $table->text('descricao')->nullable();
            $table->string('status')->default('Ativu');
            $table->timestamps();
        });

        // 2. Departamentu (Cascade relation to Diresaun Nasionál)
        Schema::create('departamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diresaun_nacional_id')->constrained('diresaun_nacionals')->onDelete('cascade');
            $table->string('codigo')->nullable();
            $table->string('naran');
            $table->text('descricao')->nullable();
            $table->string('status')->default('Ativu');
            $table->timestamps();
        });

        // 3. Munisípiu
        Schema::create('municipios', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->nullable();
            $table->string('naran')->unique();
            $table->timestamps();
        });

        // 4. Postu Administrativu (Cascade relation to Munisípiu)
        Schema::create('postos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('municipio_id')->constrained('municipios')->onDelete('cascade');
            $table->string('codigo')->nullable();
            $table->string('naran');
            $table->timestamps();
            $table->index(['municipio_id', 'naran']);
        });

        // 5. Suku (Cascade relation to Postu Administrativu)
        Schema::create('sucos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posto_id')->constrained('postos')->onDelete('cascade');
            $table->string('codigo')->nullable();
            $table->string('naran');
            $table->timestamps();
            $table->index(['posto_id', 'naran']);
        });

        // 6. Aldeia (Cascade relation to Suku)
        Schema::create('aldeias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('suco_id')->constrained('sucos')->onDelete('cascade');
            $table->string('codigo')->nullable();
            $table->string('naran');
            $table->timestamps();
            $table->index(['suco_id', 'naran']);
        });

        // -------------------------------------------------------------
        // SEED INITIAL DATA FROM EXISTING JSON
        // -------------------------------------------------------------
        $now = now();

        // Seed Organização (Diresaun Nasionál & Departamentu)
        $orgPath = public_path('data/timor_org.json');
        if (file_exists($orgPath)) {
            $orgData = json_decode(file_get_contents($orgPath), true);
            if (is_array($orgData)) {
                foreach ($orgData as $dnNaran => $deps) {
                    $dnNaran = trim($dnNaran);
                    if (empty($dnNaran)) continue;

                    // Extract code in parenthesis if present e.g. (DNRH)
                    $codigo = null;
                    if (preg_match('/\(([^)]+)\)/', $dnNaran, $matches)) {
                        $codigo = $matches[1];
                    }

                    $dnId = DB::table('diresaun_nacionals')->insertGetId([
                        'codigo' => $codigo,
                        'naran' => $dnNaran,
                        'descricao' => 'Estrutura orgânica Ministério do Interior',
                        'status' => 'Ativu',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    if (is_array($deps)) {
                        $depBatch = [];
                        foreach ($deps as $depNaran) {
                            $depNaran = trim($depNaran);
                            if (empty($depNaran)) continue;
                            $depBatch[] = [
                                'diresaun_nacional_id' => $dnId,
                                'codigo' => null,
                                'naran' => $depNaran,
                                'descricao' => null,
                                'status' => 'Ativu',
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                        }
                        if (!empty($depBatch)) {
                            DB::table('departamentos')->insert($depBatch);
                        }
                    }
                }
            }
        }

        // Seed Geografia (Munisípiu -> Postu -> Suku -> Aldeia)
        $geoPath = public_path('data/timor_geo.json');
        if (file_exists($geoPath)) {
            $geoData = json_decode(file_get_contents($geoPath), true);
            if (is_array($geoData)) {
                foreach ($geoData as $munNaran => $postos) {
                    $munNaran = trim($munNaran);
                    if (empty($munNaran)) continue;

                    $munId = DB::table('municipios')->insertGetId([
                        'codigo' => null,
                        'naran' => strtoupper($munNaran),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    if (is_array($postos)) {
                        foreach ($postos as $postoNaran => $sucos) {
                            $postoNaran = trim($postoNaran);
                            if (empty($postoNaran)) continue;

                            $postoId = DB::table('postos')->insertGetId([
                                'municipio_id' => $munId,
                                'codigo' => null,
                                'naran' => strtoupper($postoNaran),
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);

                            if (is_array($sucos)) {
                                foreach ($sucos as $sucoNaran => $aldeias) {
                                    $sucoNaran = trim($sucoNaran);
                                    if (empty($sucoNaran)) continue;

                                    $sucoId = DB::table('sucos')->insertGetId([
                                        'posto_id' => $postoId,
                                        'codigo' => null,
                                        'naran' => strtoupper($sucoNaran),
                                        'created_at' => $now,
                                        'updated_at' => $now,
                                    ]);

                                    if (is_array($aldeias)) {
                                        $aldeiaBatch = [];
                                        foreach ($aldeias as $aldNaran) {
                                            $aldNaran = trim(preg_replace('/\s+/', ' ', $aldNaran));
                                            if (empty($aldNaran)) continue;
                                            $aldeiaBatch[] = [
                                                'suco_id' => $sucoId,
                                                'codigo' => null,
                                                'naran' => strtoupper($aldNaran),
                                                'created_at' => $now,
                                                'updated_at' => $now,
                                            ];
                                        }
                                        if (!empty($aldeiaBatch)) {
                                            DB::table('aldeias')->insert($aldeiaBatch);
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('aldeias');
        Schema::dropIfExists('sucos');
        Schema::dropIfExists('postos');
        Schema::dropIfExists('municipios');
        Schema::dropIfExists('departamentos');
        Schema::dropIfExists('diresaun_nacionals');
    }
};
