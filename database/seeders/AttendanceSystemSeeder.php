<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AttendanceSetting;
use App\Models\WorkingDay;
use App\Models\PublicHoliday;
use App\Models\AttendanceIpAddress;

class AttendanceSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Initial Default Settings
        if (AttendanceSetting::count() === 0) {
            AttendanceSetting::create([
                'office_name' => 'Ministério do Interior - Edifísiu Prinsipál',
                'latitude' => -8.5568600,
                'longitude' => 125.5786600,
                'radius_meters' => 100,
                'verification_mode' => 'OR',
                'enable_gps' => true,
                'enable_camera' => true,
                'enable_ip' => false,
                'enable_button' => true,
                'timezone' => 'Asia/Dili',
            ]);
        }

        // 2. Default Working Days (Segunda to Sexta: Active; Sábadu & Domingu: Inactive)
        if (WorkingDay::count() === 0) {
            $days = [
                ['name' => 'Segunda-feira', 'dow' => 1, 'active' => true],
                ['name' => 'Tersa-feira',   'dow' => 2, 'active' => true],
                ['name' => 'Kuarta-feira',  'dow' => 3, 'active' => true],
                ['name' => 'Kinta-feira',   'dow' => 4, 'active' => true],
                ['name' => 'Sexta-feira',   'dow' => 5, 'active' => true],
                ['name' => 'Sábadu',        'dow' => 6, 'active' => false],
                ['name' => 'Domingu',       'dow' => 7, 'active' => false],
            ];

            foreach ($days as $d) {
                WorkingDay::create([
                    'day_name' => $d['name'],
                    'day_of_week' => $d['dow'],
                    'is_active' => $d['active'],
                    'clock_in_start' => '07:00:00',
                    'clock_in_time' => '08:00:00',
                    'clock_in_end' => '09:30:00',
                    'clock_out_lunch_start' => '12:00:00',
                    'clock_out_lunch_time' => '12:00:00',
                    'clock_out_lunch_end' => '13:00:00',
                    'clock_in_afternoon_start' => '13:00:00',
                    'clock_in_afternoon_time' => '14:00:00',
                    'clock_in_afternoon_end' => '14:30:00',
                    'clock_out_evening_start' => '17:00:00',
                    'clock_out_evening_time' => '17:30:00',
                    'clock_out_evening_end' => '20:00:00',
                    'late_tolerance_minutes' => 15,
                    'remarks' => $d['active'] ? 'Oráriu padraun loron servisu governu' : 'Loron deskansu semana nian',
                ]);
            }
        }

        // 3. Official Public Holidays Timor-Leste (Exemplu Tinan Atual & Geral)
        if (PublicHoliday::count() === 0) {
            $currentYear = date('Y');
            $holidays = [
                ['name' => 'Loron Foun (Ano Novo)', 'date' => "{$currentYear}-01-01", 'type' => 'Nasionál', 'desc' => 'Feriadu Nasionál Tinan Foun'],
                ['name' => 'Loron Veteranu sira nian', 'date' => "{$currentYear}-03-03", 'type' => 'Nasionál', 'desc' => 'Loron Nasionál ba Veteranu'],
                ['name' => 'Sexta-Feira Santa', 'date' => "{$currentYear}-04-03", 'type' => 'Nasionál', 'desc' => 'Páscoa Katóliku'],
                ['name' => 'Loron Restaurasaun Independénsia', 'date' => "{$currentYear}-05-20", 'type' => 'Nasionál', 'desc' => 'Restaurasaun Independénsia RDTL'],
                ['name' => 'Corpo de Deus', 'date' => "{$currentYear}-06-04", 'type' => 'Nasionál', 'desc' => 'Festa Relijioza'],
                ['name' => 'Loron Konsulta Populár', 'date' => "{$currentYear}-08-30", 'type' => 'Nasionál', 'desc' => 'Referendu 1999'],
                ['name' => 'Loron Masakre Santa Cruz (Juventude)', 'date' => "{$currentYear}-11-12", 'type' => 'Nasionál', 'desc' => 'Loron Juventude no Masakre Santa Cruz'],
                ['name' => 'Loron Proklamasaun Independénsia', 'date' => "{$currentYear}-11-28", 'type' => 'Nasionál', 'desc' => 'Proklamasaun Unilateral 1975'],
                ['name' => 'Loron Memória (Invasaun)', 'date' => "{$currentYear}-12-07", 'type' => 'Nasionál', 'desc' => 'Loron Memória Nasionál'],
                ['name' => 'Loron Padroeira Timor-Leste (Imaculada Conceição)', 'date' => "{$currentYear}-12-08", 'type' => 'Nasionál', 'desc' => 'Nossa Senhora Imaculada Conceição'],
                ['name' => 'Loron Natal (Prazenteiro)', 'date' => "{$currentYear}-12-25", 'type' => 'Nasionál', 'desc' => 'Natal Santo'],
            ];

            foreach ($holidays as $h) {
                PublicHoliday::create([
                    'holiday_name' => $h['name'],
                    'holiday_date' => $h['date'],
                    'holiday_type' => $h['type'],
                    'description' => $h['desc'],
                    'is_active' => true,
                ]);
            }
        }

        // 4. Sample Office IP
        if (AttendanceIpAddress::count() === 0) {
            AttendanceIpAddress::create([
                'label' => 'Rede Lokál / Servidór XAMPP (Localhost)',
                'ip_address' => '127.0.0.1',
                'is_active' => true,
                'notes' => 'IP teste dezenvolvimentu',
            ]);
        }
    }
}
