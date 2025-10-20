<?php

namespace Azmolla\AppContext;

use Azmolla\AppContext\Support\SafeAppContext;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppContextServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/app-context.php', 'app-context');

        $this->app->singleton('app.context', function () {
            $config   = config('app-context');
            $source   = $config['source'];
            $cacheKey = $config['cache_key'];
            $ttl      = $config['cache_ttl'];
            $data     = [];

            if ($source === 'cache') {
                $data = Cache::get($cacheKey, []);
            } elseif ($source === 'database') {
                $data = Cache::remember($cacheKey, $ttl, function () use ($config) {
                    return DB::table($config['table'])->pluck('value', 'key')->toArray();
                });
            } elseif ($source === 'array') {
                $data = $config['data'] ?? [];
            }

            return new SafeAppContext($data);
        });
    }

    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/../config/app-context.php' => config_path('app-context.php'),
        ], 'app-context-config');

        // Publish migration
        if (!class_exists('CreateAppContextTable')) {
            $this->publishes([
                __DIR__ . '/database/migrations/2025_10_20_000000_create_app_context_table.php' =>
                database_path('migrations/' . date('Y_m_d_His', time()) . '_create_app_context_table.php'),
            ], 'app-context-migrations');
        }

        // Share with all views
        $this->app->booted(function () {
            view()->share('appContext', app('app.context'));
        });
    }
}
