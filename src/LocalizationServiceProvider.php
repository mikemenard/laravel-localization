<?php

namespace Mikemenard\Localization;

use Closure;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Mikemenard\Localization\Middleware\EnforceLocale;

class LocalizationServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/localization.php',
            'localization'
        );

        $this->registerLocalizationService();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerPublishable();
        $this->registerRouteMacros();
    }

    /**
     * Register the localization service as a singleton.
     */
    protected function registerLocalizationService(): void
    {
        $this->app->singleton(Localization::class);
        $this->app->alias(Localization::class, 'localization');
    }

    /**
     * Register package publishable resources.
     */
    protected function registerPublishable(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/localization.php' => config_path('localization.php'),
            ], 'localization-config');
        }
    }

    /**
     * Register route macros for localized routes.
     */
    protected function registerRouteMacros(): void
    {
        Route::macro('localized', function (?Closure $callback = null) {
            $localization = app(Localization::class);

            $route = Route::prefix('{'.$localization->getRouteParameter().'}')
                ->middleware(EnforceLocale::class);

            if ($callback) {
                return $route->group($callback);
            }

            return $route;
        });
    }
}
