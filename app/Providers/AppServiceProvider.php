<?php

namespace App\Providers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Schema::defaultStringLength(191);

        Gate::define('admin', function (User $user) {
            return $user->role->code === Role::ADMIN_CODE;
        });

        Gate::define('manager', function (User $user) {
            return $user->role->code === Role::MANAGER_CODE;
        });
    }
}