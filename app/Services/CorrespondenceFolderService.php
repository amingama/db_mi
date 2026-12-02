<?php

namespace App\Services;

use App\Models\CorrespondenceFolder;
use App\Models\CorrespondenceIncoming;
use App\Models\CorrespondenceOutgoing;
use App\Models\CorrespondenceExternalInstitution;

class CorrespondenceFolderService
{
    /**
     * Auto file an incoming letter into the corresponding folder.
     */
    public static function autoFileIncoming(CorrespondenceIncoming $letter): ?CorrespondenceFolder
    {
        $year = (int) ($letter->document_date ? $letter->document_date->format('Y') : date('Y'));

        if ($letter->type === 'interna') {
            // Internal filing by DG / DN
            $targetDgId = $letter->target_dg_id ?? $letter->sender_unit_dg_id;
            $targetDnId = $letter->target_dn_id ?? $letter->sender_unit_dn_id;

            // Search folder for this DG and Year
            $folder = CorrespondenceFolder::where('sub_type', 'karta_tama')
                ->where('year', $year)
                ->when($targetDnId, fn($q) => $q->where('diresaun_nacional_id', $targetDnId))
                ->when(!$targetDnId && $targetDgId, fn($q) => $q->where('diresaun_geral_id', $targetDgId))
                ->first();

            if (!$folder && $targetDgId) {
                // Fallback to DG generic Karta Tama folder
                $folder = CorrespondenceFolder::where('diresaun_geral_id', $targetDgId)
                    ->where('sub_type', 'karta_tama')
                    ->first();
            }
        } else {
            // External filing by Ministry / Embassy
            $institutionId = $letter->sender_institution_id;
            $institution = $letter->senderInstitution;

            $rootType = ($institution && $institution->type === 'embassy')
                ? 'external_embassy'
                : 'external_ministry';

            $rootFolder = CorrespondenceFolder::where('folder_type', $rootType)->first();

            // Find or create institution subfolder
            $instFolderName = $institution?->name ?? ($letter->sender_institution_name ?: 'Instituisaun Seluk');
            $instFolder = CorrespondenceFolder::firstOrCreate(
                ['name' => $instFolderName, 'parent_id' => $rootFolder?->id],
                [
                    'folder_type' => $rootType,
                    'external_institution_id' => $institutionId,
                    'path' => ($rootFolder?->path ?? 'EXTERNAL') . '/' . substr(preg_replace('/[^A-Za-z0-9]/', '_', $instFolderName), 0, 40)
                ]
            );

            // Year subfolder
            $yearFolder = CorrespondenceFolder::firstOrCreate(
                ['name' => (string) $year, 'parent_id' => $instFolder->id],
                ['folder_type' => 'year', 'year' => $year, 'path' => $instFolder->path . '/' . $year]
            );

            // Karta Tama subfolder
            $folder = CorrespondenceFolder::firstOrCreate(
                ['name' => 'Karta Tama', 'parent_id' => $yearFolder->id],
                ['folder_type' => 'custom', 'sub_type' => 'karta_tama', 'year' => $year, 'path' => $yearFolder->path . '/KARTA_TAMA']
            );
        }

        if ($folder) {
            $letter->update(['folder_id' => $folder->id]);
        }

        return $folder;
    }

    /**
     * Auto file an outgoing letter into the corresponding folder.
     */
    public static function autoFileOutgoing(CorrespondenceOutgoing $letter): ?CorrespondenceFolder
    {
        $year = (int) ($letter->document_date ? $letter->document_date->format('Y') : date('Y'));

        if ($letter->type === 'interna') {
            $senderDgId = $letter->sender_dg_id;
            $senderDnId = $letter->sender_dn_id;

            $folder = CorrespondenceFolder::where('sub_type', 'karta_sai')
                ->where('year', $year)
                ->when($senderDnId, fn($q) => $q->where('diresaun_nacional_id', $senderDnId))
                ->when(!$senderDnId && $senderDgId, fn($q) => $q->where('diresaun_geral_id', $senderDgId))
                ->first();

            if (!$folder && $senderDgId) {
                $folder = CorrespondenceFolder::where('diresaun_geral_id', $senderDgId)
                    ->where('sub_type', 'karta_sai')
                    ->first();
            }
        } else {
            // External outgoing to Ministry or Embassy
            $institutionId = $letter->external_institution_id;
            $institution = $letter->externalInstitution;

            $rootType = ($institution && $institution->type === 'embassy')
                ? 'external_embassy'
                : 'external_ministry';

            $rootFolder = CorrespondenceFolder::where('folder_type', $rootType)->first();

            $instFolderName = $institution?->name ?? ($letter->recipient_institution_name ?: 'Destinatáriu Esternu');
            $instFolder = CorrespondenceFolder::firstOrCreate(
                ['name' => $instFolderName, 'parent_id' => $rootFolder?->id],
                [
                    'folder_type' => $rootType,
                    'external_institution_id' => $institutionId,
                    'path' => ($rootFolder?->path ?? 'EXTERNAL') . '/' . substr(preg_replace('/[^A-Za-z0-9]/', '_', $instFolderName), 0, 40)
                ]
            );

            $yearFolder = CorrespondenceFolder::firstOrCreate(
                ['name' => (string) $year, 'parent_id' => $instFolder->id],
                ['folder_type' => 'year', 'year' => $year, 'path' => $instFolder->path . '/' . $year]
            );

            $folder = CorrespondenceFolder::firstOrCreate(
                ['name' => 'Karta Sai', 'parent_id' => $yearFolder->id],
                ['folder_type' => 'custom', 'sub_type' => 'karta_sai', 'year' => $year, 'path' => $yearFolder->path . '/KARTA_SAI']
            );
        }

        if ($folder) {
            $letter->update(['folder_id' => $folder->id]);
        }

        return $folder;
    }
}
