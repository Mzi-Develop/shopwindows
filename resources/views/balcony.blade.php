<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-en="Balconies - WinPro Window Factory" data-ru="Балконы - Оконный завод WinPro">Балконы - Оконный завод WinPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/js/cities.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f9fafb;
            --bg-tertiary: #f3f4f6;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --text-accent: #3b82f6;
            --border-color: #e5e7eb;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            
            --profile-bg: #ffffff;
            --profile-border: #e5e7eb;
            --profile-text: #1f2937;
            --profile-text-secondary: #6b7280;
            --dropdown-bg: #ffffff;
            --dropdown-text: #374151;
            --dropdown-hover: #f3f4f6;
            --dropdown-divider: #e5e7eb;
        }

        .dark {
            --bg-primary: #1f2937;
            --bg-secondary: #111827;
            --bg-tertiary: #374151;
            --text-primary: #f9fafb;
            --text-secondary: #d1d5db;
            --text-accent: #60a5fa;
            --border-color: #4b5563;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
            --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.5), 0 10px 10px -5px rgba(0, 0, 0, 0.4);
            
            --profile-bg: #1f2937;
            --profile-border: #4b5563;
            --profile-text: #f9fafb;
            --profile-text-secondary: #d1d5db;
            --dropdown-bg: #374151;
            --dropdown-text: #e5e7eb;
            --dropdown-hover: #4b5563;
            --dropdown-divider: #4b5563;
        }
button.text-red-600 {
    color: #dc2626 !important;
}

