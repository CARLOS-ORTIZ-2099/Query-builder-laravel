<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
    // de esta forma le indicamos a nuestro proveedir de servicios que usuara boostrap para la paginación
    // Paginator::useBootstrapFive();

    // con esto le digo que tome este componente como su paginación pro defecto
    // Paginator::defaultView('paginacionComponent');
  }
}
