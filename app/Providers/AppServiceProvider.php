<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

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
        ViewFacade::composer(['layouts.app', 'layouts.user'], function (View $view): void {
            $mediaPath = auth()->user()->isAdmin()
                ? Setting::query()->where('key', 'dashboard_media_path')->value('value')
                : null;

            $view->with([
                'appMediaUrl' => $mediaPath ? asset('storage/' . $mediaPath) : null,
                'appMediaType' => $mediaPath
                    && in_array(pathinfo($mediaPath, PATHINFO_EXTENSION), ['mp4', 'webm'], true)
                        ? 'video'
                        : 'image',
            ]);
        });
    }
}
