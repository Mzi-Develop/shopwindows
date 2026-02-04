<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-en="Glass Units - WinPro Window Factory" data-ru="Стеклопакеты - Оконный завод WinPro">Стеклопакеты - Оконный завод WinPro</title>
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

    /* Стили для таблицы характеристик стеклопакетов */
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
    .dark .detail-modal-content {
    background: var(--bg-secondary) !important; /* Более темный фон */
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

/* Таблица характеристик в темной теме */
.dark .spec-table {
    border-color: var(--border-color) !important;
}

.dark .spec-table th,
.dark .spec-table td {
    border-color: var(--border-color) !important;
    background-color: var(--bg-primary) !important;
    color: var(--text-secondary) !important;
}

.dark .spec-table th {
    background-color: var(--bg-tertiary) !important;
    color: var(--text-primary) !important;
    font-weight: 600;
}

/* Списки в темной теме */
.dark .detail-modal-content ul.list-disc li {
    color: var(--text-secondary) !important;
}

/* Цветные блоки в темной теме */
.dark .detail-modal-content .bg-blue-50 {
    background-color: rgba(59, 130, 246, 0.1) !important;
    border-color: rgba(59, 130, 246, 0.2) !important;
}

.dark .detail-modal-content .bg-green-50 {
    background-color: rgba(16, 185, 129, 0.1) !important;
    border-color: rgba(16, 185, 129, 0.2) !important;
}

/* Иконка закрытия в темной теме */
.dark #closeDetailModal {
    color: var(--text-secondary) !important;
}

.dark #closeDetailModal:hover {
    color: var(--text-primary) !important;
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

<section class="relative bg-blue-600 text-white overflow-hidden">
    <div class="swiper">
        <div class="swiper-wrapper">
            <!-- Слайд 1: Однокамерные стеклопакеты -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro1.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Single-Chamber Glass Units" data-ru="Однокамерные стеклопакеты">Однокамерные стеклопакеты</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Ideal for warm climates and interior partitions" data-ru="Идеальны для теплого климата и межкомнатных перегородок">Идеальны для теплого климата и межкомнатных перегородок</p>
                    <a href="#single-chamber" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 2: Двухкамерные стеклопакеты -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro2.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Double-Chamber Glass Units" data-ru="Двухкамерные стеклопакеты">Двухкамерные стеклопакеты</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Perfect thermal insulation and noise reduction" data-ru="Идеальная теплоизоляция и шумопоглощение">Идеальная теплоизоляция и шумопоглощение</p>
                    <a href="#double-chamber" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 3: Энергосберегающие стеклопакеты -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro3.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Energy-Saving Glass Units" data-ru="Энергосберегающие стеклопакеты">Энергосберегающие стеклопакеты</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Save on heating and keep warmth inside" data-ru="Экономьте на отоплении и сохраняйте тепло внутри">Экономьте на отоплении и сохраняйте тепло внутри</p>
                    <a href="#energy-saving" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 4: Шумоизоляционные стеклопакеты -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro4.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Noise-Insulating Glass Units" data-ru="Шумоизоляционные стеклопакеты">Шумоизоляционные стеклопакеты</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Complete silence in your home despite the noise of the city" data-ru="Полная тишина в доме несмотря на шум города">Полная тишина в доме несмотря на шум города</p>
                    <a href="#noise-insulating" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 5: Солнцезащитные стеклопакеты -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro5.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Sun-Protection Glass Units" data-ru="Солнцезащитные стеклопакеты">Солнцезащитные стеклопакеты</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Protection from heat in summer and warmth preservation in winter" data-ru="Защита от жары летом и сохранение тепла зимой">Защита от жары летом и сохранение тепла зимой</p>
                    <a href="#sun-protection" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 6: Тонированные стеклопакеты -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro6.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Tinted Glass Units" data-ru="Тонированные стеклопакеты">Тонированные стеклопакеты</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Stylish design and additional sun protection" data-ru="Стильный дизайн и дополнительная защита от солнца">Стильный дизайн и дополнительная защита от солнца</p>
                    <a href="#tinted" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

    <!-- Однокамерные стеклопакеты -->
    <section id="single-chamber" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="For cottages" data-ru="Для дачи">Для дачи</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="The best value for money" data-ru="Наилучшее соотношение цены с качеством">Наилучшее соотношение цены с качеством</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 1: 4-16-4 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/accessories/glas/glass1.jpg" alt="Single-chamber 4-16-4" class="product-card-image" data-en-alt="Single-chamber glass unit 4-16-4" data-ru-alt="Однокамерный стеклопакет 4-16-4" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Однокамерный 4-16-4</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Single-Chamber 4-16-4" data-ru="Однокамерный 4-16-4">Однокамерный 4-16-4</h3>
                    <p class="product-card-description text-gray-600" data-en="Includes two glasses with dried air between them" data-ru="Включают в себя два стекла, пространство между которыми заполнено осушенным воздухом">Включают в себя два стекла, пространство между которыми заполнено осушенным воздухом</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-1">3 200</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('glass1')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Однокамерный 4-16-4" data-base-price="3200" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 8: ТРЕХКАМЕРНЫЙ 4-8-4-8-4-8-4 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/accessories/glas/glass9.jpg" alt="Three-chamber 4-8-4-8-4-8-4" class="product-card-image" data-en-alt="Three-chamber glass unit 4-8-4-8-4-8-4" data-ru-alt="Трехкамерный стеклопакет 4-8-4-8-4-8-4" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Трехкамерный 4-8-4-8-4-8-4</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Three-Chamber 4-8-4-8-4-8-4" data-ru="Трехкамерный 4-8-4-8-4-8-4">Трехкамерный 4-8-4-8-4-8-4</h3>
                    <p class="product-card-description text-gray-600" data-en="Maximum thermal insulation with 4 glasses and 3 chambers" data-ru="Максимальная теплоизоляция с 4 стеклами и 3 камерами">Максимальная теплоизоляция с 4 стеклами и 3 камерами</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-8">6 500</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('glass8')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Трехкамерный 4-8-4-8-4-8-4" data-base-price="6500" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 9: УДАРОПРОЧНЫЙ 6-10-6 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/accessories/glas/glass3.jpg" alt="Impact-resistant 6-10-6" class="product-card-image" data-en-alt="Impact-resistant glass unit 6-10-6" data-ru-alt="Ударопрочный стеклопакет 6-10-6" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Ударопрочный 6-10-6</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Impact-Resistant 6-10-6" data-ru="Ударопрочный 6-10-6">Ударопрочный 6-10-6</h3>
                    <p class="product-card-description text-gray-600" data-en="Tempered glass for increased safety and protection" data-ru="Закаленное стекло для повышенной безопасности и защиты">Закаленное стекло для повышенной безопасности и защиты</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-9">5 800</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('glass9')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Ударопрочный 6-10-6" data-base-price="5800" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Двухкамерные стеклопакеты -->
