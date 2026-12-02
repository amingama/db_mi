<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CorrespondenceExternalInstitution;
use App\Models\CorrespondenceFolder;
use App\Models\DiresaunGeral;
use App\Models\DiresaunNacional;
use App\Models\Departamento;
use App\Models\Seccao;

class KartaDigitalInitialSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed IX Governo Constitucional Ministries
        $ministries = [
            [
                'name' => 'Presidência da República de Timor-Leste',
                'code' => 'PR-RDTL',
                'leader_title' => 'Presidente da República',
                'leader_name' => 'José Ramos-Horta',
                'address' => 'Palácio Presidencial Nicolau Lobato, Aitarak-Laran, Díli',
                'email' => 'gabinete@presidencia.tl',
                'phone' => '+670 331 1000',
            ],
            [
                'name' => 'Gabinete do Primeiro-Ministro',
                'code' => 'GPM',
                'leader_title' => 'Primeiro-Ministro',
                'leader_name' => 'Kay Rala Xanana Gusmão',
                'address' => 'Palácio do Governo, Díli',
                'email' => 'gpm@timor-leste.gov.tl',
                'phone' => '+670 333 9000',
            ],
            [
                'name' => 'Gabinete do Vice-Primeiro-Ministro e Assuntos Económicos',
                'code' => 'VPM-AE',
                'leader_title' => 'Vice-Primeiro-Ministro',
                'leader_name' => 'Francisco Kalbuadi Lay',
                'address' => 'Palácio do Governo, Díli',
                'email' => 'vpm.ae@timor-leste.gov.tl',
                'phone' => '+670 333 9100',
            ],
            [
                'name' => 'Gabinete do Vice-Primeiro-Ministro e Assuntos Sociais',
                'code' => 'VPM-AS',
                'leader_title' => 'Vice-Primeiro-Ministro',
                'leader_name' => 'Mariano Assanami Sabino',
                'address' => 'Palácio do Governo, Díli',
                'email' => 'vpm.as@timor-leste.gov.tl',
                'phone' => '+670 333 9200',
            ],
            [
                'name' => 'Ministério da Presidência do Conselho de Ministros',
                'code' => 'MPCM',
                'leader_title' => 'Ministro da Presidência do Conselho de Ministros',
                'leader_name' => 'Agio Pereira',
                'address' => 'Palácio do Governo, Díli',
                'email' => 'mpcm@timor-leste.gov.tl',
                'phone' => '+670 333 9300',
            ],
            [
                'name' => 'Ministério das Finanças',
                'code' => 'MF',
                'leader_title' => 'Ministra das Finanças',
                'leader_name' => 'Santina José Rodrigues Ferreira Viegas Cardoso',
                'address' => 'Edifício Ministério das Finanças, Aitarak-Laran, Díli',
                'email' => 'info@mof.gov.tl',
                'phone' => '+670 333 9500',
            ],
            [
                'name' => 'Ministério dos Negócios Estrangeiros e Cooperação',
                'code' => 'MNEC',
                'leader_title' => 'Ministro dos Negócios Estrangeiros e Cooperação',
                'leader_name' => 'Bendito dos Santos Freitas',
                'address' => 'Avenida Praia dos Coqueiros, Díli',
                'email' => 'mnec@mnec.gov.tl',
                'phone' => '+670 331 0100',
            ],
            [
                'name' => 'Ministério da Justiça',
                'code' => 'MJ',
                'leader_title' => 'Ministro da Justiça',
                'leader_name' => 'Amândio de Sá Benevides',
                'address' => 'Rua de Bebora, Díli',
                'email' => 'info@mj.gov.tl',
                'phone' => '+670 331 1500',
            ],
            [
                'name' => 'Ministério da Administração Estatal',
                'code' => 'MAE',
                'leader_title' => 'Ministro da Administração Estatal',
                'leader_name' => 'Tomás do Rosário Cabral',
                'address' => 'Rua de Caicoli, Díli',
                'email' => 'info@mae.gov.tl',
                'phone' => '+670 331 2000',
            ],
            [
                'name' => 'Ministério da Saúde',
                'code' => 'MS',
                'leader_title' => 'Ministra da Saúde',
                'leader_name' => 'Élia António de Araújo dos Reis Amaral',
                'address' => 'Rua de Caicoli, Díli',
                'email' => 'info@ms.gov.tl',
                'phone' => '+670 331 3000',
            ],
            [
                'name' => 'Ministério da Educação',
                'code' => 'ME',
                'leader_title' => 'Ministra da Educação',
                'leader_name' => 'Dulce de Jesus Soares',
                'address' => 'Vila Verde, Díli',
                'email' => 'info@me.gov.tl',
                'phone' => '+670 331 4000',
            ],
            [
                'name' => 'Ministério do Ensino Superior, Ciência e Cultura',
                'code' => 'MESCC',
                'leader_title' => 'Ministro do Ensino Superior, Ciência e Cultura',
                'leader_name' => 'José Honório da Costa Pereira Jerónimo',
                'address' => 'Colmera, Díli',
                'email' => 'info@mescc.gov.tl',
                'phone' => '+670 331 4500',
            ],
            [
                'name' => 'Ministério da Solidariedade Social e Inclusão',
                'code' => 'MSSI',
                'leader_title' => 'Ministra da Solidariedade Social e Inclusão',
                'leader_name' => 'Verónica das Dores',
                'address' => 'Caicoli, Díli',
                'email' => 'info@mssi.gov.tl',
                'phone' => '+670 331 5000',
            ],
            [
                'name' => 'Ministério dos Assuntos dos Combatentes da Libertação Nacional',
                'code' => 'MACLN',
                'leader_title' => 'Ministro dos Assuntos dos Combatentes da Libertação Nacional',
                'leader_name' => 'Gil da Costa Monteiro "Oan Soro"',
                'address' => 'Balide, Díli',
                'email' => 'info@macln.gov.tl',
                'phone' => '+670 331 5500',
            ],
            [
                'name' => 'Ministério das Obras Públicas',
                'code' => 'MOP',
                'leader_title' => 'Ministro das Obras Públicas',
                'leader_name' => 'Samuel Marçal',
                'address' => 'Caicoli, Díli',
                'email' => 'info@mop.gov.tl',
                'phone' => '+670 331 6000',
            ],
            [
                'name' => 'Ministério dos Transportes e Comunicações',
                'code' => 'MTC',
                'leader_title' => 'Ministro dos Transportes e Comunicações',
                'leader_name' => 'Miguel Marques Gonçalves Manetelu',
                'address' => 'Avenida Bispo Medeiros, Díli',
                'email' => 'info@mtc.gov.tl',
                'phone' => '+670 331 7000',
            ],
            [
                'name' => 'Ministério do Comércio e Indústria',
                'code' => 'MCI',
                'leader_title' => 'Ministro do Comércio e Indústria',
                'leader_name' => 'Filipus Nino Pereira',
                'address' => 'Fomento, Mandarim, Díli',
                'email' => 'info@mci.gov.tl',
                'phone' => '+670 331 8000',
            ],
            [
                'name' => 'Ministério da Agricultura, Pecuária, Pesca e Florestas',
                'code' => 'MAPPF',
                'leader_title' => 'Ministro da Agricultura, Pecuária, Pesca e Florestas',
                'leader_name' => 'Marcos da Cruz',
                'address' => 'Comoro, Díli',
                'email' => 'info@mappf.gov.tl',
                'phone' => '+670 331 8500',
            ],
            [
                'name' => 'Ministério da Defesa',
                'code' => 'MD',
                'leader_title' => 'Ministro da Defesa',
                'leader_name' => 'Donaciano do Rosário da Costa Gomes "Pedro Klamar Fuik"',
                'address' => 'Fatuhada, Díli',
                'email' => 'info@defesa.gov.tl',
                'phone' => '+670 331 9000',
            ],
            [
                'name' => 'Ministério do Petróleo e Recursos Minerais',
                'code' => 'MPRM',
                'leader_title' => 'Ministro do Petróleo e Recursos Minerais',
                'leader_name' => 'Francisco da Costa Monteiro',
                'address' => 'Fomento, Díli',
                'email' => 'info@mprm.gov.tl',
                'phone' => '+670 331 9500',
            ],
            [
                'name' => 'Ministério do Planeamento e Investimento Estratégico',
                'code' => 'MPIE',
                'leader_title' => 'Ministro do Planeamento e Investimento Estratégico',
                'leader_name' => 'Gastão Francisco de Sousa',
                'address' => 'Palácio do Governo, Díli',
                'email' => 'info@mpie.gov.tl',
                'phone' => '+670 333 9600',
            ],
            [
                'name' => 'Ministério da Juventude, Desporto, Arte e Cultura',
                'code' => 'MJDAC',
                'leader_title' => 'Ministro da Juventude, Desporto, Arte e Cultura',
                'leader_name' => 'Nélio Isaac Sarmento',
                'address' => 'Lecidere, Díli',
                'email' => 'info@mjdac.gov.tl',
                'phone' => '+670 331 9800',
            ],
            [
                'name' => 'Parlamento Nacional de Timor-Leste',
                'code' => 'PN-RDTL',
                'leader_title' => 'Presidente do Parlamento Nacional',
                'leader_name' => 'Maria Fernanda Lay',
                'address' => 'Rua Formosa, Díli',
                'email' => 'secretaria@parlamento.tl',
                'phone' => '+670 331 2200',
            ],
            [
                'name' => 'Tribunal de Recurso de Timor-Leste',
                'code' => 'TR-RDTL',
                'leader_title' => 'Presidente do Tribunal de Recurso',
                'leader_name' => 'Deolindo dos Santos',
                'address' => 'Caicoli, Díli',
                'email' => 'tribunal.recurso@tribunais.tl',
                'phone' => '+670 331 2400',
            ],
            [
                'name' => 'Procuradoria-Geral da República',
                'code' => 'PGR-RDTL',
                'leader_title' => 'Procurador-Geral da República',
                'leader_name' => 'Afonso Lopez',
                'address' => 'Colmera, Díli',
                'email' => 'pgr@ministeriopublico.tl',
                'phone' => '+670 331 2600',
            ],
        ];

        foreach ($ministries as $m) {
            CorrespondenceExternalInstitution::firstOrCreate(
                ['name' => $m['name']],
                array_merge($m, ['type' => 'ministry', 'status' => 'Ativu'])
            );
        }

        // 2. Seed Embassies in Timor-Leste
        $embassies = [
            [
                'name' => 'Embaixada de Portugal em Díli',
                'code' => 'EMB-PRT',
                'leader_title' => 'Embaixadora Extraordinária e Plenipotenciária',
                'leader_name' => 'Maria Manuela Bairos',
                'country' => 'Portugal',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Avenida Marginal, Praia dos Coqueiros, Díli',
                'email' => 'dili@mne.pt',
                'phone' => '+670 331 2544',
            ],
            [
                'name' => 'Embaixada da Austrália em Díli',
                'code' => 'EMB-AUS',
                'leader_title' => 'Embaixadora Extraordinária e Plenipotenciária',
                'leader_name' => 'Caitlin Wilson',
                'country' => 'Austrália',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Avenida dos Mártires da Pátria, Díli',
                'email' => 'austemb_dili@dfat.gov.au',
                'phone' => '+670 332 2111',
            ],
            [
                'name' => 'Embaixada da República da Indonésia em Díli',
                'code' => 'EMB-IDN',
                'leader_title' => 'Embaixador Extraordinário e Plenipotenciário',
                'leader_name' => 'Okto Dorinus Manik',
                'country' => 'Indonésia',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Rua Karketu Mota-Ain, No. 2, Motael, Díli',
                'email' => 'dili.kbri@kemlu.go.id',
                'phone' => '+670 331 1109',
            ],
            [
                'name' => 'Embaixada dos Estados Unidos da América em Díli',
                'code' => 'EMB-USA',
                'leader_title' => 'Encarregado de Negócios a.i.',
                'leader_name' => 'Marc Weinstock',
                'country' => 'Estados Unidos da América',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Avenida de Portugal, Praia dos Coqueiros, Díli',
                'email' => 'dili_consular@state.gov',
                'phone' => '+670 330 2400',
            ],
            [
                'name' => 'Embaixada da República Popular da China em Díli',
                'code' => 'EMB-CHN',
                'leader_title' => 'Embaixador Extraordinário e Plenipotenciário',
                'leader_name' => 'Wang Wentian',
                'country' => 'China',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Avenida de Portugal, Farol, Díli',
                'email' => 'chinaemb_tp@mfa.gov.cn',
                'phone' => '+670 332 5168',
            ],
            [
                'name' => 'Embaixada do Japão em Díli',
                'code' => 'EMB-JPN',
                'leader_title' => 'Embaixador Extraordinário e Plenipotenciário',
                'leader_name' => 'Tetsuya Kimura',
                'country' => 'Japão',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Avenida de Portugal, Pantai Kelapa, Díli',
                'email' => 'japan.embassy@di.mofa.go.jp',
                'phone' => '+670 332 3131',
            ],
            [
                'name' => 'Embaixada da República da Coreia em Díli',
                'code' => 'EMB-KOR',
                'leader_title' => 'Embaixador Extraordinário e Plenipotenciário',
                'leader_name' => 'Shin Man-taek',
                'country' => 'Coreia do Sul',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Avenida de Portugal, Praia dos Coqueiros, Díli',
                'email' => 'korembtl@mofa.go.kr',
                'phone' => '+670 332 4797',
            ],
            [
                'name' => 'Embaixada da República Federativa do Brasil em Díli',
                'code' => 'EMB-BRA',
                'leader_title' => 'Embaixador Extraordinário e Plenipotenciário',
                'leader_name' => 'Maurício Medeiros de Assis',
                'country' => 'Brasil',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Avenida de Portugal, No. 1, Praia dos Coqueiros, Díli',
                'email' => 'brasemb.dili@itamaraty.gov.br',
                'phone' => '+670 331 0340',
            ],
            [
                'name' => 'Nunciatura Apostólica da Santa Sé (Vaticano)',
                'code' => 'NUNC-VAT',
                'leader_title' => 'Núncio Apostólico',
                'leader_name' => 'Wojciech Załuski',
                'country' => 'Santa Sé (Vaticano)',
                'diplomatic_rank' => 'Núncio Apostólico',
                'address' => 'Rua de Caicoli, Díli',
                'email' => 'nuntiatura.dili@diplomat.va',
                'phone' => '+670 331 0022',
            ],
            [
                'name' => 'Delegação da União Europeia em Timor-Leste',
                'code' => 'DEL-UE',
                'leader_title' => 'Embaixador / Chefe de Delegação',
                'leader_name' => 'Marc Fiedrich',
                'country' => 'União Europeia',
                'diplomatic_rank' => 'Chefe de Delegação',
                'address' => 'Palácio do Governo, Díli',
                'email' => 'delegation-timor-leste@eeas.europa.eu',
                'phone' => '+670 331 1580',
            ],
            [
                'name' => 'Embaixada da República de Cuba em Díli',
                'code' => 'EMB-CUB',
                'leader_title' => 'Embaixadora Extraordinária e Plenipotenciária',
                'leader_name' => 'Grisel Alina Aldama',
                'country' => 'Cuba',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Rua de Farol, Díli',
                'email' => 'embacuba@timor.co.cu',
                'phone' => '+670 331 1874',
            ],
            [
                'name' => 'Embaixada da Nova Zelândia em Díli',
                'code' => 'EMB-NZL',
                'leader_title' => 'Embaixador Extraordinário e Plenipotenciário',
                'leader_name' => 'Philip Hewitt',
                'country' => 'Nova Zelândia',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Avenida dos Mártires da Pátria, Díli',
                'email' => 'nzembassy.dili@mfat.govt.nz',
                'phone' => '+670 331 0087',
            ],
            [
                'name' => 'Embaixada das Filipinas em Díli',
                'code' => 'EMB-PHL',
                'leader_title' => 'Embaixadora Extraordinária e Plenipotenciária',
                'leader_name' => 'Belinda M. Ante',
                'country' => 'Filipinas',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Rua de Nu Laran, Bairo dos Grilos, Díli',
                'email' => 'dili.pe@dfa.gov.ph',
                'phone' => '+670 331 1133',
            ],
            [
                'name' => 'Embaixada da Malásia em Díli',
                'code' => 'EMB-MYS',
                'leader_title' => 'Embaixador Extraordinário e Plenipotenciário',
                'leader_name' => 'Amarjit Singh',
                'country' => 'Malásia',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Avenida de Portugal, Pantai Kelapa, Díli',
                'email' => 'mwdili@kln.gov.my',
                'phone' => '+670 332 2840',
            ],
            [
                'name' => 'Embaixada do Reino da Tailândia em Díli',
                'code' => 'EMB-THA',
                'leader_title' => 'Embaixador Extraordinário e Plenipotenciário',
                'leader_name' => 'Ekapol Poolpipat',
                'country' => 'Tailândia',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Rua de Bebora, Díli',
                'email' => 'thaidili@mfa.go.th',
                'phone' => '+670 331 3080',
            ],
            [
                'name' => 'Embaixada da República Árabe Saaraui Democrática (RASD)',
                'code' => 'EMB-SADR',
                'leader_title' => 'Embaixador Extraordinário e Plenipotenciário',
                'leader_name' => 'Abba El Haiba',
                'country' => 'República Saaraui',
                'diplomatic_rank' => 'Embaixador(a)',
                'address' => 'Farol, Díli',
                'email' => 'rasd_tl@embassysadr.org',
                'phone' => '+670 331 2911',
            ],
        ];

        foreach ($embassies as $e) {
            CorrespondenceExternalInstitution::firstOrCreate(
                ['name' => $e['name']],
                array_merge($e, ['type' => 'embassy', 'status' => 'Ativu'])
            );
        }

        // 3. Auto-seed standard Digital Folders for MI Structure & Year 2026
        $this->seedFolders();
    }

    private function seedFolders(): void
    {
        $currentYear = (int) date('Y');
        $years = [$currentYear, $currentYear + 1];

        // Root Folder 1: INTERNAL MI
        $rootInternal = CorrespondenceFolder::firstOrCreate(
            ['name' => 'DIREÇÃO GERAL & UNIDADE ORGÂNIKA MI', 'parent_id' => null],
            ['folder_type' => 'internal_dg', 'path' => 'INTERNAL_MI', 'description' => 'Arquivu digital estrutura interna Ministério do Interior']
        );

        // Root Folder 2: EXTERNAL MINISTRIES
        $rootMinistries = CorrespondenceFolder::firstOrCreate(
            ['name' => 'MINISTÉRIU IX GOVERNO KONSTITUSIONÁL', 'parent_id' => null],
            ['folder_type' => 'external_ministry', 'path' => 'EXTERNAL_MINISTRIES', 'description' => 'Karta tama no sai entre MI no Ministériu sira']
        );

        // Root Folder 3: EXTERNAL EMBASSIES
        $rootEmbassies = CorrespondenceFolder::firstOrCreate(
            ['name' => 'EMBAIXADA & REPRESENTASAUN DIPLOMÁTIKA', 'parent_id' => null],
            ['folder_type' => 'external_embassy', 'path' => 'EXTERNAL_EMBASSIES', 'description' => 'Karta tama no sai entre MI no Embaixada sira']
        );

        // Subfolders under Internal for each Diresaun Jerál
        $dGs = DiresaunGeral::where('status', 'Ativu')->get();
        foreach ($dGs as $dg) {
            $dgFolder = CorrespondenceFolder::firstOrCreate(
                ['name' => $dg->naran, 'parent_id' => $rootInternal->id],
                [
                    'folder_type' => 'internal_dg',
                    'diresaun_geral_id' => $dg->id,
                    'path' => 'INTERNAL/' . ($dg->codigo ?? 'DG_' . $dg->id),
                    'description' => 'Pasta arquivu ba ' . $dg->naran
                ]
            );

            // Create Year subfolders & Karta Tama / Karta Sai
            foreach ($years as $yr) {
                $yrFolder = CorrespondenceFolder::firstOrCreate(
                    ['name' => (string) $yr, 'parent_id' => $dgFolder->id],
                    [
                        'folder_type' => 'year',
                        'year' => $yr,
                        'diresaun_geral_id' => $dg->id,
                        'path' => $dgFolder->path . '/' . $yr,
                        'description' => 'Tinan ' . $yr
                    ]
                );

                CorrespondenceFolder::firstOrCreate(
                    ['name' => 'Karta Tama', 'parent_id' => $yrFolder->id],
                    ['folder_type' => 'custom', 'sub_type' => 'karta_tama', 'year' => $yr, 'diresaun_geral_id' => $dg->id, 'path' => $yrFolder->path . '/KARTA_TAMA']
                );
                CorrespondenceFolder::firstOrCreate(
                    ['name' => 'Karta Sai', 'parent_id' => $yrFolder->id],
                    ['folder_type' => 'custom', 'sub_type' => 'karta_sai', 'year' => $yr, 'diresaun_geral_id' => $dg->id, 'path' => $yrFolder->path . '/KARTA_SAI']
                );
                CorrespondenceFolder::firstOrCreate(
                    ['name' => 'Arquivu Geral', 'parent_id' => $yrFolder->id],
                    ['folder_type' => 'custom', 'sub_type' => 'arquivu', 'year' => $yr, 'diresaun_geral_id' => $dg->id, 'path' => $yrFolder->path . '/ARQUIVU']
                );
            }

            // Subfolders for child Diresaun Nasionál
            foreach ($dg->diresoesNacionais as $dn) {
                $dnFolder = CorrespondenceFolder::firstOrCreate(
                    ['name' => $dn->naran, 'parent_id' => $dgFolder->id],
                    [
                        'folder_type' => 'internal_dn',
                        'diresaun_geral_id' => $dg->id,
                        'diresaun_nacional_id' => $dn->id,
                        'path' => $dgFolder->path . '/' . ($dn->codigo ?? 'DN_' . $dn->id),
                        'description' => 'Pasta arquivu ba ' . $dn->naran
                    ]
                );

                foreach ($years as $yr) {
                    $yrFolder = CorrespondenceFolder::firstOrCreate(
                        ['name' => (string) $yr, 'parent_id' => $dnFolder->id],
                        [
                            'folder_type' => 'year',
                            'year' => $yr,
                            'diresaun_nacional_id' => $dn->id,
                            'path' => $dnFolder->path . '/' . $yr,
                            'description' => 'Tinan ' . $yr
                        ]
                    );

                    CorrespondenceFolder::firstOrCreate(
                        ['name' => 'Karta Tama', 'parent_id' => $yrFolder->id],
                        ['folder_type' => 'custom', 'sub_type' => 'karta_tama', 'year' => $yr, 'diresaun_nacional_id' => $dn->id, 'path' => $yrFolder->path . '/KARTA_TAMA']
                    );
                    CorrespondenceFolder::firstOrCreate(
                        ['name' => 'Karta Sai', 'parent_id' => $yrFolder->id],
                        ['folder_type' => 'custom', 'sub_type' => 'karta_sai', 'year' => $yr, 'diresaun_nacional_id' => $dn->id, 'path' => $yrFolder->path . '/KARTA_SAI']
                    );
                }
            }
        }
    }
}
