<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\Product;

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
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Verify Email Address')
                ->line('Click the button below to verify your email address.')
                ->action('Verify Email Address', $url);
        });
        View::composer(['layouts.row2', 'layouts.nav1'], function ($view) {
            $view->with('categories', Category::whereNull('parent_id')->orderBy('name')->get());
        });

        View::composer('layouts.popularProduct', function ($view) {
            $view->with('products', Product::with('category')
                ->orderByDesc('qty_vendu')
                ->take(8)
                ->get());
        });
        View::composer('layouts.dailyBestSells', function ($view) {
            $view->with('products', Product::with('category')
                ->orderByDesc('qty_vendu')
                ->take(3)
                ->get());
        });
        if (request()->is('admin/*')) {
            config(['session.cookie' => 'admin_session']);
        }
    }
}