<section id="double-chamber" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="For an apartment" data-ru="Для квартиры">Для квартиры</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="A professional choice in the field of window installation" data-ru="Профессиональный выбор в сфере монтажа окон">Профессиональный выбор в сфере монтажа окон</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 3: 4-10-4-10-4 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/accessories/glas/glass8.jpg" alt="Double-chamber 4-10-4-10-4" class="product-card-image" data-en-alt="Double-chamber glass unit 4-10-4-10-4" data-ru-alt="Двухкамерный стеклопакет 4-10-4-10-4" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Двухкамерный 4-10-4-10-4</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Double-Chamber 4-10-4-10-4" data-ru="Двухкамерный 4-10-4-10-4">Двухкамерный 4-10-4-10-4</h3>
                    <p class="product-card-description text-gray-600" data-en="Constructively contain 3 glasses, create 2 chambers filled with dry air" data-ru="Конструктивно такие стеклопакеты содержат 3 стекла, создают 2 камеры, которые заполняются сухим воздухом">Конструктивно такие стеклопакеты содержат 3 стекла, создают 2 камеры, которые заполняются сухим воздухом</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-3">4 800</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('glass3')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Двухкамерный 4-10-4-10-4" data-base-price="4800" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 2: 4-16-4И -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/accessories/glas/glass6.jpg" alt="Energy-saving 4-16-4И" class="product-card-image" data-en-alt="Energy-saving glass unit 4-16-4И" data-ru-alt="Энергосберегающий 4-16-4И" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Энергосберегающий 4-16-4И</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Energy-Saving 4-16-4И" data-ru="Энергосберегающий 4-16-4И">Энергосберегающий 4-16-4И</h3>
                    <p class="product-card-description text-gray-600" data-en="Glasses with magnetron coating reflect heat back into the room" data-ru="Стекла с магнетронным напылением отражают обратно в помещение тепловую энергию от отопительных приборов">Стекла с магнетронным напылением отражают обратно в помещение тепловую энергию от отопительных приборов</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-2">4 200</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('glass2')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Энергосберегающий 4-16-4И" data-base-price="4200" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 10: Двухкамерный энергосберегающий 4-12-4-12-4И -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/accessories/glas/glass10.jpg" alt="Double-chamber energy-saving 4-12-4-12-4И" class="product-card-image" data-en-alt="Double-chamber energy-saving glass unit 4-12-4-12-4И" data-ru-alt="Двухкамерный энергосберегающий 4-12-4-12-4И" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Двухкамерный энергосберегающий 4-12-4-12-4И</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Double-Chamber Energy-Saving 4-12-4-12-4И" data-ru="Двухкамерный энергосберегающий 4-12-4-12-4И">Двухкамерный энергосберегающий 4-12-4-12-4И</h3>
                    <p class="product-card-description text-gray-600" data-en="Two-chamber glass unit with i-coating for maximum thermal insulation and energy efficiency" data-ru="Двухкамерный стеклопакет с i-покрытием для максимальной теплоизоляции и энергоэффективности">Двухкамерный стеклопакет с i-покрытием для максимальной теплоизоляции и энергоэффективности</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-10">5 800</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('glass10')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Двухкамерный энергосберегающий 4-12-4-12-4И" data-base-price="5800" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Специализированные стеклопакеты -->
