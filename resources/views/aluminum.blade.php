<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-en="Aluminum Constructions - WinPro Window Factory" data-ru="Алюминиевые конструкции - Оконный завод WinPro">Алюминиевые конструкции - Оконный завод WinPro</title>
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
    button.text-red-600 {
    color: #dc2626 !important;
}

button.text-red-600:hover {
    color: #b91c1c !important;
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

    .product-card {
        background: var(--bg-primary);
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        height: 100%;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .product-image {
        height: 250px;
        width: 100%;
        object-fit: cover;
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

    /* Стили для таблицы сравнения */
    .comparison-table {
        width: 100%;
        border-collapse: collapse;
        margin: 2rem 0;
        box-shadow: var(--shadow);
        border-radius: 12px;
        overflow: hidden;
    }
    
    .comparison-table th {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        padding: 15px;
        text-align: center;
        font-weight: 600;
        font-size: 1.1rem;
    }
    
    .comparison-table td {
        padding: 12px 15px;
        border-bottom: 1px solid var(--border-color);
        text-align: center;
        background-color: var(--bg-primary);
    }
    
    .comparison-table tr:last-child td {
        border-bottom: none;
    }
    
    .comparison-table .feature-name {
        text-align: left;
        font-weight: 600;
        background-color: var(--bg-secondary);
    }
    
    .comparison-table .highlight {
        background-color: rgba(59, 130, 246, 0.1);
        font-weight: 600;
        color: var(--text-accent);
    }
    
    .comparison-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }
    
    .comparison-badge.best {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }
    
    .comparison-badge.good {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
    }
    
    .comparison-badge.standard {
        background: linear-gradient(135deg, #6b7280, #4b5563);
        color: white;
    }

    /* Стили для выбора изображений */
    .color-options .color-option {
        cursor: pointer;
        border: 2px solid transparent;
        border-radius: 8px;
        padding: 4px;
        transition: all 0.3s ease;
        text-align: center;
    }

    .color-options .color-option.active {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    }

    .color-options .color-option:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .color-options .color-option img {
        border-radius: 4px;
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

    /* Стили для таблицы характеристик */
    .spec-table {
        width: 100%;
        border-collapse: collapse;
        margin: 1rem 0;
    }
    
    .spec-table th, .spec-table td {
        border: 1px solid var(--border-color);
        padding: 8px 12px;
        text-align: left;
    }
    
    .spec-table th {
        background-color: var(--bg-secondary);
        font-weight: 600;
    }
    
    .price-coefficient {
        display: inline-block;
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.8rem;
        margin-left: 8px;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .swiper {
            height: 50vh; /* На мобильных уменьшаем высоту */
        }
        
        .comparison-table {
            display: block;
            overflow-x: auto;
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
    .dark .product-card {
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
    .product-image-container {
    height: 250px;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #ffffff;
    overflow: hidden;
    position: relative;
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
}

/* ИСПРАВЛЕНО: Изображение в карточке */
.product-card-image {
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
    transition: transform 0.3s ease;
    background-color: #ffffff;
}

.dark .product-image-container {
    background-color: #ffffff;
    border-bottom: 2px solid #e5e7eb;
}

.dark .product-card-image {
    background-color: #ffffff;
}

.image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #ffffff;
    color: #6b7280;
    font-size: 0.875rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
}

.product-card:hover .product-card-image {
    transform: scale(1.05);
}

/* ИСПРАВЛЕНО: Контейнер для контента карточки */
.product-card-content {
    padding: 1.5rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.product-card-title {
    font-size: 1.25rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
    color: var(--text-primary);
}

.product-card-description {
    color: var(--text-secondary);
    margin-bottom: 1rem;
    flex-grow: 1;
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

    <!-- Hero Section with Slider -->
    <section class="relative bg-blue-600 text-white overflow-hidden">
        <div class="swiper">
            <div class="swiper-wrapper">
                <!-- Слайд 1: Алюминиевые конструкции -->
                <div class="swiper-slide" style="background-image: url('/images/aluminum/autro1.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Aluminum structures" data-ru="Алюминиевые конструкции"></h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="A good choice for all professionals." data-ru="Хороший выбор для всех специалистов">Хороший выбор для всех специалистов</p>
                        <a href="#aluminum-windows" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                    </div>
                </div>
                
                <!-- Слайд 2: Доп конструкции -->
                <div class="swiper-slide" style="background-image: url('/images/aluminum/outro2.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Additional constructions" data-ru="Дополнительные конструкции">Дополнительные конструкции</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Even more choice of designs" data-ru="Еще больший выбор конструкций">Еще больший выбор конструкций</p>
                        <a href="#aluminum-doors" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                    </div>
                </div>
                
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>
    
    <section id="profile-comparison" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Profile Comparison" data-ru="Сравнение профилей">Сравнение профилей</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Choose the perfect profile for your project" data-ru="Выберите идеальный профиль для вашего проекта">Выберите идеальный профиль для вашего проекта</p>
        
        <div class="overflow-x-auto rounded-2xl shadow-2xl border border-gray-200">
            <table class="comparison-table">
                <thead>
                    <tr>
                        <th class="feature-name" data-en="Characteristics" data-ru="Характеристики">Характеристики</th>
                        <th>АЛНЕО<br>ALT 65</th>
                        <th>АЛЮТЕХ<br>ALT W62</th>
                        <th>Koning ALT<br>Premium 72</th>
                        <th>Köning<br>ALF 50</th>
                        <th>АЛНЕО<br>AL 45</th>
                        <th>Köning<br>ALR - 145</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="feature-name" data-en="Profile type" data-ru="Тип профиля">Тип профиля</td>
                        <td><span class="comparison-badge good" data-en="Warm" data-ru="Теплый">Теплый</span></td>
                        <td><span class="comparison-badge good" data-en="Warm" data-ru="Теплый">Теплый</span></td>
                        <td><span class="comparison-badge best" data-en="Premium Warm" data-ru="Премиум теплый">Премиум теплый</span></td>
                        <td><span class="comparison-badge good" data-en="Warm" data-ru="Теплый">Теплый</span></td>
                        <td><span class="comparison-badge standard" data-en="Cold" data-ru="Холодный">Холодный</span></td>
                        <td><span class="comparison-badge good" data-en="Sliding Warm" data-ru="Раздвижной теплый">Раздвижной теплый</span></td>
                    </tr>
                    <tr>
                        <td class="feature-name" data-en="Frame width, mm" data-ru="Ширина рамы, мм">Ширина рамы, мм</td>
                        <td>65</td>
                        <td>62</td>
                        <td class="highlight">72</td>
                        <td>50</td>
                        <td>45</td>
                        <td>145</td>
                    </tr>
                    <tr>
                        <td class="feature-name" data-en="Thermal resistance, m²·°C/W" data-ru="Термосопротивление, м²·°C/Вт">Термосопротивление, м²·°C/Вт</td>
                        <td>0.53</td>
                        <td>0.62</td>
                        <td class="highlight">1.06</td>
                        <td>0.78</td>
                        <td>0.20</td>
                        <td>0.64</td>
                    </tr>
                    <tr>
                        <td class="feature-name" data-en="Sound insulation, dB" data-ru="Звукоизоляция, дБ">Звукоизоляция, дБ</td>
                        <td>35</td>
                        <td>38</td>
                        <td class="highlight">42</td>
                        <td>32</td>
                        <td>25</td>
                        <td>40</td>
                    </tr>
                    <tr>
                        <td class="feature-name" data-en="Air chambers" data-ru="Воздушные камеры">Воздушные камеры</td>
                        <td>3</td>
                        <td>3</td>
                        <td>3</td>
                        <td>1</td>
                        <td>1</td>
                        <td>3</td>
                    </tr>
                    <tr>
                        <td class="feature-name" data-en="Max glass thickness, mm" data-ru="Макс. толщина стекла, мм">Макс. толщина стекла, мм</td>
                        <td>36</td>
                        <td>48</td>
                        <td class="highlight">52</td>
                        <td>36</td>
                        <td>24</td>
                        <td>48</td>
                    </tr>
                    <tr>
                        <td class="feature-name" data-en="Weight per m², kg" data-ru="Вес за м², кг">Вес за м², кг</td>
                        <td>12</td>
                        <td>13</td>
                        <td>15</td>
                        <td>10</td>
                        <td>8</td>
                        <td>18</td>
                    </tr>
                    <tr>
                        <td class="feature-name" data-en="Recommended application" data-ru="Рекомендуемое применение">Рекомендуемое применение</td>
                        <td><small data-en="Residential buildings, apartments" data-ru="Жилые дома, квартиры">Жилые дома, квартиры</small></td>
                        <td><small data-en="Facades, shop windows" data-ru="Фасады, витрины">Фасады, витрины</small></td>
                        <td><small data-en="Premium objects, northern regions" data-ru="Премиум объекты, северные регионы">Премиум объекты, северные регионы</small></td>
                        <td><small data-en="Entrance groups, offices" data-ru="Входные группы, офисы">Входные группы, офисы</small></td>
                        <td><small data-en="Interior partitions" data-ru="Внутренние перегородки">Внутренние перегородки</small></td>
                        <td><small data-en="Panoramic doors, winter gardens" data-ru="Панорамные двери, зимние сады">Панорамные двери, зимние сады</small></td>
                    </tr>
                    <tr>
                        <td class="feature-name" data-en="Price per m²" data-ru="Цена за м²">Цена за м²</td>
                        <td><span class="font-bold text-blue-600">8 500 ₽</span></td>
                        <td><span class="font-bold text-blue-600">9 200 ₽</span></td>
                        <td><span class="font-bold text-blue-600">12 500 ₽</span></td>
                        <td><span class="font-bold text-blue-600">11 800 ₽</span></td>
                        <td><span class="font-bold text-blue-600">6 500 ₽</span></td>
                        <td><span class="font-bold text-blue-600">15 800 ₽</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        </div>
    </div>
</section>

    <!-- Алюминиевые конструкции -->
    <section id="aluminum-constructions" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Aluminum Constructions" data-ru="Алюминиевые конструкции">Алюминиевые конструкции</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Modern solutions for any architectural tasks" data-ru="Современные решения для любых архитектурных задач">Современные решения для любых архитектурных задач</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 1: АЛНЕО ALT 65 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/aluminum/alum1.jpg" alt="АЛНЕО ALT 65" class="product-card-image" data-en-alt="АЛНЕО ALT 65 aluminum profile" data-ru-alt="Алюминиевый профиль АЛНЕО ALT 65" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>АЛНЕО ALT 65</div>';">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2" data-en="АЛНЕО ALT 65" data-ru="АЛНЕО ALT 65">АЛНЕО ALT 65</h3>
                    <p class="text-gray-600 mb-4" data-en="Thermal break aluminum profile with 3 air chambers" data-ru="Терморазрывный алюминиевый профиль с 3 воздушными камерами">Терморазрывный алюминиевый профиль с 3 воздушными камерами</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-aluminum-1">8 500</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showAluminumDetails('aluminum1')" data-en="Details" data-ru="Подробнее">
                            Подробнее <i class="fas fa-info-circle ml-1"></i>
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="АЛНЕО ALT 65" data-base-price="8500" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 2: АЛЮТЕХ ALT W62 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/aluminum/alum2.jpg" alt="АЛЮТЕХ ALT W62" class="product-card-image" data-en-alt="АЛЮТЕХ ALT W62 aluminum profile" data-ru-alt="Алюминиевый профиль АЛЮТЕХ ALT W62" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>АЛЮТЕХ ALT W62</div>';">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2" data-en="АЛЮТЕХ ALT W62" data-ru="АЛЮТЕХ ALT W62">АЛЮТЕХ ALT W62</h3>
                    <p class="text-gray-600 mb-4" data-en="Warm aluminum profile for facades and shop windows" data-ru="Теплый алюминиевый профиль для фасадов и витрин">Теплый алюминиевый профиль для фасадов и витрин</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-aluminum-2">9 200</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showAluminumDetails('aluminum2')" data-en="Details" data-ru="Подробнее">
                            Подробнее <i class="fas fa-info-circle ml-1"></i>
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="АЛЮТЕХ ALT W62" data-base-price="9200" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 3: Koning ALT Premium 72 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/aluminum/alum3.jpg" alt="Koning ALT Premium 72" class="product-card-image" data-en-alt="Koning ALT Premium 72 aluminum profile" data-ru-alt="Алюминиевый профиль Koning ALT Premium 72" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Koning ALT Premium 72</div>';">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2" data-en="Koning ALT Premium 72" data-ru="Koning ALT Premium 72">Koning ALT Premium 72</h3>
                    <p class="text-gray-600 mb-4" data-en="Premium thermal break aluminum profile with maximum insulation" data-ru="Премиальный терморазрывный алюминиевый профиль с максимальной изоляцией">Премиальный терморазрывный алюминиевый профиль с максимальной изоляцией</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-aluminum-3">12 500</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showAluminumDetails('aluminum3')" data-en="Details" data-ru="Подробнее">
                            Подробнее <i class="fas fa-info-circle ml-1"></i>
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Koning ALT Premium 72" data-base-price="12500" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 4: Köning ALF 50 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/aluminum/alum8.jpg" alt="Köning ALF 50" class="product-card-image" data-en-alt="Köning ALF 50 aluminum profile" data-ru-alt="Алюминиевый профиль Köning ALF 50" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Köning ALF 50</div>';">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2" data-en="Köning ALF 50" data-ru="Köning ALF 50">Köning ALF 50</h3>
                    <p class="text-gray-600 mb-4" data-en="Aluminum profile with excellent thermal insulation" data-ru="Алюминиевый профиль с отличной теплоизоляцией">Алюминиевый профиль с отличной теплоизоляцией</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-aluminum-4">11 800</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showAluminumDetails('aluminum4')" data-en="Details" data-ru="Подробнее">
                            Подробнее <i class="fas fa-info-circle ml-1"></i>
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Köning ALF 50" data-base-price="11800" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 5: АЛНЕО AL 45 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/aluminum/alum5.jpg" alt="АЛНЕО AL 45" class="product-card-image" data-en-alt="АЛНЕО AL 45 aluminum profile" data-ru-alt="Алюминиевый профиль АЛНЕО AL 45" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>АЛНЕО AL 45</div>';">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2" data-en="АЛНЕО AL 45" data-ru="АЛНЕО AL 45">АЛНЕО AL 45</h3>
                    <p class="text-gray-600 mb-4" data-en="Budget aluminum profile for interior partitions" data-ru="Бюджетный алюминиевый профиль для внутренних перегородок">Бюджетный алюминиевый профиль для внутренних перегородок</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-aluminum-5">6 500</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showAluminumDetails('aluminum5')" data-en="Details" data-ru="Подробнее">
                            Подробнее <i class="fas fa-info-circle ml-1"></i>
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="АЛНЕО AL 45" data-base-price="6500" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 6: Köning ALR - 145 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/aluminum/alum6.jpg" alt="Köning ALR - 145" class="product-card-image" data-en-alt="Köning ALR - 145 sliding system" data-ru-alt="Раздвижная система Köning ALR - 145" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Köning ALR - 145</div>';">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2" data-en="Köning ALR - 145" data-ru="Köning ALR - 145">Köning ALR - 145</h3>
                    <p class="text-gray-600 mb-4" data-en="Aluminum profile for sliding systems and panoramic doors" data-ru="Алюминиевый профиль для раздвижных систем и панорамных дверей">Алюминиевый профиль для раздвижных систем и панорамных дверей</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-aluminum-6">15 800</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showAluminumDetails('aluminum6')" data-en="Details" data-ru="Подробнее">
                            Подробнее <i class="fas fa-info-circle ml-1"></i>
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Köning ALR - 145" data-base-price="15800" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Дополнительные алюминиевые конструкции -->
<section id="additional-aluminum" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Additional Aluminum Constructions" data-ru="Дополнительные алюминиевые конструкции">Дополнительные алюминиевые конструкции</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Special solutions for complex architectural projects" data-ru="Специальные решения для сложных архитектурных проектов">Специальные решения для сложных архитектурных проектов</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 7: Зимний сад -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/aluminum/fasad.jpg" alt="Winter Garden System" class="product-card-image" data-en-alt="Aluminum winter garden system" data-ru-alt="Алюминиевая система зимнего сада" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Система зимнего сада</div>';">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2" data-en="Winter Garden System" data-ru="Система зимнего сада">Система зимнего сада</h3>
                    <p class="text-gray-600 mb-4" data-en="Aluminum construction for year-round greenhouses and conservatories" data-ru="Алюминиевая конструкция для круглогодичных оранжерей и зимних садов">Алюминиевая конструкция для круглогодичных оранжерей и зимних садов</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-aluminum-7">18 500</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showAluminumDetails('aluminum7')" data-en="Details" data-ru="Подробнее">
                            Подробнее <i class="fas fa-info-circle ml-1"></i>
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Система зимнего сада" data-base-price="18500" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 8: Алюминиевый фасад -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/aluminum/fasad2.jpg" alt="Facade System" class="product-card-image" data-en-alt="Aluminum facade system" data-ru-alt="Алюминиевая фасадная система" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Фасадная система</div>';">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2" data-en="Facade System" data-ru="Фасадная система">Фасадная система</h3>
                    <p class="text-gray-600 mb-4" data-en="Ventilated aluminum facade for commercial and residential buildings" data-ru="Вентилируемый алюминиевый фасад для коммерческих и жилых зданий">Вентилируемый алюминиевый фасад для коммерческих и жилых зданий</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-aluminum-8">14 200</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showAluminumDetails('aluminum8')" data-en="Details" data-ru="Подробнее">
                            Подробнее <i class="fas fa-info-circle ml-1"></i>
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Фасадная система" data-base-price="14200" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 9: Алюминиевые перегородки -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/aluminum/fasad3.jpg" alt="Office Partitions" class="product-card-image" data-en-alt="Aluminum office partitions" data-ru-alt="Алюминиевые офисные перегородки" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Офисные перегородки</div>';">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2" data-en="Office Partitions" data-ru="Офисные перегородки">Офисные перегородки</h3>
                    <p class="text-gray-600 mb-4" data-en="Modular aluminum partitions for office spaces" data-ru="Модульные алюминиевые перегородки для офисных пространств">Модульные алюминиевые перегородки для офисных пространств</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-aluminum-9">9 800</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showAluminumDetails('aluminum9')" data-en="Details" data-ru="Подробнее">
                            Подробнее <i class="fas fa-info-circle ml-1"></i>
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Офисные перегородки" data-base-price="9800" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Преимущества алюминиевых конструкций -->
    <section id="aluminum-benefits" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-900" data-en="Benefits of Aluminum Constructions" data-ru="Преимущества алюминиевых конструкций">Преимущества алюминиевых конструкций</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-weight text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3" data-en="Lightweight and Durable" data-ru="Легкость и прочность">Легкость и прочность</h3>
                    <p class="text-gray-600" data-en="Aluminum is 3 times lighter than steel but has high strength characteristics" data-ru="Алюминий в 3 раза легче стали, но имеет высокие прочностные характеристики">Алюминий в 3 раза легче стали, но имеет высокие прочностные характеристики</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-leaf text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3" data-en="Corrosion Resistance" data-ru="Коррозионная стойкость">Коррозионная стойкость</h3>
                    <p class="text-gray-600" data-en="Does not rust, does not require additional protective coating" data-ru="Не ржавеет, не требует дополнительного защитного покрытия">Не ржавеет, не требует дополнительного защитного покрытия</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-recycle text-purple-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3" data-en="Environmentally Friendly" data-ru="Экологичность">Экологичность</h3>
                    <p class="text-gray-600" data-en="100% recyclable material without loss of quality" data-ru="100% перерабатываемый материал без потери качества">100% перерабатываемый материал без потери качества</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                <div class="text-center">
                    <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-paint-brush text-yellow-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3" data-en="Design Flexibility" data-ru="Гибкость дизайна">Гибкость дизайна</h3>
                    <p class="text-gray-600" data-en="Allows creating structures of any shape and complexity" data-ru="Позволяет создавать конструкции любой формы и сложности">Позволяет создавать конструкции любой формы и сложности</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-fire text-red-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3" data-en="Fire Safety" data-ru="Пожарная безопасность">Пожарная безопасность</h3>
                    <p class="text-gray-600" data-en="Non-flammable material, meets all fire safety requirements" data-ru="Негорючий материал, соответствует всем требованиям пожарной безопасности">Негорючий материал, соответствует всем требованиям пожарной безопасности</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-temperature-low text-indigo-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3" data-en="Thermal Insulation" data-ru="Теплоизоляция">Теплоизоляция</h3>
                    <p class="text-gray-600" data-en="Modern thermal break profiles provide high energy efficiency" data-ru="Современные терморазрывные профили обеспечивают высокую энергоэффективность">Современные терморазрывные профили обеспечивают высокую энергоэффективность</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Модальное окно для заказа -->
    <div class="order-modal" id="orderModal">
        <div class="order-modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold" data-en="Order Aluminum Construction" data-ru="Заказ алюминиевой конструкции">Заказ алюминиевой конструкции</h3>
                <button id="closeOrderModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="orderForm" class="space-y-4">
                <input type="hidden" id="orderProduct" name="product">
                <input type="hidden" id="orderPrice" name="price">
                <input type="hidden" id="orderBasePrice" name="basePrice">
                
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
                    <label for="orderArea" class="block text-sm font-medium text-gray-700 mb-1" data-en="Construction area (m²)" data-ru="Площадь конструкции (м²)">Площадь конструкции (м²)</label>
                    <input type="number" id="orderArea" name="area" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="1" min="0.1" max="100" step="0.1" required>
                </div>
                
                <div>
                    <label for="orderAddress" class="block text-sm font-medium text-gray-700 mb-1" data-en="Installation address" data-ru="Адрес установки">Адрес установки</label>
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
                    <div class="flex justify-between mb-2">
                        <span data-en="Price per m²:" data-ru="Цена за м²:">Цена за м²:</span>
                        <span id="orderProductPrice" class="font-semibold"></span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span data-en="Area:" data-ru="Площадь:">Площадь:</span>
                        <span id="orderProductArea" class="font-semibold">1 м²</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span data-en="City coefficient:" data-ru="Коэффициент города:">Коэффициент города:</span>
                        <span id="orderCoefficient" class="font-semibold">1.00</span>
                    </div>
                    <hr class="my-2">
                    <div class="flex justify-between text-lg font-bold">
                        <span data-en="Total:" data-ru="Итого:">Итого:</span>
                        <span id="orderTotalPrice" class="font-semibold">0 ₽</span>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300" data-en="Submit Order" data-ru="Оформить заказ">
                    Оформить заказ
                </button>
            </form>
        </div>
    </div>
    <section id="aluminum-faq" class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Frequently Asked Questions" data-ru="Часто задаваемые вопросы">Часто задаваемые вопросы</h2>
        <p class="text-xl text-center text-gray-600 mb-16" data-en="Answers to popular questions about aluminum constructions" data-ru="Ответы на популярные вопросы по алюминиевым конструкциям">Ответы на популярные вопросы по алюминиевым конструкциям</p>
        
        <div class="space-y-6">
            <!-- Вопрос 1 -->
            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="What is the difference between warm and cold aluminum systems?" data-ru="Чем отличаются теплые и холодные алюминиевые системы?">Чем отличаются теплые и холодные алюминиевые системы?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="Warm aluminum systems have a thermal break - a polyamide insert that separates the inner and outer parts of the profile, significantly improving thermal insulation. Cold systems do not have such an insert and are intended for unheated premises or internal partitions." data-ru="Теплые алюминиевые системы имеют терморазрыв - полиамидную вставку, которая разделяет внутреннюю и внешнюю части профиля, значительно улучшая теплоизоляцию. Холодные системы не имеют такой вставки и предназначены для неотапливаемых помещений или внутренних перегородок.">
                        Теплые алюминиевые системы имеют терморазрыв - полиамидную вставку, которая разделяет внутреннюю и внешнюю части профиля, значительно улучшая теплоизоляцию. Холодные системы не имеют такой вставки и предназначены для неотапливаемых помещений или внутренних перегородок.
                    </p>
                </div>
            </div>
            
            <!-- Вопрос 2 -->
            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="What is the service life of aluminum structures?" data-ru="Какой срок службы алюминиевых конструкций?">Какой срок службы алюминиевых конструкций?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="The service life of quality aluminum structures is 50 years or more. Aluminum does not corrode, does not rot, does not require painting and special maintenance. All moving parts (fittings, seals) are designed for long-term use and can be replaced if necessary." data-ru="Срок службы качественных алюминиевых конструкций составляет 50 лет и более. Алюминий не подвержен коррозии, не гниет, не требует покраски и специального ухода. Все движущиеся части (фурнитура, уплотнители) рассчитаны на долгосрочное использование и могут быть заменены при необходимости.">
                        Срок службы качественных алюминиевых конструкций составляет 50 лет и более. Алюминий не подвержен коррозии, не гниет, не требует покраски и специального ухода. Все движущиеся части (фурнитура, уплотнители) рассчитаны на долгосрочное использование и могут быть заменены при необходимости.
                    </p>
                </div>
            </div>
            
            <!-- Вопрос 3 -->
            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="Is it possible to install aluminum windows in winter?" data-ru="Возможна ли установка алюминиевых окон зимой?">Возможна ли установка алюминиевых окон зимой?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="Yes, aluminum windows can be installed at any time of the year, including winter. Modern installation technologies and materials allow high-quality installation even at negative temperatures. However, some types of work (sealing with polyurethane foam) may require special conditions." data-ru="Да, алюминиевые окна можно устанавливать в любое время года, включая зиму. Современные технологии монтажа и материалы позволяют выполнить качественную установку даже при отрицательных температурах. Однако некоторые виды работ (герметизация монтажной пеной) могут потребовать специальных условий.">
                        Да, алюминиевые окна можно устанавливать в любое время года, включая зиму. Современные технологии монтажа и материалы позволяют выполнить качественную установку даже при отрицательных температурах. Однако некоторые виды работ (герметизация монтажной пеной) могут потребовать специальных условий.
                    </p>
                </div>
            </div>
            
            <!-- Вопрос 4 -->
            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="What glazing options are available for aluminum systems?" data-ru="Какие варианты остекления доступны для алюминиевых систем?">Какие варианты остекления доступны для алюминиевых систем?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="For aluminum systems, various glazing options are available: single-chamber and double-chamber double-glazed windows, energy-saving, sun-protection, triplex, laminated glass. The maximum glass unit thickness depends on the profile system and can reach 48-52 mm." data-ru="Для алюминиевых систем доступны различные варианты остекления: однокамерные и двухкамерные стеклопакеты, энергосберегающие, солнцезащитные, триплекс, ламинированные стекла. Максимальная толщина стеклопакета зависит от системы профиля и может достигать 48-52 мм.">
                        Для алюминиевых систем доступны различные варианты остекления: однокамерные и двухкамерные стеклопакеты, энергосберегающие, солнцезащитные, триплекс, ламинированные стекла. Максимальная толщина стеклопакета зависит от системы профиля и может достигать 48-52 мм.
                    </p>
                </div>
            </div>
            
            <!-- Вопрос 5 -->
            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="How to care for aluminum structures?" data-ru="Как ухаживать за алюминиевыми конструкциями?">Как ухаживать за алюминиевыми конструкциями?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="Aluminum requires minimal maintenance. It is enough to periodically wipe the profile with a damp cloth with a neutral detergent. Seals should be cleaned of dust and treated with silicone grease once a year. The fittings need lubrication of moving parts 1-2 times a year." data-ru="Алюминий требует минимального ухода. Достаточно периодически протирать профиль влажной тряпкой с нейтральным моющим средством. Уплотнители следует очищать от пыли и обрабатывать силиконовой смазкой раз в год. Фурнитура нуждается в смазке движущихся частей 1-2 раза в год.">
                        Алюминий требует минимального ухода. Достаточно периодически протирать профиль влажной тряпкой с нейтральным моющим средством. Уплотнители следует очищать от пыли и обрабатывать силиконовой смазкой раз в год. Фурнитура нуждается в смазке движущихся частей 1-2 раза в год.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Модальное окно для подробной информации -->
    <div class="detail-modal" id="detailModal">
        <div class="detail-modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold" id="detailTitle" data-en="Product Details" data-ru="Подробности товара">Подробности товара</h3>
                <button id="closeDetailModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div id="detailContent">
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
                <div class="message bot-message" data-en="Hello! I can help you choose the right aluminum construction. What interests you?" data-ru="Здравствуйте! Помогу подобрать подходящую алюминиевую конструкцию. Что вас интересует?">
                    Здравствуйте! Помогу подобрать подходящую алюминиевую конструкцию. Что вас интересует?
                </div>
            </div>
            <div class="chat-quick-questions">
                <button class="quick-question" onclick="askAluminumQuestion('Подобрать алюминиевые окна', 'Choose aluminum windows')">
                    <span data-en="Choose aluminum windows" data-ru="Подобрать алюминиевые окна">Подобрать алюминиевые окна</span>
                </button>
                <button class="quick-question" onclick="askAluminumQuestion('Рассчитать стоимость алюминиевой конструкции', 'Calculate aluminum construction cost')">
                    <span data-en="Calculate aluminum construction cost" data-ru="Рассчитать стоимость алюминиевой конструкции">Рассчитать стоимость алюминиевой конструкции</span>
                </button>
                <button class="quick-question" onclick="askAluminumQuestion('Узнать про терморазрывные профили', 'Learn about thermal break profiles')">
                    <span data-en="Learn about thermal break profiles" data-ru="Узнать про терморазрывные профили">Узнать про терморазрывные профили</span>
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
        
        function formatPrice(price) {
            return Math.round(price).toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
        }
        
        // Функция обновления цен на основе коэффициента города
        function updatePrices() {
            if (typeof getCurrentCityCoefficient !== 'function') {
                console.error('Функция getCurrentCityCoefficient не найдена');
                return;
            }
            
            currentCoefficient = getCurrentCityCoefficient();
            console.log('Текущий коэффициент цены:', currentCoefficient);
            
            // Обновляем все цены на странице
            document.querySelectorAll('.order-btn').forEach(button => {
                const basePrice = parseInt(button.getAttribute('data-base-price'));
                const productId = button.getAttribute('data-product').replace(/\s+/g, '-').toLowerCase();
                
                if (!isNaN(basePrice)) {
                    const finalPrice = Math.round(basePrice * currentCoefficient);
                    
                    // Обновляем отображение цены в карточке
                    const priceElement = button.closest('.product-card').querySelector('.text-lg.font-bold span');
                    if (priceElement) {
                        priceElement.textContent = formatPrice(finalPrice);
                    }
                    
                    // Обновляем коэффициент рядом с ценой
                    const coeffElement = button.closest('.product-card').querySelector('.price-coefficient');
                    if (coeffElement) {
                        coeffElement.textContent = `×${currentCoefficient.toFixed(2)}`;
                        coeffElement.title = `Коэффициент цены для города ${document.getElementById('currentCity').textContent}`;
                    }
                    
                    // Обновляем data-price для кнопки
                    button.setAttribute('data-price', finalPrice.toString());
                }
            });
        }
        
        // Функция открытия модального окна заказа
        function openOrderModal(product, basePrice, finalPrice) {
            document.getElementById('orderProduct').value = product;
            document.getElementById('orderBasePrice').value = basePrice;
            document.getElementById('orderPrice').value = finalPrice;
            document.getElementById('orderProductName').textContent = product;
            document.getElementById('orderProductPrice').textContent = formatPrice(finalPrice) + ' ₽/м²';
            document.getElementById('orderCoefficient').textContent = currentCoefficient.toFixed(2);
            
            calculateOrderTotal();
            document.getElementById('orderModal').style.display = 'flex';
        }
        
        // Функция расчета итоговой суммы заказа
        function calculateOrderTotal() {
            const pricePerM2 = parseFloat(document.getElementById('orderPrice').value);
            const area = parseFloat(document.getElementById('orderArea').value) || 1;
            const total = Math.round(pricePerM2 * area);
            
            document.getElementById('orderProductArea').textContent = area + ' м²';
            document.getElementById('orderTotalPrice').textContent = formatPrice(total) + ' ₽';
        }
        
        // Функция показа деталей алюминиевой конструкции
        function showAluminumDetails(productId) {
            const details = {
                'aluminum1': {
                    title: 'АЛНЕО ALT 65',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/aluminum/alum1.jpg" alt="АЛНЕО ALT 65" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Thermal break aluminum profile" data-ru="Терморазрывный алюминиевый профиль">Терморазрывный алюминиевый профиль</li>
                                        <li data-en="3 air chambers for improved insulation" data-ru="3 воздушные камеры для улучшенной изоляции">3 воздушные камеры для улучшенной изоляции</li>
                                        <li data-en="Frame width 65 mm" data-ru="Ширина рамы 65 мм">Ширина рамы 65 мм</li>
                                        <li data-en="Thermal protection 0.53 m²·°C/W" data-ru="Теплозащита 0.53 м²·°C/Вт">Теплозащита 0.53 м²·°C/Вт</li>
                                        <li data-en="Suitable for residential buildings" data-ru="Подходит для жилых зданий">Подходит для жилых зданий</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile type" data-ru="Тип профиля">Тип профиля</td>
                                        <td data-en="Thermal break" data-ru="Терморазрывный">Терморазрывный</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Frame width" data-ru="Ширина рамы">Ширина рамы</td>
                                        <td>65 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Air chambers" data-ru="Воздушные камеры">Воздушные камеры</td>
                                        <td>3</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Термическое сопротивление">Термическое сопротивление</td>
                                        <td>0.53 м²·°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>35 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Weight per m²" data-ru="Вес за м²">Вес за м²</td>
                                        <td>12 кг</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Residential buildings, apartments, offices, regions with moderate climate" data-ru="Жилые здания, квартиры, офисы, регионы с умеренным климатом">Жилые здания, квартиры, офисы, регионы с умеренным климатом</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'aluminum2': {
                    title: 'АЛЮТЕХ ALT W62',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/aluminum/alum2.jpg" alt="АЛЮТЕХ ALT W62" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Warm aluminum profile" data-ru="Теплый алюминиевый профиль">Теплый алюминиевый профиль</li>
                                        <li data-en="Optimized for facades and windows" data-ru="Оптимизирован для фасадов и окон">Оптимизирован для фасадов и окон</li>
                                        <li data-en="Frame width 62 mm" data-ru="Ширина рамы 62 мм">Ширина рамы 62 мм</li>
                                        <li data-en="Thermal protection 0.62 m²·°C/W" data-ru="Теплозащита 0.62 м²·°C/Вт">Теплозащита 0.62 м²·°C/Вт</li>
                                        <li data-en="Enhanced sealing system" data-ru="Усиленная система уплотнения">Усиленная система уплотнения</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile type" data-ru="Тип профиля">Тип профиля</td>
                                        <td data-en="Thermal break" data-ru="Терморазрывный">Терморазрывный</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Frame width" data-ru="Ширина рамы">Ширина рамы</td>
                                        <td>62 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Air chambers" data-ru="Воздушные камеры">Воздушные камеры</td>
                                        <td>3</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Термическое сопротивление">Термическое сопротивление</td>
                                        <td>0.62 м²·°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>38 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Maximum glass thickness" data-ru="Максимальная толщина стекла">Максимальная толщина стекла</td>
                                        <td>48 мм</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Building facades, commercial premises, shopping centers, office buildings" data-ru="Фасады зданий, коммерческие помещения, торговые центры, офисные здания">Фасады зданий, коммерческие помещения, торговые центры, офисные здания</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'aluminum3': {
                    title: 'Koning ALT Premium 72',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/aluminum/alum3.jpg" alt="Koning ALT Premium 72" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Premium thermal break profile" data-ru="Премиальный терморазрывный профиль">Премиальный терморазрывный профиль</li>
                                        <li data-en="Maximum thermal insulation" data-ru="Максимальная теплоизоляция">Максимальная теплоизоляция</li>
                                        <li data-en="Frame width 72 mm" data-ru="Ширина рамы 72 мм">Ширина рамы 72 мм</li>
                                        <li data-en="Thermal protection 1.06 m²·°C/W" data-ru="Теплозащита 1.06 м²·°C/Вт">Теплозащита 1.06 м²·°C/Вт</li>
                                        <li data-en="For premium class objects" data-ru="Для объектов премиум-класса">Для объектов премиум-класса</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile type" data-ru="Тип профиля">Тип профиля</td>
                                        <td data-en="Premium thermal break" data-ru="Премиальный терморазрыв">Премиальный терморазрыв</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Frame width" data-ru="Ширина рамы">Ширина рамы</td>
                                        <td>72 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Air chambers" data-ru="Воздушные камеры">Воздушные камеры</td>
                                        <td>3</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Термическое сопротивление">Термическое сопротивление</td>
                                        <td>1.06 м²·°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>42 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Maximum span" data-ru="Максимальный пролет">Максимальный пролет</td>
                                        <td>3.5 м</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Premium residential complexes, luxury cottages, hotels, business centers, buildings in northern regions" data-ru="Премиальные жилые комплексы, элитные коттеджи, отели, бизнес-центры, здания в северных регионах">Премиальные жилые комплексы, элитные коттеджи, отели, бизнес-центры, здания в северных регионах</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'aluminum4': {
                    title: 'Köning ALF 50',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/aluminum/alum8.jpg" alt="Köning ALF 50" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Thermal break aluminum profile" data-ru="Терморазрывный алюминиевый профиль">Терморазрывный алюминиевый профиль</li>
                                        <li data-en="Excellent thermal insulation" data-ru="Отличная теплоизоляция">Отличная теплоизоляция</li>
                                        <li data-en="Frame width 50 mm" data-ru="Ширина рамы 50 мм">Ширина рамы 50 мм</li>
                                        <li data-en="Thermal protection 0.78 m²·°C/W" data-ru="Теплозащита 0.78 м²·°C/Вт">Теплозащита 0.78 м²·°C/Вт</li>
                                        <li data-en="1 air chamber" data-ru="1 воздушная камера">1 воздушная камера</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile type" data-ru="Тип профиля">Тип профиля</td>
                                        <td data-en="Thermal break" data-ru="Терморазрывный">Терморазрывный</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Frame width" data-ru="Ширина рамы">Ширина рамы</td>
                                        <td>50 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Air chambers" data-ru="Воздушные камеры">Воздушные камеры</td>
                                        <td>1</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Термическое сопротивление">Термическое сопротивление</td>
                                        <td>0.78 м²·°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>32 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Maximum glass thickness" data-ru="Максимальная толщина стекла">Максимальная толщина стекла</td>
                                        <td>36 мм</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Entrance groups, offices, commercial buildings" data-ru="Входные группы, офисы, коммерческие здания">Входные группы, офисы, коммерческие здания</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'aluminum5': {
                    title: 'АЛНЕО AL 45',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/aluminum/alum5.jpg" alt="АЛНЕО AL 45" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Budget aluminum profile" data-ru="Бюджетный алюминиевый профиль">Бюджетный алюминиевый профиль</li>
                                        <li data-en="Cold system for interior use" data-ru="Холодная система для внутреннего применения">Холодная система для внутреннего применения</li>
                                        <li data-en="Frame width 45 mm" data-ru="Ширина рамы 45 мм">Ширина рамы 45 мм</li>
                                        <li data-en="Thermal protection 0.2 m²·°C/W" data-ru="Теплозащита 0.2 м²·°C/Вт">Теплозащита 0.2 м²·°C/Вт</li>
                                        <li data-en="1 air chamber" data-ru="1 воздушная камера">1 воздушная камера</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile type" data-ru="Тип профиля">Тип профиля</td>
                                        <td data-en="Cold system" data-ru="Холодная система">Холодная система</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Frame width" data-ru="Ширина рамы">Ширина рамы</td>
                                        <td>45 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Air chambers" data-ru="Воздушные камеры">Воздушные камеры</td>
                                        <td>1</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Термическое сопротивление">Термическое сопротивление</td>
                                        <td>0.2 м²·°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>25 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Maximum glass thickness" data-ru="Максимальная толщина стекла">Максимальная толщина стекла</td>
                                        <td>24 мм</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Interior partitions, showcases, interior doors, unheated premises" data-ru="Внутренние перегородки, витрины, межкомнатные двери, неотапливаемые помещения">Внутренние перегородки, витрины, межкомнатные двери, неотапливаемые помещения</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'aluminum6': {
                    title: 'Köning ALR - 145',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/aluminum/alum6.jpg" alt="Köning ALR - 145" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Aluminum profile for sliding systems" data-ru="Алюминиевый профиль для раздвижных систем">Алюминиевый профиль для раздвижных систем</li>
                                        <li data-en="Thermal break technology" data-ru="Технология терморазрыва">Технология терморазрыва</li>
                                        <li data-en="Frame width 145 mm" data-ru="Ширина рамы 145 мм">Ширина рамы 145 мм</li>
                                        <li data-en="Thermal protection 0.64 m²·°C/W" data-ru="Теплозащита 0.64 м²·°C/Вт">Теплозащита 0.64 м²·°C/Вт</li>
                                        <li data-en="3 air chambers" data-ru="3 воздушные камеры">3 воздушные камеры</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile type" data-ru="Тип профиля">Тип профиля</td>
                                        <td data-en="Thermal break sliding system" data-ru="Терморазрывная раздвижная система">Терморазрывная раздвижная система</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Frame width" data-ru="Ширина рамы">Ширина рамы</td>
                                        <td>145 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Air chambers" data-ru="Воздушные камеры">Воздушные камеры</td>
                                        <td>3</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Термическое сопротивление">Термическое сопротивление</td>
                                        <td>0.64 м²·°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>40 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Maximum glass thickness" data-ru="Максимальная толщина стекла">Максимальная толщина стекла</td>
                                        <td>48 мм</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Panoramic doors, sliding partitions, winter gardens, large openings" data-ru="Панорамные двери, раздвижные перегородки, зимние сады, большие проемы">Панорамные двери, раздвижные перегородки, зимние сады, большие проемы</p>
                                </div>
                            </div>
                        </div>
                    `
                }
            };

            const productDetails = details[productId] || {
                title: 'Детали товара',
                content: '<p data-en="Product information will be added soon." data-ru="Информация о товаре скоро будет добавлена.">Информация о товаре скоро будет добавлена.</p>'
            };

            document.getElementById('detailTitle').textContent = productDetails.title;
            document.getElementById('detailContent').innerHTML = productDetails.content;
            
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
            
            document.getElementById('detailModal').style.display = 'flex';
        }

        // Функция для чат-бота по алюминиевым конструкциям
        function askAluminumQuestion(questionRu, questionEn) {
            const question = currentLanguage === 'ru' ? questionRu : questionEn;
            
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
                typingIndicator.remove();
                
                const botMessage = document.createElement('div');
                botMessage.className = 'message bot-message';
                
                let response = '';
                if (questionRu === 'Подобрать алюминиевые окна') {
                    response = currentLanguage === 'ru' ? 
                        'Для алюминиевых окон рекомендую профиль АЛНЕО ALT 65 - оптимальное соотношение цены и качества. Для фасадов лучше подойдет АЛЮТЕХ ALT W62, а для премиальных объектов - Koning ALT Premium 72 с максимальной теплоизоляцией.' :
                        'For aluminum windows, I recommend the АЛНЕО ALT 65 profile - optimal price-quality ratio. For facades, АЛЮТЕХ ALT W62 is better, and for premium objects - Koning ALT Premium 72 with maximum thermal insulation.';
                } else if (questionRu === 'Рассчитать стоимость алюминиевой конструкции') {
                    response = currentLanguage === 'ru' ? 
                        'Стоимость алюминиевой конструкции зависит от типа профиля, площади, комплектации и вашего местоположения. Базовые цены указаны на сайте, но конечная стоимость рассчитывается с учетом коэффициента для вашего города. Выберите интересующую конструкцию и нажмите "Заказать" для точного расчета.' :
                        'The cost of an aluminum structure depends on the profile type, area, configuration and your location. Base prices are indicated on the website, but the final cost is calculated taking into account the coefficient for your city. Select the structure you are interested in and click "Order" for an accurate calculation.';
                } else if (questionRu === 'Узнать про терморазрывные профили') {
                    response = currentLanguage === 'ru' ? 
                        'Терморазрывные алюминиевые профили имеют полиамидную вставку между внутренней и внешней частями профиля, которая прерывает тепловой мост. Это повышает теплоизоляцию в 3-5 раз по сравнению с обычными алюминиевыми профилями. Такие профили подходят для жилых помещений и регионов с холодным климатом.' :
                        'Thermal break aluminum profiles have a polyamide insert between the inner and outer parts of the profile, which interrupts the thermal bridge. This improves thermal insulation by 3-5 times compared to conventional aluminum profiles. Such profiles are suitable for residential premises and regions with cold climates.';
                } else {
                    response = currentLanguage === 'ru' ? 
                        'Спасибо за ваш вопрос! Для получения подробной информации свяжитесь с нашими специалистами по телефону +7(989) 850-50-50.' :
                        'Thank you for your question! For more information, contact our specialists at +7(989) 850-50-50.';
                }
                
                botMessage.textContent = response;
                chatBody.appendChild(botMessage);
                
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 2000);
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

            // Обработчики для кнопок "Заказать"
            document.querySelectorAll('.order-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const product = this.getAttribute('data-product');
                    const basePrice = parseFloat(this.getAttribute('data-base-price'));
                    const finalPrice = parseFloat(this.getAttribute('data-price'));
                    openOrderModal(product, basePrice, finalPrice);
                });
            });

            // Обработчики для модальных окон
            document.getElementById('closeOrderModal').addEventListener('click', function() {
                document.getElementById('orderModal').style.display = 'none';
            });

            document.getElementById('closeDetailModal').addEventListener('click', function() {
                document.getElementById('detailModal').style.display = 'none';
            });

            // Закрытие модальных окон при клике вне
            document.addEventListener('click', function(e) {
                if (e.target === document.getElementById('orderModal')) {
                    document.getElementById('orderModal').style.display = 'none';
                }
                if (e.target === document.getElementById('detailModal')) {
                    document.getElementById('detailModal').style.display = 'none';
                }
                if (e.target === document.getElementById('cityModal')) {
                    document.getElementById('cityModal').style.display = 'none';
                }
            });

            // Форма заказа
            document.getElementById('orderForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Здесь должна быть отправка формы на сервер
                const formData = {
                    product: document.getElementById('orderProduct').value,
                    basePrice: document.getElementById('orderBasePrice').value,
                    finalPrice: document.getElementById('orderPrice').value,
                    coefficient: currentCoefficient,
                    area: document.getElementById('orderArea').value,
                    total: document.getElementById('orderTotalPrice').textContent,
                    name: document.getElementById('orderName').value,
                    phone: document.getElementById('orderPhone').value,
                    email: document.getElementById('orderEmail').value,
                    address: document.getElementById('orderAddress').value,
                    comment: document.getElementById('orderComment').value
                };
                
                console.log('Order submitted:', formData);
                
                // Показать сообщение об успехе
                alert(currentLanguage === 'ru' ? 
                    'Заказ успешно оформлен! Наш менеджер свяжется с вами в ближайшее время.' :
                    'Order successfully placed! Our manager will contact you soon.');
                
                // Закрыть модальное окно
                document.getElementById('orderModal').style.display = 'none';
                
                // Очистить форму
                this.reset();
            });

            // Обработчик изменения площади в форме заказа
            document.getElementById('orderArea').addEventListener('input', calculateOrderTotal);

            // Чат-бот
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
                    askAluminumQuestion(message, message);
                    chatInput.value = '';
                }
            });

            chatInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage.click();
                }
            });

            // Выбор города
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
                        
                        // Обновляем цены после смены города
                        updatePrices();
                        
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
                        // Обновляем цены после загрузки списка городов
                        setTimeout(updatePrices, 100);
                    }
                }, 100);
            } else {
                initCitySearch();
                // Обновляем цены сразу
                setTimeout(updatePrices, 100);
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
            
            // Обновляем цены при загрузке страницы
            setTimeout(updatePrices, 500);
        });
    </script>
</body>
</html>