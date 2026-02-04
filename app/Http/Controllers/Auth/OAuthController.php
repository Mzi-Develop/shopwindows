<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role; // Добавьте эту строку
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class OAuthController extends Controller
{
    /**
     * Перенаправление на Google
     */
    public function redirectToGoogle()
    {
        try {
            Log::info('Redirecting to Google OAuth');
            
            $config = config('services.google');
            Log::info('Google config:', [
                'client_id' => $config['client_id'] ?? 'not set',
                'redirect' => $config['redirect'] ?? 'not set',
            ]);
            
            return Socialite::driver('google')->redirect();
            
        } catch (\Exception $e) {
            Log::error('Google redirect error: ' . $e->getMessage());
            Log::error('Full trace: ' . $e->getTraceAsString());
            return redirect('/register')->with('error', 'Ошибка при перенаправлении на Google: ' . $e->getMessage());
        }
    }

    /**
     * Обработка callback от Google
     */
    public function handleGoogleCallback()
    {
        try {
            Log::info('=== START GOOGLE OAUTH CALLBACK ===');
            
            // Логируем входные параметры
            Log::info('Request query parameters:', [
                'code' => request()->get('code'),
                'error' => request()->get('error'),
                'state' => request()->get('state'),
                'scope' => request()->get('scope'),
            ]);
            
            // Проверим, есть ли ошибка от Google
            if (request()->has('error')) {
                $error = request()->get('error');
                Log::error('Google returned error: ' . $error);
                throw new \Exception('Google returned error: ' . $error);
            }
            
            // Проверим, есть ли код авторизации
            if (!request()->has('code')) {
                Log::error('No authorization code received from Google');
                throw new \Exception('No authorization code received from Google');
            }
            
            Log::info('Getting user from Google...');
            
            // Пробуем получить пользователя
            $googleUser = Socialite::driver('google')->stateless()->user();
            
            Log::info('Successfully got user from Google:', [
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName(),
                'id' => $googleUser->getId(),
                'token' => $googleUser->token ? 'yes' : 'no',
            ]);
            
            // Проверяем, существует ли пользователь
            $user = User::where('email', $googleUser->getEmail())->first();
            
            if ($user) {
                Log::info('User exists, logging in', ['user_id' => $user->id]);
                
                // Обновляем google_id если его нет
                if (empty($user->google_id)) {
                    $user->google_id = $googleUser->getId();
                    $user->save();
                    Log::info('Updated google_id for user');
                }
                
                Auth::login($user);
                
                Log::info('User logged in successfully');
                
                return redirect('/')
                    ->with('success', 'Вы успешно вошли через Google!');
            } else {
                Log::info('Creating new user via Google');
                
                // Получаем роль "user"
                $userRole = Role::where('slug', 'user')->first();
                
                if (!$userRole) {
                    // Если роли нет, создаем ее
                    $userRole = Role::create([
                        'name' => 'Пользователь',
                        'slug' => 'user'
                    ]);
                }
                
                // Проверим, существует ли колонка google_id
                $hasGoogleIdColumn = \Schema::hasColumn('users', 'google_id');
                Log::info('Has google_id column: ' . ($hasGoogleIdColumn ? 'yes' : 'no'));
                
                $userData = [
                    'name' => $googleUser->getName() ?: $googleUser->getEmail(),
                    'email' => $googleUser->getEmail(),
                    'password' => Hash::make(Str::random(16)),
                    'email_verified_at' => now(),
                    'role_id' => $userRole->id, // Добавляем роль
                ];
                
                // Добавляем google_id только если колонка существует
                if ($hasGoogleIdColumn) {
                    $userData['google_id'] = $googleUser->getId();
                }
                
                $user = User::create($userData);
                
                Log::info('New user created', ['user_id' => $user->id]);
                
                Auth::login($user);
                
                return redirect('/')
                    ->with('success', 'Регистрация через Google успешно завершена!');
            }
            
        } catch (\Exception $e) {
            Log::error('=== GOOGLE OAUTH ERROR ===');
            Log::error('Error message: ' . $e->getMessage());
            Log::error('Error code: ' . $e->getCode());
            Log::error('Error file: ' . $e->getFile());
            Log::error('Error line: ' . $e->getLine());
            Log::error('Full trace: ' . $e->getTraceAsString());
            Log::error('=== END ERROR ===');
            
            // Временно показываем детальную ошибку для отладки
            $errorMessage = 'Ошибка авторизации через Google';
            if (config('app.debug')) {
                $errorMessage .= ': ' . $e->getMessage();
            }
            
            return redirect('/register')
                ->with('error', $errorMessage);
        }
    }
    
    /**
     * Перенаправление на Яндекс (используем прямой URL без Socialite)
     */
    public function redirectToYandex()
    {
        try {
            $clientId = config('services.yandex.client_id');
            $redirectUri = config('services.yandex.redirect');
            
            if (!$clientId) {
                throw new \Exception('YANDEX_CLIENT_ID не настроен');
            }
            
            if (!$redirectUri) {
                throw new \Exception('YANDEX_REDIRECT_URI не настроен');
            }
            
            Log::info('Redirecting to Yandex OAuth', [
                'client_id' => $clientId,
                'redirect_uri' => $redirectUri,
            ]);
            
            // Создаем URL для перенаправления на Яндекс OAuth
            $url = "https://oauth.yandex.ru/authorize" .
                   "?response_type=code" .
                   "&client_id=" . $clientId .
                   "&redirect_uri=" . urlencode($redirectUri) .
                   "&scope=login:email+login:info";
            
            Log::info('Yandex redirect URL created');
            
            return redirect($url);
            
        } catch (\Exception $e) {
            Log::error('Yandex redirect error: ' . $e->getMessage());
            return redirect('/register')->with('error', 'Ошибка при перенаправлении на Яндекс: ' . $e->getMessage());
        }
    }

    /**
     * Обработка callback от Яндекс (используем прямые HTTP запросы)
     */
    public function handleYandexCallback()
    {
        try {
            Log::info('=== START YANDEX OAUTH CALLBACK ===');
            
            $code = request()->get('code');
            
            if (!$code) {
                Log::error('No authorization code received from Yandex');
                throw new \Exception('Код авторизации не получен от Яндекс');
            }
            
            Log::info('Received authorization code from Yandex');
            
            $clientId = config('services.yandex.client_id');
            $clientSecret = config('services.yandex.client_secret');
            $redirectUri = config('services.yandex.redirect');
            
            // 1. Получаем токен доступа
            Log::info('Requesting access token from Yandex...');
            
            $tokenResponse = Http::asForm()->post('https://oauth.yandex.ru/token', [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
            ]);
            
            if (!$tokenResponse->successful()) {
                Log::error('Failed to get access token from Yandex', [
                    'status' => $tokenResponse->status(),
                    'body' => $tokenResponse->body(),
                ]);
                throw new \Exception('Ошибка получения токена доступа: ' . $tokenResponse->body());
            }
            
            $tokenData = $tokenResponse->json();
            $accessToken = $tokenData['access_token'];
            
            Log::info('Access token received from Yandex');
            
            // 2. Получаем информацию о пользователе
            Log::info('Requesting user info from Yandex...');
            
            $userResponse = Http::withHeaders([
                'Authorization' => 'OAuth ' . $accessToken,
            ])->get('https://login.yandex.ru/info', [
                'format' => 'json',
            ]);
            
            if (!$userResponse->successful()) {
                Log::error('Failed to get user info from Yandex', [
                    'status' => $userResponse->status(),
                    'body' => $userResponse->body(),
                ]);
                throw new \Exception('Ошибка получения данных пользователя: ' . $userResponse->body());
            }
            
            $yandexUser = $userResponse->json();
            
            Log::info('Successfully got user from Yandex:', [
                'id' => $yandexUser['id'] ?? null,
                'name' => $yandexUser['real_name'] ?? $yandexUser['display_name'] ?? null,
                'email' => $yandexUser['default_email'] ?? null,
                'avatar_id' => $yandexUser['default_avatar_id'] ?? null,
            ]);
            
            // Проверяем email
            if (empty($yandexUser['default_email'])) {
                throw new \Exception('Яндекс не предоставил email');
            }
            
            // Проверяем, существует ли пользователь
            $user = User::where('email', $yandexUser['default_email'])->first();
            
            if ($user) {
                Log::info('User exists, logging in', ['user_id' => $user->id]);
                
                // Обновляем yandex_id если его нет
                if (empty($user->yandex_id)) {
                    $user->yandex_id = $yandexUser['id'];
                    
                    // Обновляем аватар, если есть от Yandex
                    if (!empty($yandexUser['default_avatar_id']) && empty($user->avatar)) {
                        $user->avatar = 'https://avatars.yandex.net/get-yapic/' . $yandexUser['default_avatar_id'] . '/islands-200';
                    }
                    
                    $user->save();
                    Log::info('Updated yandex_id for user');
                }
                
                Auth::login($user);
                
                Log::info('User logged in successfully via Yandex');
                
                return redirect('/')
                    ->with('success', 'Вы успешно вошли через Яндекс ID!');
            } else {
                Log::info('Creating new user via Yandex');
                
                // Получаем роль "user"
                $userRole = Role::where('slug', 'user')->first();
                
                if (!$userRole) {
                    // Если роли нет, создаем ее
                    $userRole = Role::create([
                        'name' => 'Пользователь',
                        'slug' => 'user'
                    ]);
                }
                
                // Генерируем имя
                $name = $yandexUser['real_name'] ?? 
                       $yandexUser['display_name'] ?? 
                       $this->getNameFromEmail($yandexUser['default_email']);
                
                $userData = [
                    'name' => $name,
                    'email' => $yandexUser['default_email'],
                    'password' => Hash::make(Str::random(16)),
                    'yandex_id' => $yandexUser['id'],
                    'email_verified_at' => now(),
                    'role_id' => $userRole->id, // Добавляем роль
                ];
                
                // Добавляем аватар если есть
                if (!empty($yandexUser['default_avatar_id'])) {
                    $userData['avatar'] = 'https://avatars.yandex.net/get-yapic/' . $yandexUser['default_avatar_id'] . '/islands-200';
                }
                
                $user = User::create($userData);
                
                Log::info('New user created via Yandex', ['user_id' => $user->id]);
                
                Auth::login($user);
                
                return redirect('/')
                    ->with('success', 'Регистрация через Яндекс ID успешно завершена!');
            }
            
        } catch (\Exception $e) {
            Log::error('=== YANDEX OAUTH ERROR ===');
            Log::error('Error message: ' . $e->getMessage());
            Log::error('Error code: ' . $e->getCode());
            Log::error('Error file: ' . $e->getFile());
            Log::error('Error line: ' . $e->getLine());
            Log::error('Full trace: ' . $e->getTraceAsString());
            Log::error('=== END ERROR ===');
            
            $errorMessage = 'Ошибка авторизации через Яндекс ID';
            if (config('app.debug')) {
                $errorMessage .= ': ' . $e->getMessage();
            }
            
            return redirect('/register')
                ->with('error', $errorMessage);
        }
    }
    
    /**
     * Извлечение имени из email
     */
    private function getNameFromEmail($email)
    {
        $name = explode('@', $email)[0];
        $name = str_replace('.', ' ', $name);
        $name = ucwords($name);
        return $name;
    }
}