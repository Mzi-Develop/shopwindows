<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-en="Doors - WinPro Window Factory" data-ru="Двери - Оконный завод WinPro">Двери - Оконный завод WinPro</title>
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

    /* Стили для таблицы характеристик дверей */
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
            height: 50vh;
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

/* Статистические блоки для дверей */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin: 1.5rem 0;
}

.stat-card {
    background: var(--bg-secondary);
    border-radius: 0.75rem;
    padding: 1rem;
    text-align: center;
    border: 1px solid var(--border-color);
}

.stat-value {
    font-size: 1.75rem;
    font-weight: bold;
    color: var(--text-accent);
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.door-types-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 1rem;
    margin: 1rem 0;
}

.door-type-item {
    padding: 0.75rem;
    border-radius: 0.5rem;
    background: var(--bg-tertiary);
    text-align: center;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-primary);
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

<section class="relative bg-blue-600 text-white overflow-hidden">
    <div class="swiper">
        <div class="swiper-wrapper">
            <!-- Слайд 1: Входные двери -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro111.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Entrance Doors" data-ru="Входные двери">Входные двери</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Maximum protection and reliability for your home" data-ru="Максимальная защита и надежность для вашего дома">Максимальная защита и надежность для вашего дома</p>
                    <a href="#entrance-doors" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 2: Межкомнатные двери -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro112.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Interior Doors" data-ru="Межкомнатные двери">Межкомнатные двери</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Stylish design and functionality for every room" data-ru="Стильный дизайн и функциональность для каждой комнаты">Стильный дизайн и функциональность для каждой комнаты</p>
                    <a href="#interior-doors" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 3: Офисные двери -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro113.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Office Doors" data-ru="Офисные двери">Офисные двери</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Modern solutions for business spaces" data-ru="Современные решения для бизнес-пространств">Современные решения для бизнес-пространств</p>
                    <a href="#office-doors" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 4: Балконные двери -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro114.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Balcony Doors" data-ru="Балконные двери">Балконные двери</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Energy efficiency and comfort on your balcony" data-ru="Энергоэффективность и комфорт на вашем балконе">Энергоэффективность и комфорт на вашем балконе</p>
                    <a href="#balcony-doors" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 5: E-Slide раздвижные двери -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro115.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="E-Slide Sliding Doors" data-ru="E-Slide раздвижные двери">E-Slide раздвижные двери</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Innovative sliding systems for modern interiors" data-ru="Инновационные раздвижные системы для современных интерьеров">Инновационные раздвижные системы для современных интерьеров</p>
                    <a href="#eslide-doors" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 6: Технические двери -->
            <div class="swiper-slide" style="background-image: url('/images/hero/intro116.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Technical Doors" data-ru="Технические двери">Технические двери</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Specialized solutions for industrial and commercial use" data-ru="Специализированные решения для промышленного и коммерческого использования">Специализированные решения для промышленного и коммерческого использования</p>
                    <a href="#technical-doors" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

    <!-- Входные двери -->
    <section id="entrance-doors" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Entrance Doors" data-ru="Входные двери">Входные двери</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Maximum protection against burglary and weather conditions" data-ru="Максимальная защита от взлома и погодных условий">Максимальная защита от взлома и погодных условий</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Товар 1: Стальная входная дверь "Гардиан" -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/doors/door1.jpg" alt="Steel entrance door Guardian" class="product-card-image" data-en-alt="Steel entrance door Guardian" data-ru-alt="Стальная входная дверь Гардиан" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Стальная дверь Гардиан</div>';">
                    </div>
                    <div class="product-card-content">
                        <h3 class="product-card-title" data-en="Steel Door 'Guardian'" data-ru="Стальная дверь «Гардиан»">Стальная дверь «Гардиан»</h3>
                        <p class="product-card-description text-gray-600" data-en="Heavy-duty steel door with 4th class burglary protection, thermal and sound insulation" data-ru="Массивная стальная дверь с защитой от взлома 4 класса, тепло- и шумоизоляцией">Массивная стальная дверь с защитой от взлома 4 класса, тепло- и шумоизоляцией</p>
                        <div class="flex justify-between items-center mb-4">
                            <div class="text-left">
                                <span class="text-lg font-bold"><span id="price-1">35 800</span> ₽</span>
                            </div>
                            <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door1')" data-en="Details" data-ru="Подробнее">
                                <i class="fas fa-info-circle mr-1"></i> Подробнее
                            </button>
                        </div>
                        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Стальная дверь «Гардиан»" data-base-price="35800" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                </div>
                
                <!-- Товар 2: Металлическая дверь с терморазрывом -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/doors/door2.jpg" alt="Metal door with thermal break" class="product-card-image" data-en-alt="Metal door with thermal break" data-ru-alt="Металлическая дверь с терморазрывом" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Металлическая дверь с терморазрывом</div>';">
                    </div>
                    <div class="product-card-content">
                        <h3 class="product-card-title" data-en="Metal Door with Thermal Break" data-ru="Металлическая дверь с терморазрывом">Металлическая дверь с терморазрывом</h3>
                        <p class="product-card-description text-gray-600" data-en="Prevents condensation and freezing in winter, ideal for private houses and apartments" data-ru="Предотвращает образование конденсата и промерзание зимой, идеальна для частных домов и квартир">Предотвращает образование конденсата и промерзание зимой, идеальна для частных домов и квартир</p>
                        <div class="flex justify-between items-center mb-4">
                            <div class="text-left">
                                <span class="text-lg font-bold"><span id="price-2">42 500</span> ₽</span>
                            </div>
                            <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door2')" data-en="Details" data-ru="Подробнее">
                                <i class="fas fa-info-circle mr-1"></i> Подробнее
                            </button>
                        </div>
                        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Металлическая дверь с терморазрывом" data-base-price="42500" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                </div>
                
                <!-- Товар 3: Бронированная дверь "Форт" -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/doors/door3.jpg" alt="Armored door Fort" class="product-card-image" data-en-alt="Armored door Fort" " data-ru="Бронированная дверь Фор продолжай с этого места" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class='image-placeholder w-full h-full rounded flex items-center justify-center'>Бронированная дверь Фор продолжай с этого места</div>';">
                        </div>
                        <div class="product-card-content">
                            <h3 class="product-card-title" data-en="Armored Door 'Fort'" data-ru="Бронированная дверь «Форт»">Бронированная дверь «Форт»</h3>
                            <p class="product-card-description text-gray-600" data-en="Reinforced construction with 6mm steel sheets, 6 locking points, anti-drill protection" data-ru="Усиленная конструкция со стальными листами 6мм, 6 точек запирания, защита от высверливания">Усиленная конструкция со стальными листами 6мм, 6 точек запирания, защита от высверливания</p>
                        <div class="flex justify-between items-center mb-4">
                            <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-3">68 900</span> ₽</span>
                        </div>
                            <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door3')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Бронированная дверь «Форт»" data-base-price="68900" data-en="Order" data-ru="Заказать">
                    Заказать
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Межкомнатные двери -->
<section id="interior-doors" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Interior Doors" data-ru="Межкомнатные двери">Межкомнатные двери</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Elegant solutions for interior space division" data-ru="Элегантные решения для разделения внутреннего пространства">Элегантные решения для разделения внутреннего пространства</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 4: Шпонированная дверь "Элегант" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door4.jpg" alt="Veneered door Elegant" class="product-card-image" data-en-alt="Veneered door Elegant" data-ru-alt="Шпонированная дверь Элегант" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Шпонированная дверь Элегант</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Veneered Door 'Elegant'" data-ru="Шпонированная дверь «Элегант»">Шпонированная дверь «Элегант»</h3>
                    <p class="product-card-description text-gray-600" data-en="Natural wood veneer, eco-friendly materials, elegant design for living rooms and bedrooms" data-ru="Натуральный шпон, экологичные материалы, элегантный дизайн для гостиных и спален">Натуральный шпон, экологичные материалы, элегантный дизайн для гостиных и спален</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-4">18 500</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door4')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Шпонированная дверь «Элегант»" data-base-price="18500" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 5: Дверь-купе "Слайдер" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door5.jpg" alt="Sliding door Slider" class="product-card-image" data-en-alt="Sliding door Slider" data-ru-alt="Дверь-купе Слайдер" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Дверь-купе Слайдер</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Sliding Door 'Slider'" data-ru="Дверь-купе «Слайдер»">Дверь-купе «Слайдер»</h3>
                    <p class="product-card-description text-gray-600" data-en="Space-saving sliding system, smooth running mechanism, ideal for small spaces" data-ru="Экономящая пространство раздвижная система, плавный ход механизма, идеальна для малогабаритных помещений">Экономящая пространство раздвижная система, плавный ход механизма, идеальна для малогабаритных помещений</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-5">24 800</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door5')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Дверь-купе «Слайдер»" data-base-price="24800" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 6: Глухая дверь "Модерн" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door6.jpg" alt="Blind door Modern" class="product-card-image" data-en-alt="Blind door Modern" data-ru-alt="Глухая дверь Модерн" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Глухая дверь Модерн</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Blind Door 'Modern'" data-ru="Глухая дверь «Модерн»">Глухая дверь «Модерн»</h3>
                    <p class="product-card-description text-gray-600" data-en="Minimalist design without glass inserts, sound insulation, privacy for bathrooms and bedrooms" data-ru="Минималистичный дизайн без стеклянных вставок, звукоизоляция, уединение для ванных комнат и спален">Минималистичный дизайн без стеклянных вставок, звукоизоляция, уединение для ванных комнат и спален</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-6">15 200</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door6')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Глухая дверь «Модерн»" data-base-price="15200" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Офисные двери -->
