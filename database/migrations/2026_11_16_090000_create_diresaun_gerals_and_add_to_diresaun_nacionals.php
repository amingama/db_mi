<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create diresaun_gerals table
        Schema::create('diresaun_gerals', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->nullable();
            $table->string('naran');
            $table->text('descricao')->nullable();
            $table->string('status')->default('Ativu');
            $table->timestamps();
        });

        // 2. Add diresaun_geral_id to diresaun_nacionals table
        Schema::table('diresaun_nacionals', function (Blueprint $table) {
            $table->foreignId('diresaun_geral_id')->nullable()->after('id')->constrained('diresaun_gerals')->onDelete('set null');
        });

        // 3. Seed initial Diresaun Jerál for Ministério do Interior
        $now = now();
        $gerals = [
            [
                'codigo' => 'DGSC',
                'naran' => 'Direcção-Geral de Serviços Corporativos (DGSC)',
                'descricao' => 'Responsável pela administração geral, finanças, recursos humanos, património e tecnologias de informação.',
                'status' => 'Ativu',
                'dns' => ['DNRH', 'DNAF', 'DNTIC', 'DNA', 'DNARH', 'DNFPL']
            ],
            [
                'codigo' => 'DGSP',
                'naran' => 'Direcção-Geral de Segurança Pública (DGSP)',
                'descricao' => 'Responsável pelas políticas de segurança pública, prevenção criminal e proteção comunitária.',
                'status' => 'Ativu',
                'dns' => ['DNSP']
            ],
            [
                'codigo' => 'DGMCF',
                'naran' => 'Direcção-Geral de Migração e Controlo de Fronteiras (DGMCF)',
                'descricao' => 'Responsável pela gestão de fluxos migratórios, emissão de vistos, asilo e controlo das fronteiras.',
                'status' => 'Ativu',
                'dns' => ['DNMA']
            ],
            [
                'codigo' => 'DGPCB',
                'naran' => 'Direcção-Geral de Protecção Civil e Bombeiros (DGPCB)',
                'descricao' => 'Responsável pelas operações de socorro, gestão de desastres e salvamento civil.',
                'status' => 'Ativu',
                'dns' => ['DNPCB']
            ],
            [
                'codigo' => 'GMAE',
                'naran' => 'Gabinete do Ministro e Assuntos Estratégicos (GMAE)',
                'descricao' => 'Apoio técnico, político, jurídico e de inspeção direta ao Ministro do Interior.',
                'status' => 'Ativu',
                'dns' => ['DNAJL', 'IGMI', 'GMRP', 'GAJ', 'GIA', 'GADT', 'UCP']
            ],
        ];

        foreach ($gerals as $g) {
            $dns = $g['dns'];
            unset($g['dns']);
            $g['created_at'] = $now;
            $g['updated_at'] = $now;
            $geralId = DB::table('diresaun_gerals')->insertGetId($g);

            // Link existing diresaun_nacionals by code or substring match
            foreach ($dns as $dnCode) {
                DB::table('diresaun_nacionals')
                    ->where('codigo', $dnCode)
                    ->orWhere('naran', 'like', "%{$dnCode}%")
                    ->update(['diresaun_geral_id' => $geralId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('diresaun_nacionals', function (Blueprint $table) {
            $table->dropForeign(['diresaun_geral_id']);
            $table->dropColumn('diresaun_geral_id');
        });

        Schema::dropIfExists('diresaun_gerals');
    }
};
