<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(\App\Repositories\Contracts\ProductRepository::class, \App\Repositories\ProductRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\UserRepository::class, \App\Repositories\UserRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\PasswordResetRepository::class, \App\Repositories\PasswordResetRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\PasswordResetRepository::class, \App\Repositories\PasswordResetRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\PasswordResetRepository::class, \App\Repositories\PasswordResetRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\UserRepository::class, \App\Repositories\UserRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\PermissionRoleRepository::class, \App\Repositories\PermissionRoleRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\PermissionRepository::class, \App\Repositories\PermissionRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\RoleUserRepository::class, \App\Repositories\RoleUserRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\RoleRepository::class, \App\Repositories\RoleRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\CompanieRepository::class, \App\Repositories\CompanieRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\EmployeesRepository::class, \App\Repositories\EmployeesRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\HolidaysControllerRepository::class, \App\Repositories\HolidaysControllerRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\HolidaysRepository::class, \App\Repositories\HolidaysRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\SopRepository::class, \App\Repositories\SopRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\SopcontentRepository::class, \App\Repositories\SopcontentRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\GenerateSopRepository::class, \App\Repositories\GenerateSopRepositoryEloquent::class);
        $this->app->bind(\App\Repositories\Contracts\AnnaxtureRepository::class, \App\Repositories\AnnaxtureRepositoryEloquent::class);
       //:end-bindings:
    }
}
