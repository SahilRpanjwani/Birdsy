<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->registerPolicies();

        // General admin access
        Gate::define('admin-access', function (User $user) {
            return $user->isAdmin();
        });

        // Role management
        Gate::define('manage-roles', function (User $user, User $targetUser) {
            // Can't modify own role
            if ($user->id === $targetUser->id) return false;
            
            // Only admins can modify roles
            return $user->isAdmin();
        });

        // User deletion
        Gate::define('delete-users', function (User $user, User $targetUser) {
            // Can't delete yourself
            if ($user->id === $targetUser->id) return false;
            
            // Can't delete last admin
            if ($targetUser->isAdmin() && User::admins()->count() <= 1) return false;
            
            return $user->isAdmin();
        });
    }
}