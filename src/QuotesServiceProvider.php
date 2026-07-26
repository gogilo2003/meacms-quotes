<?php

namespace MeaCms\Quotes;

use MeaCms\Menu\MenuItem;
use MeaCms\Menu\MenuRegistry;
use MeaCms\Quotes\Interfaces\Repositories\QuoteRepositoryInterface;
use MeaCms\Quotes\Repositories\QuoteRepository;
use Illuminate\Support\ServiceProvider;

class QuotesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(QuoteRepositoryInterface::class, QuoteRepository::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
        $this->loadRoutesFrom(__DIR__.'/Routes/quotes.php');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'quotes');

        if ($this->app->runningInConsole()) {
            // Dashboard resources tag
            $this->publishes([
                __DIR__.'/../resources/js/Pages/Dashboard' => resource_path('js/Pages/Dashboard'),
                __DIR__.'/../resources/js/Components/Dashboard' => resource_path('js/Components/Dashboard'),
                __DIR__.'/../resources/js/Composables' => resource_path('js/Composables'),
            ], 'meacms-quotes-dashboard');

            // Website resources tag
            $this->publishes([
                __DIR__.'/../resources/js/Pages/Quote' => resource_path('js/Pages/Quote'),
            ], 'meacms-quotes-web');

            // Views tag
            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/meacms/quotes'),
            ], 'meacms-quotes-views');

            // Group tag
            $this->publishes([
                __DIR__.'/../resources/js' => resource_path('js/vendor/meacms/quotes'),
                __DIR__.'/../resources/views' => resource_path('views/vendor/meacms/quotes'),
            ], 'meacms-quotes');
        }

        $this->registerMenu();
    }

    protected function registerMenu(): void
    {
        if (! $this->app->bound(MenuRegistry::class)) {
            return;
        }

        $registry = $this->app->make(MenuRegistry::class);

        // Register Quotes admin menu item
        $registry->register('admin', new MenuItem(
            name: 'dashboard-quotes',
            caption: 'Quotes',
            icon: 'clipboard',
            route: 'dashboard-quotes',
            order: 20,
        ));
    }
}
