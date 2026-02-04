<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-en="Accessories - WinPro Window Factory" data-ru="Аксессуары - Оконный завод WinPro">Аксессуары - Оконный завод WinPro</title>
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

    .accessory-calculator {
        background: var(--bg-secondary);
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
    }

    .accessory-calculator:hover {
        box-shadow: var(--shadow-lg);
    }

    .product-card {
        background: var(--bg-primary);
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    /* ИСПРАВЛЕНО: Контейнер для изображения в карточке */
    .product-image-container {
    height: 250px;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #ffffff; /* Фиксированный белый фон */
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
    background-color: #ffffff; /* Белый фон для изображения */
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
    background-color: #ffffff; /* Белый фон для заглушек */
    color: #6b7280; /* Серый текст */
    font-size: 0.875rem;
    border: 1px solid #e5e7eb; /* Светло-серая граница */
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

    /* ИСПРАВЛЕНО: Изображение в модальном окне подробностей */
    .detail-modal-image {
    width: 100%;
    max-height: 400px;
    object-fit: contain;
    background-color: #ffffff; /* Белый фон */
    border-radius: 0.75rem;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    border: 1px solid var(--border-color);
}

    .dark .detail-modal-image {
    background-color: #ffffff;
    border: 1px solid #d1d5db;
}

    /* Стили для выбора изображений */
    .windowsill-color-options .color-option,
.drain-coating-options .coating-option,
.net-type-options .net-option {
    cursor: pointer;
    border: 2px solid transparent;
    border-radius: 8px;
    padding: 4px;
    transition: all 0.3s ease;
    text-align: center;
     background-color: transparent !important; /* Белый фон для контейнера */
}
.dark .windowsill-color-options .color-option,
.dark .drain-coating-options .coating-option,
.dark .net-type-options .net-option {
    background-color: transparent !important;
    border: 2px solid #e5e7eb; /* Добавляем границу для контраста */
}

    .windowsill-color-options .color-option.active,
    .drain-coating-options .coating-option.active,
    .net-type-options .net-option.active {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    }

    .windowsill-color-options .color-option:hover,
    .drain-coating-options .coating-option:hover,
    .net-type-options .net-option:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        background-color: #f1f5f9;
    }

    /* Исправление для изображений внутри калькуляторов */
    .windowsill-color-options .color-option img,
.drain-coating-options .coating-option img,
.net-type-options .net-option img {
    border-radius: 4px;
    width: 100%;
    height: 80px;
    object-fit: contain;
    background-color: transparent !important; /* Белый фон для изображений */
    padding: 5px;
}
.dark .windowsill-color-options .color-option.active,
.dark .drain-coating-options .coating-option.active,
.dark .net-type-options .net-option.active {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    background-color: transparent !important; /* Светло-серый фон для активной опции */
}

/* Стиль для активной опции в светлой теме */
.windowsill-color-options .color-option.active,
.drain-coating-options .coating-option.active,
.net-type-options .net-option.active {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    background-color: #f8fafc; /* Светло-серый фон для активной опции */
}

/* При наведении в темной теме */
.dark .windowsill-color-options .color-option:hover,
.dark .drain-coating-options .coating-option:hover,
.dark .net-type-options .net-option:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
    background-color: #f1f5f9; /* Светло-серый фон при наведении */
}

