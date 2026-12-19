<?php

namespace App\Providers;

use App\Support\PortfolioRepository;
use App\Support\ProjectMediaStorage;
use App\Support\SiteSettingsService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ProjectMediaStorage::class);
        $this->app->singleton(SiteSettingsService::class);
        $this->app->singleton(PortfolioRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('contact', function (Request $request): Limit {
            $maxAttempts = max(1, (int) config('portfolio.contact.rate_limit_per_minute', 5));

            return Limit::perMinute($maxAttempts)
                ->by($request->ip() ?? 'guest')
                ->response(function () {
                    return redirect()
                        ->route('contact.create')
                        ->withErrors([
                            'form' => 'Too many messages sent in a short period. Please wait a minute before trying again.',
                        ]);
                });
        });

        RateLimiter::for('admin-login', function (Request $request): Limit {
            $emailKey = Str::transliterate(Str::lower((string) $request->input('email', '')));
            $throttleKey = $emailKey.'|'.($request->ip() ?? 'guest');

            return Limit::perMinute(5)
                ->by($throttleKey)
                ->response(function () {
                    return redirect()
                        ->route('admin.login')
                        ->withErrors([
                            'email' => 'Too many login attempts. Please wait a minute before trying again.',
                        ]);
                });
        });

        View::composer(['layouts.app', 'layouts.admin', 'components.navbar', 'components.footer', 'errors.*'], function ($view): void {
            /** @var SiteSettingsService $settings */
            $settings = app(SiteSettingsService::class);

            $view->with([
                'siteProfile' => $settings->profile(),
                'sitePages' => $settings->pages(),
                'siteAbout' => $settings->about(),
                'siteSeo' => $settings->seo(),
                'siteSocials' => $settings->activeSocialLinks(),
            ]);
        });
    }
}
