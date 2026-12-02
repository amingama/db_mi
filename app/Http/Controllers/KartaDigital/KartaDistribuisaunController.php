<?php

namespace App\Http\Controllers\KartaDigital;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CorrespondenceDistribution;
use App\Models\CorrespondenceAuditLog;

class KartaDistribuisaunController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = CorrespondenceDistribution::with([
            'incoming.senderInstitution', 'fromUser', 'toUser', 'toDg', 'toDn', 'toDep', 'toSec'
        ]);

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('incoming', function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $distributions = $query->orderBy('distribution_date', 'desc')->paginate(15)->withQueryString();

        return view('karta_digital.distribuisaun.index', compact('distributions', 'status', 'search'));
    }

    public function acknowledge($id)
    {
        $dist = CorrespondenceDistribution::findOrFail($id);
        $dist->update([
            'status' => 'recebido',
            'acknowledged_at' => now(),
        ]);

        CorrespondenceAuditLog::log(
            'acknowledge_distribution',
            "Utilizador " . auth()->user()->name . " konfirma simu distribuisaun ba Karta '{$dist->incoming->reference_number}'.",
            'incoming',
            $dist->incoming_id
        );

        return redirect()->back()->with('success', "Distribuisaun konfirma ona katak simu ho susesu.");
    }
}
