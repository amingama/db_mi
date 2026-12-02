<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArquivoEletronico;
use App\Models\InformacaoLegal;
use App\Models\Funcionario;

class ArquivoController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = ArquivoEletronico::with('funcionario')->orderByDesc('id');

        // Se Utilizador baibain (role 'user'), haree de'it nia arkivu rasik
        if ($user->isUser()) {
            $empId = $user->employee_id ?? '---';
            $query->where('funcionario_id', $empId);
        }

        $arquivos = $query->paginate(15);
        $informacoes = InformacaoLegal::orderBy('id')->get();

        return view('arquivos.index', compact('arquivos', 'informacoes'));
    }

    public function storeLegal(Request $request)
    {
        $validated = $request->validate([
            'no_registo' => 'nullable|string|max:50',
            'caption' => 'required|string',
            'arquivo_path' => 'nullable|string|max:255',
            'arquivo_pdf' => 'nullable|string|max:255',
            'obs' => 'nullable|string',
            'data_registo' => 'nullable|date',
        ]);

        $validated['utilizador'] = auth()->user()->name ?? 'admin';

        InformacaoLegal::create($validated);

        return back()->with('success', 'Dokumentu legál foun rejistadu ho susessu!');
    }
}
