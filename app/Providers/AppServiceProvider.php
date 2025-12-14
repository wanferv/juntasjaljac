<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Event;
use App\View\Composers\MenuComposer;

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
            Schema::defaultStringLength(191);
            View::composer('layouts.tabler', MenuComposer::class);

            // Registrar eventos de contratos inteligentes
            Event::listen(
                \App\Events\DocumentoCreado::class,
                \App\Listeners\EjecutarContratosDocumentoCreado::class,
            );

            Event::listen(
                \App\Events\DocumentoActualizado::class,
                \App\Listeners\EjecutarContratosDocumentoActualizado::class,
            );
    }
}
