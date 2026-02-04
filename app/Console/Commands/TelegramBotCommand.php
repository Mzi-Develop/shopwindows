<?php

namespace App\Console\Commands;

use App\Models\TelegramUser;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Update;

class TelegramBotCommand extends Command
{
    protected $signature = 'telegram:bot';
    protected $description = 'Запуск Telegram бота для подтверждения регистрации';
    
    protected $telegram;
    protected $userStates = [];
    
    public function __construct()
    {
        parent::__construct();
        $this->telegram = Telegram::bot('mybot');
    }
    
    public function handle()
    {
        $this->info('🚀 Telegram бот запущен...');
        $this->info('Для остановки нажмите Ctrl+C');
        
        $offset = 0;
        
        while (true) {
            try {
                $updates = $this->telegram->getUpdates([
                    'offset' => $offset,
                    'timeout' => 30,
                ]);
                
                foreach ($updates as $update) {
                    $offset = $update->getUpdateId() + 1;
                    $this->handleUpdate($update);
                }
                
                sleep(1);
                
            } catch (\Exception $e) {
                $this->error('Ошибка: ' . $e->getMessage());
                Log::error('Telegram bot error: ' . $e->getMessage());
                sleep(5);
            }
        }
    }
    
    protected function handleUpdate(Update $update)
    {
        $message = $update->getMessage();
        
        if (!$message) {
            return;
        }
        
        $chatId = $message->getChat()->getId();
        $userId = $message->getFrom()->getId();
        $username = $message->getFrom()->getUsername();
        $firstName = $message->getFrom()->getFirstName();
        $lastName = $message->getFrom()->getLastName();
        $text = trim($message->getText());
        
        Log::info("Telegram: Пользователь {$userId} ({$username}) написал: {$text}");
        
        // Проверяем, есть ли у пользователя активный код
        $telegramUser = TelegramUser::where('telegram_id', $userId)->first();
        
        // Если пользователь уже начинал диалог и у него есть email в базе
        if ($telegramUser && $telegramUser->email) {
            // Проверяем, есть ли для этого email код
            $userWithCode = TelegramUser::where('email', $telegramUser->email)
                ->whereNotNull('verification_code')
                ->first();
            
            if ($userWithCode && !$userWithCode->is_verified) {
                // Отправляем код сразу
                $this->sendCodeDirectly($chatId, $userId, $userWithCode, $username, $firstName, $lastName);
                return;
            }
        }
        
        // Обычная логика
        if ($text === '/start') {
            $this->handleStartCommand($chatId, $userId, $username, $firstName, $lastName);
            return;
        }
        
        // Если пользователь в состоянии ожидания email
        if (isset($this->userStates[$userId]) && $this->userStates[$userId] === 'awaiting_email') {
            $this->handleEmailInput($chatId, $userId, $text, $username, $firstName, $lastName);
            return;
        }
        
        // Если пользователь просто что-то пишет
        $this->telegram->sendMessage([
            'chat_id' => $chatId,
            'text' => "Привет! Я бот для подтверждения регистрации на сайте WinPro.\n\n" .
                     "Чтобы получить код подтверждения:\n" .
                     "1. Начните регистрацию на сайте\n" .
                     "2. Введите ваш email здесь\n\n" .
                     "Или отправьте команду /start",
        ]);
    }
    
    protected function sendCodeDirectly($chatId, $userId, $telegramUser, $username, $firstName, $lastName)
    {
        // Проверяем срок действия кода
        if ($telegramUser->code_expires_at && $telegramUser->code_expires_at->isPast()) {
            $this->telegram->sendMessage([
                'chat_id' => $chatId,
                'text' => "❌ Срок действия кода истек.\n\n" .
                         "На сайте нажмите 'Новый код'",
            ]);
            return;
        }
        
        // Обновляем запись с данными Telegram
        $telegramUser->update([
            'telegram_id' => $userId,
            'telegram_username' => $username,
            'telegram_first_name' => $firstName,
            'telegram_last_name' => $lastName,
            'is_verified' => true,
        ]);
        
        // Отправляем код
        $this->telegram->sendMessage([
            'chat_id' => $chatId,
            'text' => "👋 Привет, {$firstName}!\n\n" .
                     "Я вижу, что вы уже начинали регистрацию.\n\n" .
                     "✅ Ваш код подтверждения:\n\n" .
                     "<code>{$telegramUser->verification_code}</code>\n\n" .
                     "Скопируйте и введите его на сайте.\n" .
                     "⏰ Код действителен до: " . 
                     $telegramUser->code_expires_at->format('H:i d.m.Y') . "\n\n" .
                     "Если код не работает, нажмите 'Новый код' на сайте",
            'parse_mode' => 'HTML',
        ]);
        
        Log::info("Код отправлен сразу пользователю {$userId} для email {$telegramUser->email}");
    }
    
