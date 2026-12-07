<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::before(function (User $user, string $ability, array $arguments = []) {
            $target = $arguments[0] ?? null;

            // Редагування й видалення користувачів вирішує UserPolicy (Case5)
            if ($target instanceof User && in_array($ability, ['update', 'delete'], true)) {
                return null;
            }

            return $user->hasRole('admin') ? true : null;   // саме null, НЕ false!
        });
    }
}
