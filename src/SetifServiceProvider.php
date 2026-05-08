<?php

namespace Setif\Setif;

use Illuminate\Support\ServiceProvider;

class SetifServiceProvider extends ServiceProvider
{
   
    public function register(): void
    {
        $this->publishes([
            __DIR__.'/../config/setif.php' => config_path('setif.php'),
        ], 'setif-config');

        $this->mergeConfigFrom(
            __DIR__.'/../config/setif.php', 'setif'
        );
    }

    public function boot(): void
    {
     $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
     $this->commands([
            \Setif\Setif\Commands\SetifCreator::class,
        ]);
    }
}