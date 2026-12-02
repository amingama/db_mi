<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterReferencia;
use Illuminate\Support\Facades\DB;

class MasterReferenciaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Apalidos from existing apalidos table
        if (DB::getSchemaBuilder()->hasTable('apalidos')) {
            $existingApalidos = DB::table('apalidos')->pluck('apalido');
            $order = 1;
            foreach ($existingApalidos as $ap) {
                if (!empty($ap)) {
                    MasterReferencia::updateOrCreate([
                        'tipo' => 'apalido',
                        'valor' => trim($ap),
                    ], [
                        'ordem' => $order++,
                        'status' => 'Ativu',
                        'descricao' => 'Sobrenome / Apelido familiár',
                    ]);
                }
            }
        }

        // 2. Standard 14 Master Types matching primary funcionario forms exactly
        $allDefaults = MasterReferencia::getDefaultsConfig();

        foreach ($allDefaults as $tipo => $items) {
            foreach ($items as $item) {
                MasterReferencia::updateOrCreate([
                    'tipo' => $tipo,
                    'valor' => $item['valor'],
                ], [
                    'codigo' => $item['codigo'] ?? null,
                    'descricao' => $item['descricao'] ?? null,
                    'ordem' => $item['ordem'] ?? 0,
                    'status' => 'Ativu',
                ]);
            }
        }
    }
}
