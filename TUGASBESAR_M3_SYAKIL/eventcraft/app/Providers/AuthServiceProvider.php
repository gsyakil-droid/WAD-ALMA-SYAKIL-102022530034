<?php

namespace App\Providers;

use App\Models\User;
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
        // Gate Authorization khusus Admin (bisa hapus data)
        Gate::define('delete-peserta', function (User $user) {
            return $user->isAdmin();
        });

        // Gate Authorization untuk melihat dan mengelola data (Admin & Staff)
        Gate::define('manage-peserta', function (User $user) {
            return in_array(strtolower($user->role), ['admin', 'staff'], true);
        });
    }
}