button.text-red-600:hover {
    color: #b91c1c !important;
}
        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            transition: all 0.3s ease;
        }

        /* Swiper слайдер */
        .swiper {
            width: 100%;
            height: 70vh;
        }
        
        .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            overflow: hidden;
        }
        
        .swiper-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }
        
        .swiper-slide > div {
            position: relative;
            z-index: 2;
        }
        
        .swiper-button-next, .swiper-button-prev {
            color: white;
            background: rgba(0, 0, 0, 0.3);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .swiper-button-next:after, .swiper-button-prev:after {
            font-size: 20px;
        }

        .balcony-calculator {
            background: var(--bg-secondary);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .balcony-card {
            background: var(--bg-primary);
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid var(--border-color);
        }

        .balcony-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .balcony-image-container {
            height: 250px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8fafc;
            overflow: hidden;
            position: relative;
        }

        .balcony-card-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .balcony-card:hover .balcony-card-image {
            transform: scale(1.05);
        }

        .order-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .order-modal-content {
            background: var(--bg-primary);
            border-radius: 1rem;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .cookie-banner {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 1rem;
            z-index: 1000;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .cookie-banner.show {
            transform: translateY(0);
        }

        .chat-bot {
            position: fixed;
            bottom: 90px;
            right: 20px;
            z-index: 1000;
        }
        
        .to-top-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .chat-button {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }
        
        .to-top {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }

        .theme-toggle, .language-toggle {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-secondary);
            font-size: 1.2rem;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: all 0.3s ease;
        }
        
        .theme-toggle:hover, .language-toggle:hover {
            background-color: var(--bg-tertiary);
            color: var(--text-accent);
        }

        .city-selector {
            position: relative;
            display: inline-block;
        }
        
        .city-button {
            display: flex;
            align-items: center;
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-secondary);
            font-weight: 500;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            transition: all 0.3s ease;
        }
        
        .city-button:hover {
            background-color: var(--bg-tertiary);
            color: var(--text-accent);
        }

        /* Калькулятор шагов */
        .step-indicator {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #6b7280;
            transition: all 0.3s ease;
        }

        .step-indicator.active {
            background: var(--text-accent);
            color: white;
            transform: scale(1.1);
        }

        .step-indicator.completed {
            background: #10b981;
            color: white;
        }

        .calculator-step {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .calculator-step.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .progress-bar {
            height: 6px;
            background: #e5e7eb;
            border-radius: 3px;
            overflow: hidden;
            margin: 2rem 0;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--text-accent), #2563eb);
            transition: width 0.3s ease;
            width: 0%;
        }

        .option-card {
            border: 2px solid var(--border-color);
            border-radius: 0.75rem;
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: var(--bg-primary);
        }

        .option-card:hover {
            border-color: var(--text-accent);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .option-card.selected {
            border-color: var(--text-accent);
            background: rgba(59, 130, 246, 0.05);
        }

        .result-card {
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border-radius: 1rem;
            padding: 2rem;
            margin-top: 2rem;
        }

        .dark .result-card {
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
        }

        .feature-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            background: var(--bg-secondary);
            border-radius: 9999px;
            font-size: 0.875rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .price-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-weight: 600;
            z-index: 10;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .benefit-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--text-accent), #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 1.5rem;
        }

        .comparison-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--bg-primary);
        }

        .comparison-table th,
        .comparison-table td {
            padding: 1rem;
            border: 1px solid var(--border-color);
            text-align: center;
        }

        .comparison-table th {
            background: var(--bg-secondary);
            font-weight: 600;
        }

        /* Чат-бот */
        .chat-window {
            position: absolute;
            bottom: 70px;
            right: 0;
            width: 350px;
            height: 500px;
            background: var(--bg-primary);
            color: var(--text-primary);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            display: none;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .chat-header {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .chat-body {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .chat-quick-questions {
            padding: 10px 15px;
            border-top: 1px solid var(--border-color);
            background: var(--bg-secondary);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .message {
            max-width: 80%;
            padding: 10px 15px;
            border-radius: 18px;
            margin-bottom: 10px;
            word-wrap: break-word;
        }

        .bot-message {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            align-self: flex-start;
            border-bottom-left-radius: 5px;
        }

        .user-message {
            background: #3b82f6;
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 5px;
        }

        .quick-question {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            border: none;
            padding: 8px 12px;
            border-radius: 18px;
            cursor: pointer;
            text-align: left;
            transition: background 0.2s;
            font-size: 14px;
        }

        .quick-question:hover {
            background: var(--border-color);
        }

        .typing-indicator {
            display: flex;
            align-items: center;
            color: var(--text-secondary);
            font-style: italic;
        }

        .typing-dots {
            display: flex;
            margin-left: 5px;
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--text-secondary);
            margin: 0 2px;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) { animation-delay: -0.32s; }
        .typing-dot:nth-child(2) { animation-delay: -0.16s; }

        @keyframes typing {
            0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
            40% { transform: scale(1); opacity: 1; }
        }

        .chat-input {
            display: flex;
            padding: 15px;
            border-top: 1px solid var(--border-color);
        }

        .chat-input input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            outline: none;
            background: var(--bg-primary);
            color: var(--text-primary);
        }

        .chat-input button {
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            margin-left: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Модальное окно города */
        .city-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .city-modal-content {
            background: var(--bg-primary);
            color: var(--text-primary);
            width: 90%;
            max-width: 500px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .city-modal-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--bg-secondary);
        }

        .city-modal-body {
            padding: 20px;
        }

        .city-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 16px;
            transition: border-color 0.3s;
            background: var(--bg-primary);
            color: var(--text-primary);
        }

        .city-input:focus {
            outline: none;
            border-color: var(--text-accent);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .city-suggestions {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            margin-top: 8px;
            background: var(--bg-primary);
        }

        .city-suggestion {
            padding: 10px 16px;
            cursor: pointer;
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.2s;
            color: var(--text-primary);
        }

        .city-suggestion:hover {
            background-color: var(--bg-tertiary);
        }

        .city-suggestion:last-child {
            border-bottom: none;
        }

        .city-confirm-btn {
            width: 100%;
            background: var(--text-accent);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 16px;
            transition: background-color 0.3s;
        }

        .city-confirm-btn:hover {
            background: #2563eb;
        }

        .city-confirm-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .swiper {
                height: 50vh;
            }
            
            .balcony-calculator {
                padding: 1rem;
            }
            
            .balcony-image-container {
                height: 200px;
            }
            
            .step-indicator {
                width: 30px;
                height: 30px;
            }
        }

        /* Исправления для темной темы */
        .dark .bg-gray-50 {
            background-color: var(--bg-secondary) !important;
        }

        .dark .bg-white {
            background-color: var(--bg-primary) !important;
        }

        .dark .text-gray-900 {
            color: var(--text-primary);
        }

        .dark .text-gray-800 {
            color: var(--text-primary);
        }

        .dark .text-gray-700 {
            color: var(--text-secondary);
        }

        .dark .text-gray-600 {
            color: var(--text-secondary);
        }

        .dark .text-gray-500 {
            color: var(--text-secondary);
        }

        .dark .balcony-calculator {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
        }

        .dark .balcony-card {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
        }

        .dark input,
        .dark select,
        .dark textarea {
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        .dark input:focus,
        .dark select:focus,
        .dark textarea:focus {
            border-color: var(--text-accent);
            background-color: var(--bg-secondary);
        }

        .dark .order-modal-content,
        .dark .city-modal-content {
            background: var(--bg-primary);
            color: var(--text-primary);
        }

        .dark .profile-name {
            color: var(--text-primary) !important;
        }

        .dark .profile-email {
            color: var(--text-secondary) !important;
        }
        
        .dark .option-card {
            background: var(--bg-primary);
            border-color: var(--border-color);
        }
        
        .dark .option-card.selected {
            background: rgba(59, 130, 246, 0.1);
        }
        .line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Улучшение для бейджей */
.badge {
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

/* Улучшение адаптивности */
@media (max-width: 640px) {
    .balcony-card {
        max-width: 100%;
    }
    
    .balcony-image-container {
        height: 200px;
    }
}

/* Flash сообщение */
.flash-message {
    position: fixed;
    top: 100px;
    right: 20px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 15px 25px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 10px;
    transform: translateX(150%);
    transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.flash-message.show {
    transform: translateX(0);
}

.flash-message.hide {
    transform: translateX(150%);
}

.flash-icon {
    font-size: 24px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}
.profile-menu {
            min-width: 200px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid var(--profile-border);
            border-radius: 12px;
            background: var(--profile-bg);
            z-index: 1000;
        }

        .profile-header {
            background-color: var(--profile-bg) !important;
            border-color: var(--profile-border) !important;
        }

        .profile-name {
            color: var(--profile-text) !important;
        }

        .profile-email {
            color: var(--profile-text-secondary) !important;
        }

        .profile-menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            transition: all 0.2s;
            color: var(--profile-text-secondary);
            font-weight: 500;
        }

        .profile-menu-item:hover {
            background: var(--dropdown-hover) !important;
            color: var(--profile-text) !important;
            transform: translateX(3px);
        }

        .dark .profile-menu-item {
            color: var(--profile-text-secondary) !important;
        }

        .dark .profile-menu-item:hover {
            background: var(--bg-tertiary) !important;
            color: var(--profile-text) !important;
        }

        /* Анимации для меню профиля */
        .profile-menu-enter-active,
        .profile-menu-leave-active {
            transition: all 0.3s ease;
            transform-origin: top right;
        }
        
        .profile-menu-enter-from,
        .profile-menu-leave-to {
            opacity: 0;
            transform: scale(0.95) translateY(-10px);
        }
        
        .profile-menu-enter-to,
        .profile-menu-leave-from {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
        
        .chevron-rotate {
            transition: transform 0.3s ease;
        }
        
        .chevron-rotate.open {
            transform: rotate(180deg);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Flash сообщение -->
    <div id="flashMessage" class="flash-message">
        <i class="fas fa-check-circle flash-icon"></i>
        <div>
            <div class="font-bold" id="flashTitle">Сообщение отправлено!</div>
            <div class="text-sm opacity-90" id="flashText">Мы свяжемся с вами в ближайшее время</div>
        </div>
    </div>

    <!-- Cookie Banner -->
    <div id="cookieBanner" class="cookie-banner">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="mb-4 md:mb-0 md:mr-6 text-center md:text-left">
                    <p class="text-sm" id="cookieText">
    <span data-ru="Мы обрабатываем cookie-файлы с целью персонализации сервиса и чтобы пользоваться веб-сайтом было удобнее. Вы можете запретить обработку cookie-файлов в настройках браузера. Пожалуйста, ознакомьтесь с " 
          data-en="We process cookies to personalize the service and make the website more convenient to use. You can disable cookies in your browser settings. Please read our "></span>
    <a href="/politics" class="text-blue-300 hover:text-blue-200 underline">
        <span data-ru="политикой конфиденциальности" data-en="privacy policy"></span>
    </a>
    <span data-ru="." data-en="."></span>
</p>
                </div>
                <div class="flex space-x-3">
                    <button id="acceptCookies" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-300 whitespace-nowrap">
                        <span data-en="Accept" data-ru="Принять">Принять</span>
                    </button>
                    <button id="cancelCookies" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition duration-300 whitespace-nowrap">
                        <span data-en="Cancel" data-ru="Отмена">Отмена</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
        <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div class="flex items-center">
                    <a href="/" class="flex items-center">
                        <div class="text-3xl font-bold text-blue-800">WinPro</div>
                        <div class="ml-3 text-lg text-gray-600" data-en="Window Factory" data-ru="Оконный завод">Оконный завод</div>
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    <button id="languageToggle" class="language-toggle">
                        <i class="fas fa-globe"></i>
                        <span class="ml-1" id="languageText">RU</span>
                    </button>
                
                    <button id="themeToggle" class="theme-toggle">
                        <i class="fas fa-moon" id="themeIcon"></i>
                    </button>
                    
                    <div class="city-selector">
                        <button id="citySelectButton" class="city-button">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            <span id="currentCity">Краснодар</span>
                            <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </button>
                    </div>
                    <div class="flex flex-col text-right">
                        <span class="font-semibold text-lg">+7(989) 850-50-50</span>
                        <span class="text-gray-600 text-sm">okna.zavod.winpro@gmail.com</span>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        @auth
                            <div class="relative" x-data="{ menuOpen: false }" @click.outside="menuOpen = false">
                                <button 
                                    @click="menuOpen = !menuOpen" 
                                    class="flex items-center space-x-3 focus:outline-none hover:bg-gray-50 rounded-lg p-2 transition-colors"
                                >
                                    <!-- Аватар пользователя -->
                                    <div class="relative">
@if(Auth::user()->avatar)
    @php
        if (str_starts_with(Auth::user()->avatar, 'avatar')) {
            $headerAvatarUrl = asset('images/avatars/' . Auth::user()->avatar);
        } else {
            $headerAvatarUrl = asset('images/customavatars/' . Auth::user()->avatar);
        }
    @endphp
    <img id="user-avatar-header" 
         src="{{ $headerAvatarUrl }}" 
         alt="{{ Auth::user()->name }}" 
         class="w-10 h-10 rounded-full object-cover border-2 border-blue-500"
         onerror="this.onerror=null; this.style.display='none'; document.getElementById('user-initials-header').style.display='flex';">
    <div id="user-initials-header" class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-lg border-2 border-blue-500" style="display: none;">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
    </div>
@else
    <div id="user-initials-header" class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-lg border-2 border-blue-500">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
    </div>
@endif
                                        <!-- Индикатор онлайн -->
                                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
                                    </div>
                                    <div class="flex flex-col items-start">
                                        <span id="user-name-header" class="font-medium text-gray-900 profile-name">{{ Auth::user()->name }}</span>
                                        <span class="text-xs text-gray-500" data-en="Online" data-ru="Онлайн">Онлайн</span>
                                    </div>
                                    <i class="fas fa-chevron-down text-gray-400 chevron-rotate transition-transform duration-300" :class="{ 'open': menuOpen }"></i>
                                </button>
                                
                                <!-- Выпадающее меню с анимацией -->
                                <div 
                                    x-show="menuOpen"
                                    x-transition:enter="profile-menu-enter-active"
                                    x-transition:enter-start="profile-menu-enter-from"
                                    x-transition:enter-end="profile-menu-enter-to"
                                    x-transition:leave="profile-menu-leave-active"
                                    x-transition:leave-start="profile-menu-leave-from"
                                    x-transition:leave-end="profile-menu-leave-to"
                                    class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl py-2 z-50 border border-gray-200 profile-menu"
                                    style="display: none;"
                                >
                                    <div class="px-4 py-3 border-b border-gray-200 profile-header">
                                        <p id="user-name-dropdown" class="font-semibold text-gray-900 profile-name">{{ Auth::user()->name }}</p>
                                        <p id="user-email-dropdown" class="text-sm text-gray-500 truncate profile-email">{{ Auth::user()->email }}</p>
                                    </div>
                                    
                                    <a href="{{ route('profile.edit') }}" class="profile-menu-item" data-en="Edit Profile" data-ru="Редактировать профиль">
                                        <i class="fas fa-user-edit mr-3 text-green-500"></i>
                                        <span>Редактировать профиль</span>
                                    </a>
                                    
                                    <div class="border-t border-gray-200 my-2"></div>
                                    
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="profile-menu-item text-red-600 hover:text-red-700 w-full text-left" data-en="Logout" data-ru="Выйти из аккаунта">
                                            <i class="fas fa-sign-out-alt mr-3"></i>
                                            <span>Выйти из аккаунта</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <!-- Кнопки для гостей -->
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium px-3 py-2 rounded-lg hover:bg-blue-50 transition-all duration-200" data-en="Login" data-ru="Вход">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                <span>Вход</span>
                            </a>
                            <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-5 py-2.5 rounded-lg hover:from-blue-700 hover:to-blue-800 font-medium transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5" data-en="Register" data-ru="Регистрация">
                                <i class="fas fa-user-plus mr-2"></i>
                                <span>Регистрация</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <nav class="flex flex-wrap justify-center gap-6 py-6 border-t border-gray-200">
                <a href="{{ route('about') }}" class="text-gray-800 hover:text-blue-600 font-medium whitespace-nowrap" data-en="About us" data-ru="О нас">О нас</a>
                <a href="{{ route('windows') }}" class="text-gray-800 hover:text-blue-600 font-medium whitespace-nowrap" data-en="Windows" data-ru="Окна">Окна</a>
                <a href="{{ route('doors') }}" class="text-gray-800 hover:text-blue-600 font-medium whitespace-nowrap" data-en="Doors" data-ru="Двери">Двери</a>
                <a href="{{ route('balcony') }}" class="text-gray-800 hover:text-blue-600 font-medium whitespace-nowrap" data-en="Balconies" data-ru="Балконы">Балконы</a>
                <a href="{{ route('aluminum') }}" class="text-gray-800 hover:text-blue-600 font-medium whitespace-nowrap" data-en="Aluminum" data-ru="Алюминиевые конструкции">Алюминиевые конструкции</a>
                <a href="{{ route('glass') }}" class="text-gray-800 hover:text-blue-600 font-medium whitespace-nowrap" data-en="Glass" data-ru="Стеклопакеты">Стеклопакеты</a>
                <a href="{{ route('accessories') }}" class="text-gray-800 hover:text-blue-600 font-medium whitespace-nowrap" data-en="Accesories" data-ru="Аксессуары">Аксессуары</a>
                <a href="{{ route('delivery') }}" class="text-gray-800 hover:text-blue-600 font-medium whitespace-nowrap" data-en="Delivery" data-ru="Доставка">Доставка</a>
                <a href="{{ route('contact') }}" class="text-gray-800 hover:text-blue-600 font-medium whitespace-nowrap" data-en="Contacts" data-ru="Контакты">Контакты</a>
            </nav>
        </div>
    </header>

    <!-- Hero Slider -->
    <section class="relative overflow-hidden">
        <div class="swiper">
            <div class="swiper-wrapper">
                <!-- Слайд 1: Холодное остекление -->
                <div class="swiper-slide" style="background-image: url('/images/balconies/cold.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6 text-white" data-en="Cold Glazing" data-ru="Холодное остекление">Холодное остекление</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90 text-white" data-en="Affordable protection from rain and dust" data-ru="Доступная защита от дождя и пыли">Доступная защита от дождя и пыли</p>
                        <a href="#balcony-calculator" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="Calculate" data-ru="Рассчитать">Рассчитать</a>
                    </div>
                </div>
                
                <!-- Слайд 2: Теплое остекление -->
                <div class="swiper-slide" style="background-image: url('/images/balconies/warm.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6 text-white" data-en="Warm Glazing" data-ru="Теплое остекление">Теплое остекление</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90 text-white" data-en="Additional living space with heating" data-ru="Дополнительная жилая площадь с отоплением">Дополнительная жилая площадь с отоплением</p>
                        <a href="#balcony-calculator" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="Calculate" data-ru="Рассчитать">Рассчитать</a>
                    </div>
                </div>
                
                <!-- Слайд 3: Панорамное остекление -->
                <div class="swiper-slide" style="background-image: url('/images/balconies/panoramic.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6 text-white" data-en="Panoramic Glazing" data-ru="Панорамное остекление">Панорамное остекление</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90 text-white" data-en="Maximum light and spectacular view" data-ru="Максимум света и эффектный вид">Максимум света и эффектный вид</p>
                        <a href="#balcony-calculator" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="Calculate" data-ru="Рассчитать">Рассчитать</a>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <!-- Блок преимуществ -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4" data-en="Why choose our balconies?" data-ru="Почему выбирают наши балконы?">Почему выбирают наши балконы?</h2>
            <p class="text-xl text-center text-gray-600 mb-16" data-en="5 key advantages" data-ru="5 ключевых преимуществ">5 ключевых преимуществ</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
                <div class="text-center">
                    <div class="benefit-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="10 year warranty" data-ru="Гарантия 10 лет">Гарантия 10 лет</h3>
                    <p class="text-gray-600" data-en="Guarantee for all structures" data-ru="На все конструкции">На все конструкции</p>
                </div>
                
                <div class="text-center">
                    <div class="benefit-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="Installation in 1 day" data-ru="Установка за 1 день">Установка за 1 день</h3>
                    <p class="text-gray-600" data-en="Without dirt and noise" data-ru="Без грязи и шума">Без грязи и шума</p>
                </div>
                
                <div class="text-center">
                    <div class="benefit-icon">
                        <i class="fas fa-snowflake"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="All-season" data-ru="Всесезонность">Всесезонность</h3>
                    <p class="text-gray-600" data-en="-30°C to +50°C" data-ru="От -30°C до +50°C">От -30°C до +50°C</p>
                </div>
                
                <div class="text-center">
                    <div class="benefit-icon">
                        <i class="fas fa-paint-roller"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="Any colors" data-ru="Любые цвета">Любые цвета</h3>
                    <p class="text-gray-600" data-en="Over 200 color options" data-ru="Более 200 вариантов">Более 200 вариантов</p>
                </div>
                
                <div class="text-center">
                    <div class="benefit-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="European quality" data-ru="Европейское качество">Европейское качество</h3>
                    <p class="text-gray-600" data-en="German and Austrian profiles" data-ru="Немецкие и австрийские профили">Немецкие и австрийские профили</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Калькулятор балкона -->
    <section id="balcony-calculator" class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4" data-en="Balcony Calculator" data-ru="Калькулятор балкона">Калькулятор балкона</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Calculate cost in 3 steps" data-ru="Рассчитайте стоимость за 3 шага">Рассчитайте стоимость за 3 шага</p>
            
            <!-- Шаги -->
            <div class="flex justify-center mb-12">
                <div class="flex items-center space-x-8">
                    <div class="flex flex-col items-center">
                        <div class="step-indicator active" id="step1">1</div>
                        <span class="mt-2 text-sm font-medium" data-en="Type" data-ru="Тип">Тип</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-300"></div>
                    <div class="flex flex-col items-center">
                        <div class="step-indicator" id="step2">2</div>
                        <span class="mt-2 text-sm font-medium" data-en="Size" data-ru="Размер">Размер</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-300"></div>
                    <div class="flex flex-col items-center">
                        <div class="step-indicator" id="step3">3</div>
                        <span class="mt-2 text-sm font-medium" data-en="Options" data-ru="Опции">Опции</span>
                    </div>
                </div>
            </div>

            <!-- Прогресс бар -->
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill" style="width: 33%"></div>
            </div>

            <!-- Шаг 1: Выбор типа -->
            <div class="calculator-step active" id="step1-content">
                <h3 class="text-2xl font-bold mb-6" data-en="Select balcony type" data-ru="Выберите тип балкона">Выберите тип балкона</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="option-card" data-type="cold" data-price="2900">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-snowflake text-blue-500 text-2xl mr-3"></i>
                            <div>
                                <h4 class="font-bold text-lg" data-en="Cold glazing" data-ru="Холодное остекление">Холодное остекление</h4>
                                <p class="text-gray-600 text-sm">от 2 900 ₽/м²</p>
                            </div>
                        </div>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span data-en="Aluminum profile" data-ru="Алюминиевый профиль">Алюминиевый профиль</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span data-en="Protection from rain" data-ru="Защита от дождя">Защита от дождя</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span data-en="No heating" data-ru="Без отопления">Без отопления</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="option-card" data-type="warm" data-price="5900">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-fire text-red-500 text-2xl mr-3"></i>
                            <div>
                                <h4 class="font-bold text-lg" data-en="Warm glazing" data-ru="Теплое остекление">Теплое остекление</h4>
                                <p class="text-gray-600 text-sm">от 5 900 ₽/м²</p>
                            </div>
                        </div>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span data-en="PVC profile" data-ru="ПВХ профиль">ПВХ профиль</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span data-en="Double glazing" data-ru="Двойной стеклопакет">Двойной стеклопакет</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span data-en="With heating" data-ru="С отоплением">С отоплением</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="option-card" data-type="panoramic" data-price="8900">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-expand-alt text-purple-500 text-2xl mr-3"></i>
                            <div>
                                <h4 class="font-bold text-lg" data-en="Panoramic glazing" data-ru="Панорамное остекление">Панорамное остекление</h4>
                                <p class="text-gray-600 text-sm">от 8 900 ₽/м²</p>
                            </div>
                        </div>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span data-en="Aluminum/PVC profile" data-ru="Алюминий/ПВХ профиль">Алюминий/ПВХ профиль</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span data-en="Triple glazing" data-ru="Тройной стеклопакет">Тройной стеклопакет</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span data-en="Maximum light" data-ru="Максимум света">Максимум света</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <button class="mt-8 w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300" onclick="nextStep()" data-en="Next: Size" data-ru="Далее: Размер">
                    Далее: Размер
                </button>
            </div>

            <!-- Шаг 2: Размеры -->
            <div class="calculator-step" id="step2-content">
                <h3 class="text-2xl font-bold mb-6" data-en="Enter balcony dimensions" data-ru="Введите размеры балкона">Введите размеры балкона</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Length, m" data-ru="Длина, м">Длина, м</label>
                        <input type="number" id="balcony-length" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="3" min="1" max="10" step="0.1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Width, m" data-ru="Ширина, м">Ширина, м</label>
                        <input type="number" id="balcony-width" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="1.2" min="0.5" max="3" step="0.1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Height, m" data-ru="Высота, м">Высота, м</label>
                        <input type="number" id="balcony-height" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="2.5" min="2" max="4" step="0.1">
                    </div>
                </div>
                
                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Number of sides" data-ru="Количество сторон">Количество сторон</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer">
                            <input type="radio" name="sides" value="1" class="mr-3" checked>
                            <div>
                                <span class="font-medium" data-en="One side" data-ru="Одна сторона">Одна сторона</span>
                                <p class="text-sm text-gray-600" data-en="Standard balcony" data-ru="Стандартный балкон">Стандартный балкон</p>
                            </div>
                        </label>
                        <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer">
                            <input type="radio" name="sides" value="2" class="mr-3">
                            <div>
                                <span class="font-medium" data-en="Two sides" data-ru="Две стороны">Две стороны</span>
                                <p class="text-sm text-gray-600" data-en="Corner balcony" data-ru="Угловой балкон">Угловой балкон</p>
                            </div>
                        </label>
                    </div>
                </div>
                
                <div class="flex justify-between">
                    <button class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-300" onclick="prevStep()" data-en="Back" data-ru="Назад">
                        Назад
                    </button>
                    <button class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition duration-300" onclick="nextStep()" data-en="Next: Options" data-ru="Далее: Опции">
                        Далее: Опции
                    </button>
                </div>
            </div>

            <!-- Шаг 3: Дополнительные опции -->
            <div class="calculator-step" id="step3-content">
                <h3 class="text-2xl font-bold mb-6" data-en="Additional options" data-ru="Дополнительные опции">Дополнительные опции</h3>
                
                <div class="space-y-4 mb-8">
                    <label class="flex items-center justify-between p-4 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <div class="flex items-center">
                            <input type="checkbox" id="option-roof" class="mr-3" data-price="15000">
                            <div>
                                <span class="font-medium" data-en="Roof" data-ru="Кровля">Крыша</span>
                                <p class="text-sm text-gray-600" data-en="Protection from precipitation" data-ru="Защита от осадков">Защита от осадков</p>
                            </div>
                        </div>
                        <span class="font-semibold">15 000 ₽</span>
                    </label>
                    
                    <label class="flex items-center justify-between p-4 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <div class="flex items-center">
                            <input type="checkbox" id="option-floor" class="mr-3" data-price="12000">
                            <div>
                                <span class="font-medium" data-en="Floor finishing" data-ru="Отделка пола">Отделка пола</span>
                                <p class="text-sm text-gray-600" data-en="Laminate or tile" data-ru="Ламинат или плитка">Ламинат или плитка</p>
                            </div>
                        </div>
                        <span class="font-semibold">12 000 ₽</span>
                    </label>
                    
                    <label class="flex items-center justify-between p-4 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <div class="flex items-center">
                            <input type="checkbox" id="option-walls" class="mr-3" data-price="18000">
                            <div>
                                <span class="font-medium" data-en="Wall finishing" data-ru="Отделка стен">Отделка стен</span>
                                <p class="text-sm text-gray-600" data-en="Plastic panels" data-ru="Панели ПВХ">Панели ПВХ</p>
                            </div>
                        </div>
                        <span class="font-semibold">18 000 ₽</span>
                    </label>
                    
                    <label class="flex items-center justify-between p-4 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <div class="flex items-center">
                            <input type="checkbox" id="option-electricity" class="mr-3" data-price="8000">
                            <div>
                                <span class="font-medium" data-en="Electricity" data-ru="Электрика">Электрика</span>
                                <p class="text-sm text-gray-600" data-en="Sockets and lighting" data-ru="Розетки и освещение">Розетки и освещение</p>
                            </div>
                        </div>
                        <span class="font-semibold">8 000 ₽</span>
                    </label>
                </div>
                
                <div class="flex justify-between">
                    <button class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-300" onclick="prevStep()" data-en="Back" data-ru="Назад">
                        Назад
                    </button>
                    <button class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition duration-300" onclick="calculateTotal()" data-en="Calculate" data-ru="Рассчитать">
                        Рассчитать
                    </button>
                </div>
            </div>

            <!-- Результат -->
            <div id="calculation-result" class="hidden">
                <div class="result-card">
                    <h3 class="text-2xl font-bold mb-6" data-en="Calculation Result" data-ru="Результат расчета">Результат расчета</h3>
                    
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-gray-600" data-en="Balcony type" data-ru="Тип балкона">Тип балкона:</p>
                            <p class="font-semibold" id="result-type"></p>
                        </div>
                        <div>
                            <p class="text-gray-600" data-en="Area" data-ru="Площадь">Площадь:</p>
                            <p class="font-semibold" id="result-area"></p>
                        </div>
                        <div>
                            <p class="text-gray-600" data-en="Basic cost" data-ru="Базовая стоимость">Базовая стоимость:</p>
                            <p class="font-semibold" id="result-base"></p>
                        </div>
                        <div>
                            <p class="text-gray-600" data-en="Additional options" data-ru="Дополнительные опции">Дополнительные опции:</p>
                            <p class="font-semibold" id="result-options"></p>
                        </div>
                    </div>
                    
                    <div class="border-t pt-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-600" data-en="Total cost" data-ru="Итоговая стоимость">Итоговая стоимость:</p>
                                <p class="text-3xl font-bold" id="result-total"></p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm" data-en="Installation included" data-ru="С установкой">С установкой</p>
                                <p class="text-gray-600 text-sm" data-en="Materials included" data-ru="Материалы включены">Материалы включены</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 grid grid-cols-2 gap-4">
                        <button class="py-3 border border-blue-600 text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition duration-300" onclick="startNewCalculation()" data-en="New calculation" data-ru="Новый расчет">
                            Новый расчет
                        </button>
                        <button class="py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition duration-300" onclick="openOrderModal()" data-en="Order measurement" data-ru="Заказать замер">
                            Заказать замер
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Сравнение типов -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4" data-en="Comparison of Types" data-ru="Сравнение типов">Сравнение типов</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Choose based on your needs" data-ru="Выбирайте по своим потребностям">Выбирайте по своим потребностям</p>
            
            <div class="overflow-x-auto">
                <table class="comparison-table">
                    <thead>
                        <tr>
                            <th data-en="Parameter" data-ru="Параметр">Параметр</th>
                            <th data-en="Cold glazing" data-ru="Холодное">Холодное</th>
                            <th data-en="Warm glazing" data-ru="Теплое">Теплое</th>
                            <th data-en="Panoramic" data-ru="Панорамное">Панорамное</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td data-en="Profile material" data-ru="Материал профиля">Материал профиля</td>
                            <td data-en="Aluminum" data-ru="Алюминий">Алюминий</td>
                            <td data-en="PVC" data-ru="ПВХ">ПВХ</td>
                            <td data-en="Aluminum/PVC" data-ru="Алюминий/ПВХ">Алюминий/ПВХ</td>
                        </tr>
                        <tr>
                            <td data-en="Glass unit" data-ru="Стеклопакет">Стеклопакет</td>
                            <td data-en="Single" data-ru="Одинарный">Одинарный</td>
                            <td data-en="Double" data-ru="Двойной">Двойной</td>
                            <td data-en="Triple" data-ru="Тройной">Тройной</td>
                        </tr>
                        <tr>
                            <td data-en="Thermal insulation" data-ru="Теплоизоляция">Теплоизоляция</td>
                            <td><i class="fas fa-times text-red-500"></i></td>
                            <td><i class="fas fa-check text-green-500"></i></td>
                            <td><i class="fas fa-check text-green-500"></i></td>
                        </tr>
                        <tr>
                            <td data-en="Sound insulation" data-ru="Шумоизоляция">Шумоизоляция</td>
                            <td><i class="fas fa-times text-red-500"></i></td>
                            <td><i class="fas fa-check text-green-500"></i></td>
                            <td><i class="fas fa-check text-green-500"></i></td>
                        </tr>
                        <tr>
                            <td data-en="Price per m²" data-ru="Цена за м²">Цена за м²</td>
                            <td>2 900 ₽</td>
                            <td>5 900 ₽</td>
                            <td>8 900 ₽</td>
                        </tr>
                        <tr>
                            <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                            <td>5 лет</td>
                            <td>10 лет</td>
                            <td>10 лет</td>
                        </tr>
                        <tr>
                            <td data-en="Installation time" data-ru="Срок монтажа">Срок монтажа</td>
                            <td data-en="1 day" data-ru="1 день">1 день</td>
                            <td data-en="2-3 days" data-ru="2-3 дня">2-3 дня</td>
                            <td data-en="3-5 days" data-ru="3-5 дней">3-5 дней</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Дополнительные услуги -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4" data-en="Additional Services" data-ru="Дополнительные услуги">Дополнительные услуги</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Complete your balcony" data-ru="Дополните ваш балкон">Дополните ваш балкон</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center p-6 border border-gray-200 rounded-lg hover:border-blue-300 hover:shadow-lg transition duration-300">
                    <div class="w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-home text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="Finishing" data-ru="Отделка">Отделка</h3>
                    <p class="text-gray-600 mb-4" data-en="Walls, floor, ceiling" data-ru="Стены, пол, потолок">Стены, пол, потолок</p>
                    <p class="font-bold">от 15 000 ₽</p>
                </div>
                
                <div class="text-center p-6 border border-gray-200 rounded-lg hover:border-blue-300 hover:shadow-lg transition duration-300">
                    <div class="w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-plug text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="Electricity" data-ru="Электрика">Электрика</h3>
                    <p class="text-gray-600 mb-4" data-en="Sockets, lighting" data-ru="Розетки, освещение">Розетки, освещение</p>
                    <p class="font-bold">от 8 000 ₽</p>
                </div>
                
                <div class="text-center p-6 border border-gray-200 rounded-lg hover:border-blue-300 hover:shadow-lg transition duration-300">
                    <div class="w-16 h-16 mx-auto mb-4 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-vector-square text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="Extensions" data-ru="Выносы">Выносы</h3>
                    <p class="text-gray-600 mb-4" data-en="Increase the area" data-ru="Увеличение площади">Увеличение площади</p>
                    <p class="font-bold">от 20 000 ₽</p>
                </div>
                
                <div class="text-center p-6 border border-gray-200 rounded-lg hover:border-blue-300 hover:shadow-lg transition duration-300">
                    <div class="w-16 h-16 mx-auto mb-4 bg-purple-100 rounded-full flex items-center justify-content: center;">
                        <i class="fas fa-sun text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="Sun protection" data-ru="Защита от солнца">Защита от солнца</h3>
                    <p class="text-gray-600 mb-4" data-en="Blinds, tinting" data-ru="Жалюзи, тонировка">Жалюзи, тонировка</p>
                    <p class="font-bold">от 5 000 ₽</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Форма обратного звонка -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4" data-en="Request a Call Back" data-ru="Заказать обратный звонок">Заказать обратный звонок</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Leave your details and our manager will contact you within 15 minutes" data-ru="Оставьте свои данные и наш менеджер свяжется с вами в течение 15 минут">
                Оставьте свои данные и наш менеджер свяжется с вами в течение 15 минут
            </p>
            
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 shadow-lg">
                <form id="callbackForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="callback-name" data-en="Your Name" data-ru="Ваше имя">Ваше имя</label>
                            <input type="text" id="callback-name" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" placeholder="Иван Иванов" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="callback-phone" data-en="Phone Number" data-ru="Номер телефона">Номер телефона</label>
                            <input type="tel" id="callback-phone" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" placeholder="+7 (900) 123-45-67" required>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2" for="callback-message" data-en="Your Message" data-ru="Ваше сообщение">Ваше сообщение</label>
                        <textarea id="callback-message" name="message" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" placeholder="Расскажите о вашем проекте или задайте вопрос"></textarea>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" id="callback-agree" name="agree" class="h-4 w-4 text-blue-600 border-gray-300 rounded" required>
                        <label for="callback-agree" class="ml-2 text-sm text-gray-600" data-en="I agree to the processing of personal data" data-ru="Я согласен на обработку персональных данных">
                            Я согласен на обработку персональных данных
                        </label>
                    </div>
                    
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 rounded-lg font-semibold text-lg hover:from-blue-700 hover:to-indigo-700 transition duration-300 transform hover:-translate-y-1 shadow-lg" data-en="Request Call Back" data-ru="Заказать звонок">
                        Заказать звонок
                    </button>
                </form>
            </div>
        </div>
    </section>
    <!-- Footer -->
<footer id="contacts" class="bg-gray-900 text-white mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
            <div class="md:col-span-2">
                <h3 class="text-xl font-bold mb-6" data-en="Contacts" data-ru="Контакты">Контакты</h3>
                <p class="mb-3 text-lg font-semibold">+7(989) 850-50-50</p>
                <p class="mb-4 text-blue-300">okna.zavod.winpro@gmail.com</p>
                <p class="text-gray-400 mb-6" data-en="Daily from 9:00 to 20:00" data-ru="Ежедневно с 9:00 до 20:00">Ежедневно с 9:00 до 20:00</p>
                
                <div class="mt-6">
                    <h4 class="text-lg font-semibold mb-4" data-en="We are in social networks" data-ru="Мы в соцсетях">Мы в соцсетях</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-blue-300 hover:text-white transition duration-300">
                            <i class="fab fa-vk text-2xl"></i>
                        </a>
                        <a href="#" class="text-blue-300 hover:text-white transition duration-300">
                            <i class="fab fa-telegram text-2xl"></i>
                        </a>
                        <a href="#" class="text-blue-300 hover:text-white transition duration-300">
                            <i class="fab fa-whatsapp text-2xl"></i>
                        </a>
                        <a href="#" class="text-blue-300 hover:text-white transition duration-300">
                            <i class="fab fa-youtube text-2xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div>
                <h3 class="text-xl font-bold mb-6" data-en="About us" data-ru="О нас">О нас</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('about') }}" class="hover:text-blue-300 transition duration-300" data-en="About company" data-ru="О компании">О компании</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-blue-300 transition duration-300" data-en="Advantages" data-ru="Преимущества">Преимущества</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-blue-300 transition duration-300" data-en="Our works" data-ru="Наши работы">Наши работы</a></li>
                    <li><a href="{{ route('reviews') }}" class="hover:text-blue-300 transition duration-300" data-en="Reviews" data-ru="Отзывы">Отзывы</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-blue-300 transition duration-300" data-en="Contacts" data-ru="Контакты">Контакты</a></li>
                </ul>
            </div>
            
            <div>
                <h3 class="text-xl font-bold mb-6" data-en="Products" data-ru="Продукция">Продукция</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('windows') }}" class="hover:text-blue-300 transition duration-300" data-en="Windows" data-ru="Окна">Окна</a></li>
                    <li><a href="{{ route('doors') }}" class="hover:text-blue-300 transition duration-300" data-en="Doors" data-ru="Двери">Двери</a></li>
                    <li><a href="{{ route('balcony') }}" class="hover:text-blue-300 transition duration-300" data-en="Balconies" data-ru="Балконы">Балконы</a></li>
                    <li><a href="{{ route('aluminum') }}" class="hover:text-blue-300 transition duration-300" data-en="Aluminum structures" data-ru="Алюминиевые конструкции">Алюминиевые конструкции</a></li>
                    <li><a href="{{ route('glass') }}" class="hover:text-blue-300 transition duration-300" data-en="Glass units" data-ru="Стеклопакеты">Стеклопакеты</a></li>
                    <li><a href="{{ route('accessories') }}" class="hover:text-blue-300 transition duration-300" data-en="Accessories" data-ru="Аксессуары">Аксессуары</a></li>
                </ul>
            </div>
            
            <div>
                <h3 class="text-xl font-bold mb-6" data-en="Services" data-ru="Услуги">Услуги</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('vacancy') }}" class="hover:text-blue-300 transition duration-300" data-en="Vacancy" data-ru="Вакансии">Вакансии</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-blue-300 transition duration-300" data-en="News" data-ru="Новости">Новости</a></li>
                   <li><a href="{{ route('reviews') }}" class="hover:text-blue-300 transition duration-300" data-en="Reviews" data-ru="Отзывы">Отзывы</a></li>
                    <li><a href="{{ route('politics') }}" class="hover:text-blue-300 transition duration-300" data-en="Privacy Policy" data-ru="Политика конфиденциальности">Политика конфиденциальности</a></li>
                </ul>
            </div>
        </div>            

        <div class="border-t border-gray-700 mt-12 pt-8 text-center">
            <p class="text-lg" data-en="&copy; 2014-2024 «WinPro Window Factory». All rights reserved." data-ru="&copy; 2014-2024 «Оконный завод WinPro». Все права защищены.">&copy; 2014-2024 «Оконный завод WinPro». Все права защищены.</p>
            <p class="mt-2 text-gray-400" data-en="Manufacturer of plastic windows and aluminum structures" data-ru="Производитель пластиковых окон и алюминиевых конструкций">Производитель пластиковых окон и алюминиевых конструкций</p>
            
        </div>
    </div>
