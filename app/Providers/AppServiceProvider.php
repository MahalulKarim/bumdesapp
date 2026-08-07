<?php

namespace App\Providers;

use App\Models\Profile;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        View::composer('*', function ($view) {
            $view->with('globalProfile', Profile::first());
        });

        View::composer('*', function ($view) {

            if (auth()->check()) {

                $menus = auth()->user()
                    ->menus()
                    ->orderBy('sort_order')
                    ->get();

                $view->with([
                    'sidebarGroupedMenus' => $menus->whereNotNull('grouping')->groupBy('grouping'),
                    'sidebarStandaloneMenus' => $menus->whereNull('end')->whereNull('grouping'),
                    'sidebarStandaloneMenusEnd' => $menus->where('end',1),
                ]);
                $view->with('sidebarMenus', $menus);
            }

        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Paginator::useBootstrapFive();
    }
}
