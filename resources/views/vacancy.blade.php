<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-en="Vacancies - WinPro Window Factory" data-ru="Вакансии - Оконный завод WinPro">Вакансии - Оконный завод WinPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/js/cities.js"></script>
    <script src="/js/price-calculator.js"></script>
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

    body {
        background-color: var(--bg-primary);
        color: var(--text-primary);
        transition: all 0.3s ease;
    }

    .hover-lift {
        transition: all 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow);
    }

    /* Swiper слайдер - исправленная версия без черных полей */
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
        background: rgba(0, 0, 0, 0.3);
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

    .vacancy-card {
        background: var(--bg-primary);
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        height: 100%;
    }

    .vacancy-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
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

    .dropdown-profile {
        min-width: 200px;
        box-shadow: var(--shadow);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        background: var(--profile-bg);
        z-index: 1000;
    }

    .dropdown-item {
        padding: 12px 20px;
        display: flex;
        align-items: center;
        transition: all 0.2s;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .dropdown-item:hover {
        background: var(--bg-tertiary);
        color: var(--text-primary);
        transform: translateX(3px);
    }

    .detail-modal {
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

    .detail-modal-content {
        background: var(--bg-primary);
        border-radius: 1rem;
        padding: 2rem;
        max-width: 800px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
    }

    /* Стили для чат-бота */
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

    /* Стили для модального окна выбора города */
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

    /* Стили для вакансий */
    .vacancy-salary {
        color: #10b981;
        font-weight: bold;
        font-size: 1.25rem;
    }
    
    .vacancy-location {
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .vacancy-tag {
        display: inline-block;
        background: #dbeafe;
        color: #1d4ed8;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.875rem;
        margin-right: 8px;
        margin-bottom: 8px;
    }
    
    .vacancy-urgent {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .vacancy-intern {
        background: #f0f9ff;
        color: #0369a1;
    }

    @media (max-width: 768px) {
        .swiper {
            height: 50vh; /* На мобильных уменьшаем высоту */
        }
    }
    
    /* Исправления для темной темы */
    .dark .bg-gray-50 {
        background-color: var(--bg-secondary) !important;
    }

    .dark .bg-white {
        background-color: var(--bg-primary) !important;
    }

    /* Исправление для текста в темной теме */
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

    /* Исправление для карточек в темной теме */
    .dark .vacancy-card {
        background: var(--bg-primary);
        border: 1px solid var(--border-color);
    }

    /* Исправление для форм в темной теме */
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

    /* Исправление для модальных окон в темной теме */
    .dark .order-modal-content,
    .dark .detail-modal-content,
    .dark .city-modal-content {
        background: var(--bg-primary);
        color: var(--text-primary);
    }

    /* Исправление для хедера профиля в темной теме */
    .dark .profile-name {
        color: var(--text-primary) !important;
    }

    .dark .profile-email {
        color: var(--text-secondary) !important;
    }
    
    .dark .detail-modal-content {
        background: var(--bg-secondary) !important;
        color: var(--text-primary) !important;
        border: 1px solid var(--border-color) !important;
    }

    .dark .detail-modal-content h3,
    .dark .detail-modal-content h4,
    .dark .detail-modal-content .font-bold {
        color: var(--text-primary) !important;
    }

    .dark .detail-modal-content p,
    .dark .detail-modal-content li,
    .dark .detail-modal-content td,
    .dark .detail-modal-content .text-gray-600 {
        color: var(--text-secondary) !important;
    }

    /* Исправления для тегов вакансий в темной теме */
    .dark .vacancy-tag {
        background: #1e3a8a;
        color: #93c5fd;
    }
    
    .dark .vacancy-urgent {
        background: #7f1d1d;
        color: #fca5a5;
    }
    
    .dark .vacancy-intern {
        background: #0c4a6e;
        color: #7dd3fc;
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
                button.text-red-600 {
            color: #dc2626 !important;
        }

        button.text-red-600:hover {
            color: #b91c1c !important;
        }
</style>
</head>
<body class="bg-gray-50">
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

<!-- Герой-секция для вакансий -->
<section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white overflow-hidden">
    <div class="swiper">
        <div class="swiper-wrapper">
            <!-- Слайд 1 -->
            <div class="swiper-slide" style="background-image: url('/images/hero/vacancy.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Vacancies at WinPro" data-ru="Вакансии в WinPro">Вакансии в WinPro</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Join our team of professionals" data-ru="Присоединяйтесь к нашей команде профессионалов">Присоединяйтесь к нашей команде профессионалов</p>
                    <a href="#vacancies" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View vacancies" data-ru="Смотреть вакансии">Смотреть вакансии</a>
                </div>
            </div>
            
            <!-- Слайд 2 -->
            <div class="swiper-slide" style="background-image: url('/images/hero/rost.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Career Growth" data-ru="Карьерный рост">Карьерный рост</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Develop with us and achieve new heights" data-ru="Развивайтесь вместе с нами и достигайте новых высот">Развивайтесь вместе с нами и достигайте новых высот</p>
                    <a href="#vacancies" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View vacancies" data-ru="Смотреть вакансии">Смотреть вакансии</a>
                </div>
            </div>
            
            <!-- Слайд 3 -->
            <div class="swiper-slide" style="background-image: url('/images/hero/komanda.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Team of Professionals" data-ru="Команда профессионалов">Команда профессионалов</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Work in a friendly atmosphere with experienced specialists" data-ru="Работайте в дружеской атмосфере с опытными специалистами">Работайте в дружеской атмосфере с опытными специалистами</p>
                    <a href="#vacancies" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View vacancies" data-ru="Смотреть вакансии">Смотреть вакансии</a>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

<!-- Преимущества работы -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-12 text-gray-900" data-en="Why Work With Us?" data-ru="Почему стоит работать у нас?">Почему стоит работать у нас?</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-money-bill-wave text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2" data-en="Competitive Salary" data-ru="Конкурентная зарплата">Конкурентная зарплата</h3>
                <p class="text-gray-600" data-en="Timely payments, bonuses, and salary reviews" data-ru="Своевременные выплаты, премии, пересмотр зарплат">Своевременные выплаты, премии, пересмотр зарплат</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-line text-green-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2" data-en="Career Growth" data-ru="Карьерный рост">Карьерный рост</h3>
                <p class="text-gray-600" data-en="Opportunities for professional development and promotion" data-ru="Возможности профессионального развития и повышения">Возможности профессионального развития и повышения</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-purple-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2" data-en="Friendly Team" data-ru="Дружный коллектив">Дружный коллектив</h3>
                <p class="text-gray-600" data-en="Work in a supportive atmosphere with professionals" data-ru="Работа в поддерживающей атмосфере с профессионалами">Работа в поддерживающей атмосфере с профессионалами</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-graduation-cap text-yellow-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2" data-en="Training" data-ru="Обучение">Обучение</h3>
                <p class="text-gray-600" data-en="We provide training and help you acquire new skills" data-ru="Обеспечиваем обучение и помогаем приобрести новые навыки">Обеспечиваем обучение и помогаем приобрести новые навыки</p>
            </div>
        </div>
    </div>
</section>

<!-- Вакансии - Производство -->
<section id="vacancies" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Production Vacancies" data-ru="Производственные вакансии">Производственные вакансии</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Join our production team" data-ru="Присоединяйтесь к нашей производственной команде">Присоединяйтесь к нашей производственной команде</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Вакансия 1: Сотрудник в цех ламинации -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Lamination Workshop Employee" data-ru="Сотрудник в цех ламинации">Сотрудник в цех ламинации</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary="60000">
                                от <span class="salary-amount">60 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Production" data-ru="Производство">Производство</span>
                        <span class="vacancy-tag" data-en="Full-time" data-ru="Полный день">Полный день</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="We invite workers to the PVC products lamination workshop at WinPro Window Factory" data-ru="Приглашаем работников в цех ламинации ПВХ изделий на Оконный Завод WinPro">Приглашаем работников в цех ламинации ПВХ изделий на Оконный Завод WinPro</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Краснодар, ул. имени Калинина, 1/21</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('lamination')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Сотрудник в цех ламинации" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Вакансия 2: Сборщик стеклопакетов -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Glass Unit Assembler" data-ru="Сборщик стеклопакетов">Сборщик стеклопакетов</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary="70000">
                                от <span class="salary-amount">70 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Production" data-ru="Производство">Производство</span>
                        <span class="vacancy-tag" data-en="Full-time" data-ru="Полный день">Полный день</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="The glass unit production plant requires assemblers" data-ru="На завод по производству стеклопакетов требуются сборщики">На завод по производству стеклопакетов требуются сборщики</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Краснодар, Майский пр., 5</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('glass-assembler')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Сборщик стеклопакетов" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Вакансия 3: Сборщик алюминиевых конструкций -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Aluminum Structures Assembler" data-ru="Сборщик алюминиевых конструкций">Сборщик алюминиевых конструкций</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary="60000">
                                от <span class="salary-amount">60 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Production" data-ru="Производство">Производство</span>
                        <span class="vacancy-tag" data-en="Full-time" data-ru="Полный день">Полный день</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="We invite assemblers of aluminum products to the Window Factory" data-ru="Приглашаем сборщиков изделий из алюминия на Оконный Завод">Приглашаем сборщиков изделий из алюминия на Оконный Завод</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>пос. Южный, Новая ул., 33/31</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('aluminum-assembler')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Сборщик алюминиевых конструкций" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Вакансия 4: Водитель на газель (ДОБАВЛЕНА) -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Gazelle Driver" data-ru="Водитель на газель">Водитель на газель</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary="80000">
                                от <span class="salary-amount">80 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Logistics" data-ru="Логистика">Логистика</span>
                        <span class="vacancy-tag" data-en="Full-time" data-ru="Полный день">Полный день</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="Delivery of plastic and aluminum products (windows, doors), additional materials (window sills, slopes, accessories) in Krasnodar and Krasnodar Krai" data-ru="Доставка пластиковых и алюминиевых изделий (окон, дверей), дополнительных материалов (подоконников, откосов, аксессуаров) по городу Краснодар и Краснодарскому краю">Доставка пластиковых и алюминиевых изделий (окон, дверей), дополнительных материалов (подоконников, откосов, аксессуаров) по городу Краснодар и Краснодарскому краю</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>станица Марьянская</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('driver')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Водитель на газель" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Вакансия 5: Монтажник светопрозрачных конструкций -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Transparent Structures Installer" data-ru="Монтажник светопрозрачных конструкций">Монтажник светопрозрачных конструкций</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary-min="200000" data-base-salary-max="250000">
                                <span class="salary-amount-min">200 000</span> — <span class="salary-amount-max">250 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Installation" data-ru="Монтаж">Монтаж</span>
                        <span class="vacancy-tag" data-en="Full-time" data-ru="Полный день">Полный день</span>
                        <span class="vacancy-tag vacancy-urgent" data-en="Urgent" data-ru="Срочно">Срочно</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="Installation teams required for mounting transparent structures (PVC windows, doors, stained glass) for residential glazing in Krasnodar and Krasnodar Krai" data-ru="Требуются монтажные бригады для монтажа светопрозрачных конструкций (ПВХ окна, двери, витражи) для остекления жилых комплексов в Краснодаре и Краснодарском Крае">Требуются монтажные бригады для монтажа светопрозрачных конструкций (ПВХ окна, двери, витражи) для остекления жилых комплексов в Краснодаре и Краснодарском Крае</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span data-en="Krasnodar and Krai" data-ru="Краснодар и Край">Краснодар и Край</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('installer')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Монтажник светопрозрачных конструкций" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Вакансия 6: Ученик в цех -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Workshop Trainee" data-ru="Ученик в цех">Ученик в цех</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary="60000">
                                от <span class="salary-amount">60 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Production" data-ru="Производство">Производство</span>
                        <span class="vacancy-tag vacancy-intern" data-en="Trainee" data-ru="Стажер">Стажер</span>
                        <span class="vacancy-tag" data-en="No experience" data-ru="Без опыта">Без опыта</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="We invite workers to the PVC products workshop at WinPro Window Factory in Krasnodar. Experience is not required, we are ready to train!" data-ru="В цех по производству ПВХ продукции приглашаем работников в цех ламинации ПВХ изделий на Оконный Завод WinPro, в г. Краснодар. Опыт не имеет значения, мы готовы обучать!">В цех по производству ПВХ продукции приглашаем работников в цех ламинации ПВХ изделий на Оконный Завод WinPro, в г. Краснодар. Опыт не имеет значения, мы готовы обучать!</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span data-en="Krasnodar" data-ru="Краснодар">Краснодар</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('trainee')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Ученик в цех" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Технические и другие вакансии -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Technical and Other Vacancies" data-ru="Технические и другие вакансии">Технические и другие вакансии</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Various positions in our company" data-ru="Различные должности в нашей компании">Различные должности в нашей компании</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Вакансия 1: Технический персонал -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Technical Staff" data-ru="Технический персонал">Технический персонал</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary="40000">
                                <span class="salary-amount">40 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Cleaning" data-ru="Уборка">Уборка</span>
                        <span class="vacancy-tag" data-en="Full-time" data-ru="Полный день">Полный день</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="Cleaning of offices, toilets, locker rooms, cafeteria, shower rooms in the premises of WinPro Window Factory" data-ru="В помещениях компании Оконный завод WinPro требуется уборка офисов, туалетов, раздевалок, столовой, душевой">В помещениях компании Оконный завод WinPro требуется уборка офисов, туалетов, раздевалок, столовой, душевой</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Краснодар, ул. имени Калинина, 1/21</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('technical-staff')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Технический персонал" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Вакансия 2: Механик. Наладчик оборудования -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Mechanic. Equipment Adjuster" data-ru="Механик. Наладчик оборудования">Механик. Наладчик оборудования</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary="90000">
                                <span class="salary-amount">90 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Technical" data-ru="Технический">Технический</span>
                        <span class="vacancy-tag" data-en="Full-time" data-ru="Полный день">Полный день</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="Mechanic required for PVC windows and doors production" data-ru="Требуется механик на производство ПВХ окон и дверей">Требуется механик на производство ПВХ окон и дверей</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Краснодар, ул. имени Калинина, 1/21</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('mechanic')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Механик. Наладчик оборудования" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Вакансия 3: Региональный менеджер по продажам -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Regional Sales Manager" data-ru="Региональный менеджер по продажам">Региональный менеджер по продажам</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary="80000">
                                от <span class="salary-amount">80 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Sales" data-ru="Продажи">Продажи</span>
                        <span class="vacancy-tag" data-en="Full-time" data-ru="Полный день">Полный день</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="WinPro Window Factory requires a regional sales manager for plastic windows" data-ru="В компанию Оконный завод WinPro требуется региональный менеджер по продажам пластиковых окон">В компанию Оконный завод WinPro требуется региональный менеджер по продажам пластиковых окон</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Новороссийск, Кутузовская ул., 117</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('sales-manager')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Региональный менеджер по продажам" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Вакансия 4: Дизайнер-проектировщик (ДОБАВЛЕНА) -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Design Engineer" data-ru="Дизайнер-проектировщик">Дизайнер-проектировщик</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary="70000">
                                от <span class="salary-amount">70 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Design" data-ru="Дизайн">Дизайн</span>
                        <span class="vacancy-tag" data-en="Full-time" data-ru="Полный день">Полный день</span>
                        <span class="vacancy-tag vacancy-intern" data-en="Remote possible" data-ru="Удаленно">Удаленно</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="Development of window and door design projects, creation of 3D visualizations, preparation of technical documentation" data-ru="Разработка проектов окон и дверей, создание 3D-визуализаций, подготовка технической документации">Разработка проектов окон и дверей, создание 3D-визуализаций, подготовка технической документации</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Краснодар, ул. имени Калинина, 1/21</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('designer')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Дизайнер-проектировщик" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Вакансия 5: Менеджер по закупкам (ДОБАВЛЕНА) -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Purchasing Manager" data-ru="Менеджер по закупкам">Менеджер по закупкам</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary="65000">
                                от <span class="salary-amount">65 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Purchasing" data-ru="Закупки">Закупки</span>
                        <span class="vacancy-tag" data-en="Full-time" data-ru="Полный день">Полный день</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="Procurement of materials and components for window production, work with suppliers, price negotiations" data-ru="Закупка материалов и комплектующих для производства окон, работа с поставщиками, согласование цен">Закупка материалов и комплектующих для производства окон, работа с поставщиками, согласование цен</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Краснодар, ул. имени Калинина, 1/21</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('purchasing-manager')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Менеджер по закупкам" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Вакансия 6: Бухгалтер (ДОБАВЛЕНА) -->
            <div class="vacancy-card">
                <div class="p-6">
                    <div class="vacancy-header">
                        <div class="vacancy-title-container">
                            <h3 class="text-xl font-bold mb-2" data-en="Accountant" data-ru="Бухгалтер">Бухгалтер</h3>
                        </div>
                        <div class="vacancy-salary-container">
                            <div class="vacancy-salary" data-base-salary="55000">
                                от <span class="salary-amount">55 000</span> ₽
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap mb-3">
                        <span class="vacancy-tag" data-en="Accounting" data-ru="Бухгалтерия">Бухгалтерия</span>
                        <span class="vacancy-tag" data-en="Full-time" data-ru="Полный день">Полный день</span>
                        <span class="vacancy-tag vacancy-intern" data-en="Remote possible" data-ru="Удаленно">Удаленно</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4" data-en="Accounting for a manufacturing company, preparation of reports, work with primary documentation" data-ru="Ведение бухгалтерского учета производственной компании, подготовка отчетности, работа с первичной документацией">Ведение бухгалтерского учета производственной компании, подготовка отчетности, работа с первичной документацией</p>
                    
                    <div class="vacancy-location mb-4">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Краснодар, ул. имени Калинина, 1/21</span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showVacancyDetails('accountant')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                        <button class="bg-green-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 apply-btn" data-vacancy="Бухгалтер" data-en="Apply" data-ru="Откликнуться">
                            Откликнуться
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Форма отклика на вакансию -->
<section class="py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Can't find a suitable vacancy?" data-ru="Не нашли подходящую вакансию?">Не нашли подходящую вакансию?</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Send us your resume and we will contact you when a suitable position appears" data-ru="Отправьте нам свое резюме и мы свяжемся с вами при появлении подходящей должности">Отправьте нам свое резюме и мы свяжемся с вами при появлении подходящей должности</p>
        
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form id="resumeForm" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="resumeName" class="block text-sm font-medium text-gray-700 mb-1" data-en="Full Name" data-ru="ФИО">ФИО</label>
                        <input type="text" id="resumeName" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                    </div>
                    
                    <div>
                        <label for="resumePhone" class="block text-sm font-medium text-gray-700 mb-1" data-en="Phone" data-ru="Телефон">Телефон</label>
                        <input type="tel" id="resumePhone" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                    </div>
                    
                    <div>
                        <label for="resumeEmail" class="block text-sm font-medium text-gray-700 mb-1" data-en="Email" data-ru="Email">Email</label>
                        <input type="email" id="resumeEmail" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                    </div>
                    
                    <div>
                        <label for="resumePosition" class="block text-sm font-medium text-gray-700 mb-1" data-en="Desired Position" data-ru="Желаемая должность">Желаемая должность</label>
                        <input type="text" id="resumePosition" name="position" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>
                
                <div>
                    <label for="resumeExperience" class="block text-sm font-medium text-gray-700 mb-1" data-en="Work Experience" data-ru="Опыт работы">Опыт работы</label>
                    <textarea id="resumeExperience" name="experience" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Опишите ваш опыт работы"></textarea>
                </div>
                
                <div>
                    <label for="resumeEducation" class="block text-sm font-medium text-gray-700 mb-1" data-en="Education" data-ru="Образование">Образование</label>
                    <textarea id="resumeEducation" name="education" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Укажите ваше образование"></textarea>
                </div>
                
                <div>
                    <label for="resumeSkills" class="block text-sm font-medium text-gray-700 mb-1" data-en="Skills" data-ru="Навыки">Навыки</label>
                    <textarea id="resumeSkills" name="skills" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Перечислите ваши профессиональные навыки"></textarea>
                </div>
                
                <div>
                    <label for="resumeFile" class="block text-sm font-medium text-gray-700 mb-1" data-en="Attach Resume (PDF, DOC)" data-ru="Прикрепить резюме (PDF, DOC)">Прикрепить резюме (PDF, DOC)</label>
                    <input type="file" id="resumeFile" name="resume_file" class="w-full px-4 py-2 border border-gray-300 rounded-lg" accept=".pdf,.doc,.docx">
                </div>
                
                <div>
                    <label for="resumeComment" class="block text-sm font-medium text-gray-700 mb-1" data-en="Additional Information" data-ru="Дополнительная информация">Дополнительная информация</label>
                    <textarea id="resumeComment" name="comment" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Расскажите о себе, ваших ожиданиях от работы, пожеланиях"></textarea>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" id="resumeAgreement" name="agreement" class="h-4 w-4 text-blue-600 rounded" required>
                    <label for="resumeAgreement" class="ml-2 text-sm text-gray-600" data-en="I agree to the processing of personal data" data-ru="Согласен на обработку персональных данных">Согласен на обработку персональных данных</label>
                </div>
                
                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300" data-en="Send Resume" data-ru="Отправить резюме">
                    Отправить резюме
                </button>
            </form>
        </div>
    </div>
</section>

    <!-- Модальное окно для отклика на вакансию -->
    <div class="order-modal" id="applyModal">
        <div class="order-modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold" id="applyTitle" data-en="Apply for a vacancy" data-ru="Отклик на вакансию">Отклик на вакансию</h3>
                <button id="closeApplyModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="applyForm" class="space-y-4">
                <input type="hidden" id="applyVacancy" name="vacancy">
                
                <div>
                    <label for="applyName" class="block text-sm font-medium text-gray-700 mb-1" data-en="Full Name" data-ru="ФИО">ФИО</label>
                    <input type="text" id="applyName" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                </div>
                
                <div>
                    <label for="applyPhone" class="block text-sm font-medium text-gray-700 mb-1" data-en="Phone" data-ru="Телефон">Телефон</label>
                    <input type="tel" id="applyPhone" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                </div>
                
                <div>
                    <label for="applyEmail" class="block text-sm font-medium text-gray-700 mb-1" data-en="Email" data-ru="Email">Email</label>
                    <input type="email" id="applyEmail" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                </div>
                
                <div>
                    <label for="applyExperience" class="block text-sm font-medium text-gray-700 mb-1" data-en="Work Experience" data-ru="Опыт работы">Опыт работы</label>
                    <textarea id="applyExperience" name="experience" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Опишите ваш опыт работы по данной специальности"></textarea>
                </div>
                
                <div>
                    <label for="applyFile" class="block text-sm font-medium text-gray-700 mb-1" data-en="Attach Resume (PDF, DOC)" data-ru="Прикрепить резюме (PDF, DOC)">Прикрепить резюме (PDF, DOC)</label>
                    <input type="file" id="applyFile" name="resume_file" class="w-full px-4 py-2 border border-gray-300 rounded-lg" accept=".pdf,.doc,.docx">
                </div>
                
                <div>
                    <label for="applyComment" class="block text-sm font-medium text-gray-700 mb-1" data-en="Cover Letter" data-ru="Сопроводительное письмо">Сопроводительное письмо</label>
                    <textarea id="applyComment" name="comment" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="Расскажите, почему вы хотите работать у нас"></textarea>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" id="applyAgreement" name="agreement" class="h-4 w-4 text-blue-600 rounded" required>
                    <label for="applyAgreement" class="ml-2 text-sm text-gray-600" data-en="I agree to the processing of personal data" data-ru="Согласен на обработку персональных данных">Согласен на обработку персональных данных</label>
                </div>
                
                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300" data-en="Send Application" data-ru="Отправить отклик">
                    Отправить отклик
                </button>
            </form>
        </div>
    </div>

    <!-- Модальное окно для подробной информации о вакансии -->
    <div class="detail-modal" id="vacancyDetailModal">
        <div class="detail-modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold" id="vacancyDetailTitle" data-en="Vacancy Details" data-ru="Подробности вакансии">Подробности вакансии</h3>
                <button id="closeVacancyDetailModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div id="vacancyDetailContent">
                <!-- Контент будет загружаться динамически -->
            </div>
        </div>
    </div>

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
                <div class="message bot-message" data-en="Hello! I can help you with information about vacancies. What interests you?" data-ru="Здравствуйте! Помогу с информацией о вакансиях. Что вас интересует?">
                    Здравствуйте! Помогу с информацией о вакансиях. Что вас интересует?
                </div>
            </div>
            <div class="chat-quick-questions">
                <button class="quick-question" onclick="askQuestion('Какие вакансии есть на производстве?', 'What production vacancies are available?')">
                    <span data-en="What production vacancies are available?" data-ru="Какие вакансии есть на производстве?">Какие вакансии есть на производстве?</span>
                </button>
                <button class="quick-question" onclick="askQuestion('Нужен ли опыт работы для ученика?', 'Is experience required for a trainee?')">
                    <span data-en="Is experience required for a trainee?" data-ru="Нужен ли опыт работы для ученика?">Нужен ли опыт работы для ученика?</span>
                </button>
                <button class="quick-question" onclick="askQuestion('Как отправить резюме?', 'How to send a resume?')">
                    <span data-en="How to send a resume?" data-ru="Как отправить резюме?">Как отправить резюме?</span>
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
        // Глобальные переменные и функции
        let currentLanguage = localStorage.getItem('language') || 'ru';
        let currentCoefficient = 1.0;
        
        // Функция для форматирования чисел с пробелами
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
        }
        
        // Функция обновления зарплат на основе коэффициента города
       // Функция обновления зарплат на основе коэффициента города (без создания элементов с коэффициентом)
function updateVacancySalaries() {
    if (typeof getCurrentCityCoefficient !== 'function') {
        console.error('Функция getCurrentCityCoefficient не найдена');
        return;
    }
    
    currentCoefficient = getCurrentCityCoefficient();
    console.log('Текущий коэффициент зарплаты:', currentCoefficient);
    
    // Обновляем все зарплаты на странице
    document.querySelectorAll('.vacancy-salary').forEach(salaryElement => {
        const baseSalary = salaryElement.getAttribute('data-base-salary');
        const baseSalaryMin = salaryElement.getAttribute('data-base-salary-min');
        const baseSalaryMax = salaryElement.getAttribute('data-base-salary-max');
        
        if (baseSalary) {
            const baseValue = parseInt(baseSalary);
            if (!isNaN(baseValue)) {
                const finalSalary = Math.round(baseValue * currentCoefficient);
                const salaryAmount = salaryElement.querySelector('.salary-amount');
                if (salaryAmount) {
                    salaryAmount.textContent = formatNumber(finalSalary);
                }
            }
        }
        
        if (baseSalaryMin && baseSalaryMax) {
            const minValue = parseInt(baseSalaryMin);
            const maxValue = parseInt(baseSalaryMax);
            
            if (!isNaN(minValue) && !isNaN(maxValue)) {
                const finalMin = Math.round(minValue * currentCoefficient);
                const finalMax = Math.round(maxValue * currentCoefficient);
                
                const salaryAmountMin = salaryElement.querySelector('.salary-amount-min');
                const salaryAmountMax = salaryElement.querySelector('.salary-amount-max');
                
                if (salaryAmountMin) salaryAmountMin.textContent = formatNumber(finalMin);
                if (salaryAmountMax) salaryAmountMax.textContent = formatNumber(finalMax);
            }
        }
        
        // Удаляем любые существующие элементы с коэффициентом
        salaryElement.querySelectorAll('.price-coefficient').forEach(el => el.remove());
    });
}

// Удалите полностью функцию updateCoefficientBadge (если она есть где-то в коде)
        
        // Функция для обновления бейджа с коэффициентом
        
        
        // Остальные функции остаются без изменений...
        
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
                    } 
                    else if (element.tagName === 'TEXTAREA' && element.hasAttribute(`data-${currentLanguage}-placeholder`)) {
                        element.placeholder = element.getAttribute(`data-${currentLanguage}-placeholder`);
                    }
                    else if (element.tagName !== 'INPUT' && element.tagName !== 'SELECT' && element.tagName !== 'OPTION' && element.tagName !== 'TEXTAREA') {
                        if (text.includes('<br>')) {
                            element.innerHTML = text;
                        } else {
                            element.textContent = text;
                        }
                    }
                }
            });
            
            document.querySelectorAll('option').forEach(option => {
                if (option.hasAttribute(`data-${currentLanguage}`)) {
                    option.textContent = option.getAttribute(`data-${currentLanguage}`);
                }
            });

            document.querySelectorAll('input, textarea').forEach(element => {
                if (element.hasAttribute(`data-${currentLanguage}-placeholder`)) {
                    element.placeholder = element.getAttribute(`data-${currentLanguage}-placeholder`);
                }
            });
        }
        
        function updateLanguageButton() {
            const languageText = document.getElementById('languageText');
            languageText.textContent = currentLanguage.toUpperCase();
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
                document.getElementById('themeIcon').classList.remove('fa-moon');
                document.getElementById('themeIcon').classList.add('fa-sun');
            }
            
            applyLanguage();
            updateLanguageButton();
            
            const savedCity = localStorage.getItem('selectedCity');
            if (savedCity) {
                document.getElementById('currentCity').textContent = savedCity;
            }
        }
        
        // Функция открытия модального окна отклика на вакансию
        function openApplyModal(vacancy) {
            document.getElementById('applyVacancy').value = vacancy;
            document.getElementById('applyTitle').textContent = 'Отклик на вакансию: ' + vacancy;
            document.getElementById('applyModal').style.display = 'flex';
        }
        
        // Функция показа деталей вакансии (добавлен блок для driver)
        function showVacancyDetails(vacancyId) {
            const details = {
                'lamination': {
                    title: 'Сотрудник в цех ламинации ПВХ изделий',
                    content: `
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Lamination of PVC products in the workshop" data-ru="Ламинация ПВХ изделий в цеху">Ламинация ПВХ изделий в цеху</li>
                                    <li data-en="Work with lamination equipment" data-ru="Работа с оборудованием для ламинации">Работа с оборудованием для ламинации</li>
                                    <li data-en="Quality control of finished products" data-ru="Контроль качества готовой продукции">Контроль качества готовой продукции</li>
                                    <li data-en="Compliance with production standards" data-ru="Соблюдение производственных стандартов">Соблюдение производственных стандартов</li>
                                    <li data-en="Maintenance of workplace cleanliness" data-ru="Поддержание чистоты рабочего места">Поддержание чистоты рабочего места</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Secondary education" data-ru="Среднее образование">Среднее образование</li>
                                    <li data-en="Experience in production is desirable" data-ru="Опыт работы на производстве желателен">Опыт работы на производстве желателен</li>
                                    <li data-en="Responsibility and attentiveness" data-ru="Ответственность и внимательность">Ответственность и внимательность</li>
                                    <li data-en="Ability to work in a team" data-ru="Умение работать в команде">Умение работать в команде</li>
                                    <li data-en="Willingness to learn" data-ru="Готовность к обучению">Готовность к обучению</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Salary from 60,000 rubles" data-ru="Зарплата от 60 000 рублей">Зарплата от 60 000 рублей</li>
                                    <li data-en="Full-time employment" data-ru="Официальное трудоустройство">Официальное трудоустройство</li>
                                    <li data-en="Work schedule: 5/2, 8-hour day" data-ru="График работы: 5/2, 8-часовой день">График работы: 5/2, 8-часовой день</li>
                                    <li data-en="Training at the company's expense" data-ru="Обучение за счет компании">Обучение за счет компании</li>
                                    <li data-en="Career growth opportunities" data-ru="Возможности карьерного роста">Возможности карьерного роста</li>
                                    <li data-en="Friendly team" data-ru="Дружный коллектив">Дружный коллектив</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'glass-assembler': {
                    title: 'Сборщик стеклопакетов',
                    content: `
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Assembly of glass units according to specifications" data-ru="Сборка стеклопакетов по техническим заданиям">Сборка стеклопакетов по техническим заданиям</li>
                                    <li data-en="Quality control of glass and components" data-ru="Контроль качества стекла и комплектующих">Контроль качества стекла и комплектующих</li>
                                    <li data-en="Work with assembly equipment" data-ru="Работа со сборочным оборудованием">Работа со сборочным оборудованием</li>
                                    <li data-en="Packaging of finished products" data-ru="Упаковка готовой продукции">Упаковка готовой продукции</li>
                                    <li data-en="Compliance with safety regulations" data-ru="Соблюдение правил техники безопасности">Соблюдение правил техники безопасности</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Experience in assembly work is desirable" data-ru="Опыт сборочных работ желателен">Опыт сборочных работ желателен</li>
                                    <li data-en="Attention to detail" data-ru="Внимательность к деталям">Внимательность к деталям</li>
                                    <li data-en="Good eyesight" data-ru="Хорошее зрение">Хорошее зрение</li>
                                    <li data-en="Responsibility" data-ru="Ответственность">Ответственность</li>
                                    <li data-en="No bad habits" data-ru="Отсутствие вредных привычек">Отсутствие вредных привычек</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Salary from 70,000 rubles" data-ru="Зарплата от 70 000 рублей">Зарплата от 70 000 рублей</li>
                                    <li data-en="Full social package" data-ru="Полный социальный пакет">Полный социальный пакет</li>
                                    <li data-en="Comfortable working conditions" data-ru="Комфортные условия труда">Комфортные условия труда</li>
                                    <li data-en="Meals at the company's expense" data-ru="Питание за счет компании">Питание за счет компании</li>
                                    <li data-en="Professional development" data-ru="Профессиональное развитие">Профессиональное развитие</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'aluminum-assembler': {
                    title: 'Сборщик алюминиевых конструкций',
                    content: `
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Assembly of aluminum structures (windows, doors, facades)" data-ru="Сборка алюминиевых конструкций (окна, двери, фасады)">Сборка алюминиевых конструкций (окна, двери, фасады)</li>
                                    <li data-en="Reading technical drawings" data-ru="Чтение технических чертежей">Чтение технических чертежей</li>
                                    <li data-en="Work with hand and power tools" data-ru="Работа с ручным и электроинструментом">Работа с ручным и электроинструментом</li>
                                    <li data-en="Quality control of assembly" data-ru="Контроль качества сборки">Контроль качества сборки</li>
                                    <li data-en="Preparation of products for shipment" data-ru="Подготовка продукции к отгрузке">Подготовка продукции к отгрузке</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Experience in assembly of metal structures" data-ru="Опыт сборки металлоконструкций">Опыт сборки металлоконструкций</li>
                                    <li data-en="Technical mindset" data-ru="Технический склад ума">Технический склад ума</li>
                                    <li data-en="Ability to read drawings" data-ru="Умение читать чертежи">Умение читать чертежи</li>
                                    <li data-en="Accuracy" data-ru="Аккуратность">Аккуратность</li>
                                    <li data-en="Physical endurance" data-ru="Физическая выносливость">Физическая выносливость</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Salary from 60,000 rubles" data-ru="Зарплата от 60 000 рублей">Зарплата от 60 000 рублей</li>
                                    <li data-en="Performance-based bonuses" data-ru="Премии по результатам работы">Премии по результатам работы</li>
                                    <li data-en="Modern equipment" data-ru="Современное оборудование">Современное оборудование</li>
                                    <li data-en="Opportunity to learn new skills" data-ru="Возможность обучения новым навыкам">Возможность обучения новым навыкам</li>
                                    <li data-en="Stable work in a large company" data-ru="Стабильная работа в крупной компании">Стабильная работа в крупной компании</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'driver': {
                    title: 'Водитель на газель',
                    content: `
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Delivery of plastic and aluminum products (windows, doors)" data-ru="Доставка пластиковых и алюминиевых изделий (окон, дверей)">Доставка пластиковых и алюминиевых изделий (окон, дверей)</li>
                                    <li data-en="Delivery of additional materials (window sills, slopes, accessories)" data-ru="Доставка дополнительных материалов (подоконников, откосов, аксессуаров)">Доставка дополнительных материалов (подоконников, откосов, аксессуаров)</li>
                                    <li data-en="Routes in Krasnodar and Krasnodar Krai" data-ru="Маршруты по городу Краснодар и Краснодарскому краю">Маршруты по городу Краснодар и Краснодарскому краю</li>
                                    <li data-en="Vehicle maintenance (Gazelle)" data-ru="Обслуживание автомобиля (Газель)">Обслуживание автомобиля (Газель)</li>
                                    <li data-en="Documentation for shipments" data-ru="Оформление документов по отгрузкам">Оформление документов по отгрузкам</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Driver's license category B" data-ru="Водительские права категории B">Водительские права категории B</li>
                                    <li data-en="Experience driving a Gazelle from 1 year" data-ru="Опыт вождения Газели от 1 года">Опыт вождения Газели от 1 года</li>
                                    <li data-en="Knowledge of the city and region" data-ru="Знание города и края">Знание города и края</li>
                                    <li data-en="Responsibility, punctuality" data-ru="Ответственность, пунктуальность">Ответственность, пунктуальность</li>
                                    <li data-en="No serious traffic violations" data-ru="Отсутствие серьезных нарушений ПДД">Отсутствие серьезных нарушений ПДД</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Salary from 80,000 rubles" data-ru="Зарплата от 80 000 рублей">Зарплата от 80 000 рублей</li>
                                    <li data-en="Official employment" data-ru="Официальное трудоустройство">Официальное трудоустройство</li>
                                    <li data-en="Work schedule: 5/2, flexible start" data-ru="График работы: 5/2, гибкое начало">График работы: 5/2, гибкое начало</li>
                                    <li data-en="Company vehicle" data-ru="Автомобиль компании">Автомобиль компании</li>
                                    <li data-en="Fuel and maintenance at company expense" data-ru="Топливо и обслуживание за счет компании">Топливо и обслуживание за счет компании</li>
                                    <li data-en="Bonus for careful driving" data-ru="Премия за аккуратное вождение">Премия за аккуратное вождение</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'installer': {
                    title: 'Монтажник светопрозрачных конструкций',
                    content: `
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Installation of PVC windows, doors, stained glass" data-ru="Монтаж ПВХ окон, дверей, витражей">Монтаж ПВХ окон, дверей, витражей</li>
                                    <li data-en="Work at construction sites in Krasnodar and region" data-ru="Работа на строительных объектах в Краснодаре и крае">Работа на строительных объектах в Краснодаре и крае</li>
                                    <li data-en="Assembly and installation of structures" data-ru="Сборка и установка конструкций">Сборка и установка конструкций</li>
                                    <li data-en="Sealing and finishing of installation seams" data-ru="Герметизация и отделка монтажных швов">Герметизация и отделка монтажных швов</li>
                                    <li data-en="Quality control of installation work" data-ru="Контроль качества монтажных работ">Контроль качества монтажных работ</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Experience in installation of windows and doors from 1 year" data-ru="Опыт монтажа окон и дверей от 1 года">Опыт монтажа окон и дверей от 1 года</li>
                                    <li data-en="Availability of tools" data-ru="Наличие инструментов">Наличие инструментов</li>
                                    <li data-en="Driver's license category B" data-ru="Водительские права категории B">Водительские права категории B</li>
                                    <li data-en="No fear of heights" data-ru="Отсутствие боязни высоты">Отсутствие боязни высоты</li>
                                    <li data-en="Responsibility and punctuality" data-ru="Ответственность и пунктуальность">Ответственность и пунктуальность</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Salary 200,000 - 250,000 rubles" data-ru="Зарплата 200 000 - 250 000 рублей">Зарплата 200 000 - 250 000 рублей</li>
                                    <li data-en="Work in a team" data-ru="Работа в бригаде">Работа в бригаде</li>
                                    <li data-en="Company transport" data-ru="Транспорт компании">Транспорт компании</li>
                                    <li data-en="Full set of tools" data-ru="Полный комплект инструментов">Полный комплект инструментов</li>
                                    <li data-en="Workwear" data-ru="Рабочая одежда">Рабочая одежда</li>
                                    <li data-en="High income for quality work" data-ru="Высокий доход за качественную работу">Высокий доход за качественную работу</li>
                                </ul>
                            </div>
                        </div>
                    `
                },
                'trainee': {
                    title: 'Ученик в цех',
                    content: `
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Training in PVC products manufacturing" data-ru="Обучение производству ПВХ изделий">Обучение производству ПВХ изделий</li>
                                    <li data-en="Assistance to experienced workers" data-ru="Помощь опытным работникам">Помощь опытным работникам</li>
                                    <li data-en="Learning equipment operation" data-ru="Изучение работы оборудования">Изучение работы оборудования</li>
                                    <li data-en="Mastering production processes" data-ru="Освоение производственных процессов">Освоение производственных процессов</li>
                                    <li data-en="Performing simple operations under supervision" data-ru="Выполнение простых операций под руководством">Выполнение простых операций под руководством</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="No experience required" data-ru="Опыт работы не требуется">Опыт работы не требуется</li>
                                    <li data-en="Desire to learn and develop" data-ru="Желание учиться и развиваться">Желание учиться и развиваться</li>
                                    <li data-en="Hard work and discipline" data-ru="Трудолюбие и дисциплинированность">Трудолюбие и дисциплинированность</li>
                                    <li data-en="Responsibility" data-ru="Ответственность">Ответственность</li>
                                    <li data-en="Good health" data-ru="Хорошее здоровье">Хорошее здоровье</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                                <ul class="list-disc pl-5 space-y-2">
                                    <li data-en="Salary from 60,000 rubles during training" data-ru="Зарплата от 60 000 рублей во время обучения">Зарплата от 60 000 рублей во время обучения</li>
                                    <li data-en="Full training at company expense" data-ru="Полное обучение за счет компании">Полное обучение за счет компании</li>
                                    <li data-en="Mentor support" data-ru="Поддержка наставника">Поддержка наставника</li>
                                    <li data-en="Career growth after training" data-ru="Карьерный рост после обучения">Карьерный рост после обучения</li>
                                    <li data-en="Opportunity to get a profession" data-ru="Возможность получить профессию">Возможность получить профессию</li>
                                    <li data-en="Friendly team atmosphere" data-ru="Дружеская атмосфера в коллективе">Дружеская атмосфера в коллективе</li>
                                </ul>
                            </div>
                        </div>
                    `
                },

    'technical-staff': {
    title: 'Технический персонал',
    content: `
        <div class="space-y-6">
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Cleaning of office and production premises" data-ru="Уборка офисных и производственных помещений">Уборка офисных и производственных помещений</li>
                    <li data-en="Cleaning of toilets, locker rooms, shower rooms" data-ru="Уборка туалетов, раздевалок, душевых">Уборка туалетов, раздевалок, душевых</li>
                    <li data-en="Cleaning of cafeteria and dining areas" data-ru="Уборка столовой и зон приема пищи">Уборка столовой и зон приема пищи</li>
                    <li data-en="Waste disposal and garbage collection" data-ru="Вынос мусора и сбор отходов">Вынос мусора и сбор отходов</li>
                    <li data-en="Maintaining cleanliness and order" data-ru="Поддержание чистоты и порядка">Поддержание чистоты и порядка</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="No special education required" data-ru="Специальное образование не требуется">Специальное образование не требуется</li>
                    <li data-en="Responsibility and diligence" data-ru="Ответственность и добросовестность">Ответственность и добросовестность</li>
                    <li data-en="Good health" data-ru="Хорошее здоровье">Хорошее здоровье</li>
                    <li data-en="Punctuality" data-ru="Пунктуальность">Пунктуальность</li>
                    <li data-en="Ability to work independently" data-ru="Умение работать самостоятельно">Умение работать самостоятельно</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Salary from 40,000 rubles" data-ru="Зарплата от 40 000 рублей">Зарплата от 40 000 рублей</li>
                    <li data-en="Full-time employment" data-ru="Официальное трудоустройство">Официальное трудоустройство</li>
                    <li data-en="Work schedule: 5/2, day shift" data-ru="График работы: 5/2, дневная смена">График работы: 5/2, дневная смена</li>
                    <li data-en="Workwear and cleaning supplies" data-ru="Рабочая одежда и средства для уборки">Рабочая одежда и средства для уборки</li>
                    <li data-en="Stable work in a large company" data-ru="Стабильная работа в крупной компании">Стабильная работа в крупной компании</li>
                    <li data-en="Friendly team" data-ru="Дружный коллектив">Дружный коллектив</li>
                </ul>
            </div>
        </div>
    `
},
'mechanic': {
    title: 'Механик. Наладчик оборудования',
    content: `
        <div class="space-y-6">
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Maintenance and repair of production equipment" data-ru="Обслуживание и ремонт производственного оборудования">Обслуживание и ремонт производственного оборудования</li>
                    <li data-en="Setup and adjustment of machines for PVC window production" data-ru="Настройка и регулировка станков для производства ПВХ окон">Настройка и регулировка станков для производства ПВХ окон</li>
                    <li data-en="Preventive maintenance according to schedule" data-ru="Планово-предупредительные ремонты по графику">Планово-предупредительные ремонты по графику</li>
                    <li data-en="Troubleshooting and equipment diagnostics" data-ru="Устранение неисправностей и диагностика оборудования">Устранение неисправностей и диагностика оборудования</li>
                    <li data-en="Work with electrical and pneumatic systems" data-ru="Работа с электрическими и пневматическими системами">Работа с электрическими и пневматическими системами</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Secondary technical education" data-ru="Среднее техническое образование">Среднее техническое образование</li>
                    <li data-en="Experience as a mechanic or adjuster from 3 years" data-ru="Опыт работы механиком или наладчиком от 3 лет">Опыт работы механиком или наладчиком от 3 лет</li>
                    <li data-en="Knowledge of PVC window production equipment" data-ru="Знание оборудования для производства ПВХ окон">Знание оборудования для производства ПВХ окон</li>
                    <li data-en="Ability to read technical drawings and diagrams" data-ru="Умение читать технические чертежи и схемы">Умение читать технические чертежи и схемы</li>
                    <li data-en="Technical mindset and problem-solving skills" data-ru="Технический склад ума и навыки решения проблем">Технический склад ума и навыки решения проблем</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Salary from 90,000 rubles" data-ru="Зарплата от 90 000 рублей">Зарплата от 90 000 рублей</li>
                    <li data-en="Full social package" data-ru="Полный социальный пакет">Полный социальный пакет</li>
                    <li data-en="Work schedule: 5/2, day shift" data-ru="График работы: 5/2, дневная смена">График работы: 5/2, дневная смена</li>
                    <li data-en="Professional development and training" data-ru="Профессиональное развитие и обучение">Профессиональное развитие и обучение</li>
                    <li data-en="Modern equipment and tools" data-ru="Современное оборудование и инструменты">Современное оборудование и инструменты</li>
                    <li data-en="Performance-based bonuses" data-ru="Премии по результатам работы">Премии по результатам работы</li>
                </ul>
            </div>
        </div>
    `
},
'sales-manager': {
    title: 'Региональный менеджер по продажам',
    content: `
        <div class="space-y-6">
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Search and development of new clients in the region" data-ru="Поиск и развитие новых клиентов в регионе">Поиск и развитие новых клиентов в регионе</li>
                    <li data-en="Sales of plastic windows and structures" data-ru="Продажа пластиковых окон и конструкций">Продажа пластиковых окон и конструкций</li>
                    <li data-en="Work with construction companies and contractors" data-ru="Работа со строительными компаниями и подрядчиками">Работа со строительными компаниями и подрядчиками</li>
                    <li data-en="Preparation of commercial offers and contracts" data-ru="Подготовка коммерческих предложений и договоров">Подготовка коммерческих предложений и договоров</li>
                    <li data-en="Sales plan fulfillment" data-ru="Выполнение плана продаж">Выполнение плана продаж</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Higher education" data-ru="Высшее образование">Высшее образование</li>
                    <li data-en="Sales experience from 2 years" data-ru="Опыт продаж от 2 лет">Опыт продаж от 2 лет</li>
                    <li data-en="Experience in the window industry is desirable" data-ru="Опыт работы в оконной сфере желателен">Опыт работы в оконной сфере желателен</li>
                    <li data-en="Negotiation and communication skills" data-ru="Навыки ведения переговоров и коммуникации">Навыки ведения переговоров и коммуникации</li>
                    <li data-en="Active, result-oriented" data-ru="Активность, нацеленность на результат">Активность, нацеленность на результат</li>
                    <li data-en="Driver's license and personal car" data-ru="Водительские права и личный автомобиль">Водительские права и личный автомобиль</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Salary from 80,000 rubles + bonuses" data-ru="Зарплата от 80 000 рублей + премии">Зарплата от 80 000 рублей + премии</li>
                    <li data-en="Official employment" data-ru="Официальное трудоустройство">Официальное трудоустройство</li>
                    <li data-en="Flexible schedule" data-ru="Гибкий график работы">Гибкий график работы</li>
                    <li data-en="Business trips at company expense" data-ru="Командировки за счет компании">Командировки за счет компании</li>
                    <li data-en="Mobile communication and fuel compensation" data-ru="Компенсация мобильной связи и ГСМ">Компенсация мобильной связи и ГСМ</li>
                    <li data-en="Unlimited income based on results" data-ru="Неограниченный доход по результатам">Неограниченный доход по результатам</li>
                </ul>
            </div>
        </div>
    `
},
'designer': {
    title: 'Дизайнер-проектировщик',
    content: `
        <div class="space-y-6">
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Development of window and door design projects" data-ru="Разработка проектов окон и дверей">Разработка проектов окон и дверей</li>
                    <li data-en="Creation of 3D visualizations and renderings" data-ru="Создание 3D-визуализаций и рендеров">Создание 3D-визуализаций и рендеров</li>
                    <li data-en="Preparation of technical documentation and drawings" data-ru="Подготовка технической документации и чертежей">Подготовка технической документации и чертежей</li>
                    <li data-en="Consultation with clients on design solutions" data-ru="Консультация клиентов по дизайнерским решениям">Консультация клиентов по дизайнерским решениям</li>
                    <li data-en="Working with architects and designers" data-ru="Работа с архитекторами и дизайнерами">Работа с архитекторами и дизайнерами</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Higher education in design or architecture" data-ru="Высшее образование в области дизайна или архитектуры">Высшее образование в области дизайна или архитектуры</li>
                    <li data-en="Experience with AutoCAD, 3ds Max, SketchUp" data-ru="Опыт работы с AutoCAD, 3ds Max, SketchUp">Опыт работы с AutoCAD, 3ds Max, SketchUp</li>
                    <li data-en="Knowledge of window and door construction" data-ru="Знание конструкции окон и дверей">Знание конструкции окон и дверей</li>
                    <li data-en="Creative thinking and attention to detail" data-ru="Креативное мышление и внимание к деталям">Креативное мышление и внимание к деталям</li>
                    <li data-en="Portfolio of completed projects" data-ru="Портфолио выполненных проектов">Портфолио выполненных проектов</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Salary from 70,000 rubles" data-ru="Зарплата от 70 000 рублей">Зарплата от 70 000 рублей</li>
                    <li data-en="Possibility of remote work" data-ru="Возможность удаленной работы">Возможность удаленной работы</li>
                    <li data-en="Flexible work schedule" data-ru="Гибкий график работы">Гибкий график работы</li>
                    <li data-en="Interesting projects" data-ru="Интересные проекты">Интересные проекты</li>
                    <li data-en="Professional growth" data-ru="Профессиональный рост">Профессиональный рост</li>
                    <li data-en="Modern equipment and software" data-ru="Современное оборудование и ПО">Современное оборудование и ПО</li>
                </ul>
            </div>
        </div>
    `
},
'purchasing-manager': {
    title: 'Менеджер по закупкам',
    content: `
        <div class="space-y-6">
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Procurement of materials for window production" data-ru="Закупка материалов для производства окон">Закупка материалов для производства окон</li>
                    <li data-en="Search and selection of suppliers" data-ru="Поиск и выбор поставщиков">Поиск и выбор поставщиков</li>
                    <li data-en="Price negotiations and conclusion of contracts" data-ru="Переговоры по ценам и заключение договоров">Переговоры по ценам и заключение договоров</li>
                    <li data-en="Control of delivery deadlines" data-ru="Контроль сроков поставок">Контроль сроков поставок</li>
                    <li data-en="Inventory management" data-ru="Управление запасами">Управление запасами</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Higher education" data-ru="Высшее образование">Высшее образование</li>
                    <li data-en="Experience in procurement from 2 years" data-ru="Опыт работы в закупках от 2 лет">Опыт работы в закупках от 2 лет</li>
                    <li data-en="Knowledge of the market of building materials" data-ru="Знание рынка строительных материалов">Знание рынка строительных материалов</li>
                    <li data-en="Negotiation skills" data-ru="Навыки ведения переговоров">Навыки ведения переговоров</li>
                    <li data-en="Analytical thinking" data-ru="Аналитическое мышление">Аналитическое мышление</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Salary from 65,000 rubles" data-ru="Зарплата от 65 000 рублей">Зарплата от 65 000 рублей</li>
                    <li data-en="Official employment" data-ru="Официальное трудоустройство">Официальное трудоустройство</li>
                    <li data-en="Work schedule: 5/2, office" data-ru="График работы: 5/2, офис">График работы: 5/2, офис</li>
                    <li data-en="Career growth" data-ru="Карьерный рост">Карьерный рост</li>
                    <li data-en="Bonus for cost optimization" data-ru="Премия за оптимизацию затрат">Премия за оптимизацию затрат</li>
                </ul>
            </div>
        </div>
    `
},
'accountant': {
    title: 'Бухгалтер',
    content: `
        <div class="space-y-6">
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Job Description" data-ru="Описание работы">Описание работы</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Accounting for a manufacturing company" data-ru="Ведение бухгалтерского учета производственной компании">Ведение бухгалтерского учета производственной компании</li>
                    <li data-en="Preparation and submission of reports" data-ru="Подготовка и сдача отчетности">Подготовка и сдача отчетности</li>
                    <li data-en="Payroll calculation" data-ru="Расчет заработной платы">Расчет заработной платы</li>
                    <li data-en="Work with primary documentation" data-ru="Работа с первичной документацией">Работа с первичной документацией</li>
                    <li data-en="Interaction with tax authorities" data-ru="Взаимодействие с налоговыми органами">Взаимодействие с налоговыми органами</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="Requirements" data-ru="Требования">Требования</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Higher economic education" data-ru="Высшее экономическое образование">Высшее экономическое образование</li>
                    <li data-en="Experience as an accountant from 3 years" data-ru="Опыт работы бухгалтером от 3 лет">Опыт работы бухгалтером от 3 лет</li>
                    <li data-en="Knowledge of 1C: Accounting" data-ru="Знание 1С:Бухгалтерия">Знание 1С:Бухгалтерия</li>
                    <li data-en="Knowledge of tax legislation" data-ru="Знание налогового законодательства">Знание налогового законодательства</li>
                    <li data-en="Attention to detail and accuracy" data-ru="Внимательность и аккуратность">Внимательность и аккуратность</li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-lg mb-2" data-en="We Offer" data-ru="Мы предлагаем">Мы предлагаем</h4>
                <ul class="list-disc pl-5 space-y-2">
                    <li data-en="Salary from 55,000 rubles" data-ru="Зарплата от 55 000 рублей">Зарплата от 55 000 рублей</li>
                    <li data-en="Possibility of remote work" data-ru="Возможность удаленной работы">Возможность удаленной работы</li>
                    <li data-en="Flexible work schedule" data-ru="Гибкий график работы">Гибкий график работы</li>
                    <li data-en="Official employment" data-ru="Официальное трудоустройство">Официальное трудоустройство</li>
                    <li data-en="Paid vacation and sick leave" data-ru="Оплачиваемый отпуск и больничные">Оплачиваемый отпуск и больничные</li>
                </ul>
            </div>
        </div>
    `
}
            };

            const vacancyDetails = details[vacancyId] || {
                title: 'Подробности вакансии',
                content: '<p data-en="Detailed information about the vacancy will be added soon" data-ru="Подробная информация о вакансии скоро будет добавлена">Подробная информация о вакансии скоро будет добавлена</p>'
            };

            document.getElementById('vacancyDetailTitle').textContent = vacancyDetails.title;
            document.getElementById('vacancyDetailContent').innerHTML = vacancyDetails.content;
            
            // Применяем перевод к содержимому модального окна
            if (currentLanguage === 'en') {
                document.querySelectorAll('[data-en]').forEach(element => {
                    if (element.hasAttribute('data-en')) {
                        const text = element.getAttribute('data-en');
                        if (element.tagName !== 'INPUT' && element.tagName !== 'TEXTAREA') {
                            element.textContent = text;
                        }
                    }
                });
            }
            
            document.getElementById('vacancyDetailModal').style.display = 'flex';
        }

        // Основная инициализация при загрузке DOM
        document.addEventListener('DOMContentLoaded', function() {
            // Инициализация слайдера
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

            // Загрузка настроек
            loadSettings();
            
            // Обновляем зарплаты при загрузке страницы
            setTimeout(updateVacancySalaries, 500);
            
            // Кнопка "Наверх"
            window.addEventListener('scroll', function() {
                const toTop = document.getElementById('toTop');
                if (window.pageYOffset > 300) {
                    toTop.classList.remove('opacity-0', 'invisible');
                    toTop.classList.add('opacity-100', 'visible');
                } else {
                    toTop.classList.remove('opacity-100', 'visible');
                    toTop.classList.add('opacity-0', 'invisible');
                }
            });

            document.getElementById('toTop').addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            // Cookie баннер
            if (!localStorage.getItem('cookiesAccepted')) {
                setTimeout(() => {
                    document.getElementById('cookieBanner').classList.add('show');
                }, 1000);
            }

            document.getElementById('acceptCookies').addEventListener('click', function() {
                localStorage.setItem('cookiesAccepted', 'true');
                document.getElementById('cookieBanner').classList.remove('show');
            });

            document.getElementById('cancelCookies').addEventListener('click', function() {
                document.getElementById('cookieBanner').classList.remove('show');
            });

            // Переключение языка
            document.getElementById('languageToggle').addEventListener('click', toggleLanguage);
            
            // Переключение темы
            document.getElementById('themeToggle').addEventListener('click', toggleTheme);

            // Обработчики для кнопок "Откликнуться"
            document.querySelectorAll('.apply-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const vacancy = this.getAttribute('data-vacancy');
                    openApplyModal(vacancy);
                });
            });

            // Обработчики для модальных окон
            document.getElementById('closeApplyModal').addEventListener('click', function() {
                document.getElementById('applyModal').style.display = 'none';
            });

            document.getElementById('closeVacancyDetailModal').addEventListener('click', function() {
                document.getElementById('vacancyDetailModal').style.display = 'none';
            });

            // Закрытие модальных окон при клике вне
            document.addEventListener('click', function(e) {
                if (e.target === document.getElementById('applyModal')) {
                    document.getElementById('applyModal').style.display = 'none';
                }
                if (e.target === document.getElementById('vacancyDetailModal')) {
                    document.getElementById('vacancyDetailModal').style.display = 'none';
                }
                if (e.target === document.getElementById('cityModal')) {
                    document.getElementById('cityModal').style.display = 'none';
                }
            });

            // Форма отклика на вакансию
            document.getElementById('applyForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Здесь должна быть отправка формы на сервер
                const formData = {
                    vacancy: document.getElementById('applyVacancy').value,
                    name: document.getElementById('applyName').value,
                    phone: document.getElementById('applyPhone').value,
                    email: document.getElementById('applyEmail').value,
                    experience: document.getElementById('applyExperience').value,
                    comment: document.getElementById('applyComment').value
                };
                
                console.log('Application submitted:', formData);
                
                // Показать сообщение об успехе
                alert(currentLanguage === 'ru' ? 
                    'Ваш отклик успешно отправлен! Наш HR-специалист свяжется с вами в ближайшее время.' :
                    'Your application has been successfully sent! Our HR specialist will contact you soon.');
                
                // Закрыть модальное окно
                document.getElementById('applyModal').style.display = 'none';
                
                // Очистить форму
                this.reset();
            });

            // Форма отправки резюме
            document.getElementById('resumeForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Здесь должна быть отправка формы на сервер
                const formData = {
                    name: document.getElementById('resumeName').value,
                    phone: document.getElementById('resumePhone').value,
                    email: document.getElementById('resumeEmail').value,
                    position: document.getElementById('resumePosition').value,
                    experience: document.getElementById('resumeExperience').value,
                    education: document.getElementById('resumeEducation').value,
                    skills: document.getElementById('resumeSkills').value,
                    comment: document.getElementById('resumeComment').value
                };
                
                console.log('Resume submitted:', formData);
                
                // Показать сообщение об успехе
                alert(currentLanguage === 'ru' ? 
                    'Ваше резюме успешно отправлено! Мы рассмотрим его и свяжемся с вами при появлении подходящих вакансий.' :
                    'Your resume has been successfully sent! We will review it and contact you when suitable vacancies appear.');
                
                // Очистить форму
                this.reset();
            });

            // Чат-бот (остается без изменений)
            const chatButton = document.getElementById('chatButton');
            const chatWindow = document.getElementById('chatWindow');
            const closeChat = document.getElementById('closeChat');
            const sendMessage = document.getElementById('sendMessage');
            const chatInput = document.getElementById('chatInput');
            const chatBody = document.getElementById('chatBody');

            chatButton.addEventListener('click', function() {
                chatWindow.style.display = chatWindow.style.display === 'flex' ? 'none' : 'flex';
            });

            closeChat.addEventListener('click', function() {
                chatWindow.style.display = 'none';
            });

            sendMessage.addEventListener('click', function() {
                const message = chatInput.value.trim();
                if (message) {
                    askQuestion(message, message);
                    chatInput.value = '';
                }
            });

            chatInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage.click();
                }
            });

            // Выбор города (с обновлением зарплат)
            function initCitySearch() {
                const cityModal = document.getElementById('cityModal');
                const citySelectButton = document.getElementById('citySelectButton');
                const closeCityModal = document.getElementById('closeCityModal');
                const cityInput = document.getElementById('cityInput');
                const confirmCity = document.getElementById('confirmCity');
                const citySuggestions = document.getElementById('citySuggestions');
                const currentCity = document.getElementById('currentCity');

                if (!cityModal || !citySelectButton || !closeCityModal || !cityInput || !confirmCity || !citySuggestions || !currentCity) {
                    console.error('Не все элементы для выбора города найдены на странице');
                    return;
                }

                let selectedCityData = null;
                let searchTimeout = null;

                if (typeof russianCities === 'undefined') {
                    console.error('Список городов не доступен');
                    window.russianCities = [
                        { city: 'Москва', region: 'Московская область', full_name: 'г. Москва, Московская область' },
                        { city: 'Санкт-Петербург', region: 'Ленинградская область', full_name: 'г. Санкт-Петербург, Ленинградская область' },
                        { city: 'Краснодар', region: 'Краснодарский край', full_name: 'г. Краснодар, Краснодарский край' },
                        { city: 'Moscow', region: 'Moscow Oblast', full_name: 'Moscow, Moscow Oblast' },
                        { city: 'Saint Petersburg', region: 'Leningrad Oblast', full_name: 'Saint Petersburg, Leningrad Oblast' },
                        { city: 'Krasnodar', region: 'Krasnodar Krai', full_name: 'Krasnodar, Krasnodar Krai' }
                    ];
                }

                citySelectButton.addEventListener('click', function() {
                    cityModal.style.display = 'flex';
                    setTimeout(() => cityInput.focus(), 100);
                    cityInput.value = '';
                    citySuggestions.innerHTML = '';
                    confirmCity.disabled = true;
                    selectedCityData = null;
                });

                closeCityModal.addEventListener('click', function() {
                    closeCityModalFunc();
                });

                function closeCityModalFunc() {
                    cityModal.style.display = 'none';
                    citySuggestions.innerHTML = '';
                    cityInput.value = '';
                    confirmCity.disabled = true;
                    selectedCityData = null;
                }

                function searchCities(query) {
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
                                city.full_name.toLowerCase().includes(query.toLowerCase())
                            );
                            
                            displayCities(filteredCities);
                        }, 300);
                        
                    } catch (error) {
                        console.error('Ошибка при поиске городов:', error);
                        citySuggestions.innerHTML = '<div class="city-suggestion">Ошибка при поиске</div>';
                    }
                }

                function displayCities(cities) {
                    citySuggestions.innerHTML = '';
                    
                    if (cities.length > 0) {
                        const displayCities = cities.slice(0, 10);
                        
                        displayCities.forEach(city => {
                            const suggestion = document.createElement('div');
                            suggestion.className = 'city-suggestion';
                            suggestion.textContent = city.full_name;
                            
                            suggestion.addEventListener('click', function() {
                                cityInput.value = city.full_name;
                                selectedCityData = city;
                                citySuggestions.innerHTML = '';
                                confirmCity.disabled = false;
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

                cityInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    const query = this.value.trim();
                    
                    if (query.length === 0) {
                        citySuggestions.innerHTML = '';
                        confirmCity.disabled = true;
                        selectedCityData = null;
                        return;
                    }
                    
                    searchTimeout = setTimeout(() => {
                        searchCities(query);
                    }, 500);
                });

                confirmCity.addEventListener('click', function() {
                    if (selectedCityData) {
                        currentCity.textContent = selectedCityData.city;
                        
                        localStorage.setItem('selectedCity', selectedCityData.city);
                        localStorage.setItem('selectedCityData', JSON.stringify(selectedCityData));
                        
                        closeCityModalFunc();
                        
                        // Обновляем зарплаты после смены города
                        updateVacancySalaries();
                        
                        // Отправка данных на сервер (если пользователь авторизован)
                        sendCityToServer(selectedCityData);
                    }
                });

                function sendCityToServer(cityData) {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]');
                    
                    if (!csrfToken) {
                        console.log('CSRF токен не найден, пропускаем отправку на сервер');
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
                            throw new Error('Ошибка сервера');
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Город сохранен на сервере:', data);
                    })
                    .catch(error => {
                        console.error('Ошибка при сохранении города на сервере:', error);
                    });
                }

                window.addEventListener('click', function(e) {
                    if (e.target === cityModal) {
                        closeCityModalFunc();
                    }
                });

                const savedCity = localStorage.getItem('selectedCity');
                if (savedCity) {
                    currentCity.textContent = savedCity;
                } else {
                    currentCity.textContent = 'Краснодар';
                }
            }

            // Инициализация выбора города
            if (typeof russianCities === 'undefined') {
                // Если cities.js еще не загружен, ждем
                const checkCityScript = setInterval(() => {
                    if (typeof russianCities !== 'undefined') {
                        clearInterval(checkCityScript);
                        initCitySearch();
                        // Обновляем зарплаты после загрузки списка городов
                        setTimeout(updateVacancySalaries, 100);
                    }
                }, 100);
            } else {
                initCitySearch();
                // Обновляем зарплаты сразу
                setTimeout(updateVacancySalaries, 100);
            }

            // Плавная прокрутка к якорям
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const href = this.getAttribute('href');
                    if (href !== '#') {
                        e.preventDefault();
                        const target = document.querySelector(href);
                        if (target) {
                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>