</footer>

    <!-- Модальное окно для заказа -->
    <div class="order-modal" id="orderModal">
        <div class="order-modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold" data-en="Order Balcony" data-ru="Заказ балкона">Заказ балкона</h3>
                <button id="closeOrderModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="orderForm" class="space-y-4">
                <input type="hidden" id="orderProduct" name="product">
                <input type="hidden" id="orderPrice" name="price">
                
                <div>
                    <label for="orderName" class="block text-sm font-medium text-gray-700 mb-1" data-en="Your name" data-ru="Ваше имя">Ваше имя</label>
                    <input type="text" id="orderName" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                </div>
                
                <div>
                    <label for="orderPhone" class="block text-sm font-medium text-gray-700 mb-1" data-en="Phone" data-ru="Телефон">Телефон</label>
                    <input type="tel" id="orderPhone" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                </div>
                
                <div>
                    <label for="orderEmail" class="block text-sm font-medium text-gray-700 mb-1" data-en="Email" data-ru="Email">Email</label>
                    <input type="email" id="orderEmail" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
                
                <div>
                    <label for="orderAddress" class="block text-sm font-medium text-gray-700 mb-1" data-en="Delivery address" data-ru="Адрес доставки">Адрес доставки</label>
                    <input type="text" id="orderAddress" name="address" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
                
                <div>
                    <label for="orderComment" class="block text-sm font-medium text-gray-700 mb-1" data-en="Comment" data-ru="Комментарий">Комментарий</label>
                    <textarea id="orderComment" name="comment" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>
                </div>
                
                <div id="orderSummary" class="bg-gray-50 p-4 rounded-lg">
                    <div class="flex justify-between mb-2">
                        <span data-en="Product:" data-ru="Товар:">Товар:</span>
                        <span id="orderProductName" class="font-semibold"></span>
                    </div>
                    <div class="flex justify-between">
                        <span data-en="Price:" data-ru="Цена:">Цена:</span>
                        <span id="orderProductPrice" class="font-semibold"></span>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300" data-en="Submit Order" data-ru="Оформить заказ">
                    Оформить заказ
                </button>
            </form>
        </div>
    </div>

    <!-- Кнопка "Наверх" -->
    <div class="to-top-button">
        <button id="toTop" class="to-top opacity-0 invisible">
            <i class="fas fa-chevron-up"></i>
        </button>
    </div>

    <!-- Чат-бот -->
    <div class="chat-bot">
        <div class="chat-window" id="chatWindow">
            <div class="chat-header">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-cover bg-center mr-2" style="background-image: url('/images/botavatar/ava.jpg')"></div>
                    <div>
                        <div class="font-semibold" data-en="WinPro Assistant" data-ru="Помощник WinPro">Помощник WinPro</div>
                        <div class="text-xs opacity-80" data-en="Operator online!" data-ru="Оператор онлайн!">Оператор онлайн!</div>
                    </div>
                </div>
                <button id="closeChat" class="text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="chat-body" id="chatBody">
                <div class="message bot-message" data-en="Hello! How can I help you with balcony glazing?" data-ru="Здравствуйте! Чем могу помочь по остеклению балконов?">
                    Здравствуйте! Чем могу помочь по остеклению балконов?
                </div>
            </div>
            <div class="chat-quick-questions">
                <button class="quick-question" onclick="askQuestion('Рассчитать стоимость балкона', 'Calculate balcony cost')">
                    <span data-en="Calculate balcony cost" data-ru="Рассчитать стоимость балкона">Рассчитать стоимость балкона</span>
                </button>
                <button class="quick-question" onclick="askQuestion('Отличия холодного и теплого остекления', 'Differences between cold and warm glazing')">
                    <span data-en="Differences between cold and warm glazing" data-ru="Отличия холодного и теплого остекления">Отличия холодного и теплого остекления</span>
                </button>
                <button class="quick-question" onclick="askQuestion('Заказать бесплатный замер', 'Order free measurement')">
                    <span data-en="Order free measurement" data-ru="Заказать бесплатный замер">Заказать бесплатный замер</span>
                </button>
            </div>
            <div class="chat-input">
                <input type="text" id="chatInput" placeholder="Введите сообщение" data-en-placeholder="Enter message" data-ru-placeholder="Введите сообщение">
                <button id="sendMessage">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
        <button class="chat-button" id="chatButton">
            <i class="fas fa-comments text-xl"></i>
        </button>
    </div>

    <!-- Модальное окно выбора города -->
    <div class="city-modal" id="cityModal">
        <div class="city-modal-content">
            <div class="city-modal-header">
                <h2 class="text-2xl font-bold" data-en="Select City" data-ru="Выберите город">Выберите город</h2>
                <button id="closeCityModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="city-modal-body">
                <input type="text" id="cityInput" class="city-input" placeholder="Введите название города" data-en-placeholder="Enter city name" data-ru-placeholder="Введите название города">
                <div id="citySuggestions" class="city-suggestions"></div>
                <button id="confirmCity" class="city-confirm-btn" disabled data-en="Confirm" data-ru="Подтвердить">Подтвердить</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    // Глобальные переменные
    // Глобальные переменные
