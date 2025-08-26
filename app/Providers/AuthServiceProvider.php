<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any application authentication / authorization services.
     */
    protected $policies=[
        //
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
