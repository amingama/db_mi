<?php

namespace App\Services;

use App\Models\CorrespondenceOutgoing;
use App\Models\CorrespondenceApproval;
use App\Models\Funcionario;
use App\Models\User;
use App\Models\CorrespondenceNotification;
use App\Models\CorrespondenceAuditLog;

class CorrespondenceApprovalService
{
    /**
     * Build the hierarchical approval chain for an outgoing letter based on creator and organic structure.
     * Rules from PRD Section 7:
     * Staff -> Chefe Seksaun -> Chefe Dept -> Diretor Nasionál -> Diretor Jerál
     * Chefe Seksaun -> Chefe Dept -> Diretor Nasionál -> Diretor Jerál
     * Chefe Dept -> Diretor Nasionál -> Diretor Jerál
     * Diretor Nasionál -> Diretor Jerál
     * Diretor Jerál -> Autoridade Final
     */
    public static function buildChain(CorrespondenceOutgoing $outgoing): void
    {
        // Delete any existing pending approvals if resubmitting
        $outgoing->approvals()->delete();

        $creatorUser = $outgoing->creatorUser;
        $creatorFunc = $outgoing->creatorFuncionario ?? $creatorUser?->getFuncionarioRecord();

        $secName = $outgoing->senderSec?->naran ?? ($creatorFunc?->seccao ?? null);
        $depName = $outgoing->senderDep?->naran ?? ($creatorFunc?->departamento ?? null);
        $dnName = $outgoing->senderDn?->naran ?? ($creatorFunc?->diresaun_nacional ?? null);
        $dgName = $outgoing->senderDg?->naran ?? ($creatorFunc?->diresaun_geral ?? null);

        // Determine creator's current level
        $creatorLevel = self::determineUserLevel($creatorFunc);

        $levelsToInclude = [];

        // If creator is Staff (level 6), go through 5, 4, 3, 2, 1
        // If creator is Chefe Seksaun (level 5), start from 4, 3, 2, 1
        // If creator is Chefe Dept (level 4), start from 3, 2, 1
        // If creator is Diretor Nacional (level 2), start from 1
        // If creator is Diretor Geral (level 1), route to Final Authority (level 0)
        if ($creatorLevel >= 6) {
            if ($secName) $levelsToInclude[] = 5; // Chefe Seksaun
            if ($depName) $levelsToInclude[] = 4; // Chefe Dept
            if ($dnName)  $levelsToInclude[] = 2; // Diretor Nacional
            $levelsToInclude[] = 1; // Diretor Geral
        } elseif ($creatorLevel === 5) {
            if ($depName) $levelsToInclude[] = 4; // Chefe Dept
            if ($dnName)  $levelsToInclude[] = 2; // Diretor Nacional
            $levelsToInclude[] = 1; // Diretor Geral
        } elseif ($creatorLevel === 4) {
            if ($dnName)  $levelsToInclude[] = 2; // Diretor Nacional
            $levelsToInclude[] = 1; // Diretor Geral
        } elseif ($creatorLevel === 2) {
            $levelsToInclude[] = 1; // Diretor Geral
        } else {
            // Level 1 (Diretor Geral)
            $levelsToInclude[] = 0; // Final Authority / Ministro / Chefe Gabinete
        }

        $stepNumber = 1;
        $activeFuncionarios = Funcionario::where('status_servisu', 'Ativu')->get();

        foreach ($levelsToInclude as $lvl) {
            $approverInfo = self::findApproverForLevel($lvl, $activeFuncionarios, $dgName, $dnName, $depName, $secName);

            CorrespondenceApproval::create([
                'outgoing_id' => $outgoing->id,
                'level' => $stepNumber,
                'role_label' => $approverInfo['role_label'],
                'approver_user_id' => $approverInfo['user_id'],
                'approver_funcionario_id' => $approverInfo['funcionario_id'],
                'approver_name' => $approverInfo['name'],
                'approver_position' => $approverInfo['position'],
                'status' => ($stepNumber === 1) ? 'pendente' : 'pendente',
                'comments' => null,
            ]);

            $stepNumber++;
        }

        // Set outgoing state
        $firstApproval = $outgoing->approvals()->where('level', 1)->first();
        $outgoing->update([
            'status' => 'pendente_aprovacao',
            'current_approval_level' => 1,
            'current_approver_user_id' => $firstApproval?->approver_user_id,
        ]);

        // Send notification to first approver if user exists
        if ($firstApproval?->approver_user_id) {
            CorrespondenceNotification::notifyUser(
                $firstApproval->approver_user_id,
                'Karta Sai Presiza Aprovasaun: ' . $outgoing->reference_number,
                "Karta sai foun ho asuntu '{$outgoing->subject}' presiza ita-boot nia revizaun no aprovasaun.",
                route('karta_digital.karta_sai.show', $outgoing->id),
                'outgoing',
                $outgoing->id
            );
        }

        CorrespondenceAuditLog::log(
            'submit_for_approval',
            "Karta Sai '{$outgoing->reference_number}' submete ba workflow aprovasaun tuir hierarkia organika.",
            'outgoing',
            $outgoing->id
        );
    }