let currentLanguage = localStorage.getItem('language') || 'ru';
let currentStep = 1;
let balconyData = {
    type: null,
    length: 3,
    width: 1.2,
    height: 2.5,
    sides: 1,
    options: []
};

// Инициализация Swiper
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded');
    
    try {
        const swiper = new Swiper('.swiper', {
            loop: true,
            autoplay: {
                delay: 5000,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
        console.log('Swiper initialized');
    } catch (e) {
        console.error('Swiper error:', e);
    }
    
    // Загружаем настройки
    loadSettings();
    
    // Инициализация компонентов
    initCitySearch();
    initChatBot();
    initOtherComponents();
    initCalculator();
    
    console.log('All components initialized');
});

// Функции калькулятора
function initCalculator() {
    console.log('Initializing calculator...');
    
    // Выбор типа балкона
    document.querySelectorAll('.option-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            balconyData.type = this.dataset.type;
            console.log('Selected type:', balconyData.type);
        });
    });
    
    // Размеры балкона
    const lengthInput = document.getElementById('balcony-length');
    const widthInput = document.getElementById('balcony-width');
    const heightInput = document.getElementById('balcony-height');
    
    if (lengthInput) lengthInput.addEventListener('input', updateDimensions);
    if (widthInput) widthInput.addEventListener('input', updateDimensions);
    if (heightInput) heightInput.addEventListener('input', updateDimensions);
    
    // Количество сторон
    document.querySelectorAll('input[name="sides"]').forEach(radio => {
        radio.addEventListener('change', function() {
            balconyData.sides = parseInt(this.value);
            console.log('Selected sides:', balconyData.sides);
        });
    });
    
    // Дополнительные опции
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const optionId = this.id.replace('option-', '');
            const price = parseInt(this.dataset.price);
            
            if (this.checked) {
                balconyData.options.push({id: optionId, price: price});
            } else {
                balconyData.options = balconyData.options.filter(opt => opt.id !== optionId);
            }
            console.log('Options updated:', balconyData.options);
        });
    });
}

