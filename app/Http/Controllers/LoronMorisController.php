<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Funcionario;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LoronMorisController extends Controller
{
    /**
     * Display the Loron Moris Funsionáriu dashboard & listings
     */
    public function index(Request $request)
    {
        $today = Carbon::now('Asia/Dili')->startOfDay();
        $currentMonth = (int)$today->month;
        $currentDay = (int)$today->day;
        $nextMonth = (int)$today->copy()->addMonth()->month;
        $isLeapYear = $today->isLeapYear();

        // 12 Months in Tetun
        $fulanList = [
            1 => 'Janeiru',
            2 => 'Fevereiru',
            3 => 'Marsu',
            4 => 'Abríl',
            5 => 'Maiu',
            6 => 'Juñu',
            7 => 'Jullu',
            8 => 'Agostu',
            9 => 'Setembru',
            10 => 'Outubru',
            11 => 'Novembru',
            12 => 'Dezembru',
        ];

        // Base query with optional filters
        $user = auth()->user();
        $query = Funcionario::visibleToUser($user)->whereNotNull('data_moris');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('naran_kompletu', 'like', "%{$s}%")
                  ->orWhere('numero_id', 'like', "%{$s}%")
                  ->orWhere('cargo', 'like', "%{$s}%");
            });
        }

        if ($request->filled('diresaun_nacional')) {
            $query->where('diresaun_nacional', $request->diresaun_nacional);
        }

        if ($request->filled('departamento')) {
            $query->where(function ($q) use ($request) {
                $q->where('departamento', $request->departamento);
            });
        }

        $allFuncionarios = $query->get();

        // Separate and calculate for each section
        $aniversariosOhin = collect();
        $aniversariosSemana = collect();
        $aniversariosFulan = collect();
        $aniversariosTuirmai = collect();
        $aniversariosCustom = collect();

        $selectedMonth = $request->filled('fulan') ? (int)$request->fulan : null;

        foreach ($allFuncionarios as $f) {
            $bMonth = (int)$f->data_moris->month;
            $bDay = (int)$f->data_moris->day;

            // Accurate Age at today
            $f->idade_agora = (int)$f->data_moris->diffInYears($today);

            // Turning age on birthday this year / next
            $nextBday = $f->next_birthday_date;
            $f->idade_aniversariu = $nextBday ? ($nextBday->year - $f->data_moris->year) : ($today->year - $f->data_moris->year);
            $f->dias_restante = $f->days_until_birthday;

            // Check if birthday is today
            $isToday = false;
            if ($bMonth === $currentMonth && $bDay === $currentDay) {
                $isToday = true;
            } elseif ($bMonth === 2 && $bDay === 29 && !$isLeapYear && $currentMonth === 2 && $currentDay === 28) {
                // Feb 29 celebrated on Feb 28 in non-leap year
                $isToday = true;
            }

            if ($isToday) {
                $f->is_today = true;
                $f->dias_restante = 0;
                $aniversariosOhin->push($f);
            }

            // Next 7 days (days_restante 1 to 7)
            if ($f->dias_restante >= 1 && $f->dias_restante <= 7) {
                $aniversariosSemana->push($f);
            }

            // This month (all born in currentMonth)
            if ($bMonth === $currentMonth) {
                $aniversariosFulan->push($f);
            }

            // Next month (all born in nextMonth)
            if ($bMonth === $nextMonth) {
                $aniversariosTuirmai->push($f);
            }

            // Custom month filter if chosen
            if ($selectedMonth && $bMonth === $selectedMonth) {
                $aniversariosCustom->push($f);
            }
        }

        // Sort lists
        $aniversariosOhin = $aniversariosOhin->sortBy('naran_kompletu')->values();
        $aniversariosSemana = $aniversariosSemana->sortBy('dias_restante')->values();
        $aniversariosFulan = $aniversariosFulan->sortBy(function ($f) {
            return (int)$f->data_moris->day;
        })->values();
        $aniversariosTuirmai = $aniversariosTuirmai->sortBy(function ($f) {
            return (int)$f->data_moris->day;
        })->values();
        $aniversariosCustom = $aniversariosCustom->sortBy(function ($f) {
            return (int)$f->data_moris->day;
        })->values();

        // Overall statistics (unfiltered for badges)
        $totalOhin = $aniversariosOhin->count();
        $totalSemana = $aniversariosSemana->count();
        $totalFulanNe = $aniversariosFulan->count();
        $totalFulanTuirmai = $aniversariosTuirmai->count();
        $totalRegistadu = Funcionario::visibleToUser($user)->whereNotNull('data_moris')->count();

        // Dropdown references for filtering
        $diresoensList = Funcionario::visibleToUser($user)->whereNotNull('diresaun_nacional')
            ->distinct()
            ->orderBy('diresaun_nacional')
            ->pluck('diresaun_nacional');

        $departamentosList = Funcionario::visibleToUser($user)->whereNotNull('departamento')
            ->distinct()
            ->orderBy('departamento')
            ->pluck('departamento');

        // Determine active tab
        $activeTab = $request->get('tab');
        if (!$activeTab) {
            if ($totalOhin > 0) {
                $activeTab = 'ohin';
            } elseif ($totalSemana > 0) {
                $activeTab = 'semana';
            } else {
                $activeTab = 'fulan';
            }
        }

        return view('loron_moris.index', compact(
            'today',
            'currentMonth',
            'nextMonth',
            'fulanList',
            'aniversariosOhin',
            'aniversariosSemana',
            'aniversariosFulan',
            'aniversariosTuirmai',
            'aniversariosCustom',
            'totalOhin',
            'totalSemana',
            'totalFulanNe',
            'totalFulanTuirmai',
            'totalRegistadu',
            'diresoensList',
            'departamentosList',
            'activeTab',
            'selectedMonth'
        ));
    }
}
