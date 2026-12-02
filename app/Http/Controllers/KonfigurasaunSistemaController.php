<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\SystemAuditLog;
use App\Models\SystemBackup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class KonfigurasaunSistemaController extends Controller
{
    /**
     * Map tab keys to their descriptive titles and icons
     */
    public static function getSubmenus(): array
    {
        return [
            'jeral' => [
                'title' => 'Konfigurasaun Jeral',
                'en_title' => 'General Settings',
                'icon' => 'bi-sliders',
                'badge' => 'Prinsipál',
                'color' => 'primary',
            ],
            'branding' => [
                'title' => 'Identidade Institusionál',
                'en_title' => 'Branding & Identity',
                'icon' => 'bi-award-fill',
                'badge' => 'Visual',
                'color' => 'warning',
            ],
            'logo' => [
                'title' => 'Jestaun Logo',
                'en_title' => 'Logo Management',
                'icon' => 'bi-image-fill',
                'badge' => 'Logos',
                'color' => 'info',
            ],
            'tema' => [
                'title' => 'Template no Tema',
                'en_title' => 'Templates & Themes',
                'icon' => 'bi-palette-fill',
                'badge' => 'Design',
                'color' => 'danger',
            ],
            'dashboard' => [
                'title' => 'Konfigurasaun Dashboard',
                'en_title' => 'Dashboard Config',
                'icon' => 'bi-speedometer2',
                'badge' => 'Widgets',
                'color' => 'success',
            ],
            'sidebar' => [
                'title' => 'Jestaun Sidebar Menu',
                'en_title' => 'Sidebar Menu Management',
                'icon' => 'bi-layout-sidebar-inset',
                'badge' => 'Navigasaun',
                'color' => 'primary',
            ],
            'header_footer' => [
                'title' => 'Konfigurasaun Header & Footer',
                'en_title' => 'Header & Footer Settings',
                'icon' => 'bi-window-sidebar',
                'badge' => 'Layout',
                'color' => 'secondary',
            ],
            'email' => [
                'title' => 'Konfigurasaun Email',
                'en_title' => 'Email & SMTP',
                'icon' => 'bi-envelope-at-fill',
                'badge' => 'SMTP',
                'color' => 'danger',
            ],
            'notifikasaun' => [
                'title' => 'Konfigurasaun Notifikasaun',
                'en_title' => 'Notification Rules',
                'icon' => 'bi-bell-fill',
                'badge' => 'Alerts',
                'color' => 'warning',
            ],
            'utilizador' => [
                'title' => 'Jestaun Utilizadór no Asesu',
                'en_title' => 'User Roles & RBAC',
                'icon' => 'bi-people-fill',
                'badge' => 'Asesu',
                'color' => 'info',
            ],
            'seguransa' => [
                'title' => 'Konfigurasaun Seguransa',
                'en_title' => 'Security & Session',
                'icon' => 'bi-shield-lock-fill',
                'badge' => 'Seguru',
                'color' => 'danger',
            ],
            'data_oras' => [
                'title' => 'Konfigurasaun Data no Oras',
                'en_title' => 'Date & Timezone',
                'icon' => 'bi-clock-history',
                'badge' => 'Fuso',
                'color' => 'success',
            ],
            'lokalizasaun' => [
                'title' => 'Konfigurasaun Lokalizasaun no Lian',
                'en_title' => 'Languages & i18n',
                'icon' => 'bi-translate',
                'badge' => 'Lian',
                'color' => 'primary',
            ],
            'backup' => [
                'title' => 'Backup & Restore',
                'en_title' => 'Database Snapshots',
                'icon' => 'bi-database-fill-gear',
                'badge' => 'Backup',
                'color' => 'dark',
            ],
            'audit_log' => [
                'title' => 'Audit Log',
                'en_title' => 'System Trail & History',
                'icon' => 'bi-journal-text',
                'badge' => 'Logs',
                'color' => 'secondary',
            ],
            'sistema_info' => [
                'title' => 'Informasaun Sistema',
                'en_title' => 'Server & Tech Stack',
                'icon' => 'bi-cpu-fill',
                'badge' => 'Status',
                'color' => 'info',
            ],
        ];
    }

    /**
     * Display the Centralized System Control Panel
     */
    public function index(Request $request, ?string $tab = null)
    {
        $submenus = static::getSubmenus();
        $activeTab = $tab ?? $request->query('tab', 'jeral');
        if (!array_key_exists($activeTab, $submenus)) {
            $activeTab = 'jeral';
        }

        // Fetch settings grouped
        $groupedSettings = SystemSetting::getAllGrouped();

        // Extra data depending on tab
        $extraData = [];
        if ($activeTab === 'backup') {
            $extraData['backups'] = SystemBackup::with('creator')->orderByDesc('created_at')->get();
        } elseif ($activeTab === 'audit_log') {
            $query = SystemAuditLog::with('user')->orderByDesc('created_at');
            if ($request->filled('module')) {
                $query->where('module', $request->query('module'));
            }
            if ($request->filled('search')) {
                $search = $request->query('search');
                $query->where(function ($q) use ($search) {
                    $q->where('action', 'like', "%{$search}%")
                      ->orWhere('ip_address', 'like', "%{$search}%")
                      ->orWhere('new_values', 'like', "%{$search}%");
                });
            }
            $extraData['auditLogs'] = $query->paginate(25)->withQueryString();
        } elseif ($activeTab === 'utilizador') {
            $extraData['totalUsers'] = User::count();
            $extraData['superAdminCount'] = User::where('role', 'superadmin')->count();
            $extraData['adminCount'] = User::where('role', 'admin')->count();
            $extraData['userCount'] = User::where('role', 'user')->count();
            $extraData['recentUsers'] = User::orderByDesc('created_at')->limit(10)->get();
        } elseif ($activeTab === 'sistema_info') {
            $extraData['serverInfo'] = [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Apache/XAMPP',
                'os' => PHP_OS . ' (' . php_uname('m') . ')',
                'db_connection' => config('database.default'),
                'db_version' => DB::select('SELECT VERSION() as v')[0]->v ?? 'Unknown',
                'max_execution_time' => ini_get('max_execution_time') . 's',
                'memory_limit' => ini_get('memory_limit'),
                'upload_max_filesize' => ini_get('upload_max_filesize'),
                'post_max_size' => ini_get('post_max_size'),
                'disk_free_space' => disk_free_space(base_path()) ? round(disk_free_space(base_path()) / 1073741824, 2) . ' GB' : 'N/A',
                'disk_total_space' => disk_total_space(base_path()) ? round(disk_total_space(base_path()) / 1073741824, 2) . ' GB' : 'N/A',
            ];
        }

        return view('konfigurasaun_sistema.index', compact(
            'submenus',
            'activeTab',
            'groupedSettings',
            'extraData'
        ));
    }

    /**
     * Save/Update settings for any given group
     */
    public function update(Request $request)
    {
        $group = $request->input('group', 'general');
        $inputs = $request->except(['_token', 'group', 'logo_upload', 'tab']);
        $tab = $request->input('tab', 'jeral');

        $oldValues = SystemSetting::getGroup($group);

        foreach ($inputs as $key => $val) {
            $settingObj = SystemSetting::where('key', $key)->first();
            $type = $settingObj ? $settingObj->type : 'string';

            // Checkbox handling: unchecked checkboxes are missing or '0'
            if ($type === 'boolean') {
                $val = ($val === '1' || $val === 'on' || $val === true) ? '1' : '0';
            }

            SystemSetting::set($key, $val, $group, $type);
        }

        // Handle specific boolean fields that might be unchecked in forms
        $booleanKeysByGroup = [
            'dashboard' => ['show_stats_cards', 'show_quick_actions', 'show_today_agenda', 'show_birthdays_widget', 'show_recent_notices', 'show_recent_messages', 'show_system_metrics'],
            'sidebar' => ['enable_agenda_menu', 'enable_attendance_menu', 'enable_sugestaun_menu', 'enable_karta_menu', 'enable_gps_menu', 'enable_funcionarios_menu', 'enable_estrutura_menu', 'enable_relatorio_menu', 'enable_papan_menu', 'enable_mensajen_menu', 'sidebar_collapsed_default'],
            'header_footer' => ['header_show_agenda_badge', 'header_show_notices_badge', 'header_show_messages_badge', 'header_show_country_subtitle', 'footer_show_version'],
            'notification' => ['notify_agenda_published', 'notify_agenda_rescheduled', 'notify_agenda_cancelled', 'notify_sugestaun_received', 'notify_attendance_alert', 'notification_bell_sound', 'browser_push_notifications'],
            'security' => ['require_special_character', 'force_ssl_redirect'],
            'general' => ['maintenance_mode'],
        ];

        if (isset($booleanKeysByGroup[$group])) {
            foreach ($booleanKeysByGroup[$group] as $bKey) {
                if (!$request->has($bKey)) {
                    SystemSetting::set($bKey, '0', $group, 'boolean');
                }
            }
        }

        // Record Audit Trail
        SystemAuditLog::record(
            "Atualiza Konfigurasaun ({$group})",
            $group,
            $oldValues,
            SystemSetting::getGroup($group)
        );

        SystemSetting::clearCache();

        return redirect()->route('konfigurasaun_sistema.index', ['tab' => $tab])
            ->with('success', "Konfigurasaun '{$group}' atualizada ho susesu!");
    }

    /**
     * Upload branding logo / background images with instant preview & storage
     */
    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo_type' => 'required|string|in:logo_principal,logo_alternativa,logo_sidebar,logo_login,favicon,login_background,dashboard_background',
            'image_file' => 'required|file|mimes:png,jpg,jpeg,webp|max:8192',
            'tab' => 'nullable|string',
        ]);

        $logoType = $request->input('logo_type');
        $tab = $request->input('tab', 'logo');
        $file = $request->file('image_file');

        $destinationPath = public_path('images/system');
        if (!File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        $extension = $file->getClientOriginalExtension();
        $filename = $logoType . '_' . time() . '.' . $extension;
        $file->move($destinationPath, $filename);

        $relativePath = 'images/system/' . $filename;

        $oldVal = SystemSetting::get($logoType);
        SystemSetting::set($logoType, $relativePath, 'branding', 'image');

        SystemAuditLog::record(
            "Upload Imagem ({$logoType})",
            'branding',
            ['previous' => $oldVal],
            ['new' => $relativePath]
        );

        SystemSetting::clearCache();

        return redirect()->route('konfigurasaun_sistema.index', ['tab' => $tab])
            ->with('success', "Imagem ba '{$logoType}' karregada ho susesu!");
    }

    /**
     * Test SMTP Email sending
     */
    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        $target = $request->input('test_email');

        try {
            $appName = SystemSetting::get('app_name', 'AGENDA MINISTRU DO INTERIOR');
            
            Mail::raw("Olá!\n\nMensajen teste ida ne'e haruka husi Painél Konfigurasaun {$appName}.\n\nKonfigurasaun email no SMTP funciona ho di'ak.\nData & Oras: " . now()->format('d/m/Y H:i:s'), function ($msg) use ($target, $appName) {
                $msg->to($target)
                    ->subject("Teste Konfigurasaun Email - {$appName}");
            });

            SystemAuditLog::record("Teste Email SMTP", "email", null, ['recipient' => $target]);

            return redirect()->route('konfigurasaun_sistema.index', ['tab' => 'email'])
                ->with('success', "Email teste haruka ho susesu ba {$target}!");
        } catch (\Throwable $e) {
            return redirect()->route('konfigurasaun_sistema.index', ['tab' => 'email'])
                ->with('error', "Falla haruka email teste: " . $e->getMessage());
        }
    }

    /**
     * Create a database backup SQL file
     */
    public function createBackup(Request $request)
    {
        try {
            $backupDir = storage_path('app/backups');
            if (!File::isDirectory($backupDir)) {
                File::makeDirectory($backupDir, 0755, true, true);
            }

            $dateStr = date('Y_m_d_His');
            $fileName = "backup_db_mi_{$dateStr}.sql.enc";
            $filePath = $backupDir . DIRECTORY_SEPARATOR . $fileName;

            // Generate full MySQL dump script with PDO quoting
            $pdo = DB::getPdo();
            $tables = DB::select('SHOW TABLES');
            $dbName = config('database.connections.mysql.database');
            $tableKey = "Tables_in_{$dbName}";

            $sqlDump = "-- =========================================================\n";
            $sqlDump .= "-- SISTEMA DB_MI & AGENDA MINISTRU DO INTERIOR\n";
            $sqlDump .= "-- BACKUP BASE DE DADUS OFISIÁL (ENCRYPTED)\n";
            $sqlDump .= "-- Data: " . date('Y-m-d H:i:s') . "\n";
            $sqlDump .= "-- Database: {$dbName}\n";
            $sqlDump .= "-- =========================================================\n\n";
            $sqlDump .= "SET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n\n";

            foreach ($tables as $t) {
                $tableName = $t->$tableKey ?? reset($t);
                if (empty($tableName)) continue;

                // Create Table DDL
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                if (!empty($createTable)) {
                    $sqlDump .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                    $sqlDump .= $createTable[0]->{'Create Table'} . ";\n\n";
                }

                // Table Rows
                $rows = DB::table($tableName)->get();
                if ($rows->count() > 0) {
                    $sqlDump .= "INSERT INTO `{$tableName}` VALUES \n";
                    $rowStrings = [];
                    foreach ($rows as $row) {
                        $values = [];
                        foreach ((array)$row as $val) {
                            if ($val === null) {
                                $values[] = "NULL";
                            } else {
                                $values[] = $pdo->quote((string)$val);
                            }
                        }
                        $rowStrings[] = "(" . implode(", ", $values) . ")";
                    }
                    $sqlDump .= implode(",\n", $rowStrings) . ";\n\n";
                }
            }

            $sqlDump .= "SET FOREIGN_KEY_CHECKS=1;\n";

            $sha256 = hash('sha256', $sqlDump);
            $encryptedPayload = Crypt::encryptString($sqlDump);

            File::put($filePath, $encryptedPayload);
            $fileSize = File::size($filePath);

            $backup = SystemBackup::create([
                'file_name'    => $fileName,
                'file_path'    => $filePath,
                'file_size'    => $fileSize,
                'type'         => 'database',
                'status'       => 'completed',
                'is_encrypted' => true,
                'sha256_hash'  => $sha256,
                'verified_at'  => now(),
                'notes'        => $request->input('notes', 'Backup enkriptadu husi Super Admin'),
                'created_by'   => auth()->id(),
                'created_at'   => now(),
            ]);

            SystemAuditLog::record("Kria Backup Enkriptadu", "backup", null, ['file' => $fileName, 'size' => $fileSize, 'sha256' => $sha256]);

            return redirect()->route('konfigurasaun_sistema.index', ['tab' => 'backup'])
                ->with('success', "Backup base de dadus enkriptadu '{$fileName}' kria ho susesu (" . $backup->formatted_size . ")!");
        } catch (\Throwable $e) {
            SystemBackup::create([
                'file_name'    => 'failed_' . date('Y_m_d_His') . '.sql.enc',
                'file_path'    => '',
                'file_size'    => 0,
                'type'         => 'database',
                'status'       => 'failed',
                'is_encrypted' => false,
                'notes'        => 'Backup failed: ' . $e->getMessage(),
                'created_by'   => auth()->id(),
                'created_at'   => now(),
            ]);
            \App\Models\SecurityIncident::report('HIGH', 'Backup', 'Backup Database Falla', $e->getMessage(), auth()->id());

            return redirect()->route('konfigurasaun_sistema.index', ['tab' => 'backup'])
                ->with('error', "Falla kria backup: " . $e->getMessage());
        }
    }

    /**
     * Download backup file (decrypts transparently if encrypted)
     */
    public function downloadBackup(int $id)
    {
        $backup = SystemBackup::findOrFail($id);
        if (!File::exists($backup->file_path)) {
            return back()->with('error', 'Ficheiru backup la eziste ona iha disku.');
        }

        SystemAuditLog::record("Download Backup", "backup", null, ['file' => $backup->file_name]);

        if ($backup->is_encrypted || str_ends_with($backup->file_name, '.enc')) {
            $decrypted = Crypt::decryptString(File::get($backup->file_path));
            $downloadName = preg_replace('/\.enc$/', '', $backup->file_name);
            return response($decrypted, 200, [
                'Content-Type'        => 'application/sql; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $downloadName . '"',
                'Cache-Control'       => 'no-store, no-cache',
            ]);
        }

        return Response::download($backup->file_path, $backup->file_name);
    }

    /**
     * Delete backup file
     */
    public function deleteBackup(int $id)
    {
        $backup = SystemBackup::findOrFail($id);
        if (File::exists($backup->file_path)) {
            File::delete($backup->file_path);
        }
        $fileName = $backup->file_name;
        $backup->delete();

        SystemAuditLog::record("Hamos Backup", "backup", ['file' => $fileName], null);

        return redirect()->route('konfigurasaun_sistema.index', ['tab' => 'backup'])
            ->with('success', "Ficheiru backup '{$fileName}' hamos ona ho susesu!");
    }

    /**
     * Restore database from backup file
     */
    public function restoreBackup(Request $request, int $id)
    {
        $backup = SystemBackup::findOrFail($id);
        if (!File::exists($backup->file_path)) {
            return back()->with('error', 'Ficheiru backup la eziste.');
        }

        try {
            $rawContent = File::get($backup->file_path);
            $sqlContent = ($backup->is_encrypted || str_ends_with($backup->file_name, '.enc'))
                ? Crypt::decryptString($rawContent)
                : $rawContent;

            if (!empty($backup->sha256_hash) && !hash_equals($backup->sha256_hash, hash('sha256', $sqlContent))) {
                \App\Models\SecurityIncident::report('CRITICAL', 'Backup Integrity', 'Backup SHA-256 Checksum Mismatch', "Restore aborted for {$backup->file_name}", auth()->id());
                return redirect()->route('konfigurasaun_sistema.index', ['tab' => 'backup'])
                    ->with('error', 'Integridade backup la válidu (SHA-256 mismatch). Restorasaun kanseladu!');
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::unprepared($sqlContent);
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            $backup->update(['verified_at' => now()]);
            SystemAuditLog::record("Restora Base de Dadus", "backup", null, ['restored_from' => $backup->file_name]);
            SystemSetting::clearCache();

            return redirect()->route('konfigurasaun_sistema.index', ['tab' => 'backup'])
                ->with('success', "Base de dadus restaura ho susesu husi '{$backup->file_name}'!");
        } catch (\Throwable $e) {
            return redirect()->route('konfigurasaun_sistema.index', ['tab' => 'backup'])
                ->with('error', "Falla restora base de dadus: " . $e->getMessage());
        }
    }

    /**
     * Clear all application, views, route and config caches
     */
    public function clearCache(Request $request)
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            Artisan::call('config:clear');
            SystemSetting::clearCache();

            SystemAuditLog::record("Hamos Cache Sistema", "system_info");

            return redirect()->route('konfigurasaun_sistema.index', ['tab' => 'sistema_info'])
                ->with('success', "Cache hotu-hotu (View, Route, Config no Application) hamos ona ho susesu!");
        } catch (\Throwable $e) {
            return redirect()->route('konfigurasaun_sistema.index', ['tab' => 'sistema_info'])
                ->with('error', "Falla hamos cache: " . $e->getMessage());
        }
    }

    /**
     * Clear old audit logs
     */
    public function clearAuditLogs(Request $request)
    {
        $days = max(90, (int)$request->input('days', 90));
        $count = SystemAuditLog::where('created_at', '<', now()->subDays($days))->delete();

        SystemAuditLog::record("Hamos Audit Logs (> {$days} loron)", "audit_log", null, ['deleted_records' => $count]);

        return redirect()->route('konfigurasaun_sistema.index', ['tab' => 'audit_log'])
            ->with('success', "Audit logs hamutuk {$count} ne'ebé liu ona loron {$days} hamos ho susesu!");
    }
}