/* При наведении в светлой теме */
.windowsill-color-options .color-option:hover,
.drain-coating-options .coating-option:hover,
.net-type-options .net-option:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    background-color: #f1f5f9; /* Светло-серый фон при наведении */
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

    @media (max-width: 768px) {
        .swiper {
            height: 50vh;
        }
        
        .accessory-calculator {
            padding: 1rem;
        }
        
        .product-image-container {
            height: 200px;
            padding: 1rem;
        }
        
        .detail-modal-content {
            max-width: 95%;
            padding: 1rem;
        }
        
        .detail-modal-image {
            max-height: 300px;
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

    .dark .accessory-calculator {
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
    }

    .dark .product-card {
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
    .dark .detail-modal-content,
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

<section class="relative bg-blue-600 text-white overflow-hidden">
    <div class="swiper">
        <div class="swiper-wrapper">
            <!-- Слайд 1: Подоконники -->
            <div class="swiper-slide" style="background-image: url('/images/accessories/podokonnic.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Windowsills" data-ru="Подоконники">Подоконники</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="High-quality window sills from the best materials" data-ru="Качественные подоконники из лучших материалов">Качественные подоконники из лучших материалов</p>
                    <a href="#windowsills" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="Calculate cost" data-ru="Рассчитать стоимость">Рассчитать стоимость</a>
                </div>
            </div>
            
            <!-- Слайд 2: Отливы -->
            <div class="swiper-slide" style="background-image: url('/images/accessories/otliv.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Drains" data-ru="Отливы">Отливы</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Protection from moisture and precipitation" data-ru="Защита от влаги и осадков">Защита от влаги и осадков</p>
                    <a href="#drains" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="Calculate cost" data-ru="Рассчитать стоимость">Рассчитать стоимость</a>
                </div>
            </div>
            
            <!-- Слайд 3: Москитные сетки -->
            <div class="swiper-slide" style="background-image: url('/images/accessories/moskit.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Mosquito Nets" data-ru="Москитные сетки">Москитные сетки</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Protection from insects with free air circulation" data-ru="Защита от насекомых при свободной циркуляции воздуха">Защита от насекомых при свободной циркуляции воздуха</p>
                    <a href="#nets" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="Calculate cost" data-ru="Рассчитать стоимость">Рассчитать стоимость</a>
                </div>
            </div>
            
            <!-- Слайд 4: Оконные ручки -->
            <div class="swiper-slide" style="background-image: url('/images/accessories/ruchka.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Window Handles" data-ru="Оконные ручки">Оконные ручки</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Ergonomic handles for comfortable use" data-ru="Эргономичные ручки для комфортного использования">Эргономичные ручки для комфортного использования</p>
                    <a href="#handles" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 5: Детские замки -->
            <div class="swiper-slide" style="background-image: url('/images/accessories/zamok.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Child Safety Locks" data-ru="Детские замки безопасности">Детские замки безопасности</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Protection for your children's safety" data-ru="Защита для безопасности ваших детей">Защита для безопасности ваших детей</p>
                    <a href="#locks" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
            
            <!-- Слайд 6: Ограничители открывания -->
            <div class="swiper-slide" style="background-image: url('/images/accessories/ogran.jpg')">
                <div class="text-center max-w-4xl mx-auto px-4">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Opening Limiters" data-ru="Ограничители открывания">Ограничители открывания</h1>
                    <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Control over window opening width" data-ru="Контроль над шириной открывания окна">Контроль над шириной открывания окна</p>
                    <a href="#limiters" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

    <!-- Подоконники - калькулятор -->
    <section id="windowsills" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Windowsills Calculator" data-ru="Калькулятор подоконников">Калькулятор подоконников</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Calculate the cost of your windowsill" data-ru="Рассчитайте стоимость вашего подоконника">Рассчитайте стоимость вашего подоконника</p>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="accessory-calculator">
                    <h3 class="text-2xl font-bold mb-6" data-en="Windowsill Parameters" data-ru="Параметры подоконника">Параметры подоконника</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Material" data-ru="Материал">Материал</label>
                            <select id="windowsill-material" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <option value="pvc" data-en="PVC" data-ru="ПВХ">ПВХ</option>
                                <option value="wood" data-en="Wood" data-ru="Дерево">Дерево</option>
                                <option value="stone" data-en="Artificial stone" data-ru="Искусственный камень">Искусственный камень</option>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Width, cm" data-ru="Ширина, см">Ширина, см</label>
                                <input type="number" id="windowsill-width" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="30" min="10" max="100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Length, cm" data-ru="Длина, см">Длина, см</label>
                                <input type="number" id="windowsill-length" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="150" min="50" max="500">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Color" data-ru="Цвет">Цвет</label>
                            <div class="windowsill-color-options grid grid-cols-3 gap-2">
                                <div class="color-option active" data-value="nut" data-price="0">
                                    <img src="/images/accessories/opex.jpg" alt="Орех" class="w-full h-16 object-contain" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-16 rounded flex items-center justify-center\'>Орех</div>';">
                                    <span class="text-xs mt-1 block text-center" data-en="Nut" data-ru="Орех">Орех</span>
                                </div>
                                <div class="color-option" data-value="dark-oak" data-price="500">
                                    <img src="/images/accessories/dark-dub.jpg" alt="Темный дуб" class="w-full h-16 object-contain" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-16 rounded flex items-center justify-center\'>Темный дуб</div>';">
                                    <span class="text-xs mt-1 block text-center" data-en="Dark oak" data-ru="Темный дуб">Темный дуб</span>
                                </div>
                                <div class="color-option" data-value="dark-gray" data-price="300">
                                    <img src="/images/accessories/serui.jpg" alt="Темно-серый" class="w-full h-16 object-contain" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-16 rounded flex items-center justify-center\'>Темно-серый</div>';">
                                    <span class="text-xs mt-1 block text-center" data-en="Dark gray" data-ru="Темно-серый">Темно-серый</span>
                                </div>
                                <div class="color-option" data-value="white" data-price="0">
                                    <img src="/images/accessories/white.jpg" alt="Белый" class="w-full h-16 object-contain" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-16 rounded flex items-center justify-center\'>Белый</div>';">
                                    <span class="text-xs mt-1 block text-center" data-en="White" data-ru="Белый">Белый</span>
                                </div>
                                <div class="color-option" data-value="mahogany" data-price="800">
                                    <img src="/images/accessories/maxagon.jpg" alt="Махагон" class="w-full h-16 object-contain" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-16 rounded flex items-center justify-center\'>Махагон</div>';">
                                    <span class="text-xs mt-1 block text-center" data-en="Mahogany" data-ru="Махагон">Махагон</span>
                                </div>
                            </div>
                            <input type="hidden" id="windowsill-color" value="nut">
                        </div>
                        
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" id="windowsill-installation" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" checked>
                                <span class="ml-2" data-en="With installation" data-ru="С установкой">С установкой</span>
                            </label>
                        </div>
                        
                        <button id="calculate-windowsill" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300" data-en="Calculate" data-ru="Рассчитать">
                            Рассчитать
                        </button>
                    </div>
                </div>
                
                <div class="accessory-calculator">
                    <h3 class="text-2xl font-bold mb-6" data-en="Calculation Result" data-ru="Результат расчета">Результат расчета</h3>
                    
                    <div id="windowsill-result" class="hidden space-y-4">
                        <div class="flex justify-between">
                            <span data-en="Material:" data-ru="Материал:">Материал:</span>
                            <span class="font-semibold" id="windowsill-material-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Size:" data-ru="Размер:">Размер:</span>
                            <span class="font-semibold" id="windowsill-size-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Color:" data-ru="Цвет:">Цвет:</span>
                            <span class="font-semibold" id="windowsill-color-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Installation:" data-ru="Установка:">Установка:</span>
                            <span class="font-semibold" id="windowsill-installation-cost">0 ₽</span>
                        </div>
                        <hr class="my-4">
                        <div class="flex justify-between text-lg font-bold">
                            <span data-en="Total:" data-ru="Итого:">Итого:</span>
                            <span id="windowsill-total-cost">0 ₽</span>
                        </div>
                        
                        <button id="order-windowsill" class="w-full mt-4 bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                    
                    <div id="windowsill-empty" class="text-center py-8">
                        <i class="fas fa-calculator text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500" data-en="Enter parameters and click Calculate" data-ru="Введите параметры и нажмите Рассчитать">Введите параметры и нажмите Рассчитать</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Отливы - калькулятор -->
    <section id="drains" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Drains Calculator" data-ru="Калькулятор отливов">Калькулятор отливов</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Calculate the cost of window drains" data-ru="Рассчитайте стоимость оконных отливов">Рассчитайте стоимость оконных отливов</p>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="accessory-calculator">
                    <h3 class="text-2xl font-bold mb-6" data-en="Drains Parameters" data-ru="Параметры отливов">Параметры отливов</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Material" data-ru="Материал">Материал</label>
                            <select id="drain-material" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <option value="galvanized" data-en="Galvanized steel" data-ru="Оцинкованная сталь">Оцинкованная сталь</option>
                                <option value="aluminum" data-en="Aluminum" data-ru="Алюминий">Алюминий</option>
                                <option value="copper" data-en="Copper" data-ru="Медь">Медь</option>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Width, cm" data-ru="Ширина, см">Ширина, см</label>
                                <input type="number" id="drain-width" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="15" min="5" max="50">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Length, cm" data-ru="Длина, см">Длина, см</label>
                                <input type="number" id="drain-length" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="200" min="50" max="600">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Coating" data-ru="Покрытие">Покрытие</label>
                            <div class="drain-coating-options grid grid-cols-2 gap-2">
                                <div class="coating-option active" data-value="white" data-price="0">
                                    <img src="/images/accessories/calc/otliv.jpg" alt="Белый" class="w-full h-16 object-contain" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-16 rounded flex items-center justify-center\'>Белый</div>';">
                                    <span class="text-xs mt-1 block text-center" data-en="White" data-ru="Белый">Белый</span>
                                </div>
                                <div class="coating-option" data-value="brown" data-price="300">
                                    <img src="/images/accessories/calc/otliv2.jpg" alt="Коричневый" class="w-full h-16 object-contain" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-16 rounded flex items-center justify-center\'>Коричневый</div>';">
                                    <span class="text-xs mt-1 block text-center" data-en="Brown" data-ru="Коричневый">Коричневый</span>
                                </div>
                            </div>
                            <input type="hidden" id="drain-coating" value="white">
                        </div>
                        
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" id="drain-installation" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" checked>
                                <span class="ml-2" data-en="With installation" data-ru="С установкой">С установкой</span>
                            </label>
                        </div>
                        
                        <button id="calculate-drain" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300" data-en="Calculate" data-ru="Рассчитать">
                            Рассчитать
                        </button>
                    </div>
                </div>
                
                <div class="accessory-calculator">
                    <h3 class="text-2xl font-bold mb-6" data-en="Calculation Result" data-ru="Результат расчета">Результат расчета</h3>
                    
                    <div id="drain-result" class="hidden space-y-4">
                        <div class="flex justify-between">
                            <span data-en="Material:" data-ru="Материал:">Материал:</span>
                            <span class="font-semibold" id="drain-material-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Size:" data-ru="Размер:">Размер:</span>
                            <span class="font-semibold" id="drain-size-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Coating:" data-ru="Покрытие:">Покрытие:</span>
                            <span class="font-semibold" id="drain-coating-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Installation:" data-ru="Установка:">Установка:</span>
                            <span class="font-semibold" id="drain-installation-cost">0 ₽</span>
                        </div>
                        <hr class="my-4">
                        <div class="flex justify-between text-lg font-bold">
                            <span data-en="Total:" data-ru="Итого:">Итого:</span>
                            <span id="drain-total-cost">0 ₽</span>
                        </div>
                        
                        <button id="order-drain" class="w-full mt-4 bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                    
                    <div id="drain-empty" class="text-center py-8">
                        <i class="fas fa-calculator text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500" data-en="Enter parameters and click Calculate" data-ru="Введите параметры и нажмите Рассчитать">Введите параметры и нажмите Рассчитать</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Москитные сетки - калькулятор -->
    <section id="nets" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Mosquito Nets Calculator" data-ru="Калькулятор москитных сеток">Калькулятор москитных сеток</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Calculate the cost of mosquito nets" data-ru="Рассчитайте стоимость москитных сеток">Рассчитайте стоимость москитных сеток</p>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="accessory-calculator">
                    <h3 class="text-2xl font-bold mb-6" data-en="Mosquito Nets Parameters" data-ru="Параметры москитных сеток">Параметры москитных сеток</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Net Type" data-ru="Тип сетки">Тип сетки</label>
                            <div class="net-type-options grid grid-cols-3 gap-2">
                                <div class="net-option active" data-value="standard" data-price="1200">
                                    <img src="/images/accessories/calc/setka1.jpg" alt="Стандартная сетка" class="w-full h-16 object-contain" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-16 rounded flex items-center justify-center\'>Стандартная</div>';">
                                    <span class="text-xs mt-1 block text-center" data-en="Standard" data-ru="Стандартная">Стандартная</span>
                                </div>
                                <div class="net-option" data-value="anti-dust" data-price="1800">
                                    <img src="/images/accessories/calc/setka2.jpg" alt="Антипылевая" class="w-full h-16 object-contain" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-16 rounded flex items-center justify-center\'>Антипылевая</div>';">
                                    <span class="text-xs mt-1 block text-center" data-en="Anti-dust" data-ru="Антипылевая">Антипылевая</span>
                                </div>
                                <div class="net-option" data-value="reinforced" data-price="2500">
                                    <img src="/images/accessories/calc/setka3.jpg" alt="Усиленная" class="w-full h-16 object-contain" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-16 rounded flex items-center justify-center\'>Усиленная</div>';">
                                    <span class="text-xs mt-1 block text-center" data-en="Reinforced" data-ru="Усиленная">Усиленная</span>
                                </div>
                            </div>
                            <input type="hidden" id="net-type" value="standard">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Width, cm" data-ru="Ширина, см">Ширина, см</label>
                                <input type="number" id="net-width" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="100" min="30" max="200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Height, cm" data-ru="Высота, см">Высота, см</label>
                                <input type="number" id="net-height" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="150" min="30" max="300">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Frame Color" data-ru="Цвет рамки">Цвет рамки</label>
                            <select id="net-color" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <option value="white" data-en="White" data-ru="Белый">Белый</option>
                                <option value="brown" data-en="Brown" data-ru="Коричневый">Коричневый</option>
                                <option value="silver" data-en="Silver" data-ru="Серебристый">Серебристый</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" id="net-handles" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" checked>
                                <span class="ml-2" data-en="With removal handles" data-ru="С ручками для снятия">С ручками для снятия</span>
                            </label>
                        </div>
                        
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" id="net-installation" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" checked>
                                <span class="ml-2" data-en="With installation" data-ru="С установкой">С установкой</span>
                            </label>
                        </div>
                        
                        <button id="calculate-net" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300" data-en="Calculate" data-ru="Рассчитать">
                            Рассчитать
                        </button>
                    </div>
                </div>
                
                <div class="accessory-calculator">
                    <h3 class="text-2xl font-bold mb-6" data-en="Calculation Result" data-ru="Результат расчета">Результат расчета</h3>
                    
                    <div id="net-result" class="hidden space-y-4">
                        <div class="flex justify-between">
                            <span data-en="Net type:" data-ru="Тип сетки:">Тип сетки:</span>
                            <span class="font-semibold" id="net-type-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Size:" data-ru="Размер:">Размер:</span>
                            <span class="font-semibold" id="net-size-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Frame color:" data-ru="Цвет рамки:">Цвет рамки:</span>
                            <span class="font-semibold" id="net-color-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Handles:" data-ru="Ручки:">Ручки:</span>
                            <span class="font-semibold" id="net-handles-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Installation:" data-ru="Установка:">Установка:</span>
                            <span class="font-semibold" id="net-installation-cost">0 ₽</span>
                        </div>
                        <hr class="my-4">
                        <div class="flex justify-between text-lg font-bold">
                            <span data-en="Total:" data-ru="Итого:">Итого:</span>
                            <span id="net-total-cost">0 ₽</span>
                        </div>
                        
                        <button id="order-net" class="w-full mt-4 bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                    
                    <div id="net-empty" class="text-center py-8">
                        <i class="fas fa-calculator text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500" data-en="Enter parameters and click Calculate" data-ru="Введите параметры и нажмите Рассчитать">Введите параметры и нажмите Рассчитать</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Оконные ручки - товары -->
    <section id="handles" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Window Handles" data-ru="Оконные ручки">Оконные ручки</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Ergonomic and durable handles for windows" data-ru="Эргономичные и долговечные ручки для окон">Эргономичные и долговечные ручки для окон</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Товар 1 -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/accessories/calc/ruchka1.jpg" alt="Standard handle" class="product-card-image" data-en-alt="Standard handle" data-ru-alt="Стандартная ручка" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Стандартная ручка</div>';">
                    </div>
                    <div class="product-card-content">
                        <h3 class="product-card-title" data-en="Standard window handle" data-ru="Стандартная оконная ручка">Стандартная оконная ручка</h3>
                        <p class="product-card-description" data-en="Universal handle for all types of windows" data-ru="Универсальная ручка для всех типов окон">Универсальная ручка для всех типов окон</p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold">350 ₽</span>
                            <button class="text-blue-600 hover:text-blue-800" onclick="showDetails('handle1')" data-en="Details" data-ru="Подробнее">
                                <i class="fas fa-info-circle mr-1"></i> Подробнее
                            </button>
                        </div>
                        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Standard window handle" data-price="350" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                </div>
                
                <!-- Товар 2 -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/accessories/calc/ruchka2.jpg" alt="Ergonomic handle" class="product-card-image" data-en-alt="Ergonomic handle" data-ru-alt="Эргономичная ручка" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Эргономичная ручка</div>';">
                    </div>
                    <div class="product-card-content">
                        <h3 class="product-card-title" data-en="Ergonomic window handle" data-ru="Эргономичная оконная ручка">Эргономичная оконная ручка</h3>
                        <p class="product-card-description" data-en="Comfortable grip, anatomical shape" data-ru="Удобный хват, анатомическая форма">Удобный хват, анатомическая форма</p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold">550 ₽</span>
                            <button class="text-blue-600 hover:text-blue-800" onclick="showDetails('handle2')" data-en="Details" data-ru="Подробнее">
                                <i class="fas fa-info-circle mr-1"></i> Подробнее
                            </button>
                        </div>
                        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Ergonomic window handle" data-price="550" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                </div>
                
                <!-- Товар 3 -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/accessories/calc/ruchka3.jpg" alt="Luxury handle" class="product-card-image" data-en-alt="Luxury handle" data-ru-alt="Ручка премиум класса" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Ручка премиум</div>';">
                    </div>
                    <div class="product-card-content">
                        <h3 class="product-card-title" data-en="Premium window handle" data-ru="Оконная ручка премиум класса">Оконная ручка премиум класса</h3>
                        <p class="product-card-description" data-en="Metal handle with chrome coating" data-ru="Металлическая ручка с хромированным покрытием">Металлическая ручка с хромированным покрытием</p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold">850 ₽</span>
                            <button class="text-blue-600 hover:text-blue-800" onclick="showDetails('handle3')" data-en="Details" data-ru="Подробнее">
                                <i class="fas fa-info-circle mr-1"></i> Подробнее
                            </button>
                        </div>
                        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Premium window handle" data-price="850" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Детские замки - товары -->
    <section id="locks" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Child Safety Locks" data-ru="Детские замки безопасности">Детские замки безопасности</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Reliable protection for your children" data-ru="Надежная защита для ваших детей">Надежная защита для ваших детей</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Товар 1 -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/accessories/calc/zamok1.jpg" alt="Standard handle" class="product-card-image" data-en-alt="Standard handle" data-ru-alt="Стандартная ручка" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Детский замок</div>';">
                    </div>
                    <div class="product-card-content">
                        <h3 class="product-card-title" data-en="Standard child lock" data-ru="Стандартный детский замок">Стандартный детский замок</h3>
                        <p class="product-card-description" data-en="Universal child lock for all types of windows" data-ru="Универсальный детский замок для всех типов окон">Универсальный детский замок для всех типов окон</p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold">450 ₽</span>
                            <button class="text-blue-600 hover:text-blue-800" onclick="showDetails('lock1')" data-en="Details" data-ru="Подробнее">
                                <i class="fas fa-info-circle mr-1"></i> Подробнее
                            </button>
                        </div>
                        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Standard child lock" data-price="450" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                </div>
                
                <!-- Товар 2 -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/accessories/calc/zamok2.jpg" alt="Key child lock" class="product-card-image" data-en-alt="Key child lock" data-ru-alt="Детский замок с ключом" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Замок с ключом</div>';">
                    </div>
                    <div class="product-card-content">
                        <h3 class="product-card-title" data-en="Child lock with key" data-ru="Детский замок с ключом">Детский замок с ключом</h3>
                        <p class="product-card-description" data-en="Maximum security with key protection" data-ru="Максимальная безопасность с ключевой защитой">Максимальная безопасность с ключевой защитой</p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold">650 ₽</span>
                            <button class="text-blue-600 hover:text-blue-800" onclick="showDetails('lock2')" data-en="Details" data-ru="Подробнее">
                                <i class="fas fa-info-circle mr-1"></i> Подробнее
                            </button>
                        </div>
                        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Child lock with key" data-price="650" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                </div>
                
                <!-- Товар 3 -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/accessories/calc/zamok3.jpg" alt="Magnetic child lock" class="product-card-image" data-en-alt="Magnetic child lock" data-ru-alt="Магнитный детский замок" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Магнитный замок</div>';">
                    </div>
                    <div class="product-card-content">
                        <h3 class="product-card-title" data-en="Magnetic child lock" data-ru="Магнитный детский замок">Магнитный детский замок</h3>
                        <p class="product-card-description" data-en="Invisible protection with magnetic mechanism" data-ru="Невидимая защита с магнитным механизмом">Невидимая защита с магнитным механизмом</p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold">750 ₽</span>
                            <button class="text-blue-600 hover:text-blue-800" onclick="showDetails('lock3')" data-en="Details" data-ru="Подробнее">
                                <i class="fas fa-info-circle mr-1"></i> Подробнее
                            </button>
                        </div>
                        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Magnetic child lock" data-price="750" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ограничители открывания - товары -->
    <section id="limiters" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Opening Limiters" data-ru="Ограничители открывания">Ограничители открывания</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Control window opening for safety and ventilation" data-ru="Контроль открывания окна для безопасности и проветривания">Контроль открывания окна для безопасности и проветривания</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Товар 1 -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/accessories/calc/ogran1.jpg" alt="Standard limiter" class="product-card-image" data-en-alt="Standard limiter" data-ru-alt="Стандартный ограничитель" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Стандартный ограничитель</div>';">
                    </div>
                    <div class="product-card-content">
                        <h3 class="product-card-title" data-en="Standard opening limiter" data-ru="Стандартный ограничитель открывания">Стандартный ограничитель открывания</h3>
                        <p class="product-card-description" data-en="Basic protection against wide opening" data-ru="Базовая защита от широкого открывания">Базовая защита от широкого открывания</p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold">300 ₽</span>
                            <button class="text-blue-600 hover:text-blue-800" onclick="showDetails('limiter1')" data-en="Details" data-ru="Подробнее">
                                <i class="fas fa-info-circle mr-1"></i> Подробнее
                            </button>
                        </div>
                        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Standard opening limiter" data-price="300" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                </div>
                
                <!-- Товар 2 -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/accessories/calc/ogran2.jpg" alt="Adjustable limiter" class="product-card-image" data-en-alt="Adjustable limiter" data-ru-alt="Регулируемый ограничитель" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Регулируемый ограничитель</div>';">
                    </div>
                    <div class="product-card-content">
                        <h3 class="product-card-title" data-en="Adjustable opening limiter" data-ru="Регулируемый ограничитель открывания">Регулируемый ограничитель открывания</h3>
                        <p class="product-card-description" data-en="Adjustable opening width" data-ru="Регулируемая ширина открывания">Регулируемая ширина открывания</p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold">450 ₽</span>
                            <button class="text-blue-600 hover:text-blue-800" onclick="showDetails('limiter2')" data-en="Details" data-ru="Подробнее">
                                <i class="fas fa-info-circle mr-1"></i> Подробнее
                            </button>
                        </div>
                        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Adjustable opening limiter" data-price="450" data-en="Order" data-ru="Заказать">
                            Заказать
                        </button>
                    </div>
                </div>
                
                <!-- Товар 3 -->
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="/images/accessories/calc/ogran3.jpg" alt="Combined limiter" class="product-card-image" data-en-alt="Combined limiter" data-ru-alt="Комбинированный ограничитель" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Комбинированный ограничитель</div>';">
                    </div>
                    <div class="product-card-content">
                        <h3 class="product-card-title" data-en="Combined limiter with lock" data-ru="Комбинированный ограничитель с замком">Комбинированный ограничитель с замком</h3>
                        <p class="product-card-description" data-en="Limiter with locking function" data-ru="Ограничитель с функцией запирания">Ограничитель с функцией запирания</p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold">600 ₽</span>
                            <button class="text-blue-600 hover:text-blue-800" onclick="showDetails('limiter3')" data-en="Details" data-ru="Подробнее">
                                <i class="fas fa-info-circle mr-1"></i> Подробнее
                            </button>
                        </div>
                        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Combined limiter with lock" data-price="600" data-en="Order" data-ru="Заказать">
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
                <h3 class="text-2xl font-bold" data-en="Order Accessory" data-ru="Заказ аксессуара">Заказ аксессуара</h3>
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

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Глобальные переменные и функции
        let currentLanguage = localStorage.getItem('language') || 'ru';
        
        function toggleLanguage() {
            currentLanguage = currentLanguage === 'ru' ? 'en' : 'ru';
            localStorage.setItem('language', currentLanguage);
            applyLanguage();
            updateLanguageButton();
        }
        const savedCity = localStorage.getItem('selectedCity');
        if (savedCity) {
            const currentCityElement = document.getElementById('currentCity');
            if (currentCityElement) {
                currentCityElement.textContent = savedCity;
            }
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

        // Функция расчета подоконника
        function calculateWindowsill() {
            const material = document.getElementById('windowsill-material').value;
            const width = parseFloat(document.getElementById('windowsill-width').value);
            const length = parseFloat(document.getElementById('windowsill-length').value);
            const colorOption = document.querySelector('.windowsill-color-options .color-option.active');
            const color = colorOption.getAttribute('data-value');
            const colorPrice = parseInt(colorOption.getAttribute('data-price'));
            const withInstallation = document.getElementById('windowsill-installation').checked;
            
            // Базовые цены
            const materialPrices = {
                'pvc': 1500,
                'wood': 3000,
                'stone': 4500
            };
            
            // Расчет стоимости
            const area = (width * length) / 10000; // площадь в м²
            let total = 0;
            
            // Стоимость материала
            const materialCost = materialPrices[material] * area;
            total += materialCost;
            
            // Наценка за цвет
            const colorCost = colorPrice;
            total += colorCost;
            
            // Стоимость установки
            const installationCost = withInstallation ? 2000 : 0;
            total += installationCost;
            
            // Обновление интерфейса
            document.getElementById('windowsill-material-cost').textContent = formatPrice(materialCost) + ' ₽';
            document.getElementById('windowsill-size-cost').textContent = width + '×' + length + ' см';
            document.getElementById('windowsill-color-cost').textContent = formatPrice(colorCost) + ' ₽';
            document.getElementById('windowsill-installation-cost').textContent = formatPrice(installationCost) + ' ₽';
            document.getElementById('windowsill-total-cost').textContent = formatPrice(total) + ' ₽';
            
            // Показ результатов
            document.getElementById('windowsill-result').classList.remove('hidden');
            document.getElementById('windowsill-empty').classList.add('hidden');
        }

        // Функция расчета отлива
        function calculateDrain() {
            const material = document.getElementById('drain-material').value;
            const width = parseFloat(document.getElementById('drain-width').value);
            const length = parseFloat(document.getElementById('drain-length').value);
            const coatingOption = document.querySelector('.drain-coating-options .coating-option.active');
            const coating = coatingOption.getAttribute('data-value');
            const coatingPrice = parseInt(coatingOption.getAttribute('data-price'));
            const withInstallation = document.getElementById('drain-installation').checked;
            
            // Базовые цены
            const materialPrices = {
                'galvanized': 800,
                'aluminum': 1200,
                'copper': 2500
            };
            
            // Расчет стоимости
            const perimeter = length / 100; // в метрах
            let total = 0;
            
            // Стоимость материала
            const materialCost = materialPrices[material] * perimeter;
            total += materialCost;
            
            // Наценка за покрытие
            const coatingCost = coatingPrice * perimeter;
            total += coatingCost;
            
            // Стоимость установки
            const installationCost = withInstallation ? 1500 : 0;
            total += installationCost;
            
            // Обновление интерфейса
            document.getElementById('drain-material-cost').textContent = formatPrice(materialCost) + ' ₽';
            document.getElementById('drain-size-cost').textContent = width + '×' + length + ' см';
            document.getElementById('drain-coating-cost').textContent = formatPrice(coatingCost) + ' ₽';
            document.getElementById('drain-installation-cost').textContent = formatPrice(installationCost) + ' ₽';
            document.getElementById('drain-total-cost').textContent = formatPrice(total) + ' ₽';
            
            // Показ результатов
            document.getElementById('drain-result').classList.remove('hidden');
            document.getElementById('drain-empty').classList.add('hidden');
        }

        // Функция расчета москитных сеток
        function calculateNet() {
            const netOption = document.querySelector('.net-type-options .net-option.active');
            const netType = netOption.getAttribute('data-value');
            const netBasePrice = parseInt(netOption.getAttribute('data-price'));
            const width = parseFloat(document.getElementById('net-width').value);
            const height = parseFloat(document.getElementById('net-height').value);
            const color = document.getElementById('net-color').value;
            const withHandles = document.getElementById('net-handles').checked;
            const withInstallation = document.getElementById('net-installation').checked;
            
            // Расчет стоимости
            const area = (width * height) / 10000; // площадь в м²
            let total = 0;
            
            // Базовая стоимость типа сетки
            const typeCost = netBasePrice * area;
            total += typeCost;
            
            // Наценка за цвет рамки
            const colorPrices = {
                'white': 0,
                'brown': 200,
                'silver': 300
            };
            const colorCost = colorPrices[color] * area;
            total += colorCost;
            
            // Наценка за ручки
            const handlesCost = withHandles ? 300 : 0;
            total += handlesCost;
            
            // Стоимость установки
            const installationCost = withInstallation ? 1000 : 0;
            total += installationCost;
            
            // Обновление интерфейса
            document.getElementById('net-type-cost').textContent = formatPrice(typeCost) + ' ₽';
            document.getElementById('net-size-cost').textContent = width + '×' + height + ' см';
            document.getElementById('net-color-cost').textContent = formatPrice(colorCost) + ' ₽';
            document.getElementById('net-handles-cost').textContent = formatPrice(handlesCost) + ' ₽';
            document.getElementById('net-installation-cost').textContent = formatPrice(installationCost) + ' ₽';
            document.getElementById('net-total-cost').textContent = formatPrice(total) + ' ₽';
            
            // Показ результатов
            document.getElementById('net-result').classList.remove('hidden');
            document.getElementById('net-empty').classList.add('hidden');
        }

        // Функция открытия модального окна заказа
        function openOrderModal(product, price) {
            document.getElementById('orderProduct').value = product;
            document.getElementById('orderPrice').value = price;
            document.getElementById('orderProductName').textContent = product;
            document.getElementById('orderProductPrice').textContent = price;
            document.getElementById('orderModal').style.display = 'flex';
        }

        // Функция показа деталей товара
        function showDetails(productId) {
            const details = {
                'handle1': {
                    title: 'Стандартная оконная ручка',
                    content: `
                        <img src="/images/accessories/calc/ruchka1.jpg" alt="Standard handle" class="detail-modal-image" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-64 rounded flex items-center justify-center\'>Стандартная ручка</div>';">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span>Материал:</span>
                                <span class="font-semibold">Пластик, металлический механизм</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Цвет:</span>
                                <span class="font-semibold">Белый</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Тип крепления:</span>
                                <span class="font-semibold">Винтовое</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Вес:</span>
                                <span class="font-semibold">0.1 кг</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Гарантия:</span>
                                <span class="font-semibold">3 года</span>
                            </div>
                            <p class="mt-4 text-gray-600">Универсальная оконная ручка подходит для всех типов пластиковых окон. Простая установка, надежный механизм.</p>
                        </div>
                    `
                },
                'handle2': {
                    title: 'Эргономичная оконная ручка',
                    content: `
                        <img src="/images/accessories/calc/ruchka2.jpg" alt="Ergonomic handle" class="detail-modal-image" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-64 rounded flex items-center justify-center\'>Эргономичная ручка</div>';">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span>Материал:</span>
                                <span class="font-semibold">Алюминий с пластиковыми вставками</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Цвет:</span>
                                <span class="font-semibold">Белый, серебристый</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Тип крепления:</span>
                                <span class="font-semibold">Винтовое</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Вес:</span>
                                <span class="font-semibold">0.15 кг</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Гарантия:</span>
                                <span class="font-semibold">5 лет</span>
                            </div>
                            <p class="mt-4 text-gray-600">Эргономичная ручка с анатомической формой для максимального комфорта. Удобный хват даже мокрыми руками.</p>
                        </div>
                    `
                },
                'handle3': {
                    title: 'Оконная ручка премиум класса',
                    content: `
                        <img src="/images/accessories/calc/ruchka3.jpg" alt="Luxury handle" class="detail-modal-image" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-64 rounded flex items-center justify-center\'>Ручка премиум</div>';">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span>Материал:</span>
                                <span class="font-semibold">Нержавеющая сталь с хромированным покрытием</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Цвет:</span>
                                <span class="font-semibold">Хром, золото, бронза</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Тип крепления:</span>
                                <span class="font-semibold">Винтовое с защитой от взлома</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Вес:</span>
                                <span class="font-semibold">0.25 кг</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Гарантия:</span>
                                <span class="font-semibold">10 лет</span>
                            </div>
                            <p class="mt-4 text-gray-600">Ручка премиум класса из нержавеющей стали. Стильный дизайн, повышенная прочность и защита от коррозии.</p>
                        </div>
                    `
                },
                'lock1': {
                    title: 'Базовый детский замок',
                    content: `
                        <img src="/images/accessories/calc/zamok1.jpg" alt="Basic child lock" class="detail-modal-image" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-64 rounded flex items-center justify-center\'>Детский замок</div>';">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span>Материал:</span>
                                <span class="font-semibold">Пластик, стальной механизм</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Цвет:</span>
                                <span class="font-semibold">Белый</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Тип крепления:</span>
                                <span class="font-semibold">Винтовое</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Вес:</span>
                                <span class="font-semibold">0.08 кг</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Гарантия:</span>
                                <span class="font-semibold">2 года</span>
                            </div>
                            <p class="mt-4 text-gray-600">Простой и надежный детский замок для базовой защиты. Легко устанавливается, не мешает нормальному использованию окна.</p>
                        </div>
                    `
                },
                'lock2': {
                    title: 'Детский замок с ключом',
                    content: `
                        <img src="/images/accessories/calc/zamok2.jpg" alt="Key child lock" class="detail-modal-image" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-64 rounded flex items-center justify-center\'>Замок с ключом</div>';">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span>Материал:</span>
                                <span class="font-semibold">Металл, пластик</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Цвет:</span>
                                <span class="font-semibold">Белый, серебристый</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Тип крепления:</span>
                                <span class="font-semibold">Винтовое</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Ключи:</span>
                                <span class="font-semibold">2 ключа в комплекте</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Гарантия:</span>
                                <span class="font-semibold">3 года</span>
                            </div>
                            <p class="mt-4 text-gray-600">Детский замок с ключевым механизмом для максимальной безопасности. Открывается только с помощью ключа.</p>
                        </div>
                    `
                },
                'lock3': {
                    title: 'Магнитный детский замок',
                    content: `
                        <img src="/images/accessories/calc/zamok3.jpg" alt="Magnetic child lock" class="detail-modal-image" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-64 rounded flex items-center justify-center\'>Магнитный замок</div>';">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span>Материал:</span>
                                <span class="font-semibold">Пластик, магнитный механизм</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Цвет:</span>
                                <span class="font-semibold">Белый</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Тип крепления:</span>
                                <span class="font-semibold">Клейкая основа</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Вес:</span>
                                <span class="font-semibold">0.05 кг</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Гарантия:</span>
                                <span class="font-semibold">2 года</span>
                            </div>
                            <p class="mt-4 text-gray-600">Невидимый магнитный замок. Устанавливается без сверления, не портит внешний вид окна. Открывается с помощью специального ключа-магнита.</p>
                        </div>
                    `
                },
                'limiter1': {
                    title: 'Стандартный ограничитель открывания',
                    content: `
                        <img src="/images/accessories/calc/ogran1.jpg" alt="Standard limiter" class="detail-modal-image" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-64 rounded flex items-center justify-center\'>Стандартный ограничитель</div>';">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span>Материал:</span>
                                <span class="font-semibold">Пластик, металл</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Цвет:</span>
                                <span class="font-semibold">Белый</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Тип крепления:</span>
                                <span class="font-semibold">Винтовое</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Максимальное открывание:</span>
                                <span class="font-semibold">10 см</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Гарантия:</span>
                                <span class="font-semibold">2 года</span>
                            </div>
                            <p class="mt-4 text-gray-600">Базовый ограничитель открывания окна. Предотвращает полное открывание створки, обеспечивая безопасность детей и домашних животных.</p>
                        </div>
                    `
                },
                'limiter2': {
                    title: 'Регулируемый ограничитель открывания',
                    content: `
                        <img src="/images/accessories/calc/ogran2.jpg" alt="Adjustable limiter" class="detail-modal-image" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-64 rounded flex items-center justify-center\'>Регулируемый ограничитель</div>';">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span>Материал:</span>
                                <span class="font-semibold">Металл, пластик</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Цвет:</span>
                                <span class="font-semibold">Белый, серебристый</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Тип крепления:</span>
                                <span class="font-semibold">Винтовое</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Регулировка открывания:</span>
                                <span class="font-semibold">5-15 см</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Гарантия:</span>
                                <span class="font-semibold">3 года</span>
                            </div>
                            <p class="mt-4 text-gray-600">Ограничитель с регулируемой длиной. Позволяет настроить ширину открывания окна в зависимости от потребностей.</p>
                        </div>
                    `
                },
                'limiter3': {
                    title: 'Комбинированный ограничитель с замком',
                    content: `
                        <img src="/images/accessories/calc/ogran3.jpg" alt="Combined limiter" class="detail-modal-image" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-64 rounded flex items-center justify-center\'>Комбинированный ограничитель</div>';">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span>Материал:</span>
                                <span class="font-semibold">Металл</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Цвет:</span>
                                <span class="font-semibold">Серебристый, бронза</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Тип крепления:</span>
                                <span class="font-semibold">Винтовое</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Функции:</span>
                                <span class="font-semibold">Ограничение + запирание</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Гарантия:</span>
                                <span class="font-semibold">5 лет</span>
                            </div>
                            <p class="mt-4 text-gray-600">Комбинированный ограничитель с функцией замка. Позволяет не только ограничить открывание, но и полностью заблокировать окно.</p>
                        </div>
                    `
                }
            };

            const productDetails = details[productId] || {
                title: 'Детали товара',
                content: '<p>Информация о товаре скоро будет добавлена.</p>'
            };

            document.getElementById('detailTitle').textContent = productDetails.title;
            document.getElementById('detailContent').innerHTML = productDetails.content;
            document.getElementById('detailModal').style.display = 'flex';
        }

        // Функция форматирования цены
        function formatPrice(price) {
            return Math.round(price).toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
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
                if (questionRu === 'Получить консультацию') {
                    response = currentLanguage === 'ru' ? 
                        'Для получения консультации свяжитесь с нашими специалистами по телефону +7(989) 850-50-50 или оставьте заявку на сайте. Мы перезвоним вам в течение 15 минут!' :
                        'To get a consultation, contact our specialists by phone +7(989) 850-50-50 or leave a request on the website. We will call you back within 15 minutes!';
                } else if (questionRu === 'Рассчитать стоимость окон') {
                    response = currentLanguage === 'ru' ? 
                        'Вы можете воспользоваться нашим онлайн-калькулятором на сайте или оставить заявку на бесплатный расчет. Наш специалист свяжется с вами для уточнения деталей и точного расчета стоимости.' :
                        'You can use our online calculator on the website or leave a request for a free calculation. Our specialist will contact you to clarify the details and make an accurate cost calculation.';
                } else if (questionRu === 'Узнать о доставке и установке') {
                    response = currentLanguage === 'ru' ? 
                        'Мы осуществляем доставку и профессиональную установку окон по всему региону. Сроки и стоимость доставки зависят от вашего местоположения. Подробности уточняйте у наших менеджеров.' :
                        'We provide delivery and professional installation of windows throughout the region. Delivery times and costs depend on your location. For details, check with our managers.';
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
            const accessoriesSwiper = new Swiper('.accessoriesSwiper', {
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
             initCitySearch();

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

            // Калькулятор подоконников
            document.getElementById('calculate-windowsill').addEventListener('click', function() {
                calculateWindowsill();
            });

            // Калькулятор отливов
            document.getElementById('calculate-drain').addEventListener('click', function() {
                calculateDrain();
            });

            // Калькулятор москитных сеток
            document.getElementById('calculate-net').addEventListener('click', function() {
                calculateNet();
            });

            // Обработчики для кнопок "Заказать"
            document.querySelectorAll('.order-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const product = this.getAttribute('data-product');
                    const price = this.getAttribute('data-price');
                    openOrderModal(product, price);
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

            document.getElementById('order-windowsill').addEventListener('click', function() {
                const product = 'Подоконник (расчетный)';
                const price = document.getElementById('windowsill-total-cost').textContent;
                openOrderModal(product, price);
            });

            document.getElementById('order-drain').addEventListener('click', function() {
                const product = 'Отлив (расчетный)';
                const price = document.getElementById('drain-total-cost').textContent;
                openOrderModal(product, price);
            });

            document.getElementById('order-net').addEventListener('click', function() {
                const product = 'Москитная сетка (расчетная)';
                const price = document.getElementById('net-total-cost').textContent;
                openOrderModal(product, price);
            });

            // Форма заказа
            document.getElementById('orderForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Здесь должна быть отправка формы на сервер
                const formData = {
                    product: document.getElementById('orderProduct').value,
                    price: document.getElementById('orderPrice').value,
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
            if (typeof russianCities === 'undefined') {
            // Если cities.js еще не загружен, ждем
            const checkCityScript = setInterval(() => {
                if (typeof russianCities !== 'undefined') {
                    clearInterval(checkCityScript);
                    initCitySearch();
                }
            }, 100);
        } else {
            initCitySearch();
        }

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
                
                closeCityModalFunc();
                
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

            // Обработка выбора цвета подоконника
            document.querySelectorAll('.windowsill-color-options .color-option').forEach(option => {
                option.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    const price = this.getAttribute('data-price');
                    
                    document.querySelectorAll('.windowsill-color-options .color-option').forEach(opt => {
                        opt.classList.remove('active');
                    });
                    this.classList.add('active');
                    
                    document.getElementById('windowsill-color').value = value;
                });
            });

            // Обработка выбора покрытия отлива
            document.querySelectorAll('.drain-coating-options .coating-option').forEach(option => {
                option.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    const price = this.getAttribute('data-price');
                    
                    document.querySelectorAll('.drain-coating-options .coating-option').forEach(opt => {
                        opt.classList.remove('active');
                    });
                    this.classList.add('active');
                    
                    document.getElementById('drain-coating').value = value;
                });
            });

            // Обработка выбора типа москитной сетки
            document.querySelectorAll('.net-type-options .net-option').forEach(option => {
                option.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    const price = this.getAttribute('data-price');
                    
                    document.querySelectorAll('.net-type-options .net-option').forEach(opt => {
                        opt.classList.remove('active');
                    });
                    this.classList.add('active');
                    
                    document.getElementById('net-type').value = value;
                });
            });

            // Плавная прокрутка к якорям
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>