function updateDimensions() {
    balconyData.length = parseFloat(document.getElementById('balcony-length').value) || 3;
    balconyData.width = parseFloat(document.getElementById('balcony-width').value) || 1.2;
    balconyData.height = parseFloat(document.getElementById('balcony-height').value) || 2.5;
    console.log('Dimensions updated:', balconyData);
}

function nextStep() {
    if (currentStep === 1 && !balconyData.type) {
        showFlashMessage(
            currentLanguage === 'ru' ? 'Внимание!' : 'Attention!',
            currentLanguage === 'ru' ? 'Выберите тип балкона' : 'Select balcony type'
        );
        return;
    }
    
    currentStep++;
    updateSteps();
    
    // Обновляем прогресс-бар
    const progressPercent = (currentStep - 1) * 33;
    document.getElementById('progressFill').style.width = `${progressPercent}%`;
    
    // Прокрутка к верху калькулятора
    document.getElementById('balcony-calculator').scrollIntoView({behavior: 'smooth'});
}

function prevStep() {
    if (currentStep > 1) {
        currentStep--;
        updateSteps();
        
        // Обновляем прогресс-бар
        const progressPercent = (currentStep - 1) * 33;
        document.getElementById('progressFill').style.width = `${progressPercent}%`;
    }
}

function updateSteps() {
    // Обновляем индикаторы шагов
    document.querySelectorAll('.step-indicator').forEach((indicator, index) => {
        indicator.classList.remove('active', 'completed');
        if (index + 1 < currentStep) {
            indicator.classList.add('completed');
        } else if (index + 1 === currentStep) {
            indicator.classList.add('active');
        }
    });
    
    // Показываем/скрываем контент шагов
    document.querySelectorAll('.calculator-step').forEach((step, index) => {
        step.classList.remove('active');
        if (index + 1 === currentStep) {
            step.classList.add('active');
        }
    });
    
    // Скрываем результат
    document.getElementById('calculation-result').classList.add('hidden');
}

