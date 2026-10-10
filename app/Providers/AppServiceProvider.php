<?php

namespace App\Providers;

use App\Http\Middleware\EnsurePasswordIsChanged;
use App\Http\Middleware\EnsureUserIsActive;
use App\Models\Setting;
use App\Support\Navigation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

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
        Carbon::setLocale(config('app.locale'));

        // Livewire resolves its layouts as "layouts::name"; plain views use "layouts.name".
        View::composer(['layouts::app', 'layouts.app', 'layouts::guest', 'layouts.guest'], function ($view): void {
            $logo = Setting::get('school_logo');

            $view->with([
                'schoolName' => Setting::schoolName(),
                'schoolLogoUrl' => $logo !== null ? Storage::disk('public')->url($logo) : null,
                'navigation' => auth()->check() ? Navigation::for(auth()->user()) : [],
            ]);
        });

        // Re-run these route middleware on Livewire update requests as well.
        Livewire::addPersistentMiddleware([
            EnsureUserIsActive::class,
            EnsurePasswordIsChanged::class,
            PermissionMiddleware::class,
            RoleMiddleware::class,
        ]);
    }
}
