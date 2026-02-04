<?php


namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File; // Добавляем импорт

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
        // Создаем папку для аватаров при запуске приложения
        $avatarPath = public_path('images/uploads/avatars');
        if (!File::exists($avatarPath)) {
            File::makeDirectory($avatarPath, 0755, true);
        }
    }
}