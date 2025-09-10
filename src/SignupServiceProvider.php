<?php

namespace Darvis\MantaSignup;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class SignupServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register package services
        $this->mergeConfigFrom(
            __DIR__ . '/../config/manta-signup.php',
            'manta-signup'
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publiceer configuratie
        $this->publishes([
            __DIR__ . '/../config/manta-signup.php' => config_path('manta-signup.php'),
        ], 'manta-signup-config');

        // Publiceer migrations
        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'manta-signup-migrations');

        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Load views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'manta-signup');

        // Register Livewire components
        Livewire::component('signup-list', \Darvis\MantaSignup\Livewire\SignupList::class);
        Livewire::component('signup-create', \Darvis\MantaSignup\Livewire\SignupCreate::class);
        Livewire::component('signup-read', \Darvis\MantaSignup\Livewire\SignupRead::class);
        Livewire::component('signup-update', \Darvis\MantaSignup\Livewire\SignupUpdate::class);
        Livewire::component('signup-upload', \Darvis\MantaSignup\Livewire\SignupUpload::class);
        Livewire::component('signup-settings', \Darvis\MantaSignup\Livewire\SignupSettings::class);
        Livewire::component('signup-button-email', \Darvis\MantaSignup\Livewire\SignupButtonEmail::class);

        // Register console commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                \Darvis\MantaSignup\Console\Commands\InstallCommand::class,
                \Darvis\MantaSignup\Console\Commands\SeedSignupCommand::class,
            ]);
        }

        // Load routes
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
    }
}
