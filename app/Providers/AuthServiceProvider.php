<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
{
    // Jika ada kode ini, admin/superadmin AKAN SELALU BISA AKSES SEMUA PERMISSION tanpa peduli settingan DB!
    Gate::before(function ($user, $ability) {
    return $user->hasRole('superadmin') ? true : null; // Hanya superadmin yang bebas akses
});
}
}
