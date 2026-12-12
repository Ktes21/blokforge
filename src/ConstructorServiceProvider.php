<?php

namespace BlokForge\Blocks;

use BlokForge\Blocks\Forms\FormsRegistry;
use BlokForge\Blocks\Registry\BlockRegistry;
use Illuminate\Support\ServiceProvider;

class ConstructorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/constructor.php', 'constructor');

        $this->app->singleton(BlockRegistry::class, function () {
            $registry = new BlockRegistry();
            $registry->registerMany([
                Blocks\IntroBlock::class,
                Blocks\TextBlock::class,
                Blocks\ContactsBlock::class,
            ]);
            return $registry;
        });

        $this->app->singleton(FormsRegistry::class, function ($app) {
            $registry = new FormsRegistry();
            foreach ((array) $app['config']->get('constructor.forms', []) as $key => $definition) {
                $registry->register((string) $key, (array) $definition);
            }
            return $registry;
        });
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'blokforge');
        $this->loadRoutesFrom(__DIR__.'/../routes/admin.php');

        $this->publishes([
            __DIR__.'/../config/constructor.php' => config_path('constructor.php'),
        ], 'blokforge-config');

        // Front views/assets may be published (theming level 2 / asset serving).
        // Admin views are intentionally NOT publishable: the editor is
        // identical in every project and updates with the package.
        $this->publishes([
            __DIR__.'/../resources/views/front' => resource_path('views/vendor/blokforge/front'),
        ], 'blokforge-views');

        $this->publishes([
            __DIR__.'/../resources/assets' => public_path('vendor/blokforge'),
        ], 'blokforge-assets');
    }
}
