<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\home_asset;
use DB;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // $HomeAssets = DB::table('home_assets')->where('active', 1)->first();
        $HomeAssets = DB::table('home_assets')->where('active', 1)->first();

        View::share(['logo'=> $HomeAssets->logo, 'banner'=> $HomeAssets->banner]);
        // View::share();

        // Journals list for the "Our Journals" menu in the public layout
        View::composer('layout', function ($view) {
            $view->with('navJournals', DB::table('journals')->where('active', 1)->select('j_name', 'slug')->get());
        });

        // Admin layout: signed-in admin name + count of manuscripts not yet reviewed (sidebar badge)
        View::composer(['adminpanel.layout', 'adminpanel.index'], function ($view) {
            $admin = session()->has('LoggedUser')
                ? DB::table('admin')->where('id', session('LoggedUser'))->first()
                : null;
            $view->with('adminUser', $admin ? ($admin->username ?? $admin->email ?? null) : null);
            $view->with('adminNewManuscripts', DB::table('manuscript')->whereNull('status')->count());
        });
    }
}