<section id="specialized" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Specialized Glass Units" data-ru="Специализированные стеклопакеты">Специализированные стеклопакеты</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Glass units with special properties for specific needs" data-ru="Стеклопакеты со специальными свойствами для конкретных задач">Стеклопакеты со специальными свойствами для конкретных задач</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 4: 6-12-6 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/accessories/glas/glass5.jpg" alt="Noise-insulating 6-12-6" class="product-card-image" data-en-alt="Noise-insulating glass unit 6-12-6" data-ru-alt="Шумоизоляционный 6-12-6" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Шумоизоляционный 6-12-6</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Noise-Insulating 6-12-6" data-ru="Шумоизоляционный 6-12-6">Шумоизоляционный 6-12-6</h3>
                    <p class="product-card-description text-gray-600" data-en="Dampens low and high frequency noises by using glass and distance frame of different width" data-ru="Гасит низкочастотные и высокочастотные шумы. Это достигается за счет применения стекло и дистанционной ранки разной ширины.">Гасит низкочастотные и высокочастотные шумы. Это достигается за счет применения стекло и дистанционной ранки разной ширины.</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-4">5 200</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('glass4')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Шумоизоляционный 6-12-6" data-base-price="5200" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 5: 4MO-16-4 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/accessories/glas/glass7.jpg" alt="Sun-protection 4MO-16-4" class="product-card-image" data-en-alt="Sun-protection glass unit 4MO-16-4" data-ru-alt="Солнцезащитный 4MO-16-4" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Солнцезащитный 4MO-16-4</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Sun-Protection 4MO-16-4" data-ru="Солнцезащитный 4MO-16-4">Солнцезащитный 4MO-16-4</h3>
                    <p class="product-card-description text-gray-600" data-en="Reliably protects the room not only from excessive heat in summer days; but also keeps heat inside the room in winter" data-ru="Надежно защищает помещение не только от излишнего тепла в летние дни; но и сохраняет тепло внутри помещения зимой">Надежно защищает помещение не только от излишнего тепла в летние дни; но и сохраняет тепло внутри помещения зимой</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-5">5 500</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('glass5')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Солнцезащитный 4MO-16-4" data-base-price="5500" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 6: 4БРОНЗА-16-4 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/accessories/glas/glass4.jpg" alt="Tinted 4БРОНЗА-16-4" class="product-card-image" data-en-alt="Tinted glass unit 4БРОНЗА-16-4" data-ru-alt="Тонированный 4БРОНЗА-16-4" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Тонированный 4БРОНЗА-16-4</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Tinted 4БРОНЗА-16-4" data-ru="Тонированный 4БРОНЗА-16-4">Тонированный 4БРОНЗА-16-4</h3>
                    <p class="product-card-description text-gray-600" data-en="When tinting 'in mass' glasses acquire colors and shades during manufacturing. The selected glass color remains for many years" data-ru="При тонировке «в массе» стекла приобретают цвета и оттенки в процессе изготовления. Выбранный цвет стекла остается на долгие годы">При тонировке «в массе» стекла приобретают цвета и оттенки в процессе изготовления. Выбранный цвет стекла остается на долгие годы</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-6">5 000</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('glass6')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Тонированный 4БРОНЗА-16-4" data-base-price="5000" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Модальное окно для заказа -->
    <div class="order-modal" id="orderModal">
        <div class="order-modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold" data-en="Order Glass Unit" data-ru="Заказ стеклопакета">Заказ стеклопакета</h3>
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
                    <label for="orderArea" class="block text-sm font-medium text-gray-700 mb-1" data-en="Glass unit area (m²)" data-ru="Площадь стеклопакета (м²)">Площадь стеклопакета (м²)</label>
                    <input type="number" id="orderArea" name="area" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="1" min="0.1" max="50" step="0.1" required>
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
                <div class="message bot-message" data-en="Hello! I can help you choose the right glass unit. What interests you?" data-ru="Здравствуйте! Помогу подобрать подходящий стеклопакет. Что вас интересует?">
                    Здравствуйте! Помогу подобрать подходящий стеклопакет. Что вас интересует?
                </div>
            </div>
            <div class="chat-quick-questions">
                <button class="quick-question" onclick="askQuestion('Подобрать стеклопакет для квартиры', 'Choose glass unit for apartment')">
                    <span data-en="Choose glass unit for apartment" data-ru="Подобрать стеклопакет для квартиры">Подобрать стеклопакет для квартиры</span>
                </button>
                <button class="quick-question" onclick="askQuestion('Рассчитать стоимость стеклопакетов', 'Calculate glass unit cost')">
                    <span data-en="Calculate glass unit cost" data-ru="Рассчитать стоимость стеклопакетов">Рассчитать стоимость стеклопакетов</span>
                </button>
                <button class="quick-question" onclick="askQuestion('Узнать про энергосберегающие стеклопакеты', 'Learn about energy-saving glass units')">
                    <span data-en="Learn about energy-saving glass units" data-ru="Узнать про энергосберегающие стеклопакеты">Узнать про энергосберегающие стеклопакеты</span>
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
        
        // Функция показа деталей товара
        function showDetails(productId) {
            const details = {
                'glass1': {
                    title: 'Однокамерный стеклопакет 4-16-4',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/accessories/glas/glass1.jpg" alt="Однокамерный 4-16-4" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Two glasses 4mm thick" data-ru="Два стекла толщиной 4мм">Два стекла толщиной 4мм</li>
                                        <li data-en="Air chamber 16mm" data-ru="Воздушная камера 16мм">Воздушная камера 16мм</li>
                                        <li data-en="Dried air between glasses" data-ru="Осушенный воздух между стеклами">Осушенный воздух между стеклами</li>
                                        <li data-en="Suitable for warm climate" data-ru="Подходит для теплого климата">Подходит для теплого климата</li>
                                        <li data-en="Lightweight construction" data-ru="Легкая конструкция">Легкая конструкция</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Number of cameras" data-ru="Количество камер">Количество камер</td>
                                        <td>1</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Number of glasses" data-ru="Количество стекол">Количество стекол</td>
                                        <td>2</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Total thickness" data-ru="Общая толщина">Общая толщина</td>
                                        <td>24 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                        <td>0.47 Вт/м²·°C</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>29 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Weight per m²" data-ru="Вес за м²">Вес за м²</td>
                                        <td>20 кг</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Warm regions, interior partitions, summer houses, non-residential premises" data-ru="Теплых регионов, межкомнатных перегородок, дачных домов, нежилых помещений">Теплых регионов, межкомнатных перегородок, дачных домов, нежилых помещений</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'glass2': {
                    title: 'Энергосберегающий стеклопакет 4-16-4И',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/accessories/glas/glass6.jpg" alt="Энергосберегающий 4-16-4И" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Magnetron coating" data-ru="Магнетронное напыление">Магнетронное напыление</li>
                                        <li data-en="Reflects heat back into the room" data-ru="Отражает тепло обратно в помещение">Отражает тепло обратно в помещение</li>
                                        <li data-en="Reduces heat loss by 30%" data-ru="Уменьшает теплопотери на 30%">Уменьшает теплопотери на 30%</li>
                                        <li data-en="Prevents condensation" data-ru="Предотвращает образование конденсата">Предотвращает образование конденсата</li>
                                        <li data-en="Saves on heating costs" data-ru="Экономит затраты на отопление">Экономит затраты на отопление</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Number of cameras" data-ru="Количество камер">Количество камер</td>
                                        <td>1</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Number of glasses" data-ru="Количество стекол">Количество стекол</td>
                                        <td>2</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Coating type" data-ru="Тип покрытия">Тип покрытия</td>
                                        <td data-en="Magnetron (i-coating)" data-ru="Магнетронное (i-покрытие)">Магнетронное (i-покрытие)</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                        <td>0.59 Вт/м²·°C</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Energy saving class" data-ru="Класс энергосбережения">Класс энергосбережения</td>
                                        <td>А+</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Light transmission" data-ru="Светопропускание">Светопропускание</td>
                                        <td>81%</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Residential buildings, energy-efficient houses, regions with cold winters, apartments with large windows" data-ru="Жилых домов, энергоэффективных зданий, регионов с холодными зимами, квартир с большими окнами">Жилых домов, энергоэффективных зданий, регионов с холодными зимами, квартир с большими окнами</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'glass3': {
                    title: 'Двухкамерный стеклопакет 4-10-4-10-4',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/accessories/glas/glass8.jpg" alt="Двухкамерный 4-10-4-10-4" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Three glasses" data-ru="Три стекла">Три стекла</li>
                                        <li data-en="Two air chambers" data-ru="Две воздушные камеры">Две воздушные камеры</li>
                                        <li data-en="Enhanced thermal insulation" data-ru="Усиленная теплоизоляция">Усиленная теплоизоляция</li>
                                        <li data-en="Excellent sound insulation" data-ru="Отличная звукоизоляция">Отличная звукоизоляция</li>
                                        <li data-en="Optimal for most regions" data-ru="Оптимален для большинства регионов">Оптимален для большинства регионов</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Number of cameras" data-ru="Количество камер">Количество камер</td>
                                        <td>2</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Number of glasses" data-ru="Количество стекол">Количество стекол</td>
                                        <td>3</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Total thickness" data-ru="Общая толщина">Общая толщина</td>
                                        <td>32 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                        <td>0.47 Вт/м²·°C</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>34 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Weight per m²" data-ru="Вес за м²">Вес за м²</td>
                                        <td>30 кг</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Apartments, private houses, offices, regions with temperate climate" data-ru="Квартир, частных домов, офисов, регионов с умеренным климатом">Квартир, частных домов, офисов, регионов с умеренным климатом</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'glass4': {
                    title: 'Шумоизоляционный стеклопакет 6-12-6',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/accessories/glas/glass5.jpg" alt="Шумоизоляционный 6-12-6" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Thicker 6mm glasses" data-ru="Более толстые стекла 6мм">Более толстые стекла 6мм</li>
                                        <li data-en="Different width distance frames" data-ru="Дистанционные рамки разной ширины">Дистанционные рамки разной ширины</li>
                                        <li data-en="Dampens low and high frequency noise" data-ru="Гасит низко- и высокочастотный шум">Гасит низко- и высокочастотный шум</li>
                                        <li data-en="Special acoustic glass" data-ru="Специальное акустическое стекло">Специальное акустическое стекло</li>
                                        <li data-en="Ideal for noisy areas" data-ru="Идеален для шумных районов">Идеален для шумных районов</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Number of cameras" data-ru="Количество камер">Количество камер</td>
                                        <td>1</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Glass thickness" data-ru="Толщина стекол">Толщина стекол</td>
                                        <td>6 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Total thickness" data-ru="Общая толщина">Общая толщина</td>
                                        <td>24 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation index" data-ru="Индекс звукоизоляции">Индекс звукоизоляции</td>
                                        <td>42 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                        <td>0.53 Вт/м²·°C</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Special features" data-ru="Особенности">Особенности</td>
                                        <td data-en="Acoustic triplex" data-ru="Акустический триплекс">Акустический триплекс</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Apartments near roads, airports, railways, industrial zones; recording studios; bedrooms" data-ru="Квартир возле дорог, аэропортов, железных дорог, промышленных зон; звукозаписывающих студий; спален">Квартир возле дорог, аэропортов, железных дорог, промышленных зон; звукозаписывающих студий; спален</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'glass5': {
                    title: 'Солнцезащитный стеклопакет 4MO-16-4',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/accessories/glas/glass7.jpg" alt="Солнцезащитный 4MO-16-4" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Special sun-protection coating" data-ru="Специальное солнцезащитное покрытие">Специальное солнцезащитное покрытие</li>
                                        <li data-en="Reflects solar heat" data-ru="Отражает солнечное тепло">Отражает солнечное тепло</li>
                                        <li data-en="Reduces room overheating" data-ru="Уменьшает перегрев помещения">Уменьшает перегрев помещения</li>
                                        <li data-en="Protects furniture from fading" data-ru="Защищает мебель от выцветания">Защищает мебель от выцветания</li>
                                        <li data-en="Maintains comfortable temperature" data-ru="Поддерживает комфортную температуру">Поддерживает комфортную температуру</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Number of cameras" data-ru="Количество камер">Количество камер</td>
                                        <td>1</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Coating type" data-ru="Тип покрытия">Тип покрытия</td>
                                        <td data-en="Sun-protection (MO)" data-ru="Солнцезащитное (МО)">Солнцезащитное (МО)</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Solar heat reflection" data-ru="Отражение солнечного тепла">Отражение солнечного тепла</td>
                                        <td>65%</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Light transmission" data-ru="Светопропускание">Светопропускание</td>
                                        <td>72%</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                        <td>0.61 Вт/м²·°C</td>
                                    </tr>
                                    <tr>
                                        <td data-en="UV protection" data-ru="Защита от УФ">Защита от УФ</td>
                                        <td>99%</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="South-facing windows, sunny regions, offices with large glazing, rooms with valuable furniture, museums, galleries" data-ru="Окон южной ориентации, солнечных регионов, офисов с большим остеклением, помещений с ценной мебелью, музеев, галерей">Окон южной ориентации, солнечных регионов, офисов с большим остеклением, помещений с ценной мебелью, музеев, галерей</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'glass6': {
                    title: 'Тонированный стеклопакет 4БРОНЗА-16-4',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/accessories/glas/glass4.jpg" alt="Тонированный 4БРОНЗА-16-4" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Mass tinting during production" data-ru="Тонирование «в массе» при производстве">Тонирование «в массе» при производстве</li>
                                        <li data-en="Bronze color throughout glass thickness" data-ru="Бронзовый цвет по всей толщине стекла">Бронзовый цвет по всей толщине стекла</li>
                                        <li data-en="Color does not fade over time" data-ru="Цвет не выцветает со временем">Цвет не выцветает со временем</li>
                                        <li data-en="Additional sun protection" data-ru="Дополнительная защита от солнца">Дополнительная защита от солнца</li>
                                        <li data-en="Modern aesthetic appearance" data-ru="Современный эстетичный вид">Современный эстетичный вид</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Number of cameras" data-ru="Количество камер">Количество камер</td>
                                        <td>1</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Tinting type" data-ru="Тип тонирования">Тип тонирования</td>
                                        <td data-en="Mass tinting (bronze)" data-ru="Тонирование в массе (бронза)">Тонирование в массе (бронза)</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Light transmission" data-ru="Светопропускание">Светопропускание</td>
                                        <td>68%</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Color stability" data-ru="Стабильность цвета">Стабильность цвета</td>
                                        <td data-en="Lifetime" data-ru="На весь срок службы">На весь срок службы</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                        <td>0.57 Вт/м²·°C</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Available colors" data-ru="Доступные цвета">Доступные цвета</td>
                                        <td data-en="Bronze, gray, blue, green" data-ru="Бронза, серый, синий, зеленый">Бронза, серый, синий, зеленый</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Modern facades, business centers, shopping malls, private houses with designer architecture, sun protection with aesthetic effect" data-ru="Современных фасадов, бизнес-центров, торговых центров, частных домов с дизайнерской архитектурой, солнцезащиты с эстетическим эффектом">Современных фасадов, бизнес-центров, торговых центров, частных домов с дизайнерской архитектурой, солнцезащиты с эстетическим эффектом</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'glass8': {
                    title: 'Трехкамерный стеклопакет 4-8-4-8-4-8-4',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/accessories/glas/glass9.jpg" alt="Трехкамерный 4-8-4-8-4-8-4" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Four glasses, three chambers" data-ru="Четыре стекла, три камеры">Четыре стекла, три камеры</li>
                                        <li data-en="Maximum thermal insulation" data-ru="Максимальная теплоизоляция">Максимальная теплоизоляция</li>
                                        <li data-en="Excellent for extreme climates" data-ru="Идеален для экстремального климата">Идеален для экстремального климата</li>
                                        <li data-en="Enhanced sound insulation" data-ru="Усиленная звукоизоляция">Усиленная звукоизоляция</li>
                                        <li data-en="Reduces heating costs significantly" data-ru="Существенно снижает затраты на отопление">Существенно снижает затраты на отопление</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Number of cameras" data-ru="Количество камер">Количество камер</td>
                                        <td>3</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Number of glasses" data-ru="Количество стекол">Количество стекол</td>
                                        <td>4</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Total thickness" data-ru="Общая толщина">Общая толщина</td>
                                        <td>44 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                        <td>0.32 Вт/м²·°C</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>38 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Weight per m²" data-ru="Вес за м²">Вес за м²</td>
                                        <td>40 кг</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Northern regions, areas with severe winters, energy-passive houses, buildings with high energy efficiency requirements, hospitals, kindergartens" data-ru="Северных регионов, районов с суровыми зимами, энергопассивных домов, зданий с высокими требованиями к энергоэффективности, больниц, детских садов">Северных регионов, районов с суровыми зимами, энергопассивных домов, зданий с высокими требованиями к энергоэффективности, больниц, детских садов</p>
                                </div>
                            </div>
                        </div>
                    `
                },
                'glass10': {
    title: 'Двухкамерный энергосберегающий стеклопакет 4-12-4-12-4И',
    content: `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <img src="/images/accessories/glas/glass10.jpg" alt="Двухкамерный энергосберегающий 4-12-4-12-4И" class="w-full h-64 object-cover rounded-lg mb-4">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                    <ul class="list-disc pl-5 space-y-1">
                        <li data-en="Three glasses with energy-saving i-coating" data-ru="Три стекла с энергосберегающим i-покрытием">Три стекла с энергосберегающим i-покрытием</li>
                        <li data-en="Two air chambers 12mm each" data-ru="Две воздушные камеры по 12мм">Две воздушные камеры по 12мм</li>
                        <li data-en="Maximum thermal insulation and energy efficiency" data-ru="Максимальная теплоизоляция и энергоэффективность">Максимальная теплоизоляция и энергоэффективность</li>
                        <li data-en="Excellent sound insulation" data-ru="Отличная звукоизоляция">Отличная звукоизоляция</li>
                        <li data-en="Significantly reduces heating and cooling costs" data-ru="Существенно снижает затраты на отопление и охлаждение">Существенно снижает затраты на отопление и охлаждение</li>
                    </ul>
                </div>
            </div>
            <div>
                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                <table class="spec-table">
                    <tr>
                        <td data-en="Number of cameras" data-ru="Количество камер">Количество камер</td>
                        <td>2</td>
                    </tr>
                    <tr>
                        <td data-en="Number of glasses" data-ru="Количество стекол">Количество стекол</td>
                        <td>3</td>
                    </tr>
                    <tr>
                        <td data-en="Total thickness" data-ru="Общая толщина">Общая толщина</td>
                        <td>36 мм</td>
                    </tr>
                    <tr>
                        <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                        <td>0.42 Вт/м²·°C</td>
                    </tr>
                    <tr>
                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                        <td>36 дБ</td>
                    </tr>
                    <tr>
                        <td data-en="Weight per m²" data-ru="Вес за м²">Вес за м²</td>
                        <td>33 кг</td>
                    </tr>
                </table>
                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                    <p data-en="Energy-efficient houses, regions with cold winters, apartments with large windows, healthcare and educational institutions, commercial buildings with high energy efficiency standards" data-ru="Энергоэффективных домов, регионов с холодными зимами, квартир с большими окнами, лечебных и образовательных учреждений, коммерческих зданий с высокими стандартами энергоэффективности">Энергоэффективных домов, регионов с холодными зимами, квартир с большими окнами, лечебных и образовательных учреждений, коммерческих зданий с высокими стандартами энергоэффективности</p>
                </div>
            </div>
        </div>
    `
},
                
                'glass9': {
                    title: 'Ударопрочный стеклопакет 6-10-6',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/accessories/glas/glass3.jpg" alt="Ударопрочный 6-10-6" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="Tempered safety glass" data-ru="Закаленное безопасное стекло">Закаленное безопасное стекло</li>
                                        <li data-en="Increased impact resistance" data-ru="Повышенная ударопрочность">Повышенная ударопрочность</li>
                                        <li data-en="Shatters into safe small pieces" data-ru="Разбивается на безопасные мелкие осколки">Разбивается на безопасные мелкие осколки</li>
                                        <li data-en="Protection against burglary" data-ru="Защита от взлома">Защита от взлома</li>
                                        <li data-en="Ideal for safety requirements" data-ru="Идеален для требований безопасности">Идеален для требований безопасности</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Number of cameras" data-ru="Количество камер">Количество камер</td>
                                        <td>1</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Glass type" data-ru="Тип стекла">Тип стекла</td>
                                        <td data-en="Tempered (ESG)" data-ru="Закаленное (ESG)">Закаленное (ESG)</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Glass thickness" data-ru="Толщина стекол">Толщина стекол</td>
                                        <td>6 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Impact resistance class" data-ru="Класс ударопрочности">Класс ударопрочности</td>
                                        <td>А2</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                        <td>0.55 Вт/м²·°C</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Safety standard" data-ru="Стандарт безопасности">Стандарт безопасности</td>
                                        <td>GOST 30698-2014</td>
                                    </tr>
                                </table>
                                <div class="mt-4 p-4 bg-green-50 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Recommended for" data-ru="Рекомендуется для">Рекомендуется для:</h4>
                                    <p data-en="Ground floor windows, commercial facilities, schools, sports facilities, balconies, doors, windows in children's rooms, facilities with increased safety requirements" data-ru="Окна первого этажа, коммерческие объекты, школы, спортивные объекты, балконы, двери, окна в детских комнатах, объекты с повышенными требованиями безопасности">Окна первого этажа, коммерческие объекты, школы, спортивные объекты, балконы, двери, окна в детских комнатах, объекты с повышенными требованиями безопасности</p>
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

        // Функция для чат-бота
        function askQuestion(questionRu, questionEn) {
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
                if (questionRu === 'Подобрать стеклопакет для квартиры') {
                    response = currentLanguage === 'ru' ? 
                        'Для квартиры я рекомендую двухкамерные стеклопакеты 4-10-4-10-4 - они обеспечивают оптимальное соотношение цены, тепло- и звукоизоляции. Для шумных районов подойдет шумоизоляционный 6-12-6, а для южных окон - солнцезащитный 4MO-16-4.' :
                        'For an apartment, I recommend double-chamber glass units 4-10-4-10-4 - they provide optimal price, heat and sound insulation. For noisy areas, noise-insulating 6-12-6 is suitable, and for southern windows - sun-protection 4MO-16-4.';
                } else if (questionRu === 'Рассчитать стоимость стеклопакетов') {
                    response = currentLanguage === 'ru' ? 
                        'Цена стеклопакетов зависит от типа, площади и вашего местоположения. Базовые цены указаны на сайте, но конечная стоимость рассчитывается с учетом коэффициента для вашего города. Выберите интересующий стеклопакет и нажмите "Заказать" для точного расчета.' :
                        'The price of glass units depends on the type, area and your location. Base prices are indicated on the website, but the final cost is calculated taking into account the coefficient for your city. Select the glass unit you are interested in and click "Order" for an accurate calculation.';
                } else if (questionRu === 'Узнать про энергосберегающие стеклопакеты') {
                    response = currentLanguage === 'ru' ? 
                        'Энергосберегающие стеклопакеты (например, 4-16-4И) имеют специальное магнетронное покрытие, которое отражает тепло обратно в помещение. Это снижает теплопотери на 30% и экономит расходы на отопление. Они особенно эффективны в регионах с холодными зимами.' :
                        'Energy-saving glass units (for example, 4-16-4И) have a special magnetron coating that reflects heat back into the room. This reduces heat loss by 30% and saves heating costs. They are especially effective in regions with cold winters.';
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
                    askQuestion(message, message);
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