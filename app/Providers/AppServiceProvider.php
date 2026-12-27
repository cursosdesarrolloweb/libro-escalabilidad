<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('viewAdmin', fn (User $user) => in_array(
            $user->email, ['usuario1@example.com'],
        ));

        Gate::define('viewPulse', fn (User $user) =>
            $user->can('viewAdmin'));
    }
}
