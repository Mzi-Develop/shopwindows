<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-en="About Us - WinPro Window Factory" data-ru="О нас - Оконный завод WinPro">О нас - Оконный завод WinPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/js/cities.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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

        /* Стили для статичной формы партнерства */
        .partnership-form {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 24px;
            padding: 3rem;
            margin: 4rem auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .form-left {
            padding-right: 2rem;
            border-right: 1px solid #e5e7eb;
        }

        .form-right {
            padding-left: 2rem;
        }

        .form-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 2rem;
            text-align: center;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.5rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            background: white;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .submit-btn {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            border: none;
            padding: 1.2rem 2.5rem;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }

        /* Стили для анимаций */
        .city-modal, .order-modal {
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
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .city-modal.show, .order-modal.show {
            opacity: 1;
            display: flex;
        }

        .city-modal-content, .order-modal-content {
            transform: scale(0.9);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .city-modal.show .city-modal-content,
        .order-modal.show .order-modal-content {
            transform: scale(1);
            opacity: 1;
        }

        /* ИСПРАВЛЕННЫЙ СТИЛЬ ДЛЯ ЧАТ-БОТА */
        .chat-bot {
            position: fixed;
            bottom: 90px;
            right: 20px;
            z-index: 1000;
        }

        .chat-window {
            position: fixed;
            bottom: 160px; /* Положение выше кнопки чата */
            right: 20px;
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
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1001;
        }

        .chat-window.show {
            transform: translateY(0);
            opacity: 1;
            display: flex;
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
            opacity: 0;
            visibility: hidden;
        }

        .to-top.visible {
            opacity: 1;
            visibility: visible;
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
            display: flex;
            flex-direction: column;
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

        .value-card {
            background: var(--bg-primary);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid var(--border-color);
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .value-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 3rem 0;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--text-accent), #2563eb);
            color: white;
            padding: 2rem;
            border-radius: 1rem;
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }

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

        .dark .value-card {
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

        .dark .partnership-form {
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .swiper {
                height: 50vh;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }
            
            .form-left, .form-right {
                padding: 0;
                border: none;
            }
            
            /* ИСПРАВЛЕННЫЙ СТИЛЬ ДЛЯ МОБИЛЬНЫХ УСТРОЙСТВ */
            .chat-window {
                position: fixed;
                bottom: 160px;
                right: 10px;
                left: 10px;
                width: auto;
                height: 400px;
                z-index: 1001;
            }
            
            .chat-bot {
                bottom: 90px;
                right: 10px;
            }
            
            .to-top-button {
                bottom: 20px;
                right: 10px;
            }
        }

        @media (max-width: 640px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .swiper {
                height: 40vh;
            }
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
        .dark .dropdown-item {
            color: var(--text-secondary) !important;
        }

        .dark .dropdown-item:hover {
            background: var(--bg-tertiary) !important;
            color: var(--text-primary) !important;
        }

        .dark .dropdown-item a,
        .dark .dropdown-item button {
            color: var(--text-secondary) !important;
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            padding: 0;
        }

        .dark .dropdown-item a:hover,
        .dark .dropdown-item button:hover {
            color: var(--text-primary) !important;
        }

        .dark .border-gray-200 {
            border-color: var(--border-color) !important;
        }

        .dark .border-gray-700 {
            border-color: var(--border-color) !important;
        }

        .dark .text-gray-900 {
            color: var(--text-primary) !important;
        }

        .dark .text-gray-500 {
            color: var(--text-secondary) !important;
        }

        .dark .text-red-600 {
            color: #f87171 !important;
        }

        .dark .text-red-400 {
            color: #f87171 !important;
        }

        .dark .hover\:text-red-700:hover {
            color: #ef4444 !important;
        }

        .dark .bg-white {
            background-color: var(--bg-primary) !important;
        }

        .dark .border {
            border-color: var(--border-color) !important;
        }

        .dark .bg-white.rounded-2xl {
            background-color: var(--bg-secondary) !important;
            border: 1px solid var(--border-color) !important;
        }

        .dark .bg-white.rounded-2xl:hover {
            background-color: var(--bg-tertiary) !important;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .dark .prose h1,
        .dark .prose h2,
        .dark .prose h3 {
            color: var(--text-primary) !important;
        }

        .dark .prose p,
        .dark .prose li {
            color: var(--text-secondary) !important;
        }

        .dark .bg-gray-50.rounded-lg {
            background-color: var(--bg-tertiary) !important;
            border: 1px solid var(--border-color) !important;
        }

        .dark .text-gray-700 {
            color: var(--text-secondary) !important;
        }

        .dark .text-gray-600 {
            color: var(--text-secondary) !important;
        }

        .dark a.text-blue-600 {
            color: var(--text-accent) !important;
        }

        .dark a.text-blue-600:hover {
            color: #93c5fd !important;
        }
        
        button.text-red-600.dark\:text-red-400 {
            transition: color 0.3s ease;
        }

        button.text-red-600.dark\:text-red-400:hover {
            color: #ef4444 !important;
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

    <!-- Герой-слайдер -->
    <section class="relative bg-blue-600 text-white overflow-hidden">
        <div class="swiper">
            <div class="swiper-wrapper">
                <!-- Слайд 1: Пластиковые окна -->
                <div class="swiper-slide" style="background-image: url('/images/hero/mission.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Our Mission" data-ru="Наша миссия">Наша миссия</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="To provide the highest quality window solutions that combine modern design, energy efficiency and durability for maximum customer comfort." data-ru="Предоставлять клиентам самые качественные оконные решения, сочетающие современный дизайн, энергоэффективность и долговечность для максимального комфорта.">
                            Предоставлять клиентам самые качественные оконные решения, сочетающие современный дизайн, энергоэффективность и долговечность для максимального комфорта.
                        </p>
                        <button class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" onclick="document.getElementById('partnership-form').scrollIntoView({behavior: 'smooth'})" data-en="Become a Partner" data-ru="Стать партнером">Стать партнером</button>
                    </div>
                </div>
                
                <!-- Слайд 2: Алюминиевые окна -->
                <div class="swiper-slide" style="background-image: url('/images/hero/mission2.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Our Advantages" data-ru="Наши преимущества">Наши преимущества</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="10 years warranty, own production, professional installation and 24/7 support. We use only certified materials from European manufacturers." data-ru="10 лет гарантии, собственное производство, профессиональный монтаж и поддержка 24/7. Используем только сертифицированные материалы от европейских производителей.">
                            10 лет гарантии, собственное производство, профессиональный монтаж и поддержка 24/7. Используем только сертифицированные материалы от европейских производителей.
                        </p>
                        <button class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" onclick="document.getElementById('contacts').scrollIntoView({behavior: 'smooth'})" data-en="Contact Us" data-ru="Связаться с нами">Связаться с нами</button>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <!-- Статистика -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">10+</div>
                    <div class="stat-label" data-en="Years on the market" data-ru="Лет на рынке">Лет на рынке</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">5000+</div>
                    <div class="stat-label" data-en="Happy customers" data-ru="Довольных клиентов">Довольных клиентов</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">98%</div>
                    <div class="stat-label" data-en="Customer satisfaction" data-ru="Удовлетворенных клиентов">Удовлетворенных клиентов</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label" data-en="Support" data-ru="Поддержка">Поддержка</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Наши ценности -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4" data-en="Our Values" data-ru="Наши ценности">Наши ценности</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="What makes us special" data-ru="Что делает нас особенными">Что делает нас особенными</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-center" data-en="Quality" data-ru="Качество">Качество</h3>
                    <p class="text-gray-600 text-center" data-en="We use only certified materials from European manufacturers and control every stage of production." data-ru="Используем только сертифицированные материалы от европейских производителей и контролируем каждый этап производства.">
                        Используем только сертифицированные материалы от европейских производителей и контролируем каждый этап производства.
                    </p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-center" data-en="Customer Focus" data-ru="Клиентоориентированность">Клиентоориентированность</h3>
                    <p class="text-gray-600 text-center" data-en="Individual approach to each client, detailed consultation and support at all stages of cooperation." data-ru="Индивидуальный подход к каждому клиенту, подробная консультация и поддержка на всех этапах сотрудничества.">
                        Индивидуальный подход к каждому клиенту, подробная консультация и поддержка на всех этапах сотрудничества.
                    </p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-center" data-en="Innovation" data-ru="Инновации">Инновации</h3>
                    <p class="text-gray-600 text-center" data-en="We constantly improve production technologies, implement new solutions and follow market trends." data-ru="Постоянно совершенствуем технологии производства, внедряем новые решения и следим за трендами рынка.">
                        Постоянно совершенствуем технологии производства, внедряем новые решения и следим за трендами рынка.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Преимущества работы с нами -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4" data-en="Why Choose Us" data-ru="Почему выбирают нас">Почему выбирают нас</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Key advantages of cooperation" data-ru="Ключевые преимущества сотрудничества">Ключевые преимущества сотрудничества</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center p-6">
                    <div class="w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-tools text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="Own production" data-ru="Собственное производство">Собственное производство</h3>
                    <p class="text-gray-600" data-en="Full control over quality and deadlines" data-ru="Полный контроль качества и сроков">Полный контроль качества и сроков</p>
                </div>
                
                <div class="text-center p-6">
                    <div class="w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-shield-alt text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="Warranty 10 years" data-ru="Гарантия 10 лет">Гарантия 10 лет</h3>
                    <p class="text-gray-600" data-en="Official warranty for all products" data-ru="Официальная гарантия на всю продукцию">Официальная гарантия на всю продукцию</p>
                </div>
                
                <div class="text-center p-6">
                    <div class="w-16 h-16 mx-auto mb-4 bg-purple-100 rounded-full flex items-center justify-content">
                        <i class="fas fa-truck text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="Installation in 1 day" data-ru="Монтаж за 1 день">Монтаж за 1 день</h3>
                    <p class="text-gray-600" data-en="Fast and professional installation" data-ru="Быстрый и профессиональный монтаж">Быстрый и профессиональный монтаж</p>
                </div>
                
                <div class="text-center p-6">
                    <div class="w-16 h-16 mx-auto mb-4 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-headset text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2" data-en="24/7 support" data-ru="Поддержка 24/7">Поддержка 24/7</h3>
                    <p class="text-gray-600" data-en="Technical support at any time" data-ru="Техническая поддержка в любое время">Техническая поддержка в любое время</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Статичная форма "Стать партнером" -->
    <section id="partnership-form" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="partnership-form">
            <h2 class="form-title" data-en="BECOME A PARTNER" data-ru="СТАТЬ ПАРТНЕРОМ">
                <i class="fas fa-handshake mr-3"></i>
                СТАТЬ ПАРТНЕРОМ
            </h2>
            
            <div class="form-grid">
                <div class="form-left">
                    <h3 class="text-2xl font-bold mb-6 text-blue-800" data-en="Advantages of partnership" data-ru="Преимущества сотрудничества">Преимущества сотрудничества</h3>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-tags text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-lg" data-en="Quality products at our prices" data-ru="Качественная продукция по нашим ценам">Качественная продукция по нашим ценам</h4>
                                <p class="text-gray-600" data-en="Best price-quality ratio" data-ru="Лучшее соотношение цены и качества">Лучшее соотношение цены и качества</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-laptop-code text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-lg" data-en="Free software for window calculation" data-ru="Бесплатное ПО для расчета окон">Бесплатное ПО для расчета окон</h4>
                                <p class="text-gray-600" data-en="Professional calculation tools" data-ru="Профессиональные инструменты расчета">Профессиональные инструменты расчета</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-user-tie text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-lg" data-en="Personal manager for order calculation" data-ru="Персональный менеджер для расчета заказов">Персональный менеджер для расчета заказов</h4>
                                <p class="text-gray-600" data-en="Individual approach to each client" data-ru="Индивидуальный подход к каждому клиенту">Индивидуальный подход к каждому клиенту</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-4 flex-shrink-0">
                                <i class="fas fa-truck-fast text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-lg" data-en="Product delivery" data-ru="Доставка продукции">Доставка продукции</h4>
                                <p class="text-gray-600" data-en="Fast and reliable delivery" data-ru="Быстрая и надежная доставка">Быстрая и надежная доставка</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 p-4 rounded-xl">
                        <p class="text-blue-800 font-medium" data-en="Installation at your facilities will be performed by our specialists (for construction organizations)" data-ru="Монтаж к вашим объектам выполнит наши специалисты (для строительных организаций)">
                            Монтаж к вашим объектам выполнит наши специалисты (для строительных организаций)
                        </p>
                    </div>
                </div>
                
                <div class="form-right">
                    <h3 class="text-2xl font-bold mb-6 text-blue-800" data-en="Fill out the form" data-ru="Заполните форму">Заполните форму</h3>
                    
                    <form id="partnershipForm">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Your name" data-ru="Ваше имя">Ваше имя *</label>
                            <input type="text" name="name" required class="form-input" placeholder="Иван Иванов" data-en-placeholder="John Doe" data-ru-placeholder="Иван Иванов">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Phone number" data-ru="Номер телефона">Номер телефона *</label>
                            <input type="tel" name="phone" required class="form-input" placeholder="+7 (999) 123-45-67" data-en-placeholder="+7 (999) 123-45-67" data-ru-placeholder="+7 (999) 123-45-67">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Email" data-ru="Электронная почта">Электронная почта</label>
                            <input type="email" name="email" class="form-input" placeholder="example@mail.ru" data-en-placeholder="example@mail.ru" data-ru-placeholder="example@mail.ru">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Type of cooperation" data-ru="Вид сотрудничества">Вид сотрудничества</label>
                            <select name="cooperation_type" class="form-input">
                                <option value="" data-en="Select type" data-ru="Выберите тип">Выберите тип</option>
                                <option value="wholesale" data-en="Wholesale supplies" data-ru="Оптовые поставки">Оптовые поставки</option>
                                <option value="installation" data-en="Installation services" data-ru="Услуги монтажа">Услуги монтажа</option>
                                <option value="dealer" data-en="Dealership" data-ru="Дилерство">Дилерство</option>
                                <option value="other" data-en="Other" data-ru="Другое">Другое</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Message" data-ru="Сообщение">Сообщение</label>
                            <textarea name="message" rows="3" class="form-input" placeholder="Расскажите о ваших потребностях..." data-en-placeholder="Tell us about your needs..." data-ru-placeholder="Расскажите о ваших потребностях..."></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-paper-plane"></i>
                            <span data-en="Send Application" data-ru="Отправить заявку">Отправить заявку</span>
                        </button>
                        
                        <p class="text-center text-sm text-gray-500 mt-4">
                            <i class="fas fa-shield-alt mr-1"></i>
                            <span data-en="Your data is protected and will not be shared with third parties" data-ru="Ваши данные защищены и не будут переданы третьим лицам">Ваши данные защищены и не будут переданы третьим лицам</span>
                        </p>
                    </form>
                </div>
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

    <!-- Кнопка "Наверх" -->
    <div class="to-top-button">
        <button id="toTop" class="to-top">
            <i class="fas fa-chevron-up"></i>
        </button>
    </div>

    <!-- ИСПРАВЛЕННЫЙ ЧАТ-БОТ -->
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
                <div class="message bot-message" data-en="Hello! How can I help you?" data-ru="Здравствуйте! Чем могу Вам помочь?">
                    Здравствуйте! Чем могу Вам помочь?
                </div>
            </div>
            <div class="chat-quick-questions">
                <button class="quick-question" onclick="askQuestion('Получить консультацию', 'Get consultation')">
                    <span data-en="Get consultation" data-ru="Получить консультацию">Получить консультацию</span>
                </button>
                <button class="quick-question" onclick="askQuestion('Рассчитать стоимость окон', 'Calculate window cost')">
                    <span data-en="Calculate window cost" data-ru="Рассчитать стоимость окон">Рассчитать стоимость окон</span>
                </button>
                <button class="quick-question" onclick="askQuestion('Узнать о доставке и установке', 'Learn about delivery and installation')">
                    <span data-en="Learn about delivery and installation" data-ru="Узнать о доставке и установке">Узнать о доставке и установке</span>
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

 <script>
        // Глобальные переменные
        let currentLanguage = localStorage.getItem('language') || 'ru';
        let currentTheme = localStorage.getItem('theme') || 'light';
        let chatWindowVisible = false;
        let cityModalVisible = false;
        
        // Инициализация при загрузке страницы
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded - About Us page');
            
            // Инициализация слайдера
            initTopSlider();
            
            // Загружаем настройки
            loadSettings();
            
            // Инициализация компонентов
            initCitySearch();
            initChatBot();
            initOtherComponents();
            initPartnershipForm();
            
            console.log('All components initialized');
        });
        
        // Инициализация верхнего слайдера
        function initTopSlider() {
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
            
            console.log('Top slider initialized');
        }
        
        // Инициализация формы партнерства
        function initPartnershipForm() {
            const form = document.getElementById('partnershipForm');
            if (!form) return;
            
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(form);
                const data = Object.fromEntries(formData);
                
                // Валидация
                if (!data.name || !data.phone) {
                    showNotification(
                        currentLanguage === 'ru' ? 'Ошибка' : 'Error',
                        currentLanguage === 'ru' ? 'Заполните обязательные поля' : 'Fill in required fields',
                        'error'
                    );
                    return;
                }
                
                // Анимация отправки
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = `
                    <i class="fas fa-spinner fa-spin"></i>
                    <span>${currentLanguage === 'ru' ? 'Отправка...' : 'Sending...'}</span>
                `;
                submitBtn.disabled = true;
                
                // Имитация отправки на сервер
                setTimeout(() => {
                    console.log('Form data:', data);
                    
                    // Показать уведомление об успехе
                    showNotification(
                        currentLanguage === 'ru' ? 'Успешно!' : 'Success!',
                        currentLanguage === 'ru' ? 
                            `Заявка отправлена! ${data.name}, мы свяжемся с вами в ближайшее время по телефону ${data.phone}` :
                            `Application sent! ${data.name}, we will contact you soon by phone ${data.phone}`,
                        'success'
                    );
                    
                    // Сброс формы
                    form.reset();
                    
                    // Восстановить кнопку
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    
                }, 1500);
            });
        }
        
        // ИНИЦИАЛИЗАЦИЯ ВЫБОРА ГОРОДА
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
                    { city: 'Краснодар', region: 'Краснодарский край', full_name: 'г. Краснодар, Краснодарский край' },
                    { city: 'Москва', region: 'Московская область', full_name: 'г. Москва, Московская область' },
                    { city: 'Санкт-Петербург', region: 'Ленинградская область', full_name: 'г. Санкт-Петербург, Ленинградская область' }
                ];
            }

            citySelectButton.addEventListener('click', function() {
                cityModal.classList.add('show');
                document.body.style.overflow = 'hidden';
                cityInput.focus();
                cityInput.value = '';
                citySuggestions.innerHTML = '';
                confirmCity.disabled = true;
                selectedCityData = null;
            });

            closeCityModal.addEventListener('click', function() {
                cityModal.classList.remove('show');
                document.body.style.overflow = 'auto';
            });

            function searchCities(query) {
                console.log('Поиск города:', query);
                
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
                        
                        console.log('Найдено городов:', filteredCities.length);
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
                            console.log('Выбран город:', city);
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
                    
                    console.log('Город сохранен:', selectedCityData.city);
                    
                    cityModal.classList.remove('show');
                    document.body.style.overflow = 'auto';
                    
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
                    cityModal.classList.remove('show');
                    document.body.style.overflow = 'auto';
                }
            });

            const savedCity = localStorage.getItem('selectedCity');
            if (savedCity) {
                currentCity.textContent = savedCity;
            } else {
                currentCity.textContent = 'Краснодар';
            }
        }
        
        // ИНИЦИАЛИЗАЦИЯ ЧАТ-БОТА
        function initChatBot() {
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

            chatButton.addEventListener('click', function() {
                chatWindow.classList.toggle('show');
            });

            if (closeChat) {
                closeChat.addEventListener('click', function() {
                    chatWindow.classList.remove('show');
                });
            }

            // Отправка сообщения
            if (sendMessage && chatInput) {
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
            }

            // Быстрые вопросы
            document.querySelectorAll('.quick-question').forEach(btn => {
                btn.addEventListener('click', function() {
                    const ruText = this.querySelector('span').getAttribute('data-ru') || this.querySelector('span').textContent;
                    const enText = this.querySelector('span').getAttribute('data-en') || ruText;
                    askQuestion(ruText, enText);
                });
            });
        }
        
        // ФУНКЦИЯ ASKQUESTION
        function askQuestion(questionRu, questionEn) {
            const question = currentLanguage === 'ru' ? questionRu : questionEn;
            const chatBody = document.getElementById('chatBody');
            
            if (!chatBody) return;
            
            const userMessage = document.createElement('div');
            userMessage.className = 'message user-message';
            userMessage.textContent = question;
            chatBody.appendChild(userMessage);
            
            const typingIndicator = document.createElement('div');
            typingIndicator.className = 'message bot-message typing-indicator';
            typingIndicator.innerHTML = currentLanguage === 'ru' ? 
                'печатает<span class="typing-dots"><span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span></span>' :
                'typing<span class="typing-dots"><span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span></span>';
            chatBody.appendChild(typingIndicator);
            
            chatBody.scrollTop = chatBody.scrollHeight;
            
            setTimeout(() => {
                if (typingIndicator.parentNode) {
                    typingIndicator.remove();
                }
                
                const botMessage = document.createElement('div');
                botMessage.className = 'message bot-message';
                botMessage.textContent = getBotResponse(question);
                chatBody.appendChild(botMessage);
                
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 2000);
        }
        
        function getBotResponse(question) {
            const lowerQuestion = question.toLowerCase();
            
            if (lowerQuestion.includes('компан') || lowerQuestion.includes('about') || lowerQuestion.includes('company')) {
                return currentLanguage === 'ru' ? 
                    'WinPro - оконный завод с 2014 года. Мы специализируемся на производстве пластиковых и алюминиевых окон, остеклении балконов и установке дверей. Наша миссия - качественные и энергоэффективные решения для вашего комфорта.' :
                    'WinPro is a window factory since 2014. We specialize in the production of plastic and aluminum windows, balcony glazing and door installation. Our mission is to provide quality and energy efficient solutions for your comfort.';
            }
            
            if (lowerQuestion.includes('партнер') || lowerQuestion.includes('partner')) {
                return currentLanguage === 'ru' ? 
                    'Чтобы стать нашим партнером, заполните форму в разделе "Стать партнером". Мы предлагаем выгодные условия сотрудничества, персонального менеджера, бесплатное ПО для расчета и быструю доставку. Или позвоните напрямую менеджеру по партнерству Андрею: +7 (999) 638-00-31' :
                    'To become our partner, fill out the form in the "Become a Partner" section. We offer favorable cooperation terms, a personal manager, free calculation software and fast delivery. Or call the partnership manager directly: Andrey: +7 (999) 638-00-31';
            }
            
            if (lowerQuestion.includes('гарант') || lowerQuestion.includes('guarantee')) {
                return currentLanguage === 'ru' ? 
                    'Мы предоставляем гарантию 10 лет на всю нашу продукцию. Это официальная гарантия от производителя. Также предоставляем сервисное обслуживание в течение всего срока эксплуатации.' :
                    'We provide a 10-year warranty on all our products. This is an official manufacturer warranty. We also provide service maintenance throughout the entire service life.';
            }
            
            if (lowerQuestion.includes('связать') || lowerQuestion.includes('менеджер') || lowerQuestion.includes('contact')) {
                return currentLanguage === 'ru' ? 
                    'Вы можете связаться с нашим менеджером по телефону +7(989) 850-50-50, через чат на сайте или написать на okna.zavod.winpro@gmail.com. Мы работаем ежедневно с 9:00 до 20:00.' :
                    'You can contact our manager by phone +7(989) 850-50-50, via chat on the website or write to okna.zavod.winpro@gmail.com. We work daily from 9:00 to 20:00.';
            }
            
            // Стандартные ответы
            const responses = {
                ru: [
                    'Спасибо за ваш вопрос! Для получения подробной информации позвоните нам по телефону +7(989) 850-50-50.',
                    'Мы работаем ежедневно с 9:00 до 20:00. Приходите к нам в офис или оставьте заявку на сайте.'
                ],
                en: [
                    'Thank you for your question! For more information, call us at +7(989) 850-50-50.',
                    'We work daily from 9:00 to 20:00. Come to our office or leave a request on the website.'
                ]
            };
            
            const langResponses = responses[currentLanguage];
            return langResponses[Math.floor(Math.random() * langResponses.length)];
        }
        
        // Инициализация остальных компонентов
        function initOtherComponents() {
            // Кнопка "Наверх"
            const toTop = document.getElementById('toTop');
            if (toTop) {
                window.addEventListener('scroll', function() {
                    if (window.pageYOffset > 300) {
                        toTop.classList.add('visible');
                    } else {
                        toTop.classList.remove('visible');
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
                langToggle.addEventListener('click', function() {
                    currentLanguage = currentLanguage === 'ru' ? 'en' : 'ru';
                    localStorage.setItem('language', currentLanguage);
                    applyLanguage();
                    updateLanguageButton();
                });
            }
            
            // Переключение темы
            const themeToggle = document.getElementById('themeToggle');
            if (themeToggle) {
                themeToggle.addEventListener('click', function() {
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
                });
            }
            
            // Плавная прокрутка
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href !== '#' && href.startsWith('#')) {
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
            
            // Обновляем placeholder чата
            const chatInput = document.getElementById('chatInput');
            if (chatInput) {
                chatInput.placeholder = currentLanguage === 'ru' ? 
                    chatInput.getAttribute('data-ru-placeholder') : 
                    chatInput.getAttribute('data-en-placeholder');
            }
            
            // Обновляем placeholder выбора города
            const cityInput = document.getElementById('cityInput');
            if (cityInput) {
                cityInput.placeholder = currentLanguage === 'ru' ? 
                    cityInput.getAttribute('data-ru-placeholder') : 
                    cityInput.getAttribute('data-en-placeholder');
            }
        }
        
        function updateLanguageButton() {
            const languageText = document.getElementById('languageText');
            if (languageText) languageText.textContent = currentLanguage.toUpperCase();
        }
        
        function loadSettings() {
            // Загрузка темы
            const savedTheme = localStorage.getItem('theme') || 'light';
            if (savedTheme === 'dark') {
                document.body.classList.add('dark');
                const themeIcon = document.getElementById('themeIcon');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                }
                currentTheme = 'dark';
            }
            
            // Загрузка языка
            const savedLanguage = localStorage.getItem('language');
            if (savedLanguage) {
                currentLanguage = savedLanguage;
            }
            
            applyLanguage();
            updateLanguageButton();
            
            // Загрузка города
            const savedCity = localStorage.getItem('selectedCity');
            if (savedCity) {
                const currentCityElement = document.getElementById('currentCity');
                if (currentCityElement) {
                    currentCityElement.textContent = savedCity;
                }
            }
        }
        
        function showNotification(title, message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${type === 'error' ? 'bg-red-500' : 'bg-green-500'} text-white`;
            notification.innerHTML = `
                <div class="font-bold">${title}</div>
                <div class="text-sm">${message}</div>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 3000);
        }
    </script>
</body>
</html>