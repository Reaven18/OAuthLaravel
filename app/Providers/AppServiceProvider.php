<?php

namespace App\Providers;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
// Importamos las clases necesarias
use SocialiteProviders\Manager\SocialiteWasCalled;
use SocialiteProviders\Spotify\SpotifyExtendSocialite;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Esta es la forma más compatible con Laravel 11/12
        Event::listen(
            SocialiteWasCalled::class,
            [SpotifyExtendSocialite::class, 'handle']
        );
        if (config('app.env') === 'local') {
            URL::forceScheme('https');
        }
    }
}