<section id="office-doors" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Office Doors" data-ru="Офисные двери">Офисные двери</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Functional and aesthetic solutions for office spaces" data-ru="Функциональные и эстетичные решения для офисных помещений">Функциональные и эстетичные решения для офисных помещений</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 7: Стеклянная офисная дверь "Офис Гласс" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door7.jpg" alt="Glass office door Office Glass" class="product-card-image" data-en-alt="Glass office door Office Glass" data-ru-alt="Стеклянная офисная дверь Офис Гласс" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Стеклянная офисная дверь</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Glass Office Door 'Office Glass'" data-ru="Стеклянная дверь «Офис Гласс»">Стеклянная дверь «Офис Гласс»</h3>
                    <p class="product-card-description text-gray-600" data-en="Tempered glass with sandblasted pattern, aluminum profile, modern office aesthetics" data-ru="Закаленное стекло с матированным рисунком, алюминиевый профиль, современная офисная эстетика">Закаленное стекло с матированным рисунком, алюминиевый профиль, современная офисная эстетика</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-7">32 400</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door7')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Стеклянная дверь «Офис Гласс»" data-base-price="32400" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 8: Дверь для переговорной "Бизнес" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door8.jpg" alt="Meeting room door Business" class="product-card-image" data-en-alt="Meeting room door Business" data-ru-alt="Дверь для переговорной Бизнес" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Дверь для переговорной</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Meeting Room Door 'Business'" data-ru="Дверь для переговорной «Бизнес»">Дверь для переговорной «Бизнес»</h3>
                    <p class="product-card-description text-gray-600" data-en="Enhanced sound insulation, lacquered MDF panels, professional appearance" data-ru="Усиленная звукоизоляция, ламинированные панели МДФ, профессиональный внешний вид">Усиленная звукоизоляция, ламинированные панели МДФ, профессиональный внешний вид</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-8">28 700</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door8')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Дверь для переговорной «Бизнес»" data-base-price="28700" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 9: Распашная офисная дверь "Стандарт" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door9.jpg" alt="Swing office door Standard" class="product-card-image" data-en-alt="Swing office door Standard" data-ru-alt="Распашная офисная дверь Стандарт" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Распашная офисная дверь</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Swing Office Door 'Standard'" data-ru="Распашная дверь «Стандарт»">Распашная дверь «Стандарт»</h3>
                    <p class="product-card-description text-gray-600" data-en="Classic design, durable construction, suitable for offices and commercial premises" data-ru="Классический дизайн, прочная конструкция, подходит для офисов и коммерческих помещений">Классический дизайн, прочная конструкция, подходит для офисов и коммерческих помещений</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-9">21 900</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door9')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Распашная дверь «Стандарт»" data-base-price="21900" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Балконные двери -->
<section id="balcony-doors" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Balcony Doors" data-ru="Балконные двери">Балконные двери</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Thermal insulation and space saving for balconies and loggias" data-ru="Теплоизоляция и экономия пространства для балконов и лоджий">Теплоизоляция и экономия пространства для балконов и лоджий</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 10: Пластиковая балконная дверь "Термо" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door10.jpg" alt="Plastic balcony door Thermo" class="product-card-image" data-en-alt="Plastic balcony door Thermo" data-ru-alt="Пластиковая балконная дверь Термо" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Пластиковая балконная дверь</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Plastic Balcony Door 'Thermo'" data-ru="Пластиковая дверь «Термо»">Пластиковая дверь «Термо»</h3>
                    <p class="product-card-description text-gray-600" data-en="5-chamber PVC profile, double-glazed unit, energy-saving coating, micro-ventilation" data-ru="5-камерный ПВХ профиль, двухкамерный стеклопакет, энергосберегающее покрытие, микропроветривание">5-камерный ПВХ профиль, двухкамерный стеклопакет, энергосберегающее покрытие, микропроветривание</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-10">26 500</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door10')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Пластиковая дверь «Термо»" data-base-price="26500" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 11: Алюминиевая балконная дверь "Бриз" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door11.jpg" alt="Aluminum balcony door Breeze" class="product-card-image" data-en-alt="Aluminum balcony door Breeze" data-ru-alt="Алюминиевая балконная дверь Бриз" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Алюминиевая балконная дверь</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Aluminum Balcony Door 'Breeze'" data-ru="Алюминиевая дверь «Бриз»">Алюминиевая дверь «Бриз»</h3>
                    <p class="product-card-description text-gray-600" data-en="Lightweight and durable aluminum profile, thermal break, sliding or swing options" data-ru="Легкий и прочный алюминиевый профиль, терморазрыв, варианты раздвижной или распашной конструкции">Легкий и прочный алюминиевый профиль, терморазрыв, варианты раздвижной или распашной конструкции</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-11">34 800</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door11')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Алюминиевая дверь «Бриз»" data-base-price="34800" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 12: Французская балконная дверь "Панорама" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door12.jpg" alt="French balcony door Panorama" class="product-card-image" data-en-alt="French balcony door Panorama" data-ru-alt="Французская балконная дверь Панорама" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Французская балконная дверь</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="French Balcony Door 'Panorama'" data-ru="Французская дверь «Панорама»">Французская дверь «Панорама»</h3>
                    <p class="product-card-description text-gray-600" data-en="Full-height glass, elegant design, maximum light transmission, swing opening" data-ru="Полноразмерное стекло, элегантный дизайн, максимальное светопропускание, распашное открывание">Полноразмерное стекло, элегантный дизайн, максимальное светопропускание, распашное открывание</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-12">45 200</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door12')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Французская дверь «Панорама»" data-base-price="45200" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- E-Slide раздвижные двери -->
