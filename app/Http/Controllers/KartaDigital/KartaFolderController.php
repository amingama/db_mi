<?php

namespace App\Http\Controllers\KartaDigital;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CorrespondenceFolder;
use App\Models\CorrespondenceIncoming;
use App\Models\CorrespondenceOutgoing;
use App\Models\CorrespondenceAuditLog;

class KartaFolderController extends Controller
{
    public function index(Request $request)
    {
        $selectedFolderId = $request->query('folder_id');

        // Root folders
        $rootFolders = CorrespondenceFolder::whereNull('parent_id')
            ->with(['children' => function ($q) {
                $q->with('children');
            }])
            ->get();

        $currentFolder = null;
        $breadcrumbs = [];
        $incomingLetters = collect();
        $outgoingLetters = collect();
        $childFolders = collect();

        if ($selectedFolderId) {
            $currentFolder = CorrespondenceFolder::with('parent')->find($selectedFolderId);
        }

        if (!$currentFolder && $rootFolders->isNotEmpty()) {
            $currentFolder = $rootFolders->first();
        }

        if ($currentFolder) {
            // Build breadcrumbs
            $temp = $currentFolder;
            while ($temp) {
                array_unshift($breadcrumbs, $temp);
                $temp = $temp->parent;
            }

            // Get child folders
            $childFolders = CorrespondenceFolder::where('parent_id', $currentFolder->id)
                ->orderBy('name')
                ->get();

            // Get incoming letters filed in this folder (or subfolders)
            $incomingLetters = CorrespondenceIncoming::where('folder_id', $currentFolder->id)
                ->with(['senderInstitution', 'attachments'])
                ->latest()
                ->get();

            // Get outgoing letters filed in this folder
            $outgoingLetters = CorrespondenceOutgoing::where('folder_id', $currentFolder->id)
                ->with(['externalInstitution', 'attachments'])
                ->latest()
                ->get();
        }

        return view('karta_digital.folders.index', compact(
            'rootFolders',
            'currentFolder',
            'childFolders',
            'breadcrumbs',
            'incomingLetters',
            'outgoingLetters'
        ));
    }
}
