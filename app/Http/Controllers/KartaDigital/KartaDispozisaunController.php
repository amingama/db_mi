<?php

namespace App\Http\Controllers\KartaDigital;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CorrespondenceDisposition;
use App\Models\CorrespondenceAuditLog;

class KartaDispozisaunController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = CorrespondenceDisposition::with([
            'incoming.senderInstitution', 'authorUser', 'toUser', 'toDg', 'toDn', 'toDep', 'toSec'
        ]);

        if ($status) {
            $query->where('progress_status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('instructions', 'like', "%{$search}%")
                  ->orWhere('author_name', 'like', "%{$search}%")
                  ->orWhere('to_recipient_label', 'like', "%{$search}%")
                  ->orWhereHas('incoming', function ($sq) use ($search) {
                      $sq->where('reference_number', 'like', "%{$search}%")
                         ->orWhere('subject', 'like', "%{$search}%");
                  });
            });
        }

        $dispositions = $query->orderBy('disposition_date', 'desc')->paginate(15)->withQueryString();

        return view('karta_digital.dispozisaun.index', compact('dispositions', 'status', 'search'));
    }

    public function updateProgress(Request $request, $id)
    {
        $disp = CorrespondenceDisposition::findOrFail($id);

        $request->validate([
            'progress_status' => 'required|in:pendente,em_progresso,concluido',
            'response_notes' => 'nullable|string',
        ]);

        $disp->update([
            'progress_status' => $request->progress_status,
            'response_notes' => $request->response_notes,
            'completed_at' => ($request->progress_status === 'concluido') ? now() : null,
        ]);

        CorrespondenceAuditLog::log(
            'update_disposition',
            "Atualiza progresu dispozisaun ba Karta '{$disp->incoming->reference_number}' ba status '{$request->progress_status}'.",
            'incoming',
            $disp->incoming_id,
            ['response_notes' => $request->response_notes]
        );

        return redirect()->back()->with('success', "Progresu dispozisaun atualiza ho susesu.");
    }
}
