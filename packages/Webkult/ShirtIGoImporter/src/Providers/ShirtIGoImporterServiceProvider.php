<?php

namespace Webkult\ShirtIGoImporter\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;

class ShirtIGoImporterServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->registerConfig();
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');

        $this->loadRoutesFrom(__DIR__ . '/../Routes/admin-routes.php');

        $this->loadRoutesFrom(__DIR__ . '/../Routes/shop-routes.php');

        $this->loadTranslationsFrom(__DIR__ . '/../Resources/lang', 'shirtigoimporter');

        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'shirtigoimporter');

        Event::listen('bagisto.admin.layout.head', function($viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('shirtigoimporter::admin.layouts.style');
        });

        if ($this->app->runningInConsole()) {
            $this->commands([
                \Webkult\ShirtIGoImporter\Console\Commands\SyncCatalog::class,
            ]);
        }
    }

    /**
     * Register package config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->mergeConfigFrom(
            dirname(__DIR__) . '/Config/admin-menu.php', 'menu.admin'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__) . '/Config/acl.php', 'acl'
        );
        $this->mergeConfigFrom(
            dirname(__DIR__) . '/Config/shirtigo.php', 'core'
        );
    }
}