    protected function handleStartCommand($chatId, $userId, $username, $firstName, $lastName)
    {
        // Сохраняем информацию о пользователе
        TelegramUser::updateOrCreate(
            ['telegram_id' => $userId],
            [
                'telegram_username' => $username,
                'telegram_first_name' => $firstName,
                'telegram_last_name' => $lastName,
            ]
        );
        
        // Проверяем, есть ли уже код для этого пользователя
        $telegramUser = TelegramUser::where('telegram_id', $userId)
            ->whereNotNull('email')
            ->whereNotNull('verification_code')
            ->where('is_verified', false)
            ->first();
        
        if ($telegramUser) {
            $this->sendCodeDirectly($chatId, $userId, $telegramUser, $username, $firstName, $lastName);
            return;
        }
        
        // Если нет кода, запрашиваем email
        $this->userStates[$userId] = 'awaiting_email';
        
        $this->telegram->sendMessage([
            'chat_id' => $chatId,
            'text' => "👋 Привет, {$firstName}!\n\n" .
                     "Для получения кода подтверждения регистрации на сайте,\n" .
                     "введите email, который вы указали при регистрации:",
        ]);
    }
    
    protected function handleEmailInput($chatId, $userId, $email, $username, $firstName, $lastName)
    {
        // Убираем состояние
        unset($this->userStates[$userId]);
        
        $email = trim($email);
        
        // Простая проверка email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->telegram->sendMessage([
                'chat_id' => $chatId,
                'text' => "❌ Это не похоже на email. Попробуйте еще раз:",
            ]);
            return;
        }
        
        // Ищем код для этого email
        $telegramUser = TelegramUser::where('email', $email)->first();
        
        if (!$telegramUser || !$telegramUser->verification_code) {
            $this->telegram->sendMessage([
                'chat_id' => $chatId,
                'text' => "❌ Регистрация с email {$email} не найдена.\n\n" .
                         "Убедитесь, что:\n" .
                         "1. Вы начали регистрацию на сайте\n" .
                         "2. Вы ввели правильный email\n" .
                         "3. Вы нажали 'Новый код' если прошло больше 15 минут",
            ]);
            return;
        }
        
        // Проверяем срок действия кода
        if ($telegramUser->code_expires_at && $telegramUser->code_expires_at->isPast()) {
            $this->telegram->sendMessage([
                'chat_id' => $chatId,
                'text' => "❌ Срок действия кода истек.\n\n" .
                         "На сайте нажмите 'Новый код' и повторите команду /start",
            ]);
            return;
        }
        
        // Обновляем запись с данными Telegram
        $telegramUser->update([
            'telegram_id' => $userId,
            'telegram_username' => $username,
            'telegram_first_name' => $firstName,
            'telegram_last_name' => $lastName,
            'is_verified' => true,
        ]);
        
        // Отправляем код
        $this->telegram->sendMessage([
            'chat_id' => $chatId,
            'text' => "✅ Отлично! Ваш код подтверждения:\n\n" .
                     "<code>{$telegramUser->verification_code}</code>\n\n" .
                     "Скопируйте и введите его на сайте.\n" .
                     "⏰ Код действителен до: " . 
                     $telegramUser->code_expires_at->format('H:i d.m.Y'),
            'parse_mode' => 'HTML',
        ]);
        
        Log::info("Код отправлен пользователю {$userId} для email {$email}");
    }
}