function calculateTotal() {
    // Проверяем данные
    updateDimensions();
    
    if (!balconyData.type) {
        showFlashMessage(
            currentLanguage === 'ru' ? 'Внимание!' : 'Attention!',
            currentLanguage === 'ru' ? 'Выберите тип балкона' : 'Select balcony type'
        );
        currentStep = 1;
        updateSteps();
        return;
    }
    
    // Рассчитываем площадь
    const area = balconyData.length * balconyData.width * balconyData.sides;
    
    // Базовые цены
    const basePrices = {
        'cold': 2900,
        'warm': 5900,
        'panoramic': 8900
    };
    
    // Базовая стоимость
    const basePrice = basePrices[balconyData.type];
    const baseCost = basePrice * area;
    
    // Дополнительные опции
    let optionsCost = 0;
    let optionsList = [];
    
    balconyData.options.forEach(option => {
        optionsCost += option.price;
        optionsList.push(option.id);
    });
    
    // Итоговая стоимость
    const totalCost = baseCost + optionsCost;
    
    // Форматируем числа
    const formatNumber = (num) => {
        return new Intl.NumberFormat('ru-RU').format(num);
    };
    
    // Отображаем результаты
    document.getElementById('result-type').textContent = 
        currentLanguage === 'ru' ? 
        getBalconyTypeName(balconyData.type) :
        getBalconyTypeNameEn(balconyData.type);
    
    document.getElementById('result-area').textContent = `${area.toFixed(2)} м²`;
    document.getElementById('result-base').textContent = `${formatNumber(Math.round(baseCost))} ₽`;
    document.getElementById('result-options').textContent = `${formatNumber(optionsCost)} ₽`;
    document.getElementById('result-total').textContent = `${formatNumber(Math.round(totalCost))} ₽`;
    
    // Сохраняем данные для заказа
    document.getElementById('orderProduct').value = balconyData.type;
    document.getElementById('orderPrice').value = totalCost;
    document.getElementById('orderProductName').textContent = 
        currentLanguage === 'ru' ? 
        getBalconyTypeName(balconyData.type) :
        getBalconyTypeNameEn(balconyData.type);
    document.getElementById('orderProductPrice').textContent = `${formatNumber(Math.round(totalCost))} ₽`;
    
    // Показываем результат
    document.getElementById('calculation-result').classList.remove('hidden');
    document.getElementById('calculation-result').scrollIntoView({behavior: 'smooth'});
}