    /**
     * Process an approver action: 'aprovado', 'rejeitado', or 'precisa_correcao'.
     */
    public static function processAction(CorrespondenceOutgoing $outgoing, User $user, string $action, ?string $comments = null): bool
    {
        $currentApproval = $outgoing->approvals()
            ->where('level', $outgoing->current_approval_level)
            ->where('status', 'pendente')
            ->first();

        if (!$currentApproval) {
            return false;
        }

        $now = now();

        if ($action === 'aprovado') {
            $currentApproval->update([
                'status' => 'aprovado',
                'action_date' => $now,
                'comments' => $comments,
                'approver_user_id' => $user->id,
                'approver_name' => $user->name,
                'signature_token' => md5($user->id . $now->timestamp . $outgoing->id),
            ]);

            // Check if there is a next level
            $nextApproval = $outgoing->approvals()
                ->where('level', $outgoing->current_approval_level + 1)
                ->first();

            if ($nextApproval) {
                // Advance to next level
                $outgoing->update([
                    'current_approval_level' => $nextApproval->level,
                    'current_approver_user_id' => $nextApproval->approver_user_id,
                    'status' => 'em_aprovacao',
                ]);

                if ($nextApproval->approver_user_id) {
                    CorrespondenceNotification::notifyUser(
                        $nextApproval->approver_user_id,
                        'Karta Sai Presiza Aprovasaun: ' . $outgoing->reference_number,
                        "Karta sai ho asuntu '{$outgoing->subject}' to'o ona iha nivel ita-boot atu aprova.",
                        route('karta_digital.karta_sai.show', $outgoing->id),
                        'outgoing',
                        $outgoing->id
                    );
                }

                CorrespondenceAuditLog::log(
                    'approve_step',
                    "Karta Sai '{$outgoing->reference_number}' hetan aprovasaun nivel {$currentApproval->level} husi {$user->name}. Avanza ba nivel {$nextApproval->level}.",
                    'outgoing',
                    $outgoing->id,
                    ['comments' => $comments]
                );
            } else {
                // Final approval reached!
                $outgoing->update([
                    'status' => 'aprovado',
                    'final_approved_by' => $user->id,
                    'final_approved_at' => $now,
                ]);

                // Notify creator
                if ($outgoing->creator_user_id) {
                    CorrespondenceNotification::notifyUser(
                        $outgoing->creator_user_id,
                        'Karta Sai Hetan Aprovasaun Kompletu: ' . $outgoing->reference_number,
                        "Parabéns! Karta sai '{$outgoing->reference_number}' hetan ona aprovasaun final no prontu atu haruka.",
                        route('karta_digital.karta_sai.show', $outgoing->id),
                        'outgoing',
                        $outgoing->id
                    );
                }

                CorrespondenceAuditLog::log(
                    'final_approval',
                    "Karta Sai '{$outgoing->reference_number}' hetan aprovasaun final husi {$user->name}.",
                    'outgoing',
                    $outgoing->id,
                    ['comments' => $comments]
                );
            }

            return true;
        }

        if ($action === 'rejeitado') {
            $currentApproval->update([
                'status' => 'rejeitado',
                'action_date' => $now,
                'comments' => $comments,
                'approver_user_id' => $user->id,
                'approver_name' => $user->name,
            ]);

            $outgoing->update([
                'status' => 'rejeitado',
                'rejection_reason' => $comments,
            ]);

            if ($outgoing->creator_user_id) {
                CorrespondenceNotification::notifyUser(
                    $outgoing->creator_user_id,
                    'Karta Sai Rejeitadu: ' . $outgoing->reference_number,
                    "Karta sai '{$outgoing->reference_number}' rejeita husi {$user->name}. Razaun: {$comments}",
                    route('karta_digital.karta_sai.show', $outgoing->id),
                    'outgoing',
                    $outgoing->id
                );
            }

            CorrespondenceAuditLog::log(
                'reject_letter',
                "Karta Sai '{$outgoing->reference_number}' rejeita husi {$user->name}. Razaun: {$comments}",
                'outgoing',
                $outgoing->id,
                ['comments' => $comments]
            );

            return true;
        }

        if ($action === 'precisa_correcao') {
            $currentApproval->update([
                'status' => 'precisa_correcao',
                'action_date' => $now,
                'comments' => $comments,
                'approver_user_id' => $user->id,
                'approver_name' => $user->name,
            ]);

            $outgoing->update([
                'status' => 'precisa_correcao',
                'correction_notes' => $comments,
            ]);

            if ($outgoing->creator_user_id) {
                CorrespondenceNotification::notifyUser(
                    $outgoing->creator_user_id,
                    'Karta Sai Presiza Koreksaun: ' . $outgoing->reference_number,
                    "Karta sai '{$outgoing->reference_number}' presiza hadi'a tuir komentáriu husi {$user->name}: {$comments}",
                    route('karta_digital.karta_sai.edit', $outgoing->id),
                    'outgoing',
                    $outgoing->id
                );
            }

            CorrespondenceAuditLog::log(
                'request_correction',
                "Karta Sai '{$outgoing->reference_number}' husu koreksaun husi {$user->name}.",
                'outgoing',
                $outgoing->id,
                ['comments' => $comments]
            );

            return true;
        }

        return false;
    }

