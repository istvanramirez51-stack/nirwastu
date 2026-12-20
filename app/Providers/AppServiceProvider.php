<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use App\Models\Jemaat;
use App\Policies\JemaatPolicy;
use Illuminate\Support\ServiceProvider;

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
        Gate::policy(Jemaat::class, JemaatPolicy::class);
        Gate::policy(\App\Models\Transaksi::class, \App\Policies\TransaksiPolicy::class);
        Gate::policy(\App\Models\Kegiatan::class, \App\Policies\KegiatanPolicy::class);
        Gate::policy(\App\Models\Arsip::class, \App\Policies\ArsipPolicy::class);
    }
}