function getBalconyTypeName(type) {
    const names = {
        'cold': 'Холодное остекление',
        'warm': 'Теплое остекление',
        'panoramic': 'Панорамное остекление'
    };
    return names[type] || type;
}

function getBalconyTypeNameEn(type) {
    const names = {
        'cold': 'Cold glazing',
        'warm': 'Warm glazing',
        'panoramic': 'Panoramic glazing'
    };
    return names[type] || type;
}

function startNewCalculation() {
    // Сбрасываем данные
    balconyData = {
        type: null,
        length: 3,
        width: 1.2,
        height: 2.5,
        sides: 1,
        options: []
    };
    
    // Сбрасываем UI
    document.querySelectorAll('.option-card').forEach(card => card.classList.remove('selected'));
    document.getElementById('balcony-length').value = 3;
    document.getElementById('balcony-width').value = 1.2;
    document.getElementById('balcony-height').value = 2.5;
    document.querySelector('input[name="sides"][value="1"]').checked = true;
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => checkbox.checked = false);
    
    // Возвращаемся к шагу 1
    currentStep = 1;
    updateSteps();
    document.getElementById('progressFill').style.width = '33%';
    
    // Прокрутка к верху калькулятора
    document.getElementById('balcony-calculator').scrollIntoView({behavior: 'smooth'});
}

function openOrderModal() {
    const modal = document.getElementById('orderModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

// Функции для города БЕЗ АНИМАЦИЙ
function initCitySearch() {
    console.log('Initializing city search...');
    
    const cityButton = document.getElementById('citySelectButton');
    const cityModal = document.getElementById('cityModal');
    const closeCityModal = document.getElementById('closeCityModal');
    const cityInput = document.getElementById('cityInput');
    const confirmCity = document.getElementById('confirmCity');
    const currentCity = document.getElementById('currentCity');
    const citySuggestions = document.getElementById('citySuggestions');

    if (!cityButton || !cityModal) {
        console.error('City elements not found');
        return;
    }
    
    let selectedCityData = null;
    let searchTimeout = null;

    // Загружаем сохраненный город
    const savedCity = localStorage.getItem('selectedCity');
    if (savedCity && currentCity) {
        currentCity.textContent = savedCity;
    }

    // Открытие модального окна БЕЗ АНИМАЦИЙ
    cityButton.addEventListener('click', function(e) {
        console.log('City button clicked');
        cityModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        if (cityInput) {
            cityInput.focus();
            cityInput.value = '';
        }
        
        if (citySuggestions) {
            citySuggestions.innerHTML = '';
        }
        
        if (confirmCity) {
            confirmCity.disabled = true;
        }
        
        selectedCityData = null;
    });
    
    // Закрытие модального окна БЕЗ АНИМАЦИЙ
    function closeCityModalFunc() {
        cityModal.style.display = 'none';
        document.body.style.overflow = 'auto';
        
        if (cityInput) {
            cityInput.value = '';
        }
        
        if (citySuggestions) {
            citySuggestions.innerHTML = '';
        }
        
        if (confirmCity) {
            confirmCity.disabled = true;
        }
        
        selectedCityData = null;
    }
    
    if (closeCityModal) {
        closeCityModal.addEventListener('click', closeCityModalFunc);
    }
    
    // Закрытие по клику вне окна
    cityModal.addEventListener('click', function(e) {
        if (e.target === cityModal) {
            closeCityModalFunc();
        }
    });
    
    // Поиск городов
    function searchCities(query) {
        console.log('Searching cities for:', query);
        
        if (!citySuggestions) return;
        
        if (query.length < 2) {
            citySuggestions.innerHTML = '';
            return;
        }

        try {
            citySuggestions.innerHTML = '<div class="city-suggestion">Поиск городов...</div>';

            setTimeout(() => {
                const filteredCities = russianCities.filter(city => 
                    city.city.toLowerCase().includes(query.toLowerCase()) ||
                    city.region.toLowerCase().includes(query.toLowerCase()) ||
                    (city.full_name && city.full_name.toLowerCase().includes(query.toLowerCase()))
                );
                
                console.log('Found cities:', filteredCities.length);
                displayCities(filteredCities);
            }, 300);
            
        } catch (error) {
            console.error('Error searching cities:', error);
            if (citySuggestions) {
                citySuggestions.innerHTML = '<div class="city-suggestion">Ошибка при поиске</div>';
            }
        }
    }

    function displayCities(cities) {
        if (!citySuggestions) return;
        
        citySuggestions.innerHTML = '';
        
        if (cities.length > 0) {
            const displayCities = cities.slice(0, 10);
            
            displayCities.forEach(city => {
                const suggestion = document.createElement('div');
                suggestion.className = 'city-suggestion';
                suggestion.textContent = city.full_name || `${city.city}, ${city.region}`;
                
                suggestion.addEventListener('click', function() {
                    console.log('Selected city:', city);
                    if (cityInput) {
                        cityInput.value = city.full_name || `${city.city}, ${city.region}`;
                    }
                    selectedCityData = city;
                    citySuggestions.innerHTML = '';
                    if (confirmCity) {
                        confirmCity.disabled = false;
                    }
                });
                
                citySuggestions.appendChild(suggestion);
            });
        } else {
            const noResults = document.createElement('div');
            noResults.className = 'city-suggestion';
            noResults.textContent = 'Город не найден';
            citySuggestions.appendChild(noResults);
        }
    }

    // Обработка ввода в поле поиска
    if (cityInput) {
        cityInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length === 0) {
                if (citySuggestions) {
                    citySuggestions.innerHTML = '';
                }
                if (confirmCity) {
                    confirmCity.disabled = true;
                }
                selectedCityData = null;
                return;
            }
            
            searchTimeout = setTimeout(() => {
                searchCities(query);
            }, 500);
        });
    }

    // Подтверждение выбора города БЕЗ АНИМАЦИЙ
    if (confirmCity) {
        confirmCity.addEventListener('click', function() {
            if (selectedCityData) {
                currentCity.textContent = selectedCityData.city;
                localStorage.setItem('selectedCity', selectedCityData.city);
                localStorage.setItem('selectedCityData', JSON.stringify(selectedCityData));
                
                closeCityModalFunc();
                
                // Показать сообщение
                showFlashMessage(
                    currentLanguage === 'ru' ? 'Город изменен!' : 'City changed!',
                    currentLanguage === 'ru' 
                        ? `Ваш город изменен на ${selectedCityData.city}` 
                        : `Your city changed to ${selectedCityData.city}`
                );
                
                // Отправить на сервер если пользователь авторизован
                sendCityToServer(selectedCityData);
            }
        });
    }
    
    function sendCityToServer(cityData) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        
        if (!csrfToken) {
            console.log('CSRF token not found, skipping server save');
            return;
        }

        fetch('/user/city', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify(cityData)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Server error');
            }
            return response.json();
        })
        .then(data => {
            console.log('City saved on server:', data);
        })
        .catch(error => {
            console.error('Error saving city on server:', error);
        });
    }
}

// Чат-бот БЕЗ АНИМАЦИЙ
function initChatBot() {
    console.log('Initializing chat bot...');
    
    const chatButton = document.getElementById('chatButton');
    const chatWindow = document.getElementById('chatWindow');
    const closeChat = document.getElementById('closeChat');
    const sendMessage = document.getElementById('sendMessage');
    const chatInput = document.getElementById('chatInput');
    const chatBody = document.getElementById('chatBody');
    
    if (!chatButton || !chatWindow) {
        console.error('Chat elements not found');
        return;
    }
    
    // Открытие/закрытие чата БЕЗ АНИМАЦИЙ
    chatButton.addEventListener('click', function() {
        const isVisible = chatWindow.style.display === 'flex';
        
        if (!isVisible) {
            chatWindow.style.display = 'flex';
            
            // Фокус на поле ввода
            setTimeout(() => {
                if (chatInput) chatInput.focus();
            }, 10);
        } else {
            chatWindow.style.display = 'none';
        }
    });
    
    if (closeChat) {
        closeChat.addEventListener('click', function() {
            chatWindow.style.display = 'none';
        });
    }
    
    // Отправка сообщения по Enter
    if (chatInput) {
        chatInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && this.value.trim()) {
                askQuestion(this.value.trim(), this.value.trim());
                this.value = '';
            }
        });
    }
    
    if (sendMessage) {
        sendMessage.addEventListener('click', function() {
            if (chatInput && chatInput.value.trim()) {
                askQuestion(chatInput.value.trim(), chatInput.value.trim());
                chatInput.value = '';
            }
        });
    }
    
    // Быстрые вопросы
    document.querySelectorAll('.quick-question').forEach(btn => {
        btn.addEventListener('click', function() {
            const text = this.textContent;
            askQuestion(text, text);
        });
    });
}

