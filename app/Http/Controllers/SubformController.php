<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Funcionario;
use App\Models\DadoFamilia;
use App\Models\FuncionarioLingua;
use App\Models\FuncionarioHabilitacao;
use App\Models\CartaConducao;
use App\Models\PenaDisciplinar;
use App\Models\FuncionarioSalario;
use App\Models\FuncionarioSubsidio;
use App\Models\FuncionarioRezignasaun;
use App\Models\FuncionarioDiskontu;
use App\Models\EscalaoAvaliacao;
use App\Models\Colocacao;
use App\Models\Nomeacao;
use App\Models\Funcao;
use App\Models\FuncionarioFalta;
use App\Models\FuncionarioLicenca;
use App\Models\FuncionarioPai;
use App\Models\CursoFormacao;
use App\Models\ArquivoEletronico;
use App\Models\FuncionarioIdCard;
use App\Models\SystemAuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SubformController extends Controller
{
    protected function getModelAndTable($type)
    {
        return match ($type) {
            'beneficiarios' => [DadoFamilia::class, 'dados_familias'],
            'lingua' => [FuncionarioLingua::class, 'funcionario_linguas'],
            'habilitacao' => [FuncionarioHabilitacao::class, 'funcionario_habilitacoes'],
            'carta_conducao' => [CartaConducao::class, 'cartas_conducao'],
            'pena_disiplinar' => [PenaDisciplinar::class, 'penas_disciplinares'],
            'salario' => [FuncionarioSalario::class, 'funcionario_salarios'],
            'subsidiu' => [FuncionarioSubsidio::class, 'funcionario_subsidios'],
            'rezignasaun' => [FuncionarioRezignasaun::class, 'funcionario_rezignasoes'],
            'diskontu' => [FuncionarioDiskontu::class, 'funcionario_diskontus'],
            'avaliasaun' => [EscalaoAvaliacao::class, 'escaloes_avaliacoes'],
            'colocacao' => [Colocacao::class, 'colocacoes'],
            'nomeacao' => [Nomeacao::class, 'nomeacoes'],
            'funcao' => [Funcao::class, 'funcoes'],
            'faltas' => [FuncionarioFalta::class, 'funcionario_faltas'],
            'licenca' => [FuncionarioLicenca::class, 'funcionario_licencas'],
            'pai_ho_mae' => [FuncionarioPai::class, 'funcionario_pais'],
            'formacao' => [CursoFormacao::class, 'cursos_formacoes'],
            'arquivo' => [ArquivoEletronico::class, 'arquivos_eletronicos'],
            'id_card' => [FuncionarioIdCard::class, 'funcionario_id_cards'],
            default => null,
        };
    }

    public function store(Request $request, $id, $type)
    {
        $funcionario = Funcionario::findOrFail($id);
        if (auth()->check() && !auth()->user()->canAccessFuncionario($funcionario)) {
            abort(403, 'Aksesu la autorizadu. Funsionáriu ne\'e la pertense ba ita-nia Diresaun.');
        }
        $config = $this->getModelAndTable($type);

        if (!$config) {
            return back()->with('error', 'Tipu sub-formuláriu la konhesidu.');
        }

        [$modelClass, $tableName] = $config;

        $request->validate([
            'arquivo_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:20480',
        ]);

        $allowedCols = array_diff(Schema::getColumnListing($tableName), ['id', 'funcionario_id', 'created_at', 'updated_at']);
        $data = $request->only($allowedCols);
        $data['funcionario_id'] = $funcionario->numero_id;
        $data['operador_mudanca'] = auth()->user()->name ?? 'admin';

        if ($type === 'beneficiarios' && $request->filled('data_moris')) {
            try {
                $data['idade'] = \Carbon\Carbon::parse($request->data_moris)->age;
            } catch (\Throwable $e) {
                // Keep manual idade if parsing fails
            }
        }

        if ($type === 'avaliasaun') {
            if ($request->filled('periodu_hahu') && $request->filled('periodu_remata')) {
                if (strtotime($request->periodu_remata) < strtotime($request->periodu_hahu)) {
                    return back()->with('error', 'Periudu Remata labele sedu liu fali Periudo Hahu.')->withInput();
                }
            }
            if ($request->filled('pontos')) {
                $calcKualidade = EscalaoAvaliacao::calculateKualidade($request->pontos);
                if ($calcKualidade !== null) {
                    $data['kualidade'] = $calcKualidade;
                }
            }
            if ($request->filled('escalao_actual')) {
                $data['scalao_actual'] = $request->escalao_actual;
            } elseif ($request->filled('scalao_actual')) {
                $data['escalao_actual'] = $request->scalao_actual;
            }
            if ($request->filled('ano_actual')) {
                $data['ano_avaliasaun'] = $request->ano_actual;
            }
        }

        if ($request->hasFile('arquivo_file')) {
            $file = $request->file('arquivo_file');
            $filename = 'arq_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destPath = public_path('uploads/arquivos');
            if (!file_exists($destPath)) {
                @mkdir($destPath, 0777, true);
            }
            $file->move($destPath, $filename);
            $data['arquivo_path'] = 'uploads/arquivos/' . $filename;
        } elseif (!$request->filled('arquivo_path') && $type === 'arquivo') {
            $data['arquivo_path'] = 'uploads/arquivos/doc_' . time() . '.pdf';
        }
        unset($data['arquivo_file']);

        $created = $modelClass::create($data);

        if ($type === 'id_card') {
            FuncionarioIdCard::syncDatesToFuncionario($funcionario);
        }

        SystemAuditLog::record("Kria Subform ({$type})", 'funcionarios', null, ['funcionario_id' => $funcionario->id, 'record_id' => $created->id]);

        return redirect()->route('funcionarios.show', ['id' => $funcionario->id, 'tab' => $type])
            ->with('success', 'Dadus foun ba ' . strtoupper($type) . ' konsege aumenta ho susessu!');
    }

    public function update(Request $request, $id, $type, $recordId)
    {
        $funcionario = Funcionario::findOrFail($id);
        if (auth()->check() && !auth()->user()->canAccessFuncionario($funcionario)) {
            abort(403, 'Aksesu la autorizadu. Funsionáriu ne\'e la pertense ba ita-nia Diresaun.');
        }
        $config = $this->getModelAndTable($type);

        if (!$config) {
            return back()->with('error', 'Tipu sub-formuláriu la konhesidu.');
        }

        [$modelClass, $tableName] = $config;

        $record = $modelClass::where('id', $recordId)
            ->where('funcionario_id', $funcionario->numero_id)
            ->firstOrFail();

        $request->validate([
            'arquivo_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:20480',
        ]);

        $allowedCols = array_diff(Schema::getColumnListing($tableName), ['id', 'funcionario_id', 'created_at', 'updated_at']);
        $data = $request->only($allowedCols);
        $data['operador_mudanca'] = auth()->user()->name ?? 'admin';

        if ($type === 'beneficiarios' && $request->filled('data_moris')) {
            try {
                $data['idade'] = \Carbon\Carbon::parse($request->data_moris)->age;
            } catch (\Throwable $e) {
                // Keep manual idade if parsing fails
            }
        }

        if ($type === 'avaliasaun') {
            if ($request->filled('periodu_hahu') && $request->filled('periodu_remata')) {
                if (strtotime($request->periodu_remata) < strtotime($request->periodu_hahu)) {
                    return back()->with('error', 'Periudu Remata labele sedu liu fali Periudo Hahu.')->withInput();
                }
            }
            if ($request->filled('pontos')) {
                $calcKualidade = EscalaoAvaliacao::calculateKualidade($request->pontos);
                if ($calcKualidade !== null) {
                    $data['kualidade'] = $calcKualidade;
                }
            }
            if ($request->filled('escalao_actual')) {
                $data['scalao_actual'] = $request->escalao_actual;
            } elseif ($request->filled('scalao_actual')) {
                $data['escalao_actual'] = $request->scalao_actual;
            }
            if ($request->filled('ano_actual')) {
                $data['ano_avaliasaun'] = $request->ano_actual;
            }
        }

        if ($request->hasFile('arquivo_file')) {
            $file = $request->file('arquivo_file');
            $filename = 'arq_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destPath = public_path('uploads/arquivos');
            if (!file_exists($destPath)) {
                @mkdir($destPath, 0777, true);
            }
            $file->move($destPath, $filename);
            $data['arquivo_path'] = 'uploads/arquivos/' . $filename;
        }
        unset($data['arquivo_file']);

        $record->update($data);

        if ($type === 'id_card') {
            FuncionarioIdCard::syncDatesToFuncionario($funcionario);
        }

        SystemAuditLog::record("Atualiza Subform ({$type})", 'funcionarios', null, ['funcionario_id' => $funcionario->id, 'record_id' => $record->id]);

        return redirect()->route('funcionarios.show', ['id' => $funcionario->id, 'tab' => $type])
            ->with('success', 'Dadus ' . strtoupper($type) . ' konsege atualiza ho susessu!');
    }

    public function destroy($id, $type, $recordId)
    {
        if (!auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Super Admin de\'it mak bele apaga rejistu sub-formuláriu.');
        }

        $funcionario = Funcionario::findOrFail($id);
        $config = $this->getModelAndTable($type);

        if (!$config) {
            return back()->with('error', 'Tipu sub-formuláriu la konhesidu.');
        }

        [$modelClass, $tableName] = $config;

        $record = $modelClass::where('id', $recordId)
            ->where('funcionario_id', $funcionario->numero_id)
            ->firstOrFail();
        $record->delete();

        if ($type === 'id_card') {
            FuncionarioIdCard::syncDatesToFuncionario($funcionario);
        }

        SystemAuditLog::record("Hamos Subform ({$type})", 'funcionarios', ['funcionario_id' => $funcionario->id, 'record_id' => $recordId], null);

        return redirect()->route('funcionarios.show', ['id' => $funcionario->id, 'tab' => $type])
            ->with('success', 'Rejistu konsege hamoos ho susessu!');
    }
}
