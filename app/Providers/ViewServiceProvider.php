<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.master', function ($view) {
            $notifications = collect();
            $unreadCount = 0;

            if (Auth::check()) {
                $notifications = Notification::query()
                    ->where('id_users', Auth::user()->id_users)
                    ->where('is_read', false)
                    ->latest()
                    ->limit(10)
                    ->get();

                $unreadCount = Notification::query()
                    ->where('id_users', Auth::user()->id_users)
                    ->where('is_read', false)
                    ->count();
            }

            $view->with([
                'navbarNotifications' => $notifications,
                'navbarUnreadCount' => $unreadCount,
            ]);
        });
    }
}
