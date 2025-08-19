<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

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
        // Registrar componentes Blade personalizados
        $this->loadViewComponentsAs('linktree.components', [
            // Se necessário, adicione componentes de classe aqui
        ]);
        
        // Registrar componentes Blade anônimos
        Blade::componentNamespace('App\\View\\Components', 'linktree');
    }
}
