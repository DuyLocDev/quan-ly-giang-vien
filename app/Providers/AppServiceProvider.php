<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        // Dùng giao diện phân trang của Bootstrap 5
        Paginator::useBootstrapFive();
        // Quyền quản trị danh mục (bằng cấp): chỉ tài khoản admin
        Gate::define('quan-tri', function (User $user) {
            return $user->laAdmin();
        });
    }
}
