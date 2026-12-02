<?php

namespace App\Http\Controllers\KartaDigital;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CorrespondenceIncoming;
use App\Models\CorrespondenceOutgoing;
use App\Models\CorrespondenceFolder;
use App\Models\CorrespondenceApproval;
use App\Models\CorrespondenceDistribution;
use App\Models\CorrespondenceDisposition;
use App\Models\CorrespondenceExternalInstitution;
use App\Models\CorrespondenceUserPermission;
use App\Models\DiresaunGeral;
use Illuminate\Support\Facades\DB;

class KartaDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isSuper = $user->isSuperAdmin();

        // 1. KPI Stats
        $incomingQuery = CorrespondenceIncoming::query();
        $outgoingQuery = CorrespondenceOutgoing::query();

        // If not superadmin, apply unit scoping
        if (!$isSuper) {
            $userPerms = CorrespondenceUserPermission::where('user_id', $user->id)
                ->where('is_active', true)
                ->first();

            if ($userPerms && ($userPerms->diresaun_geral_id || $userPerms->diresaun_nacional_id)) {
                $incomingQuery->where(function ($q) use ($userPerms) {
                    if ($userPerms->diresaun_geral_id) {
                        $q->where('target_dg_id', $userPerms->diresaun_geral_id)
                          ->orWhere('sender_unit_dg_id', $userPerms->diresaun_geral_id);
                    }
                    if ($userPerms->diresaun_nacional_id) {
                        $q->where('target_dn_id', $userPerms->diresaun_nacional_id)
                          ->orWhere('sender_unit_dn_id', $userPerms->diresaun_nacional_id);
                    }
                });

                $outgoingQuery->where(function ($q) use ($userPerms) {
                    if ($userPerms->diresaun_geral_id) {
                        $q->where('sender_dg_id', $userPerms->diresaun_geral_id);
                    }
                    if ($userPerms->diresaun_nacional_id) {
                        $q->where('sender_dn_id', $userPerms->diresaun_nacional_id);
                    }
                });
            }
        }

        $totalIncoming = (clone $incomingQuery)->count();
        $totalOutgoing = (clone $outgoingQuery)->count();

        $pendingIncoming = (clone $incomingQuery)->whereIn('status', ['registado', 'pendente_distribuisaun'])->count();
        $pendingApprovals = (clone $outgoingQuery)->whereIn('status', ['pendente_aprovacao', 'em_aprovacao'])->count();
        $approvedOutgoing = (clone $outgoingQuery)->where('status', 'aprovado')->count();
        $rejectedOutgoing = (clone $outgoingQuery)->where('status', 'rejeitado')->count();
        $sentOutgoing = (clone $outgoingQuery)->where('status', 'enviado')->count();
        $totalArchived = (clone $incomingQuery)->where('status', 'arquivado')->count() +
                         (clone $outgoingQuery)->where('status', 'arquivado')->count();

        // 2. Monthly Trend for Current Year
        $currentYear = (int) date('Y');
        $months = range(1, 12);
        $incomingMonthly = array_fill(1, 12, 0);
        $outgoingMonthly = array_fill(1, 12, 0);

        $incStats = (clone $incomingQuery)
            ->whereYear('document_date', $currentYear)
            ->select(DB::raw('MONTH(document_date) as month'), DB::raw('count(*) as count'))
            ->groupBy(DB::raw('MONTH(document_date)'))
            ->pluck('count', 'month');

        $outStats = (clone $outgoingQuery)
            ->whereYear('document_date', $currentYear)
            ->select(DB::raw('MONTH(document_date) as month'), DB::raw('count(*) as count'))
            ->groupBy(DB::raw('MONTH(document_date)'))
            ->pluck('count', 'month');

        foreach ($months as $m) {
            $incomingMonthly[$m] = $incStats[$m] ?? 0;
            $outgoingMonthly[$m] = $outStats[$m] ?? 0;
        }

        // 3. Distribution by External Ministries & Embassies
        $lettersByMinistry = CorrespondenceOutgoing::where('destination_type', 'external_ministry')
            ->select('recipient_institution_name', DB::raw('count(*) as total'))
            ->groupBy('recipient_institution_name')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        $lettersByEmbassy = CorrespondenceOutgoing::where('destination_type', 'external_embassy')
            ->select('recipient_institution_name', DB::raw('count(*) as total'))
            ->groupBy('recipient_institution_name')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        // 4. Letters by Internal Organic Unit (DG)
        $lettersByDg = CorrespondenceIncoming::whereNotNull('target_dg_id')
            ->with('targetDg')
            ->select('target_dg_id', DB::raw('count(*) as total'))
            ->groupBy('target_dg_id')
            ->orderBy('total', 'desc')
            ->limit(6)
            ->get();

        // 5. Recent Activity Feeds
        $recentIncoming = (clone $incomingQuery)->latest()->limit(5)->get();
        $recentOutgoing = (clone $outgoingQuery)->latest()->limit(5)->get();
        
        // Pending approvals where current user is approver
        $myPendingApprovals = CorrespondenceOutgoing::where('current_approver_user_id', $user->id)
            ->whereIn('status', ['pendente_aprovacao', 'em_aprovacao'])
            ->latest()
            ->limit(5)
            ->get();

        // Total Digital Folders
        $totalFolders = CorrespondenceFolder::count();

        return view('karta_digital.dashboard', compact(
            'totalIncoming',
            'totalOutgoing',
            'pendingIncoming',
            'pendingApprovals',
            'approvedOutgoing',
            'rejectedOutgoing',
            'sentOutgoing',
            'totalArchived',
            'totalFolders',
            'incomingMonthly',
            'outgoingMonthly',
            'lettersByMinistry',
            'lettersByEmbassy',
            'lettersByDg',
            'recentIncoming',
            'recentOutgoing',
            'myPendingApprovals',
            'currentYear'
        ));
    }
}