    /**
     * Determine user level from funcionario record.
     */
    private static function determineUserLevel(?Funcionario $func): int
    {
        if (!$func) return 6; // Staff

        $ka = mb_strtolower(trim($func->kargo_actual ?? ''));
        $cg = mb_strtolower(trim($func->cargo ?? ''));

        if (str_contains($ka, 'diretor (a) geral') || str_contains($ka, 'diretor geral') || str_contains($ka, 'ministro') || str_contains($cg, 'diretor geral')) {
            return 1;
        }
        if (str_contains($ka, 'diretor (a) nacional') || str_contains($ka, 'diretor nacional') || str_contains($cg, 'diretor nacional')) {
            return 2;
        }
        if (str_contains($ka, 'chefe departamento') || str_contains($ka, 'chefe de departamento') || str_contains($cg, 'chefe departamento')) {
            return 4;
        }
        if (str_contains($ka, 'chefe seccao') || str_contains($ka, 'chefe de seccao') || str_contains($cg, 'chefe seccao')) {
            return 5;
        }

        return 6; // Staff
    }

    /**
     * Find approver for a specific hierarchical level within the unit.
     */
    private static function findApproverForLevel(int $level, $employees, ?string $dgName, ?string $dnName, ?string $depName, ?string $secName): array
    {
        $roleLabel = match ($level) {
            5 => 'Chefe de Secção',
            4 => 'Chefe de Departamento',
            2 => 'Diretór Nasionál',
            1 => 'Diretór Jerál',
            0 => 'Ministro / Autoridade Superior',
            default => 'Superior Jerárkiku',
        };

        // Match based on unit and kargo_actual
        $candidate = null;
        foreach ($employees as $emp) {
            $ka = mb_strtolower(trim($emp->kargo_actual ?? ''));
            $cg = mb_strtolower(trim($emp->cargo ?? ''));

            if ($level === 5 && $secName && str_contains($ka, 'chefe seccao')) {
                if (self::namesMatch($emp->seccao, $secName)) {
                    $candidate = $emp;
                    break;
                }
            }

            if ($level === 4 && $depName && (str_contains($ka, 'chefe departamento') || str_contains($cg, 'chefe de departamento'))) {
                if (self::namesMatch($emp->departamento, $depName)) {
                    $candidate = $emp;
                    break;
                }
            }

            if ($level === 2 && $dnName && (str_contains($ka, 'diretor (a) nacional') || str_contains($ka, 'diretor nacional') || str_contains($cg, 'diretor nacional'))) {
                if (self::namesMatch($emp->diresaun_nacional, $dnName)) {
                    $candidate = $emp;
                    break;
                }
            }

            if ($level === 1 && $dgName && (str_contains($ka, 'diretor (a) geral') || str_contains($ka, 'diretor geral') || str_contains($cg, 'diretor geral'))) {
                if (self::namesMatch($emp->diresaun_geral, $dgName)) {
                    $candidate = $emp;
                    break;
                }
            }

            if ($level === 0 && (str_contains($ka, 'ministro') || str_contains($ka, 'chefe gabinete'))) {
                $candidate = $emp;
                break;
            }
        }

        // If no candidate found directly, try any employee holding that level title
        if (!$candidate) {
            foreach ($employees as $emp) {
                $ka = mb_strtolower(trim($emp->kargo_actual ?? ''));
                $cg = mb_strtolower(trim($emp->cargo ?? ''));

                if ($level === 5 && str_contains($ka, 'chefe seccao')) { $candidate = $emp; break; }
                if ($level === 4 && (str_contains($ka, 'chefe departamento') || str_contains($cg, 'chefe de departamento'))) { $candidate = $emp; break; }
                if ($level === 2 && (str_contains($ka, 'diretor (a) nacional') || str_contains($ka, 'diretor nacional'))) { $candidate = $emp; break; }
                if ($level === 1 && (str_contains($ka, 'diretor (a) geral') || str_contains($ka, 'diretor geral'))) { $candidate = $emp; break; }
            }
        }

        $userId = null;
        if ($candidate) {
            $user = User::where('employee_id', $candidate->numero_id)
                ->orWhere('employee_id', $candidate->id)
                ->first();
            $userId = $user?->id;
        }

        return [
            'level' => $level,
            'role_label' => $roleLabel,
            'user_id' => $userId,
            'funcionario_id' => $candidate?->id,
            'name' => $candidate?->naran_kompletu ?? "({$roleLabel})",
            'position' => $candidate?->kargo_actual ?? $roleLabel,
        ];
    }

    private static function namesMatch(?string $name1, ?string $name2): bool
    {
        if (empty($name1) || empty($name2)) return false;
        $n1 = trim(mb_strtolower($name1));
        $n2 = trim(mb_strtolower($name2));
        if ($n1 === $n2) return true;
        $clean1 = trim(preg_replace('/\s*\(.*?\)\s*/', '', $n1));
        $clean2 = trim(preg_replace('/\s*\(.*?\)\s*/', '', $n2));
        return $clean1 === $clean2 || str_contains($clean1, $clean2) || str_contains($clean2, $clean1);
    }
}
