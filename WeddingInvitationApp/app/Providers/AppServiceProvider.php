<?php

namespace App\Providers;

use App\Services\OptimizedImageStorage;
use Illuminate\Support\ServiceProvider;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\ImageManager;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ImageManager::class, function () {
            if (extension_loaded('imagick')) {
                return ImageManager::usingDriver(ImagickDriver::class);
            }

            return ImageManager::usingDriver(GdDriver::class);
        });

        $this->app->singleton(OptimizedImageStorage::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
