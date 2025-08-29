<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;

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
        // If using Laravel Passport >= 11, do not call Passport::routes().
        // Instead, you may need to load keys or perform other setup here.
        // Example for loading keys (adjust the path as needed):
        // Passport::loadKeysFrom(__DIR__.'/../secrets/oauth');
    }
}
