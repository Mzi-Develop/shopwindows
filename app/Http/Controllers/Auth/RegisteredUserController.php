<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role; // Добавьте эту строку
use App\Models\TelegramUser;
use App\Models\VerificationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Получаем роль "user"
        $userRole = Role::where('slug', 'user')->first();
        
        if (!$userRole) {
            // Если роли нет, создаем ее
            $userRole = Role::create([
                'name' => 'Пользователь',
                'slug' => 'user'
            ]);
        }

        // Генерируем 6-значный код
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        Log::info("Регистрация: {$request->email}, код: {$code}");

        // Сохраняем в сессии ВМЕСТЕ С ID РОЛИ
        $request->session()->put('registration_data', [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $userRole->id, // Сохраняем ID роли
            'verification_code' => $code,
            'verification_expires' => now()->addMinutes(15),
        ]);

        // Сохраняем код для Telegram
        TelegramUser::updateOrCreate(
            ['email' => $request->email],
            [
                'verification_code' => $code,
                'code_expires_at' => now()->addMinutes(15),
                'is_verified' => false
            ]
        );

        return redirect()->route('verification.code.form')
            ->with('status', 'Для завершения регистрации перейдите в Telegram-бота и нажмите /start')
            ->with('email', $request->email);
    }

    public function showVerificationForm(Request $request)
    {
        if (!$request->session()->has('registration_data')) {
            return redirect()->route('register')
                ->with('error', 'Сессия истекла. Пожалуйста, зарегистрируйтесь снова.');
        }

        $registrationData = $request->session()->get('registration_data');
        $telegramUser = TelegramUser::where('email', $registrationData['email'])->first();
        
        return view('auth.verify-code', [
            'is_telegram_verified' => $telegramUser?->is_verified ?? false,
            'telegram_username' => $telegramUser?->telegram_username
        ]);
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $registrationData = $request->session()->get('registration_data');
        
        if (!$registrationData) {
            return redirect()->route('register')
                ->with('error', 'Сессия истекла. Пожалуйста, зарегистрируйтесь снова.');
        }

        $email = $registrationData['email'];
        $inputCode = $request->code;

        // Проверяем через TelegramUser
        $telegramUser = TelegramUser::where('email', $email)->first();

        if ($telegramUser && $telegramUser->is_verified) {
            // Проверяем код
            if ($telegramUser->verification_code !== $inputCode) {
                return back()->withErrors([
                    'code' => 'Неверный код подтверждения.',
                ]);
            }

            if ($telegramUser->code_expires_at && $telegramUser->code_expires_at->isPast()) {
                return back()->withErrors([
                    'code' => 'Срок действия кода истек.',
                ]);
            }

            // Создаем пользователя С РОЛЬЮ
            $user = User::create([
                'name' => $registrationData['name'],
                'email' => $email,
                'password' => $registrationData['password'],
                'role_id' => $registrationData['role_id'], // Добавляем роль
            ]);

            // Очищаем сессию
            $request->session()->forget('registration_data');
            
            // Удаляем использованные коды
            $telegramUser->delete();
            
            // Удаляем из verification_codes
            \App\Models\VerificationCode::where('email', $email)->delete();

            Auth::login($user);

            return redirect()->route('/')
                ->with('success', 'Регистрация успешно завершена!');
        }

        // Старый способ проверки (если используется VerificationCode)
        $verificationCode = \App\Models\VerificationCode::where('email', $email)
            ->where('code', $inputCode)
            ->where('expires_at', '>', now())
            ->first();

        if ($verificationCode) {
            // Создаем пользователя С РОЛЬЮ
            $user = User::create([
                'name' => $registrationData['name'],
                'email' => $email,
                'password' => $registrationData['password'],
                'role_id' => $registrationData['role_id'], // Добавляем роль
            ]);

            // Удаляем использованные коды
            $verificationCode->delete();
            TelegramUser::where('email', $email)->delete();

            // Очищаем сессию
            $request->session()->forget('registration_data');

            Auth::login($user);

            return redirect('/')
                ->with('success', 'Регистрация успешно завершена!');
        }

        return back()->withErrors([
            'code' => 'Неверный или просроченный код подтверждения.',
        ]);
    }

    public function resendCode(Request $request)
    {
        if (RateLimiter::tooManyAttempts('resend-code:'.$request->ip(), 3)) {
            return back()->with('error', 'Слишком много запросов. Подождите 5 минут.');
        }
        
        RateLimiter::hit('resend-code:'.$request->ip(), 300);

        $registrationData = $request->session()->get('registration_data');
        
        if (!$registrationData) {
            return redirect()->route('register')
                ->with('error', 'Сессия истекла. Пожалуйста, зарегистрируйтесь снова.');
        }

        if (User::where('email', $registrationData['email'])->exists()) {
            return redirect()->route('register')
                ->with('error', 'Этот email уже зарегистрирован.');
        }

        // Генерируем новый код
        $newCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Обновляем в сессии
        $request->session()->put('registration_data.verification_code', $newCode);
        $request->session()->put('registration_data.verification_expires', now()->addMinutes(15));

        // Обновляем в базе данных
        TelegramUser::updateOrCreate(
            ['email' => $registrationData['email']],
            [
                'verification_code' => $newCode,
                'code_expires_at' => now()->addMinutes(15),
                'is_verified' => false
            ]
        );

        Log::info("Новый код для {$registrationData['email']}: {$newCode}");

        return back()->with('status', 'Новый код сгенерирован! Перейдите в бота и отправьте команду /start для получения кода.');
    }
}