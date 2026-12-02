<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Table: system_settings
        if (!Schema::hasTable('system_settings')) {
            Schema::create('system_settings', function (Blueprint $table) {
                $table->id();
                $table->string('group', 60)->default('general')->index();
                $table->string('key', 100)->unique();
                $table->longText('value')->nullable();
                $table->string('type', 30)->default('string'); // string, boolean, integer, json, image, color
                $table->string('description', 255)->nullable();
                $table->timestamps();
            });
        }

        // 2. Table: system_audit_logs
        if (!Schema::hasTable('system_audit_logs')) {
            Schema::create('system_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('action', 100);
                $table->string('module', 60)->default('system');
                $table->longText('old_values')->nullable();
                $table->longText('new_values')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 255)->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        // 3. Table: system_backups
        if (!Schema::hasTable('system_backups')) {
            Schema::create('system_backups', function (Blueprint $table) {
                $table->id();
                $table->string('file_name', 255);
                $table->string('file_path', 500);
                $table->bigInteger('file_size')->default(0);
                $table->string('type', 40)->default('database'); // database, full
                $table->string('status', 30)->default('completed'); // completed, failed
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            });
        }

        // 4. Seed Default System Settings
        $defaultSettings = [
            // Konfigurasaun Jeral (General Settings)
            ['group' => 'general', 'key' => 'app_name', 'value' => 'AGENDA MINISTRU DO INTERIOR', 'type' => 'string', 'description' => 'Naran ofisiál aplikasaun'],
            ['group' => 'general', 'key' => 'system_name', 'value' => 'Sistema DB_MI', 'type' => 'string', 'description' => 'Naran sistema integradu'],
            ['group' => 'general', 'key' => 'app_description', 'value' => 'Plataforma Digital ba Jestaun Informasaun, Agenda Institusionál no Rekursus Umanus Ministério do Interior', 'type' => 'string', 'description' => 'Deskrisaun badak aplikasaun'],
            ['group' => 'general', 'key' => 'institution_name', 'value' => 'Ministério do Interior', 'type' => 'string', 'description' => 'Naran institusaun tutela'],
            ['group' => 'general', 'key' => 'ministry_name', 'value' => 'Ministério do Interior - República Democrática de Timor-Leste', 'type' => 'string', 'description' => 'Naran kompletu ministériu'],
            ['group' => 'general', 'key' => 'website_url', 'value' => 'https://mi.gov.tl', 'type' => 'string', 'description' => 'Website ofisiál'],
            ['group' => 'general', 'key' => 'official_email', 'value' => 'info@mi.gov.tl', 'type' => 'string', 'description' => 'Email ofisiál institusionál'],
            ['group' => 'general', 'key' => 'phone_contact', 'value' => '+670 333 9000', 'type' => 'string', 'description' => 'Kontaktu telefone institusionál'],
            ['group' => 'general', 'key' => 'institution_address', 'value' => 'Vila Verde, Dili, Timor-Leste', 'type' => 'string', 'description' => 'Enderesu fíziku institusaun'],
            ['group' => 'general', 'key' => 'copyright_text', 'value' => 'Ministério do Interior - República Democrática de Timor-Leste. Direitu hotu reservadu.', 'type' => 'string', 'description' => 'Textu direitu autór'],
            ['group' => 'general', 'key' => 'footer_text', 'value' => 'Base de Dadus Rekursus Umanus & Agenda Institusionál | DNRH & Gabinete Ministru', 'type' => 'string', 'description' => 'Textu rodapé'],
            ['group' => 'general', 'key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean', 'description' => 'Status manutensaun aplikasaun (0=Ativu, 1=Manutensaun)'],

            // Identidade Institusionál & Jestaun Logo
            ['group' => 'branding', 'key' => 'logo_principal', 'value' => 'images/logo_mi.jpg', 'type' => 'image', 'description' => 'Logo prinsipál institusaun'],
            ['group' => 'branding', 'key' => 'logo_alternativa', 'value' => 'images/logo_rdtl.png', 'type' => 'image', 'description' => 'Logo alternativa / Brasão RDTL'],
            ['group' => 'branding', 'key' => 'logo_sidebar', 'value' => 'images/logo_mi.jpg', 'type' => 'image', 'description' => 'Logo ne\'ebé mosu iha sidebar'],
            ['group' => 'branding', 'key' => 'logo_login', 'value' => 'images/logo_mi.jpg', 'type' => 'image', 'description' => 'Logo iha pájina login'],
            ['group' => 'branding', 'key' => 'favicon', 'value' => 'images/logo_rdtl.png', 'type' => 'image', 'description' => 'Favicon ba browser tab'],
            ['group' => 'branding', 'key' => 'app_slogan', 'value' => 'Servi ba Povu ho Integridade, Profesionalizmu no Lealdade', 'type' => 'string', 'description' => 'Slogan ofisiál aplikasaun'],
            ['group' => 'branding', 'key' => 'login_background', 'value' => 'images/panorama_login_mi.jpg', 'type' => 'image', 'description' => 'Imagem background ba pájina login'],
            ['group' => 'branding', 'key' => 'dashboard_background', 'value' => '', 'type' => 'image', 'description' => 'Imagem background opisionál ba dashboard'],
            ['group' => 'branding', 'key' => 'logo_width', 'value' => '50', 'type' => 'integer', 'description' => 'Largura logo sidebar (pixels)'],
            ['group' => 'branding', 'key' => 'logo_height', 'value' => '50', 'type' => 'integer', 'description' => 'Altura logo sidebar (pixels)'],

            // Template no Tema (Themes & Templates)
            ['group' => 'theme', 'key' => 'theme_palette', 'value' => 'timor_official', 'type' => 'string', 'description' => 'Paleta tema ativu (timor_official, navy_executive, emerald_green, midnight_dark, minimalist_light)'],
            ['group' => 'theme', 'key' => 'primary_color', 'value' => '#0b3c68', 'type' => 'color', 'description' => 'Kór primária'],
            ['group' => 'theme', 'key' => 'secondary_color', 'value' => '#072542', 'type' => 'color', 'description' => 'Kór sekundária'],
            ['group' => 'theme', 'key' => 'accent_color', 'value' => '#fed100', 'type' => 'color', 'description' => 'Kór destake / osan-mean Timor'],
            ['group' => 'theme', 'key' => 'danger_color', 'value' => '#c8102e', 'type' => 'color', 'description' => 'Kór mean bandeira Timor'],
            ['group' => 'theme', 'key' => 'dashboard_template', 'value' => 'modern_executive', 'type' => 'string', 'description' => 'Estilu vizual dashboard'],
            ['group' => 'theme', 'key' => 'login_template', 'value' => 'split_hero', 'type' => 'string', 'description' => 'Estilu vizual pájina login'],
            ['group' => 'theme', 'key' => 'sidebar_template', 'value' => 'navy_gradient', 'type' => 'string', 'description' => 'Estilu vizual sidebar'],
            ['group' => 'theme', 'key' => 'header_template', 'value' => 'clean_shadow', 'type' => 'string', 'description' => 'Estilu vizual header'],
            ['group' => 'theme', 'key' => 'footer_template', 'value' => 'standard_institutional', 'type' => 'string', 'description' => 'Estilu vizual footer'],
            ['group' => 'theme', 'key' => 'table_template', 'value' => 'bordered_clean', 'type' => 'string', 'description' => 'Estilu vizual tabela'],
            ['group' => 'theme', 'key' => 'form_template', 'value' => 'floating_rounded', 'type' => 'string', 'description' => 'Estilu vizual formuláriu'],

            // Konfigurasaun Dashboard
            ['group' => 'dashboard', 'key' => 'show_stats_cards', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu card estatístika jerál'],
            ['group' => 'dashboard', 'key' => 'show_quick_actions', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu botaun asesu lalais'],
            ['group' => 'dashboard', 'key' => 'show_today_agenda', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu widget Agenda Ministru ohin loron'],
            ['group' => 'dashboard', 'key' => 'show_birthdays_widget', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu widget aniversáriu funsionáriu'],
            ['group' => 'dashboard', 'key' => 'show_recent_notices', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu avizu foun husi Papan Informasaun'],
            ['group' => 'dashboard', 'key' => 'show_recent_messages', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu mensajen foun'],
            ['group' => 'dashboard', 'key' => 'show_system_metrics', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu métrika servisu no servidor'],
            ['group' => 'dashboard', 'key' => 'dashboard_refresh_interval', 'value' => '60', 'type' => 'integer', 'description' => 'Intervalu atualizasaun automátiku (segundu)'],

            // Jestaun Sidebar Menu
            ['group' => 'sidebar', 'key' => 'enable_agenda_menu', 'value' => '1', 'type' => 'boolean', 'description' => 'Ativa menu Agenda Ministru'],
            ['group' => 'sidebar', 'key' => 'enable_attendance_menu', 'value' => '1', 'type' => 'boolean', 'description' => 'Ativa menu Absénsia Dijitál'],
            ['group' => 'sidebar', 'key' => 'enable_sugestaun_menu', 'value' => '1', 'type' => 'boolean', 'description' => 'Ativa menu Sugestões e Crítica'],
            ['group' => 'sidebar', 'key' => 'enable_karta_menu', 'value' => '1', 'type' => 'boolean', 'description' => 'Ativa menu Karta Dijitál'],
            ['group' => 'sidebar', 'key' => 'enable_gps_menu', 'value' => '1', 'type' => 'boolean', 'description' => 'Ativa menu GPS Tracking'],
            ['group' => 'sidebar', 'key' => 'enable_funcionarios_menu', 'value' => '1', 'type' => 'boolean', 'description' => 'Ativa menu Funsionáriu'],
            ['group' => 'sidebar', 'key' => 'enable_estrutura_menu', 'value' => '1', 'type' => 'boolean', 'description' => 'Ativa menu Estrutura Orgánika'],
            ['group' => 'sidebar', 'key' => 'enable_relatorio_menu', 'value' => '1', 'type' => 'boolean', 'description' => 'Ativa menu Relatóriu Atividade'],
            ['group' => 'sidebar', 'key' => 'enable_papan_menu', 'value' => '1', 'type' => 'boolean', 'description' => 'Ativa menu Papan Informasaun'],
            ['group' => 'sidebar', 'key' => 'enable_mensajen_menu', 'value' => '1', 'type' => 'boolean', 'description' => 'Ativa menu Mensajen Internu'],
            ['group' => 'sidebar', 'key' => 'sidebar_collapsed_default', 'value' => '0', 'type' => 'boolean', 'description' => 'Sidebar taka padraun iha desktop'],

            // Konfigurasaun Header & Footer
            ['group' => 'header_footer', 'key' => 'header_show_agenda_badge', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu íkone no badge Agenda Ministru iha topbar'],
            ['group' => 'header_footer', 'key' => 'header_show_notices_badge', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu íkone no badge Papan Informasaun iha topbar'],
            ['group' => 'header_footer', 'key' => 'header_show_messages_badge', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu íkone no badge Mensajen iha topbar'],
            ['group' => 'header_footer', 'key' => 'header_show_country_subtitle', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu subtítulu República Democrática de Timor-Leste'],
            ['group' => 'header_footer', 'key' => 'footer_show_version', 'value' => '1', 'type' => 'boolean', 'description' => 'Hatudu versaun sistema iha footer'],

            // Konfigurasaun Email
            ['group' => 'email', 'key' => 'mail_driver', 'value' => 'smtp', 'type' => 'string', 'description' => 'Mail driver (smtp, sendmail, log)'],
            ['group' => 'email', 'key' => 'mail_host', 'value' => 'smtp.mailtrap.io', 'type' => 'string', 'description' => 'SMTP Host server'],
            ['group' => 'email', 'key' => 'mail_port', 'value' => '2525', 'type' => 'integer', 'description' => 'SMTP Port'],
            ['group' => 'email', 'key' => 'mail_username', 'value' => '', 'type' => 'string', 'description' => 'SMTP Username'],
            ['group' => 'email', 'key' => 'mail_password', 'value' => '', 'type' => 'string', 'description' => 'SMTP Password'],
            ['group' => 'email', 'key' => 'mail_encryption', 'value' => 'tls', 'type' => 'string', 'description' => 'SMTP Encryption (tls, ssl)'],
            ['group' => 'email', 'key' => 'mail_from_address', 'value' => 'agenda.ministru@mi.gov.tl', 'type' => 'string', 'description' => 'Email remetente padrão'],
            ['group' => 'email', 'key' => 'mail_from_name', 'value' => 'Agenda Ministru do Interior', 'type' => 'string', 'description' => 'Naran remetente padrão'],

            // Konfigurasaun Notifikasaun
            ['group' => 'notification', 'key' => 'notify_agenda_published', 'value' => '1', 'type' => 'boolean', 'description' => 'Haruka notifikasaun bainhira agenda foun publika'],
            ['group' => 'notification', 'key' => 'notify_agenda_rescheduled', 'value' => '1', 'type' => 'boolean', 'description' => 'Haruka notifikasaun bainhira data/oras agenda muda'],
            ['group' => 'notification', 'key' => 'notify_agenda_cancelled', 'value' => '1', 'type' => 'boolean', 'description' => 'Haruka notifikasaun bainhira agenda kansela'],
            ['group' => 'notification', 'key' => 'notify_sugestaun_received', 'value' => '1', 'type' => 'boolean', 'description' => 'Haruka notifikasaun ba superior bainhira sugestaun foun tama'],
            ['group' => 'notification', 'key' => 'notify_attendance_alert', 'value' => '1', 'type' => 'boolean', 'description' => 'Notifikasaun avizu oráriu absénsia'],
            ['group' => 'notification', 'key' => 'notification_bell_sound', 'value' => '1', 'type' => 'boolean', 'description' => 'Toka lian chime bainhira notifikasaun tama'],
            ['group' => 'notification', 'key' => 'browser_push_notifications', 'value' => '1', 'type' => 'boolean', 'description' => 'Husu autorizasaun browser push notification'],

            // Konfigurasaun Seguransa
            ['group' => 'security', 'key' => 'session_lifetime_minutes', 'value' => '120', 'type' => 'integer', 'description' => 'Durasaun sesaun utilizadór (minutu)'],
            ['group' => 'security', 'key' => 'max_login_attempts', 'value' => '5', 'type' => 'integer', 'description' => 'Límite tentativa login falla molok blokeia'],
            ['group' => 'security', 'key' => 'lockout_minutes', 'value' => '15', 'type' => 'integer', 'description' => 'Tempu blokeiu bainhira login falla liu limite (minutu)'],
            ['group' => 'security', 'key' => 'password_min_length', 'value' => '8', 'type' => 'integer', 'description' => 'Komprimentu mínimu password'],
            ['group' => 'security', 'key' => 'require_special_character', 'value' => '1', 'type' => 'boolean', 'description' => 'Ezije karákter espesiál iha password foun'],
            ['group' => 'security', 'key' => 'force_ssl_redirect', 'value' => '0', 'type' => 'boolean', 'description' => 'Obriga rediretamente ba HTTPS ba utilizadór hotu'],

            // Konfigurasaun Data no Oras
            ['group' => 'datetime', 'key' => 'default_timezone', 'value' => 'Asia/Dili', 'type' => 'string', 'description' => 'Fuso oráriu padraun'],
            ['group' => 'datetime', 'key' => 'date_format', 'value' => 'd/m/Y', 'type' => 'string', 'description' => 'Formatasaun data (d/m/Y, Y-m-d, d F Y)'],
            ['group' => 'datetime', 'key' => 'time_format', 'value' => 'H:i', 'type' => 'string', 'description' => 'Formatasaun oras (H:i, h:i A)'],

            // Konfigurasaun Lokalizasaun no Lian
            ['group' => 'localization', 'key' => 'default_language', 'value' => 'tet', 'type' => 'string', 'description' => 'Lian ofisiál padraun (tet=Tetun, pt=Português, en=English, id=Indonézia)'],
            ['group' => 'localization', 'key' => 'available_languages', 'value' => 'tet,pt,en,id', 'type' => 'string', 'description' => 'Lista lian sira ne\'ebé disponivel'],

            // Informasaun Sistema
            ['group' => 'system_info', 'key' => 'system_version', 'value' => '2.5.0-PRO', 'type' => 'string', 'description' => 'Versaun aplikasaun atual'],
            ['group' => 'system_info', 'key' => 'db_driver', 'value' => 'MySQL / MariaDB', 'type' => 'string', 'description' => 'Baze de dadus motór'],
        ];

        $now = now();
        foreach ($defaultSettings as $st) {
            DB::table('system_settings')->updateOrInsert(
                ['key' => $st['key']],
                [
                    'group' => $st['group'],
                    'value' => $st['value'],
                    'type' => $st['type'],
                    'description' => $st['description'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_backups');
        Schema::dropIfExists('system_audit_logs');
        Schema::dropIfExists('system_settings');
    }
};