function askQuestion(questionRu, questionEn) {
    const question = currentLanguage === 'ru' ? questionRu : questionEn;
    const chatBody = document.getElementById('chatBody');
    
    if (!chatBody) return;
    
    // Добавляем сообщение пользователя
    const userMessage = document.createElement('div');
    userMessage.className = 'message user-message';
    userMessage.textContent = question;
    chatBody.appendChild(userMessage);
    
    // Прокрутка вниз
    chatBody.scrollTop = chatBody.scrollHeight;
    
    // Показываем индикатор печатания
    const typingIndicator = document.createElement('div');
    typingIndicator.className = 'message bot-message typing-indicator';
    typingIndicator.innerHTML = currentLanguage === 'ru' ? 
        'печатает<span class="typing-dots"><span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span></span>' :
        'typing<span class="typing-dots"><span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span></span>';
    chatBody.appendChild(typingIndicator);
    
    // Прокрутка вниз
    chatBody.scrollTop = chatBody.scrollHeight;
    
    // Симуляция задержки ответа
    setTimeout(() => {
        // Убираем индикатор печатания
        if (typingIndicator.parentNode) {
            typingIndicator.remove();
        }
        
        // Добавляем ответ бота
        const botMessage = document.createElement('div');
        botMessage.className = 'message bot-message';
        
        let response = '';
        
        if (questionRu.includes('Рассчитать стоимость балкона') || questionRu.includes('стоимость') || questionRu.includes('цена')) {
            response = currentLanguage === 'ru' ? 
                'Для расчета стоимости балкона воспользуйтесь нашим калькулятором выше. Я могу помочь вам с выбором типа остекления или ответить на другие вопросы.' :
                'To calculate the cost of a balcony, use our calculator above. I can help you choose the type of glazing or answer other questions.';
        } else if (questionRu.includes('Отличия холодного и теплого') || questionRu.includes('холод') || questionRu.includes('тепл')) {
            response = currentLanguage === 'ru' ? 
                'Холодное остекление защищает от дождя и пыли, но не сохраняет тепло. Теплое остекление с ПВХ профилем и двойным стеклопакетом создает дополнительную жилую площадь.' :
                'Cold glazing protects from rain and dust but does not retain heat. Warm glazing with PVC profile and double glazing creates additional living space.';
        } else if (questionRu.includes('Заказать бесплатный замер') || questionRu.includes('замер')) {
            response = currentLanguage === 'ru' ? 
                'Для заказа бесплатного замера оставьте заявку в форме обратного звонка или позвоните нам по телефону +7(989) 850-50-50.' :
                'To order a free measurement, leave a request in the callback form or call us at +7(989) 850-50-50.';
        } else {
            // Стандартные ответы
            const responses = {
                ru: [
                    'Спасибо за ваш вопрос! Наш менеджер свяжется с вами в ближайшее время.',
                    'Для получения подробной информации позвоните нам по телефону +7(989) 850-50-50.',
                    'Мы работаем ежедневно с 9:00 до 20:00. Приходите к нам в офис или оставьте заявку на сайте.',
                    'У нас есть различные варианты остекления балконов. Расскажите, что именно вас интересует?'
                ],
                en: [
                    'Thank you for your question! Our manager will contact you shortly.',
                    'For more information, call us at +7(989) 850-50-50.',
                    'We work daily from 9:00 to 20:00. Come to our office or leave a request on the website.',
                    'We have various balcony glazing options. Tell us what exactly interests you?'
                ]
            };
            
            const langResponses = responses[currentLanguage];
            response = langResponses[Math.floor(Math.random() * langResponses.length)];
        }
        
        botMessage.textContent = response;
        chatBody.appendChild(botMessage);
        
        // Прокрутка вниз
        chatBody.scrollTop = chatBody.scrollHeight;
    }, 1500 + Math.random() * 1000);
}

// Инициализация остальных компонентов
function initOtherComponents() {
    // Кнопка "Наверх"
    const toTop = document.getElementById('toTop');
    if (toTop) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                toTop.classList.remove('opacity-0', 'invisible');
                toTop.classList.add('opacity-100', 'visible');
            } else {
                toTop.classList.remove('opacity-100', 'visible');
                toTop.classList.add('opacity-0', 'invisible');
            }
        });
        
        toTop.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
    
    // Cookie баннер
    if (!localStorage.getItem('cookiesAccepted')) {
        setTimeout(() => {
            const banner = document.getElementById('cookieBanner');
            if (banner) banner.classList.add('show');
        }, 1000);
        
        const acceptBtn = document.getElementById('acceptCookies');
        const cancelBtn = document.getElementById('cancelCookies');
        
        if (acceptBtn) {
            acceptBtn.addEventListener('click', function() {
                localStorage.setItem('cookiesAccepted', 'true');
                const banner = document.getElementById('cookieBanner');
                if (banner) banner.classList.remove('show');
            });
        }
        
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function() {
                const banner = document.getElementById('cookieBanner');
                if (banner) banner.classList.remove('show');
            });
        }
    }
    
    // Переключение языка
    const langToggle = document.getElementById('languageToggle');
    if (langToggle) {
        langToggle.addEventListener('click', toggleLanguage);
    }
    
    // Переключение темы
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }
    
    // Модальное окно заказа
    const orderModal = document.getElementById('orderModal');
    const closeOrderModal = document.getElementById('closeOrderModal');
    
    if (closeOrderModal) {
        closeOrderModal.addEventListener('click', function() {
            orderModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
    }
    
    if (orderModal) {
        orderModal.addEventListener('click', function(e) {
            if (e.target === orderModal) {
                orderModal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    }
    
    // Формы
    const orderForm = document.getElementById('orderForm');
    if (orderForm) {
        orderForm.addEventListener('submit', handleOrderSubmit);
    }
    
    const callbackForm = document.getElementById('callbackForm');
    if (callbackForm) {
        callbackForm.addEventListener('submit', handleCallbackSubmit);
    }
}

function handleOrderSubmit(e) {
    e.preventDefault();
    const formData = {
        name: document.getElementById('orderName').value,
        phone: document.getElementById('orderPhone').value,
        email: document.getElementById('orderEmail').value,
        address: document.getElementById('orderAddress').value,
        comment: document.getElementById('orderComment').value,
        product: document.getElementById('orderProduct').value,
        price: document.getElementById('orderPrice').value
    };
    
    console.log('Order submitted:', formData);
    showFlashMessage(
        currentLanguage === 'ru' ? 'Заказ успешно оформлен!' : 'Order successfully placed!',
        currentLanguage === 'ru' ? 'Наш менеджер свяжется с вами в ближайшее время.' : 'Our manager will contact you soon.'
    );
    
    const modal = document.getElementById('orderModal');
    if (modal) modal.style.display = 'none';
    document.body.style.overflow = 'auto';
    e.target.reset();
}

function handleCallbackSubmit(e) {
    e.preventDefault();
    const formData = {
        name: document.getElementById('callback-name').value,
        phone: document.getElementById('callback-phone').value,
        message: document.getElementById('callback-message').value
    };
    
    console.log('Callback submitted:', formData);
    showFlashMessage(
        currentLanguage === 'ru' ? 'Сообщение отправлено!' : 'Message sent!',
        currentLanguage === 'ru' ? 'Мы свяжемся с вами в течение 15 минут.' : 'We will contact you within 15 minutes.'
    );
    
    e.target.reset();
}

function toggleLanguage() {
    currentLanguage = currentLanguage === 'ru' ? 'en' : 'ru';
    localStorage.setItem('language', currentLanguage);
    applyLanguage();
    updateLanguageButton();
}

function applyLanguage() {
    document.querySelectorAll('[data-ru], [data-en]').forEach(element => {
        if (element.hasAttribute(`data-${currentLanguage}`)) {
            const text = element.getAttribute(`data-${currentLanguage}`);
            if (element.tagName === 'INPUT' && element.hasAttribute(`data-${currentLanguage}-placeholder`)) {
                element.placeholder = element.getAttribute(`data-${currentLanguage}-placeholder`);
            } else if (element.tagName !== 'INPUT' && element.tagName !== 'TEXTAREA') {
                element.textContent = text;
            }
        }
    });
    
    // Обновляем placeholder чата
    const chatInput = document.getElementById('chatInput');
    if (chatInput) {
        chatInput.placeholder = currentLanguage === 'ru' ? 
            chatInput.getAttribute('data-ru-placeholder') : 
            chatInput.getAttribute('data-en-placeholder');
    }
}

function updateLanguageButton() {
    const languageText = document.getElementById('languageText');
    if (languageText) languageText.textContent = currentLanguage.toUpperCase();
}

function toggleTheme() {
    const body = document.body;
    const themeIcon = document.getElementById('themeIcon');
    
    if (body.classList.contains('dark')) {
        body.classList.remove('dark');
        themeIcon.classList.remove('fa-sun');
        themeIcon.classList.add('fa-moon');
        localStorage.setItem('theme', 'light');
    } else {
        body.classList.add('dark');
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
        localStorage.setItem('theme', 'dark');
    }
}

function loadSettings() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    if (savedTheme === 'dark') {
        document.body.classList.add('dark');
        const themeIcon = document.getElementById('themeIcon');
        if (themeIcon) {
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
        }
    }
    
    applyLanguage();
    updateLanguageButton();
}

function showFlashMessage(title, text) {
    const flashMessage = document.getElementById('flashMessage');
    const flashTitle = document.getElementById('flashTitle');
    const flashText = document.getElementById('flashText');
    
    if (flashMessage && flashTitle && flashText) {
        flashTitle.textContent = title;
        flashText.textContent = text;
        
        flashMessage.classList.remove('hide');
        flashMessage.classList.add('show');
        
        setTimeout(() => {
            flashMessage.classList.remove('show');
            flashMessage.classList.add('hide');
        }, 5000);
    }
}
</script>
</body>
</html>