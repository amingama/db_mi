<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            try {
                $today = \Carbon\Carbon::now('Asia/Dili');
                $m = (int)$today->month;
                $d = (int)$today->day;
                $isLeap = $today->isLeapYear();

                $bdayCount = \App\Models\Funcionario::whereNotNull('data_moris')
                    ->where(function ($q) use ($m, $d, $isLeap) {
                        $q->whereMonth('data_moris', $m);
                        if ($m === 2 && $d === 28 && !$isLeap) {
                            $q->where(function ($sub) {
                                $sub->whereDay('data_moris', 28)->orWhereDay('data_moris', 29);
                            });
                        } else {
                            $q->whereDay('data_moris', $d);
                        }
                    })->count();

                $view->with('aniversariosOhinCount', $bdayCount);

                $unreadCount = 0;
                $unreadNoticesCount = 0;
                if (\Illuminate\Support\Facades\Auth::check()) {
                    try {
                        $unreadCount = \Illuminate\Support\Facades\Auth::user()->unreadMessagesCount();
                        $unreadNoticesCount = \Illuminate\Support\Facades\Auth::user()->unreadNoticesCount();
                    } catch (\Throwable $ue) {
                        $unreadCount = 0;
                        $unreadNoticesCount = 0;
                    }
                }
                $view->with('totalUnreadMessagesCount', $unreadCount);
                $view->with('totalUnreadNoticesCount', $unreadNoticesCount);
            } catch (\Throwable $e) {
                $view->with('aniversariosOhinCount', 0);
                $view->with('totalUnreadMessagesCount', 0);
                $view->with('totalUnreadNoticesCount', 0);
            }
        });
    }
}
