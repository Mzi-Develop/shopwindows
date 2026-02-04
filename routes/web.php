<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\OAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ReviewsController;

// Публичные маршруты (доступны всем)
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/delivery', function () {
    return view('delivery');
})->name('delivery');

Route::get('/vacancy', function () {
    return view('vacancy');
})->name('vacancy');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/politics', function () {
    return view('politics');
})->name('politics');

// Новости - публичный доступ
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news:slug}', [NewsController::class, 'show'])->name('news.show');

// ОТЗЫВЫ - публичный просмотр (используем имя 'reviews')
Route::get('/reviews', [ReviewsController::class, 'index'])->name('reviews');

// Маршруты аутентификации (доступны всем)
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

Route::get('/auth/google', [OAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [OAuthController::class, 'handleGoogleCallback']);

Route::get('/auth/yandex', [OAuthController::class, 'redirectToYandex'])->name('auth.yandex');
Route::get('/auth/yandex/callback', [OAuthController::class, 'handleYandexCallback']);

Route::get('/verify-telegram', [RegisteredUserController::class, 'showVerificationForm'])
    ->name('verification.code.form');
Route::post('/verify-telegram', [RegisteredUserController::class, 'verifyCode'])
    ->name('verification.code.verify');
Route::post('/verify-telegram/resend', [RegisteredUserController::class, 'resendCode'])
    ->name('verification.code.resend');

// ==================== НОВЫЕ МАРШРУТЫ API ДЛЯ НОВОСТЕЙ ====================

// Публичные API маршруты для новостей (доступны всем)
Route::get('/news/{id}/get', [NewsController::class, 'getById']); // Получить новость по ID
Route::post('/news/{id}/views', [NewsController::class, 'incrementViews']); // Увеличить счетчик просмотров

// Маршрут для выбора города (сессия)
Route::post('/user/city', function (Request $request) {
    $cityData = $request->json()->all();
    session(['user_city' => $cityData['city'] ?? 'Краснодар']);
    return response()->json(['success' => true, 'city' => session('user_city')]);
})->middleware('web');

// ==================== ЗАВЕРШЕНИЕ НОВЫХ МАРШРУТОВ ====================

// Защищенные маршруты (только для авторизованных пользователей)
Route::middleware(['auth'])->group(function () {
    // Основные разделы сайта
    Route::get('/windows', function () {
        return view('windows');
    })->name('windows');
    
    Route::get('/doors', function () {
        return view('doors');
    })->name('doors');
    
    Route::get('/balcony', function () {
        return view('balcony');
    })->name('balcony');
    
    Route::get('/aluminum', function () {
        return view('aluminum');
    })->name('aluminum');
    
    Route::get('/glass', function () {
        return view('glass');
    })->name('glass');
    
    Route::get('/accessories', function () {
        return view('accessories');
    })->name('accessories');

    // Личный кабинет
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Профиль пользователя
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar/update', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::post('/profile/avatar/select', [ProfileController::class, 'selectAvatar'])->name('profile.avatar.select');
    Route::post('/profile/avatar/remove', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
    Route::post('/profile/password/update', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    
    // ==================== МАРШРУТЫ ДЛЯ ОТЗЫВОВ ====================
    
    // Создание отзыва
    Route::post('/reviews/store', [ReviewsController::class, 'store'])->name('reviews.store');
    
    // Лайки/дизлайки
    Route::post('/reviews/{review}/like', [ReviewsController::class, 'like'])->name('reviews.like');
    Route::post('/reviews/{review}/dislike', [ReviewsController::class, 'dislike'])->name('reviews.dislike');
    Route::post('/reviews/{review}/remove-reaction', [ReviewsController::class, 'removeReaction'])->name('reviews.removeReaction');
    
    // Получение ответов
    Route::get('/reviews/{review}/replies', [ReviewsController::class, 'getReplies'])->name('reviews.getReplies');
    
    // Удаление отзыва
    Route::delete('/reviews/{review}', [ReviewsController::class, 'destroy'])->name('reviews.destroy');
    
    // Одобрение отзыва (админ)
    Route::post('/reviews/{review}/approve', [ReviewsController::class, 'approve'])->name('reviews.approve');
    // ==================== КОНЕЦ МАРШРУТОВ ДЛЯ ОТЗЫВОВ ====================
    
    // ==================== ЗАЩИЩЕННЫЕ API МАРШРУТЫ ДЛЯ НОВОСТЕЙ ====================
    // Эти маршруты доступны только авторизованным пользователям
    
    // Создание новости (POST /news)
    Route::post('/news', [NewsController::class, 'store']);
    
    // Обновление новости (PUT /news/{id})
    Route::put('/news/{id}', [NewsController::class, 'update']);
    
    // Удаление новости (DELETE /news/{id})
    Route::delete('/news/{id}', [NewsController::class, 'destroy']);
    
    // Переключение статуса публикации (POST /news/{id}/toggle-publish)
    Route::post('/news/{id}/toggle-publish', [NewsController::class, 'togglePublish']);
    
    // ==================== ЗАВЕРШЕНИЕ ЗАЩИЩЕННЫХ МАРШРУТОВ ====================
});


require __DIR__.'/auth.php';