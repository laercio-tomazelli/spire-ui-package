<?php

namespace LaercioTomazelli\SpireUI;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class SpireUIServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/spire-ui.php', 'spire-ui');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'spire-ui');

        $this->registerBladeComponents();
        $this->registerPublishables();

        if ($this->app->runningInConsole()) {
            $this->commands([
                Console\InstallCommand::class,
            ]);
        }
    }

    /**
     * Register Blade components with the 'spire' prefix.
     */
    protected function registerBladeComponents(): void
    {
        // Anonymous components from views/components/ui
        Blade::anonymousComponentPath(
            __DIR__ . '/../resources/views/components/ui',
            'spire'
        );
    }

    /**
     * Register publishable assets.
     */
    protected function registerPublishables(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        // Config
        $this->publishes([
            __DIR__ . '/../config/spire-ui.php' => config_path('spire-ui.php'),
        ], 'spire-ui-config');

        // Views (Blade components)
        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/spire-ui'),
        ], 'spire-ui-views');

        // TypeScript assets
        $this->publishes([
            __DIR__ . '/../resources/js/spire' => resource_path('js/spire'),
        ], 'spire-ui-js');

        // CSS assets
        $this->publishes([
            __DIR__ . '/../resources/css' => resource_path('css/vendor/spire-ui'),
        ], 'spire-ui-css');

        // All assets
        $this->publishes([
            __DIR__ . '/../resources/js/spire' => resource_path('js/spire'),
            __DIR__ . '/../resources/css' => resource_path('css/vendor/spire-ui'),
        ], 'spire-ui-assets');

        // Stubs for customization
        $this->publishes([
            __DIR__ . '/../stubs' => base_path('stubs/spire-ui'),
        ], 'spire-ui-stubs');
    }
}
