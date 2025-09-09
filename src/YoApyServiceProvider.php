<?php

namespace YoApy\Laravel;

use Illuminate\Support\ServiceProvider;

class YoApyServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/yoapy.php', 'yoapy');

        $this->app->singleton(YoApyClient::class, function ($app) {
            $c = $app['config']->get('yoapy', []);
            return new YoApyClient(
                $c['base_url'] ?? 'https://api.yoapy.com',
                $c['key_id'] ?? '',
                $c['secret_hex'] ?? '',
                (int)($c['timeout'] ?? 30)
            );
        });
    }

    public function boot()
    {
        $this->publishes([__DIR__ . '/../config/yoapy.php' => config_path('yoapy.php')], 'config');
    }
}