<section id="eslide-doors" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="E-Slide Sliding Doors" data-ru="E-Slide раздвижные двери">E-Slide раздвижные двери</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Innovative sliding systems with smooth and quiet operation" data-ru="Инновационные раздвижные системы с плавным и бесшумным ходом">Инновационные раздвижные системы с плавным и бесшумным ходом</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 13: Раздвижная дверь "E-Slide Комфорт" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door13.jpg" alt="Sliding door E-Slide Comfort" class="product-card-image" data-en-alt="Sliding door E-Slide Comfort" data-ru-alt="Раздвижная дверь E-Slide Комфорт" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Раздвижная дверь E-Slide</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Sliding Door 'E-Slide Comfort'" data-ru="Раздвижная дверь «E-Slide Комфорт»">Раздвижная дверь «E-Slide Комфорт»</h3>
                    <p class="product-card-description text-gray-600" data-en="3-rail sliding system, load capacity up to 400 kg, silent roller mechanism" data-ru="3-рельсовая раздвижная система, грузоподъемность до 400 кг, бесшумный роликовый механизм">3-рельсовая раздвижная система, грузоподъемность до 400 кг, бесшумный роликовый механизм</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-13">52 300</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door13')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Раздвижная дверь «E-Slide Комфорт»" data-base-price="52300" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 14: Подъемно-раздвижная дверь "E-Slide Премиум" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door14.jpg" alt="Lift-slide door E-Slide Premium" class="product-card-image" data-en-alt="Lift-slide door E-Slide Premium" data-ru-alt="Подъемно-раздвижная дверь E-Slide Премиум" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Подъемно-раздвижная дверь</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Lift-Slide Door 'E-Slide Premium'" data-ru="Подъемно-раздвижная дверь «E-Slide Премиум»">Подъемно-раздвижная дверь «E-Slide Премиум»</h3>
                    <p class="product-card-description text-gray-600" data-en="Lifting mechanism for easy sliding, perfect seal, thermal and sound insulation" data-ru="Подъемный механизм для легкого скольжения, идеальная герметичность, тепло- и шумоизоляция">Подъемный механизм для легкого скольжения, идеальная герметичность, тепло- и шумоизоляция</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-14">78 900</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door14')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Подъемно-раздвижная дверь «E-Slide Премиум»" data-base-price="78900" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 15: Складная дверь "E-Slide Фолдинг" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door15.jpg" alt="Folding door E-Slide Folding" class="product-card-image" data-en-alt="Folding door E-Slide Folding" data-ru-alt="Складная дверь E-Slide Фолдинг" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Складная дверь E-Slide</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Folding Door 'E-Slide Folding'" data-ru="Складная дверь «E-Slide Фолдинг»">Складная дверь «E-Slide Фолдинг»</h3>
                    <p class="product-card-description text-gray-600" data-en="Folding system 'accordion', space saving, modern design for wide openings" data-ru="Складная система «гармошка», экономия пространства, современный дизайн для широких проемов">Складная система «гармошка», экономия пространства, современный дизайн для широких проемов</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-15">63 400</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door15')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Складная дверь «E-Slide Фолдинг»" data-base-price="63400" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Технические двери -->
