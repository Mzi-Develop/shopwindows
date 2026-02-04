<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📱 Подтверждение через Telegram | WinPro</title>
    
    <!-- Bootstrap для стилей -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .verification-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            border-top: 5px solid #0088cc;
        }
        
        .telegram-header {
            background: linear-gradient(135deg, #0088cc, #3b82f6);
            padding: 25px;
            text-align: center;
            color: white;
        }
        
        .telegram-icon {
            font-size: 48px;
            margin-bottom: 10px;
            display: inline-block;
            background: rgba(255,255,255,0.2);
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
        }
        
        .email-card {
            background: #f0f9ff;
            border: 2px solid #3b82f6;
            border-radius: 12px;
            padding: 15px;
            margin: 20px;
            position: relative;
        }
        
        .email-card::before {
            content: "📧";
            position: absolute;
            left: -10px;
            top: -10px;
            background: #3b82f6;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }
        
        .step-container {
            padding: 0 20px;
        }
        
        .step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #0088cc;
        }
        
        .step-number {
            background: #0088cc;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .code-inputs {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 25px 0;
            padding: 0 20px;
        }
        
        .code-input {
            width: 50px;
            height: 60px;
            font-size: 28px;
            text-align: center;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            font-weight: bold;
            background: #f8f9fa;
            transition: all 0.3s;
        }
        
        .code-input:focus {
            border-color: #0088cc;
            background: white;
            box-shadow: 0 0 0 3px rgba(0, 136, 204, 0.1);
            outline: none;
        }
        
        .btn-custom {
            border-radius: 10px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s;
            margin: 5px;
        }
        
        .btn-telegram {
            background: #0088cc;
            color: white;
            border: none;
        }
        
        .btn-telegram:hover {
            background: #0077b5;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 136, 204, 0.3);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #0088cc, #3b82f6);
            color: white;
            border: none;
        }
        
        .timer {
            background: #fff3cd;
            color: #856404;
            padding: 10px 15px;
            border-radius: 10px;
            margin: 20px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #ffeaa7;
        }
        
        .bot-link {
            background: #0088cc;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            text-decoration: none;
            display: inline-block;
            margin: 5px 0;
        }
        
        .bot-link:hover {
            background: #0077b5;
            color: white;
            text-decoration: none;
        }
        
        .alert-custom {
            border-radius: 10px;
            margin: 20px;
            border: none;
        }
        
        .telegram-connected {
            background: linear-gradient(135deg, #00b894, #00cec9);
            color: white;
            padding: 15px;
            margin: 20px;
            border-radius: 10px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(0, 184, 148, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(0, 184, 148, 0); }
            100% { box-shadow: 0 0 0 0 rgba(0, 184, 148, 0); }
        }
        
        .instructions {
            background: #f8f9fa;
            padding: 20px;
            margin: 20px;
            border-radius: 10px;
            border: 1px solid #e9ecef;
        }
    </style>
</head>
<body>
    <div class="verification-card">
        <!-- Заголовок -->
        <div class="telegram-header">
            <div class="telegram-icon">
                <i class="fab fa-telegram-plane"></i>
            </div>
            <h3 class="mb-2">Подтверждение через Telegram</h3>
            <p class="mb-0">Завершите регистрацию в несколько шагов</p>
        </div>
        
        <!-- Уведомления -->
        <div class="px-4 pt-4">
            @if(session('status'))
                <div class="alert alert-success alert-custom">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('status') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-custom">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif
        </div>
        
        @php
            $sessionData = session('registration_data', []);
        @endphp
        
        @if($sessionData)
            <!-- Email пользователя -->
            <div class="email-card">
                <small class="text-muted d-block">Ваш email для подтверждения</small>
                <strong class="d-block text-break">{{ $sessionData['email'] }}</strong>
            </div>
            
            <!-- Если Telegram уже подключен -->
            @if($is_telegram_verified ?? false)
                <div class="telegram-connected">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div>
                            <h5 class="mb-1">Telegram подключен!</h5>
                            @if($telegram_username)
                                <p class="mb-0">Ваш Telegram: <strong>@{{ $telegram_username }}</strong></p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- Инструкция -->
            <div class="instructions">
                <h5><i class="fas fa-list-ol me-2 text-primary"></i> Как получить код:</h5>
                
                <div class="step-container mt-3">
                    <div class="step">
                        <div class="step-number">1</div>
                        <div>
                            <strong>Откройте Telegram</strong>
                            <p class="mb-0 text-muted">На телефоне или компьютере</p>
                        </div>
                    </div>
                    
                    <div class="step">
                        <div class="step-number">2</div>
                        <div>
                            <strong>Найдите нашего бота</strong>
                            <p class="mb-0">
                                <a href="https://t.me/@winpro_official_bot" target="_blank" class="bot-link">
                                    <i class="fab fa-telegram-plane me-1"></i> @WinProBot
                                </a>
                            </p>
                        </div>
                    </div>
                    
                    <div class="step">
                        <div class="step-number">3</div>
                        <div>
                            <strong>Получите код</strong>
                            <p class="mb-0 text-muted">Бот пришлет 6-значный код сразу (диалог уже начат)</p>
                        </div>
                    </div>
                    
                    <div class="step">
                        <div class="step-number">4</div>
                        <div>
                            <strong>Введите код ниже</strong>
                            <p class="mb-0 text-muted">Скопируйте код из Telegram и введите его</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Форма ввода кода -->
            <form method="POST" action="{{ route('verification.code.verify') }}" id="verification-form">
                @csrf
                
                <h5 class="px-4 mt-4">
                    <i class="fas fa-key me-2 text-primary"></i>
                    Введите код из Telegram:
                </h5>
                
                <div class="code-inputs">
                    @for($i = 0; $i < 6; $i++)
                        <input 
                            type="text" 
                            name="digit{{ $i }}" 
                            class="code-input" 
                            maxlength="1" 
                            data-index="{{ $i }}"
                            oninput="moveToNext(this)"
                            onkeydown="handleBackspace(event, this)"
                        >
                    @endfor
                </div>
                
                <!-- Скрытое поле для полного кода -->
                <input type="hidden" name="code" id="full-code">
                
                @error('code')
                    <div class="alert alert-danger mx-4 mt-2">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ $message }}
                    </div>
                @enderror
                
                <!-- Таймер -->
                <div class="timer">
                    <i class="fas fa-clock me-2"></i>
                    Код действителен: <span id="countdown">15:00</span>
                </div>
                
                <!-- Кнопки -->
                <div class="px-4 pb-4">
                    <button type="submit" class="btn btn-primary btn-custom w-100 mb-2">
                        <i class="fas fa-check-circle me-2"></i>
                        Подтвердить регистрацию
                    </button>
                    
                    <div class="d-flex">
                        <button type="button" onclick="resendCode()" class="btn btn-outline-secondary btn-custom flex-grow-1 me-2">
                            <i class="fas fa-redo me-2"></i>
                            Новый код
                        </button>
                        
                        <a href="https://t.me/@winpro_official_bot" target="_blank" class="btn btn-telegram btn-custom flex-grow-1">
                            <i class="fab fa-telegram-plane me-2"></i>
                            Открыть Telegram
                        </a>
                    </div>
                </div>
            </form>
            
            <!-- Форма для повторной отправки -->
            <form id="resend-form" action="{{ route('verification.code.resend') }}" method="POST" style="display: none;">
                @csrf
            </form>
        @else
            <!-- Нет данных регистрации -->
            <div class="alert alert-danger mx-4 my-4">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <div>
                    <strong>Данные регистрации не найдены</strong>
                    <p class="mb-0 mt-2">Сессия истекла или вы не начали регистрацию</p>
                </div>
            </div>
            
            <div class="text-center pb-4">
                <a href="{{ route('register') }}" class="btn btn-primary btn-custom">
                    <i class="fas fa-arrow-left me-2"></i>
                    Вернуться к регистрации
                </a>
            </div>
        @endif
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Элементы для ввода кода
        const digitInputs = document.querySelectorAll('.code-input');
        const fullCodeInput = document.getElementById('full-code');
        
        // Функция для перемещения к следующему полю
        function moveToNext(input) {
            const value = input.value.replace(/\D/g, '');
            input.value = value;
            
            // Обновляем полный код
            updateFullCode();
            
            // Перемещаемся к следующему полю
            if (value && input.nextElementSibling && input.nextElementSibling.classList.contains('code-input')) {
                input.nextElementSibling.focus();
            }
            
            // Если ввели все 6 цифр, отправляем форму
            if (document.querySelectorAll('.code-input[value!=""]').length === 6) {
                document.getElementById('verification-form').submit();
            }
        }
        
        // Обработка Backspace
        function handleBackspace(event, input) {
            if (event.key === 'Backspace' && !input.value) {
                if (input.previousElementSibling && input.previousElementSibling.classList.contains('code-input')) {
                    input.previousElementSibling.focus();
                    input.previousElementSibling.value = '';
                    updateFullCode();
                }
            }
        }
        
        // Обновление полного кода
        function updateFullCode() {
            let code = '';
            digitInputs.forEach(input => {
                code += input.value;
            });
            fullCodeInput.value = code;
        }
        
        // Повторная отправка кода
        function resendCode() {
            if (confirm('Отправить новый код подтверждения?')) {
                document.getElementById('resend-form').submit();
            }
        }
        
        // Таймер обратного отсчета
        function startTimer(duration = 900) { // 15 минут = 900 секунд
            let timer = duration;
            const countdownElement = document.getElementById('countdown');
            
            const interval = setInterval(function() {
                const minutes = Math.floor(timer / 60);
                const seconds = timer % 60;
                
                countdownElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                
                if (--timer < 0) {
                    clearInterval(interval);
                    countdownElement.textContent = '00:00';
                    countdownElement.style.color = '#dc3545';
                    
                    // Показать предупреждение
                    const timerElement = document.querySelector('.timer');
                    timerElement.innerHTML = `
                        <div class="alert alert-danger mb-0">
                            <i class="fas fa-clock me-2"></i>
                            Срок действия кода истек. Нажмите "Новый код"
                        </div>
                    `;
                } else if (timer < 300) { // Меньше 5 минут
                    countdownElement.style.color = '#fd7e14';
                }
            }, 1000);
        }
        
        // Автофокус на первом поле при загрузке
        document.addEventListener('DOMContentLoaded', function() {
            if (digitInputs[0]) {
                digitInputs[0].focus();
            }
            
            // Запускаем таймер
            startTimer();
            
            // Автоматический ввод кода из URL (если есть)
            const urlParams = new URLSearchParams(window.location.search);
            const codeParam = urlParams.get('code');
            if (codeParam && codeParam.length === 6) {
                for (let i = 0; i < 6; i++) {
                    if (digitInputs[i]) {
                        digitInputs[i].value = codeParam[i];
                    }
                }
                updateFullCode();
            }
        });
        
        // Предотвращаем ввод не-цифр
        document.addEventListener('keydown', function(event) {
            if (event.target.classList.contains('code-input')) {
                if (!/^\d$/.test(event.key) && 
                    !['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Enter'].includes(event.key)) {
                    event.preventDefault();
                }
            }
        });
    </script>
</body>
</html>