<section id="technical-doors" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Technical Doors" data-ru="Технические двери">Технические двери</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Specialized doors for industrial, commercial and utility purposes" data-ru="Специализированные двери для промышленных, коммерческих и хозяйственных целей">Специализированные двери для промышленных, коммерческих и хозяйственных целей</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 16: Противопожарная дверь "Огнебор" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door16.jpg" alt="Fire door Firefighter" class="product-card-image" data-en-alt="Fire door Firefighter" data-ru-alt="Противопожарная дверь Огнебор" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Противопожарная дверь</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Fire Door 'Firefighter'" data-ru="Противопожарная дверь «Огнебор»">Противопожарная дверь «Огнебор»</h3>
                    <p class="product-card-description text-gray-600" data-en="EI60 fire resistance, fireproof materials, automatic closing mechanism" data-ru="Предел огнестойкости EI60, огнеупорные материалы, механизм автоматического закрывания">Предел огнестойкости EI60, огнеупорные материалы, механизм автоматического закрывания</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-16">56 800</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door16')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Противопожарная дверь «Огнебор»" data-base-price="56800" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 17: Дверь для склада "Индустриал" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door18.jpg" alt="Warehouse door Industrial" class="product-card-image" data-en-alt="Warehouse door Industrial" data-ru-alt="Дверь для склада Индустриал" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Дверь для склада</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Warehouse Door 'Industrial'" data-ru="Складская дверь «Индустриал»">Складская дверь «Индустриал»</h3>
                    <p class="product-card-description text-gray-600" data-en="Heavy-duty construction, galvanized steel, impact resistance, for high traffic areas" data-ru="Сверхпрочная конструкция, оцинкованная сталь, ударопрочность, для помещений с высокой проходимостью">Сверхпрочная конструкция, оцинкованная сталь, ударопрочность, для помещений с высокой проходимостью</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-17">42 300</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door17')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Складская дверь «Индустриал»" data-base-price="42300" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 18: Техническая дверь для подвала "Базальт" -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/doors/door19.jpg" alt="Basement door Basalt" class="product-card-image" data-en-alt="Basement door Basalt" data-ru-alt="Техническая дверь для подвала Базальт" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Техническая дверь для подвала</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Basement Door 'Basalt'" data-ru="Техническая дверь «Базальт»">Техническая дверь «Базальт»</h3>
                    <p class="product-card-description text-gray-600" data-en="Moisture-resistant materials, protection against corrosion, simple and reliable design" data-ru="Влагостойкие материалы, защита от коррозии, простая и надежная конструкция">Влагостойкие материалы, защита от коррозии, простая и надежная конструкция</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-18">23 700</span> ₽</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('door18')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Техническая дверь «Базальт»" data-base-price="23700" data-en="Order" data-ru="Заказать">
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
            <h3 class="text-2xl font-bold" data-en="Order Door" data-ru="Заказ двери">Заказ двери</h3>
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
                <label for="orderDimensions" class="block text-sm font-medium text-gray-700 mb-1" data-en="Door dimensions (width x height)" data-ru="Размеры двери (ширина x высота)">Размеры двери (ширина x высота)</label>
                <input type="text" id="orderDimensions" name="dimensions" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="900 x 2100 мм" required>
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
                    <span data-en="Price:" data-ru="Цена:">Цена:</span>
                    <span id="orderProductPrice" class="font-semibold"></span>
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
            <div class="message bot-message" data-en="Hello! I can help you choose the right door. What interests you?" data-ru="Здравствуйте! Помогу подобрать подходящую дверь. Что вас интересует?">
                Здравствуйте! Помогу подобрать подходящую дверь. Что вас интересует?
            </div>
        </div>
        <div class="chat-quick-questions">
            <button class="quick-question" onclick="askQuestion('Подобрать входную дверь', 'Choose entrance door')">
                <span data-en="Choose entrance door" data-ru="Подобрать входную дверь">Подобрать входную дверь</span>
            </button>
            <button class="quick-question" onclick="askQuestion('Рассчитать стоимость дверей', 'Calculate door cost')">
                <span data-en="Calculate door cost" data-ru="Рассчитать стоимость дверей">Рассчитать стоимость дверей</span>
            </button>
            <button class="quick-question" onclick="askQuestion('Узнать про раздвижные двери E-Slide', 'Learn about E-Slide sliding doors')">
                <span data-en="Learn about E-Slide sliding doors" data-ru="Узнать про раздвижные двери E-Slide">Узнать про раздвижные двери E-Slide</span>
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
        document.getElementById('orderProductPrice').textContent = formatPrice(finalPrice) + ' ₽';
        document.getElementById('orderCoefficient').textContent = currentCoefficient.toFixed(2);
        
        calculateOrderTotal();
        document.getElementById('orderModal').style.display = 'flex';
    }
    
    // Функция расчета итоговой суммы заказа
    function calculateOrderTotal() {
        const pricePerM2 = parseFloat(document.getElementById('orderPrice').value);
        const total = Math.round(pricePerM2);
        
        document.getElementById('orderTotalPrice').textContent = formatPrice(total) + ' ₽';
    }
    
    // Функция показа деталей товара
    function showDetails(productId) {
        const details = {
            'door1': {
                title: 'Стальная входная дверь «Гардиан»',
                content: `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <img src="/images/doors/door1.jpg" alt="Стальная дверь Гардиан" class="w-full h-64 object-cover rounded-lg mb-4">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                <ul class="list-disc pl-5 space-y-1">
                                    <li data-en="4th class burglary protection" data-ru="Защита от взлома 4 класса">Защита от взлома 4 класса</li>
                                    <li data-en="2mm steel sheets" data-ru="Стальные листы 2мм">Стальные листы 2мм</li>
                                    <li data-en="Mineral wool insulation" data-ru="Утеплитель из минеральной ваты">Утеплитель из минеральной ваты</li>
                                    <li data-en="4 locking points" data-ru="4 точки запирания">4 точки запирания</li>
                                    <li data-en="Anti-drill plates" data-ru="Антисверлильные пластины">Антисверлильные пластины</li>
                                </ul>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                            <table class="spec-table">
                                <tr>
                                    <td data-en="Door leaf thickness" data-ru="Толщина дверного полотна">Толщина дверного полотна</td>
                                    <td>85 мм</td>
                                </tr>
                                <tr>
                                    <td data-en="Weight" data-ru="Вес">Вес</td>
                                    <td>45 кг</td>
                                </tr>
                                <tr>
                                    <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                    <td>0.65 Вт/м²·°C</td>
                                </tr>
                                <tr>
                                    <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                    <td>32 дБ</td>
                                </tr>
                                <tr>
                                    <td data-en="Lock type" data-ru="Тип замка">Тип замка</td>
                                    <td data-en="Cylinder + lever" data-ru="Цилиндровый + сувальдный">Цилиндровый + сувальдный</td>
                                </tr>
                                <tr>
                                    <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                    <td>5 лет</td>
                                </tr>
                            </table>
                            <div class="stats-grid">
                                <div class="stat-card">
                                    <div class="stat-value">85 мм</div>
                                    <div class="stat-label" data-en="Thickness" data-ru="Толщина">Толщина</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-value">4</div>
                                    <div class="stat-label" data-en="Locking points" data-ru="Точки запирания">Точки запирания</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-value">32 дБ</div>
                                    <div class="stat-label" data-en="Sound insulation" data-ru="Шумоизоляция">Шумоизоляция</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-value">5 лет</div>
                                    <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                                </div>
                            </div>
                        </div>
                    </div>
                `
            },
            'door2': {
                title: 'Металлическая дверь с терморазрывом',
                content: `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <img src="/images/doors/door2.jpg" alt="Металлическая дверь с терморазрывом" class="w-full h-64 object-cover rounded-lg mb-4">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                <ul class="list-disc pl-5 space-y-1">
                                    <li data-en="Thermal break technology" data-ru="Технология терморазрыва">Технология терморазрыва</li>
                                    <li data-en="Prevents condensation" data-ru="Предотвращает образование конденсата">Предотвращает образование конденсата</li>
                                    <li data-en="Polyurethane foam insulation" data-ru="Утеплитель из пенополиуретана">Утеплитель из пенополиуретана</li>
                                    <li data-en="3 contour seal" data-ru="3 контура уплотнения">3 контура уплотнения</li>
                                    <li data-en="Anti-freeze system" data-ru="Система антиобледенения">Система антиобледенения</li>
                                </ul>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                            <table class="spec-table">
                                <tr>
                                    <td data-en="Door leaf thickness" data-ru="Толщина дверного полотна">Толщина дверного полотна</td>
                                    <td>100 мм</td>
                                </tr>
                                <tr>
                                    <td data-en="Weight" data-ru="Вес">Вес</td>
                                    <td>52 кг</td>
                                </tr>
                                <tr>
                                    <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                    <td>0.45 Вт/м²·°C</td>
                                </tr>
                                <tr>
                                    <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                    <td>38 дБ</td>
                                </tr>
                                <tr>
                                    <td data-en="Min operating temperature" data-ru="Минимальная рабочая температура">Минимальная рабочая температура</td>
                                    <td>-40°C</td>
                                </tr>
                                <tr>
                                    <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                    <td>7 лет</td>
                                </tr>
                            </table>
                            <div class="stats-grid">
                                <div class="stat-card">
                                    <div class="stat-value">100 мм</div>
                                    <div class="stat-label" data-en="Thickness" data-ru="Толщина">Толщина</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-value">-40°C</div>
                                    <div class="stat-label" data-en="Min temperature" data-ru="Мин. температура">Мин. температура</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-value">38 дБ</div>
                                    <div class="stat-label" data-en="Sound insulation" data-ru="Шумоизоляция">Шумоизоляция</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-value">7 лет</div>
                                    <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                                </div>
                            </div>
                        </div>
                    </div>
                `
            },
            'door3': {
                title: 'Бронированная дверь «Форт»',
                content: `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <img src="/images/doors/door3.jpg" alt="Бронированная дверь Фор  продолжай с этого места" class="w-full h-64 object-cover rounded-lg mb-4">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                <ul class="list-disc pl-5 space-y-1">
                                    <li data-en="6mm armored steel sheets" data-ru="Бронелисты 6мм">Бронелисты 6мм</li>
                                    <li data-en="6 locking points" data-ru="6 точек запирания">6 точек запирания</li>
                                    <li data-en="Anti-drill protection" data-ru="Защита от высверливания">Защита от высверливания</li>
                                    <li data-en="Reinforced hinges" data-ru="Усиленные петли">Усиленные петли</li>
                                    <li data-en="Bulletproof option available" data-ru="Опция пуленепробиваемости">Опция пуленепробиваемости</li>
                                </ul>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                            <table class="spec-table">
                                <tr>
                                    <td data-en="Door leaf thickness" data-ru="Толщина дверного полотна">Толщина дверного полотна</td>
                                    <td>120 мм</td>
                                </tr>
                                <tr>
                                    <td data-en="Weight" data-ru="Вес">Вес</td>
                                    <td>85 кг</td>
                                </tr>
                                <tr>
                                    <td data-en="Burglary resistance class" data-ru="Класс устойчивости к взлому">Класс устойчивости к взлому</td>
                                    <td>VI (максимальный)</td>
                                </tr>
                                <tr>
                                    <td data-en="Lock type" data-ru="Тип замка">Тип замка</td>
                                    <td data-en="3 independent locks" data-ru="3 независимых замка">3 независимых замка</td>
                                </tr>
                                <tr>
                                    <td data-en="Hinge type" data-ru="Тип петель">Тип петель</td>
                                    <td data-en="Ball bearing, anti-removal" data-ru="Шарикоподшипниковые, антисъемные">Шарикоподшипниковые, антисъемные</td>
                                </tr>
                                <tr>
                                    <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                    <td>10 лет</td>
                                </tr>
                            </table>
                            <div class="stats-grid">
                                <div class="stat-card">
                                    <div class="stat-value">120 мм</div>
                                    <div class="stat-label" data-en="Thickness" data-ru="Толщина">Толщина</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-value">6</div>
                                    <div class="stat-label" data-en="Locking points" data-ru="Точки запирания">Точки запирания</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-value">VI класс</div>
                                    <div class="stat-label" data-en="Security class" data-ru="Класс защиты">Класс защиты</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-value">10 лет</div>
                                    <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                                </div>
                            </div>
                        </div>
                    </div>
                `
            },
            'door4': {
                title: 'Шпонированная дверь «Элегант»',
                content: `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <img src="/images/doors/door4.jpg" alt="Шпонированная дверь Элегант" class="w-full h-64 object-cover rounded-lg mb-4">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                <ul class="list-disc pl-5 space-y-1">
                                    <li data-en="Natural oak veneer 0.6mm" data-ru="Натуральный шпон дуба 0.6мм">Натуральный шпон дуба 0.6мм</li>
                                    <li data-en="Eco-friendly materials" data-ru="Экологичные материалы">Экологичные материалы</li>
                                    <li data-en="MDF frame" data-ru="Каркас из МДФ">Каркас из МДФ</li>
                                    <li data-en="Sound insulation 25dB" data-ru="Звукоизоляция 25дБ">Звукоизоляция 25дБ</li>
                                    <li data-en="UV protective coating" data-ru="Защитное покрытие от УФ">Защитное покрытие от УФ</li>
                                </ul>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                            <table class="spec-table">
                                <tr>
                                    <td data-en="Door leaf thickness" data-ru="Толщина дверного полотна">Толщина дверного полотна</td>
                                    <td>40 мм</td>
                                </tr>
                                <tr>
                                    <td data-en="Weight" data-ru="Вес">Вес</td>
                                    <td>25 кг</td>
                                </tr>
                                <tr>
                                    <td data-en="Veneer thickness" data-ru="Толщина шпона">Толщина шпона</td>
                                    <td>0.6 мм</td>
                                </tr>
                                <tr>
                                    <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                    <td>25 дБ</td>
                                </tr>
                                <tr>
                                    <td data-en="Available colors" data-ru="Доступные цвета">Доступные цвета</td>
                                    <td data-en="Oak, walnut, wenge, white" data-ru="Дуб, орех, венге, белый">Дуб, орех, венге, белый</td>
                                </tr>
                                <tr>
                                    <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                    <td>3 года</td>
                                </tr>
                            </table>
                            <div class="door-types-grid">
                                <div class="door-type-item">Дуб</div>
                                <div class="door-type-item">Орех</div>
                                <div class="door-type-item">Венге</div>
                                <div class="door-type-item">Белый</div>
                            </div>
                        </div>
                    </div>
                `
            },
            'door5': {
            title: 'Дверь-купе «Слайдер»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door5.jpg" alt="Дверь-купе Слайдер" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="Space-saving sliding system" data-ru="Экономящая пространство раздвижная система">Экономящая пространство раздвижная система</li>
                                <li data-en="Smooth running mechanism" data-ru="Плавный ход механизма">Плавный ход механизма</li>
                                <li data-en="Ideal for small spaces" data-ru="Идеальна для малогабаритных помещений">Идеальна для малогабаритных помещений</li>
                                <li data-en="Silent rollers" data-ru="Бесшумные ролики">Бесшумные ролики</li>
                                <li data-en="Durable aluminum profile" data-ru="Прочный алюминиевый профиль">Прочный алюминиевый профиль</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="Door leaf thickness" data-ru="Толщина дверного полотна">Толщина дверного полотна</td>
                                <td>35 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Weight" data-ru="Вес">Вес</td>
                                <td>30 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Sliding system" data-ru="Раздвижная система">Раздвижная система</td>
                                <td data-en="Top-hung, 2 rails" data-ru="Верхнеподвесная, 2 рельса">Верхнеподвесная, 2 рельса</td>
                            </tr>
                            <tr>
                                <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                <td>20 дБ</td>
                            </tr>
                            <tr>
                                <td data-en="Max leaf width" data-ru="Максимальная ширина створки">Максимальная ширина створки</td>
                                <td>1200 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>2 года</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">35 мм</div>
                                <div class="stat-label" data-en="Thickness" data-ru="Толщина">Толщина</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">30 кг</div>
                                <div class="stat-label" data-en="Weight" data-ru="Вес">Вес</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">20 дБ</div>
                                <div class="stat-label" data-en="Sound insulation" data-ru="Шумоизоляция">Шумоизоляция</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">2 года</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door6': {
            title: 'Глухая дверь «Модерн»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door6.jpg" alt="Глухая дверь Модерн" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="Minimalist design without glass" data-ru="Минималистичный дизайн без стекла">Минималистичный дизайн без стекла</li>
                                <li data-en="Enhanced sound insulation" data-ru="Усиленная звукоизоляция">Усиленная звукоизоляция</li>
                                <li data-en="Privacy for bathrooms and bedrooms" data-ru="Конфиденциальность для ванных и спален">Конфиденциальность для ванных и спален</li>
                                <li data-en="Moisture-resistant materials" data-ru="Влагостойкие материалы">Влагостойкие материалы</li>
                                <li data-en="Easy to clean surface" data-ru="Легкоочищаемая поверхность">Легкоочищаемая поверхность</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="Door leaf thickness" data-ru="Толщина дверного полотна">Толщина дверного полотна</td>
                                <td>40 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Weight" data-ru="Вес">Вес</td>
                                <td>28 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Material" data-ru="Материал">Материал</td>
                                <td data-en="MDF with PVC coating" data-ru="МДФ с ПВХ покрытием">МДФ с ПВХ покрытием</td>
                            </tr>
                            <tr>
                                <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                <td>35 дБ</td>
                            </tr>
                            <tr>
                                <td data-en="Fire resistance" data-ru="Огнестойкость">Огнестойкость</td>
                                <td>EI30</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>3 года</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">40 мм</div>
                                <div class="stat-label" data-en="Thickness" data-ru="Толщина">Толщина</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">35 дБ</div>
                                <div class="stat-label" data-en="Sound insulation" data-ru="Шумоизоляция">Шумоизоляция</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">EI30</div>
                                <div class="stat-label" data-en="Fire resistance" data-ru="Огнестойкость">Огнестойкость</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">3 года</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door7': {
            title: 'Стеклянная дверь «Офис Гласс»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door7.jpg" alt="Стеклянная офисная дверь" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="Tempered safety glass" data-ru="Закаленное безопасное стекло">Закаленное безопасное стекло</li>
                                <li data-en="Sandblasted pattern" data-ru="Матированный рисунок">Матированный рисунок</li>
                                <li data-en="Aluminum profile" data-ru="Алюминиевый профиль">Алюминиевый профиль</li>
                                <li data-en="Modern office aesthetics" data-ru="Современная офисная эстетика">Современная офисная эстетика</li>
                                <li data-en="Transparency with privacy" data-ru="Прозрачность с конфиденциальностью">Прозрачность с конфиденциальностью</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="Glass thickness" data-ru="Толщина стекла">Толщина стекла</td>
                                <td>8 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Weight" data-ru="Вес">Вес</td>
                                <td>45 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Glass type" data-ru="Тип стекла">Тип стекла</td>
                                <td data-en="Tempered, sandblasted" data-ru="Закаленное, матированное">Закаленное, матированное</td>
                            </tr>
                            <tr>
                                <td data-en="Profile material" data-ru="Материал профиля">Материал профиля</td>
                                <td>Алюминий</td>
                            </tr>
                            <tr>
                                <td data-en="Opening type" data-ru="Тип открывания">Тип открывания</td>
                                <td data-en="Swing, left/right" data-ru="Распашная, левая/правая">Распашная, левая/правая</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>5 лет</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">8 мм</div>
                                <div class="stat-label" data-en="Glass thickness" data-ru="Толщина стекла">Толщина стекла</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">45 кг</div>
                                <div class="stat-label" data-en="Weight" data-ru="Вес">Вес</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">Закаленное</div>
                                <div class="stat-label" data-en="Glass type" data-ru="Тип стекла">Тип стекла</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">5 лет</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door8': {
            title: 'Дверь для переговорной «Бизнес»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door8.jpg" alt="Дверь для переговорной" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="Enhanced sound insulation" data-ru="Усиленная звукоизоляция">Усиленная звукоизоляция</li>
                                <li data-en="Lacquered MDF panels" data-ru="Лакированные панели МДФ">Лакированные панели МДФ</li>
                                <li data-en="Professional appearance" data-ru="Профессиональный внешний вид">Профессиональный внешний вид</li>
                                <li data-en="Durable construction" data-ru="Прочная конструкция">Прочная конструкция</li>
                                <li data-en="Glass inserts optional" data-ru="Стеклянные вставки опционально">Стеклянные вставки опционально</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="Door leaf thickness" data-ru="Толщина дверного полотна">Толщина дверного полотна</td>
                                <td>45 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Weight" data-ru="Вес">Вес</td>
                                <td>32 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                <td>42 дБ</td>
                            </tr>
                            <tr>
                                <td data-en="Material" data-ru="Материал">Материал</td>
                                <td data-en="MDF with lacquer finish" data-ru="МДФ с лаковым покрытием">МДФ с лаковым покрытием</td>
                            </tr>
                            <tr>
                                <td data-en="Fire resistance" data-ru="Огнестойкость">Огнестойкость</td>
                                <td>EI45</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>4 года</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">42 дБ</div>
                                <div class="stat-label" data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">45 мм</div>
                                <div class="stat-label" data-en="Thickness" data-ru="Толщина">Толщина</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">EI45</div>
                                <div class="stat-label" data-en="Fire resistance" data-ru="Огнестойкость">Огнестойкость</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">4 года</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door9': {
            title: 'Распашная дверь «Стандарт»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door9.jpg" alt="Распашная офисная дверь" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="Classic design" data-ru="Классический дизайн">Классический дизайн</li>
                                <li data-en="Durable construction" data-ru="Прочная конструкция">Прочная конструкция</li>
                                <li data-en="Suitable for offices" data-ru="Подходит для офисов">Подходит для офисов</li>
                                <li data-en="Easy installation" data-ru="Простой монтаж">Простой монтаж</li>
                                <li data-en="Cost-effective solution" data-ru="Экономичное решение">Экономичное решение</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="Door leaf thickness" data-ru="Толщина дверного полотна">Толщина дверного полотна</td>
                                <td>40 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Weight" data-ru="Вес">Вес</td>
                                <td>25 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Material" data-ru="Материал">Материал</td>
                                <td data-en="MDF with laminate" data-ru="МДФ с ламинатом">МДФ с ламинатом</td>
                            </tr>
                            <tr>
                                <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                <td>25 дБ</td>
                            </tr>
                            <tr>
                                <td data-en="Opening angle" data-ru="Угол открывания">Угол открывания</td>
                                <td>180°</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>2 года</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">40 мм</div>
                                <div class="stat-label" data-en="Thickness" data-ru="Толщина">Толщина</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">25 дБ</div>
                                <div class="stat-label" data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">180°</div>
                                <div class="stat-label" data-en="Opening angle" data-ru="Угол открывания">Угол открывания</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">2 года</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door10': {
            title: 'Пластиковая дверь «Термо»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door10.jpg" alt="Пластиковая балконная дверь" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="5-chamber PVC profile" data-ru="5-камерный ПВХ профиль">5-камерный ПВХ профиль</li>
                                <li data-en="Double-glazed unit" data-ru="Двухкамерный стеклопакет">Двухкамерный стеклопакет</li>
                                <li data-en="Energy-saving coating" data-ru="Энергосберегающее покрытие">Энергосберегающее покрытие</li>
                                <li data-en="Micro-ventilation" data-ru="Микропроветривание">Микропроветривание</li>
                                <li data-en="Thermal insulation" data-ru="Теплоизоляция">Теплоизоляция</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="Profile thickness" data-ru="Толщина профиля">Толщина профиля</td>
                                <td>70 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Weight" data-ru="Вес">Вес</td>
                                <td>55 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Glass unit" data-ru="Стеклопакет">Стеклопакет</td>
                                <td data-en="Double-chamber, 4-16-4-16-4" data-ru="Двухкамерный, 4-16-4-16-4">Двухкамерный, 4-16-4-16-4</td>
                            </tr>
                            <tr>
                                <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                <td>0.63 Вт/м²·°C</td>
                            </tr>
                            <tr>
                                <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                <td>36 дБ</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>10 лет</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">0.63</div>
                                <div class="stat-label" data-en="Heat coefficient" data-ru="Коэф. тепла">Коэф. тепла</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">70 мм</div>
                                <div class="stat-label" data-en="Profile" data-ru="Профиль">Профиль</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">36 дБ</div>
                                <div class="stat-label" data-en="Sound insulation" data-ru="Шумоизоляция">Шумоизоляция</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">10 лет</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door11': {
            title: 'Алюминиевая дверь «Бриз»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door11.jpg" alt="Алюминиевая балконная дверь" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="Lightweight aluminum profile" data-ru="Легкий алюминиевый профиль">Легкий алюминиевый профиль</li>
                                <li data-en="Thermal break technology" data-ru="Технология терморазрыва">Технология терморазрыва</li>
                                <li data-en="Sliding or swing options" data-ru="Раздвижная или распашная">Раздвижная или распашная</li>
                                <li data-en="Corrosion resistant" data-ru="Коррозионностойкая">Коррозионностойкая</li>
                                <li data-en="Modern design" data-ru="Современный дизайн">Современный дизайн</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="Profile type" data-ru="Тип профиля">Тип профиля</td>
                                <td data-en="Thermal break aluminum" data-ru="Алюминий с терморазрывом">Алюминий с терморазрывом</td>
                            </tr>
                            <tr>
                                <td data-en="Weight" data-ru="Вес">Вес</td>
                                <td>40 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Profile thickness" data-ru="Толщина профиля">Толщина профиля</td>
                                <td>65 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                <td>1.8 Вт/м²·°C</td>
                            </tr>
                            <tr>
                                <td data-en="Max leaf width" data-ru="Макс. ширина створки">Макс. ширина створки</td>
                                <td>1400 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>7 лет</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">1.8</div>
                                <div class="stat-label" data-en="Heat coefficient" data-ru="Коэф. тепла">Коэф. тепла</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">65 мм</div>
                                <div class="stat-label" data-en="Profile" data-ru="Профиль">Профиль</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">1400 мм</div>
                                <div class="stat-label" data-en="Max width" data-ru="Макс. ширина">Макс. ширина</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">7 лет</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door12': {
            title: 'Французская дверь «Панорама»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door12.jpg" alt="Французская балконная дверь" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="Full-height glass" data-ru="Полноразмерное стекло">Полноразмерное стекло</li>
                                <li data-en="Elegant design" data-ru="Элегантный дизайн">Элегантный дизайн</li>
                                <li data-en="Maximum light transmission" data-ru="Максимальное светопропускание">Максимальное светопропускание</li>
                                <li data-en="Swing opening" data-ru="Распашное открывание">Распашное открывание</li>
                                <li data-en="Panoramic view" data-ru="Панорамный вид">Панорамный вид</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="Glass height" data-ru="Высота стекла">Высота стекла</td>
                                <td>2100 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Weight" data-ru="Вес">Вес</td>
                                <td>60 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Glass type" data-ru="Тип стекла">Тип стекла</td>
                                <td data-en="Tempered, energy-saving" data-ru="Закаленное, энергосберегающее">Закаленное, энергосберегающее</td>
                            </tr>
                            <tr>
                                <td data-en="Profile material" data-ru="Материал профиля">Материал профиля</td>
                                <td>Алюминий/дерево</td>
                            </tr>
                            <tr>
                                <td data-en="Opening type" data-ru="Тип открывания">Тип открывания</td>
                                <td data-en="Double swing" data-ru="Двойная распашная">Двойная распашная</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>5 лет</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">2100 мм</div>
                                <div class="stat-label" data-en="Glass height" data-ru="Высота стекла">Высота стекла</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">60 кг</div>
                                <div class="stat-label" data-en="Weight" data-ru="Вес">Вес</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">Панорамная</div>
                                <div class="stat-label" data-en="Design" data-ru="Дизайн">Дизайн</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">5 лет</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door13': {
            title: 'Раздвижная дверь «E-Slide Комфорт»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door13.jpg" alt="Раздвижная дверь E-Slide" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="3-rail sliding system" data-ru="3-рельсовая система">3-рельсовая система</li>
                                <li data-en="Load capacity up to 400 kg" data-ru="Грузоподъемность до 400 кг">Грузоподъемность до 400 кг</li>
                                <li data-en="Silent roller mechanism" data-ru="Бесшумный роликовый механизм">Бесшумный роликовый механизм</li>
                                <li data-en="Smooth operation" data-ru="Плавный ход">Плавный ход</li>
                                <li data-en="Space saving" data-ru="Экономия пространства">Экономия пространства</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="System type" data-ru="Тип системы">Тип системы</td>
                                <td data-en="3-rail sliding" data-ru="3-рельсовая раздвижная">3-рельсовая раздвижная</td>
                            </tr>
                            <tr>
                                <td data-en="Max load" data-ru="Макс. нагрузка">Макс. нагрузка</td>
                                <td>400 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Number of leaves" data-ru="Количество створок">Количество створок</td>
                                <td>2-6</td>
                            </tr>
                            <tr>
                                <td data-en="Profile material" data-ru="Материал профиля">Материал профиля</td>
                                <td>Алюминий</td>
                            </tr>
                            <tr>
                                <td data-en="Roller type" data-ru="Тип роликов">Тип роликов</td>
                                <td data-en="Ball bearing, silent" data-ru="Шарикоподшипниковые, бесшумные">Шарикоподшипниковые, бесшумные</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>5 лет</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">400 кг</div>
                                <div class="stat-label" data-en="Load capacity" data-ru="Грузоподъемность">Грузоподъемность</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">3 рельса</div>
                                <div class="stat-label" data-en="Rail system" data-ru="Рельсовая система">Рельсовая система</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">2-6</div>
                                <div class="stat-label" data-en="Leaves" data-ru="Створки">Створки</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">5 лет</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door14': {
            title: 'Подъемно-раздвижная дверь «E-Slide Премиум»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door14.jpg" alt="Подъемно-раздвижная дверь" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="Lifting mechanism" data-ru="Подъемный механизм">Подъемный механизм</li>
                                <li data-en="Easy sliding" data-ru="Легкое скольжение">Легкое скольжение</li>
                                <li data-en="Perfect seal" data-ru="Идеальная герметичность">Идеальная герметичность</li>
                                <li data-en="Thermal insulation" data-ru="Теплоизоляция">Теплоизоляция</li>
                                <li data-en="Sound insulation" data-ru="Шумоизоляция">Шумоизоляция</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="System type" data-ru="Тип системы">Тип системы</td>
                                <td data-en="Lift-slide" data-ru="Подъемно-раздвижная">Подъемно-раздвижная</td>
                            </tr>
                            <tr>
                                <td data-en="Max load" data-ru="Макс. нагрузка">Макс. нагрузка</td>
                                <td>500 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Lift height" data-ru="Высота подъема">Высота подъема</td>
                                <td>8 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Sealing contours" data-ru="Контуры уплотнения">Контуры уплотнения</td>
                                <td>3</td>
                            </tr>
                            <tr>
                                <td data-en="Heat transfer coefficient" data-ru="Коэффициент теплопередачи">Коэффициент теплопередачи</td>
                                <td>1.1 Вт/м²·°C</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>7 лет</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">500 кг</div>
                                <div class="stat-label" data-en="Load capacity" data-ru="Грузоподъемность">Грузоподъемность</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">1.1</div>
                                <div class="stat-label" data-en="Heat coefficient" data-ru="Коэф. тепла">Коэф. тепла</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">3</div>
                                <div class="stat-label" data-en="Sealing contours" data-ru="Контуры уплотнения">Контуры уплотнения</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">7 лет</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door15': {
            title: 'Складная дверь «E-Slide Фолдинг»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door15.jpg" alt="Складная дверь E-Slide" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="Folding system 'accordion'" data-ru="Складная система «гармошка»">Складная система «гармошка»</li>
                                <li data-en="Space saving" data-ru="Экономия пространства">Экономия пространства</li>
                                <li data-en="Modern design" data-ru="Современный дизайн">Современный дизайн</li>
                                <li data-en="For wide openings" data-ru="Для широких проемов">Для широких проемов</li>
                                <li data-en="Easy operation" data-ru="Легкое управление">Легкое управление</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="System type" data-ru="Тип системы">Тип системы</td>
                                <td data-en="Folding accordion" data-ru="Складная гармошка">Складная гармошка</td>
                            </tr>
                            <tr>
                                <td data-en="Max opening width" data-ru="Макс. ширина проема">Макс. ширина проема</td>
                                <td>6000 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Number of leaves" data-ru="Количество створок">Количество створок</td>
                                <td>4-12</td>
                            </tr>
                            <tr>
                                <td data-en="Leaf width" data-ru="Ширина створки">Ширина створки</td>
                                <td>500-1000 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Profile material" data-ru="Материал профиля">Материал профиля</td>
                                <td>Алюминий/ПВХ</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>5 лет</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">6000 мм</div>
                                <div class="stat-label" data-en="Max width" data-ru="Макс. ширина">Макс. ширина</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">4-12</div>
                                <div class="stat-label" data-en="Leaves" data-ru="Створки">Створки</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">Гармошка</div>
                                <div class="stat-label" data-en="System type" data-ru="Тип системы">Тип системы</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">5 лет</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door16': {
            title: 'Противопожарная дверь «Огнебор»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door16.jpg" alt="Противопожарная дверь" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-red-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="EI60 fire resistance" data-ru="Огнестойкость EI60">Огнестойкость EI60</li>
                                <li data-en="Fireproof materials" data-ru="Огнеупорные материалы">Огнеупорные материалы</li>
                                <li data-en="Automatic closing mechanism" data-ru="Механизм автоматического закрывания">Механизм автоматического закрывания</li>
                                <li data-en="Smoke protection" data-ru="Защита от дыма">Защита от дыма</li>
                                <li data-en="Certified safety" data-ru="Сертифицированная безопасность">Сертифицированная безопасность</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="Fire resistance" data-ru="Предел огнестойкости">Предел огнестойкости</td>
                                <td>EI60 (60 минут)</td>
                            </tr>
                            <tr>
                                <td data-en="Weight" data-ru="Вес">Вес</td>
                                <td>75 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Core material" data-ru="Материал сердечника">Материал сердечника</td>
                                <td data-en="Mineral wool, vermiculite" data-ru="Минеральная вата, вермикулит">Минеральная вата, вермикулит</td>
                            </tr>
                            <tr>
                                <td data-en="Sealing" data-ru="Уплотнение">Уплотнение</td>
                                <td data-en="Intumescent fire seal" data-ru="Огнеупорный уплотнитель">Огнеупорный уплотнитель</td>
                            </tr>
                            <tr>
                                <td data-en="Certification" data-ru="Сертификация">Сертификация</td>
                                <td>ГОСТ Р 53307-2009</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>10 лет</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">EI60</div>
                                <div class="stat-label" data-en="Fire resistance" data-ru="Огнестойкость">Огнестойкость</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">60 мин</div>
                                <div class="stat-label" data-en="Protection time" data-ru="Время защиты">Время защиты</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">ГОСТ</div>
                                <div class="stat-label" data-en="Certified" data-ru="Сертифицировано">Сертифицировано</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">10 лет</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door17': {
            title: 'Складская дверь «Индустриал»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door18.jpg" alt="Складская дверь" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-gray-100 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="Heavy-duty construction" data-ru="Сверхпрочная конструкция">Сверхпрочная конструкция</li>
                                <li data-en="Galvanized steel" data-ru="Оцинкованная сталь">Оцинкованная сталь</li>
                                <li data-en="Impact resistance" data-ru="Ударопрочность">Ударопрочность</li>
                                <li data-en="For high traffic areas" data-ru="Для помещений с высокой проходимостью">Для помещений с высокой проходимостью</li>
                                <li data-en="Industrial design" data-ru="Промышленный дизайн">Промышленный дизайн</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="Steel thickness" data-ru="Толщина стали">Толщина стали</td>
                                <td>2.0 мм</td>
                            </tr>
                            <tr>
                                <td data-en="Weight" data-ru="Вес">Вес</td>
                                <td>90 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Coating" data-ru="Покрытие">Покрытие</td>
                                <td data-en="Galvanized, powder coating" data-ru="Оцинкованное, порошковое">Оцинкованное, порошковое</td>
                            </tr>
                            <tr>
                                <td data-en="Impact resistance" data-ru="Ударопрочность">Ударопрочность</td>
                                <td data-en="IK10" data-ru="IK10">IK10</td>
                            </tr>
                            <tr>
                                <td data-en="Opening type" data-ru="Тип открывания">Тип открывания</td>
                                <td data-en="Swing or sliding" data-ru="Распашная или раздвижная">Распашная или раздвижная</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>5 лет</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">2.0 мм</div>
                                <div class="stat-label" data-en="Steel thickness" data-ru="Толщина стали">Толщина стали</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">IK10</div>
                                <div class="stat-label" data-en="Impact resistance" data-ru="Ударопрочность">Ударопрочность</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">90 кг</div>
                                <div class="stat-label" data-en="Weight" data-ru="Вес">Вес</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">5 лет</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        },
        'door18': {
            title: 'Техническая дверь «Базальт»',
            content: `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="/images/doors/door19.jpg" alt="Техническая дверь для подвала" class="w-full h-64 object-cover rounded-lg mb-4">
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                            <ul class="list-disc pl-5 space-y-1">
                                <li data-en="Moisture-resistant materials" data-ru="Влагостойкие материалы">Влагостойкие материалы</li>
                                <li data-en="Corrosion protection" data-ru="Защита от коррозии">Защита от коррозии</li>
                                <li data-en="Simple and reliable design" data-ru="Простая и надежная конструкция">Простая и надежная конструкция</li>
                                <li data-en="For basements and technical rooms" data-ru="Для подвалов и технических помещений">Для подвалов и технических помещений</li>
                                <li data-en="Budget solution" data-ru="Бюджетное решение">Бюджетное решение</li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                        <table class="spec-table">
                            <tr>
                                <td data-en="Material" data-ru="Материал">Материал</td>
                                <td data-en="Steel with anti-corrosion coating" data-ru="Сталь с антикоррозионным покрытием">Сталь с антикоррозионным покрытием</td>
                            </tr>
                            <tr>
                                <td data-en="Weight" data-ru="Вес">Вес</td>
                                <td>35 кг</td>
                            </tr>
                            <tr>
                                <td data-en="Coating" data-ru="Покрытие">Покрытие</td>
                                <td data-en="Polymer powder" data-ru="Полимерно-порошковое">Полимерно-порошковое</td>
                            </tr>
                            <tr>
                                <td data-en="Humidity resistance" data-ru="Влагостойкость">Влагостойкость</td>
                                <td>100%</td>
                            </tr>
                            <tr>
                                <td data-en="Temperature range" data-ru="Температурный диапазон">Температурный диапазон</td>
                                <td>-40°C to +60°C</td>
                            </tr>
                            <tr>
                                <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                <td>3 года</td>
                            </tr>
                        </table>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">100%</div>
                                <div class="stat-label" data-en="Humidity resistance" data-ru="Влагостойкость">Влагостойкость</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">-40°C</div>
                                <div class="stat-label" data-en="Min temperature" data-ru="Мин. температура">Мин. температура</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">+60°C</div>
                                <div class="stat-label" data-en="Max temperature" data-ru="Макс. температура">Макс. температура</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">3 года</div>
                                <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                            </div>
                        </div>
                    </div>
                </div>
            `
        }
            
            // Остальные товары можно добавить по аналогии
        };

        const productDetails = details[productId] || {
            title: 'Детали товара',
            content: `
                <div class="text-center py-8">
                    <p class="text-lg" data-en="Product information will be added soon." data-ru="Информация о товаре скоро будет добавлена.">Информация о товаре скоро будет добавлена.</p>
                    <div class="mt-6 stats-grid">
                        <div class="stat-card">
                            <div class="stat-value">5 лет</div>
                            <div class="stat-label" data-en="Average service life" data-ru="Средний срок службы">Средний срок службы</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">95%</div>
                            <div class="stat-label" data-en="Customer satisfaction" data-ru="Довольных клиентов">Довольных клиентов</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">24 ч</div>
                            <div class="stat-label" data-en="Response time" data-ru="Время ответа">Время ответа</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">1000+</div>
                            <div class="stat-label" data-en="Doors installed" data-ru="Установленных дверей">Установленных дверей</div>
                        </div>
                    </div>
                </div>
            `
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
            if (questionRu === 'Подобрать входную дверь') {
                response = currentLanguage === 'ru' ? 
                    'Для входной двери рекомендую стальную дверь "Гардиан" - оптимальное соотношение цены и защиты. Для частного дома лучше дверь с терморазрывом, а для максимальной безопасности - бронированную дверь "Форт".' :
                    'For an entrance door, I recommend the steel door "Guardian" - optimal price and protection ratio. For a private house, a door with a thermal break is better, and for maximum security - the armored door "Fort".';
            } else if (questionRu === 'Рассчитать стоимость дверей') {
                response = currentLanguage === 'ru' ? 
                    'Стоимость дверей зависит от типа, размеров и вашего местоположения. Базовые цены указаны на сайте, но конечная стоимость рассчитывается с учетом коэффициента для вашего города. Выберите интересующую дверь и нажмите "Заказать" для точного расчета.' :
                    'The cost of doors depends on the type, size and your location. Base prices are indicated on the website, but the final cost is calculated taking into account the coefficient for your city. Select the door you are interested in and click "Order" for an accurate calculation.';
            } else if (questionRu === 'Узнать про раздвижные двери E-Slide') {
                response = currentLanguage === 'ru' ? 
                    'Раздвижные двери E-Slide - это инновационные системы с плавным и бесшумным ходом. Они экономят пространство, имеют грузоподъемность до 400 кг и идеально подходят для современных интерьеров. Доступны варианты складных, подъемно-раздвижных и стандартных раздвижных дверей.' :
                    'E-Slide sliding doors are innovative systems with smooth and silent operation. They save space, have a load capacity of up to 400 kg and are ideal for modern interiors. Folding, lift-slide and standard sliding door options are available.';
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
                dimensions: document.getElementById('orderDimensions').value,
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