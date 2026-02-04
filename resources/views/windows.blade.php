<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-en="Windows - WinPro Window Factory" data-ru="Окна - Оконный завод WinPro">Окна - Оконный завод WinPro</title>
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

    /* Стили для таблицы характеристик окон */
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

    /* Статистические блоки для окон */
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

    .window-types-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 1rem;
        margin: 1rem 0;
    }

    .window-type-item {
        padding: 0.75rem;
        border-radius: 0.5rem;
        background: var(--bg-tertiary);
        text-align: center;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-primary);
    }
    
    /* Специфические стили для окон */
    .window-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 0.75rem;
        margin: 1rem 0;
    }
    
    .window-feature {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-secondary);
    }
    
    .window-feature i {
        color: var(--text-accent);
        width: 20px;
        text-align: center;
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

    <!-- Герой-слайдер -->
    <section class="relative bg-blue-600 text-white overflow-hidden">
        <div class="swiper">
            <div class="swiper-wrapper">
                <!-- Слайд 1: Пластиковые окна -->
                <div class="swiper-slide" style="background-image: url('/images/hero/plast.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Plastic Windows" data-ru="Пластиковые окна">Пластиковые окна</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Quality, reliability and energy efficiency" data-ru="Качество, надежность и энергоэффективность">Качество, надежность и энергоэффективность</p>
                        <a href="#plastic-windows" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                    </div>
                </div>
                
                <!-- Слайд 2: Алюминиевые окна -->
                <div class="swiper-slide" style="background-image: url('/images/hero/alum.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="Aluminum Windows" data-ru="Алюминиевые окна">Алюминиевые окна</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Modern design and durability for any object" data-ru="Современный дизайн и долговечность для любого объекта">Современный дизайн и долговечность для любого объекта</p>
                        <a href="#aluminum-windows" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View products" data-ru="Смотреть товары">Смотреть товары</a>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <!-- Пластиковые окна -->
    <section id="plastic-windows" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Plastic Windows" data-ru="Пластиковые окна">Пластиковые окна</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Energy-efficient windows for apartments and houses" data-ru="Энергоэффективные окна для квартир и домов">Энергоэффективные окна для квартир и домов</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 1: Окно VEKA SoftLine 82 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/wind/soft82.jpg" alt="WinPro SoftLine 82 window" class="product-card-image" data-en-alt="WinPro SoftLine 82 window" data-ru-alt="Окно WinPro SoftLine 82" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Окно WinPro SoftLine 82</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="WinPro SoftLine 82" data-ru="WinPro SoftLine 82">WinPro SoftLine 82</h3>
                    <p class="product-card-description text-gray-600" data-en="Premium class profile with 7 air chambers, maximum thermal insulation" data-ru="Профиль премиум-класса с 7 воздушными камерами, максимальная теплоизоляция">Профиль премиум-класса с 7 воздушными камерами, максимальная теплоизоляция</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-1">12 800</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('window1')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Окно VEKA SoftLine 82" data-base-price="12800" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 2: Окно VEKA SoftLine 70 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/wind/WHS_72_ugol-3.svg" alt="WinPro SoftLine 70 window" class="product-card-image" data-en-alt="WinPro SoftLine 70 window" data-ru-alt="Окно WinPro SoftLine 70" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Окно WinPro SoftLine 70</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="WinPro SoftLine 70" data-ru="WinPro SoftLine 70">WinPro SoftLine 70</h3>
                    <p class="product-card-description text-gray-600" data-en="5-chamber profile, optimal balance of price and quality, class A" data-ru="5-камерный профиль, оптимальное соотношение цены и качества, класс А">5-камерный профиль, оптимальное соотношение цены и качества, класс А</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-2">9 500</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('window2')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Окно VEKA SoftLine 70" data-base-price="9500" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 3: Окно VEKA Euroline -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/wind/j.jpg" alt="WinPro Euroline window" class="product-card-image" data-en-alt="WinPro Euroline window" data-ru-alt="Окно WinPro Euroline" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Окно WinPro Euroline</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="WinPro Euroline" data-ru="WinPro Euroline">WinPro Euroline</h3>
                    <p class="product-card-description text-gray-600" data-en="Economy class profile, ideal for warm climates and interior windows" data-ru="Профиль эконом-класса, идеален для теплых регионов и внутренних окон">Профиль эконом-класса, идеален для теплых регионов и внутренних окон</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-3">7 200</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('window3')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Окно VEKA Euroline" data-base-price="7200" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Алюминиевые окна -->
<section id="aluminum-windows" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Aluminum Windows" data-ru="Алюминиевые окна">Алюминиевые окна</h2>
        <p class="text-xl text-center text-gray-600 mb-12" data-en="Modern solutions for offices, shopping centers and private houses" data-ru="Современные решения для офисов, торговых центров и частных домов">Современные решения для офисов, торговых центров и частных домов</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Товар 4: Окно VEKA WHS 72 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/wind/whs72.jpg" alt="WinPro WHS 72 window" class="product-card-image" data-en-alt="WinPro WHS 72 window" data-ru-alt="Окно WinPro WHS 72" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Окно WinPro WHS 72</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="WinPro WHS 72" data-ru="WinPro WHS 72">WinPro WHS 72</h3>
                    <p class="product-card-description text-gray-600" data-en="Thermal break aluminum profile, ideal for cold climates, class B" data-ru="Алюминиевый профиль с терморазрывом, идеален для холодного климата, класс Б">Алюминиевый профиль с терморазрывом, идеален для холодного климата, класс Б</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-4">15 800</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('window4')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Окно VEKA WHS 72" data-base-price="15800" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 5: Окно VEKA WHS 60 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/wind/whs60.jpg" alt="WinPro WHS 60 window" class="product-card-image" data-en-alt="WinPro WHS 60 window" data-ru-alt="Окно WinPro WHS 60" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Окно WinPro WHS 60</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="WinPro WHS 60" data-ru="WinPro WHS 60">WinPro WHS 60</h3>
                    <p class="product-card-description text-gray-600" data-en="Aluminum profile with thermal insulation, modern design, class B" data-ru="Алюминиевый профиль с теплоизоляцией, современный дизайн, класс Б">Алюминиевый профиль с теплоизоляцией, современный дизайн, класс Б</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-5">13 500</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('window5')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Окно VEKA WHS 60" data-base-price="13500" data-en="Order" data-ru="Заказать">
                        Заказать
                    </button>
                </div>
            </div>
            
            <!-- Товар 6: Окно Köning 60 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="/images/wind/koning.jpg" alt="Köning 60 window" class="product-card-image" data-en-alt="Köning 60 window" data-ru-alt="Окно Köning 60" onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder w-full h-full rounded flex items-center justify-center\'>Окно Köning 60</div>';">
                </div>
                <div class="product-card-content">
                    <h3 class="product-card-title" data-en="Köning 60" data-ru="Köning 60">Köning 60</h3>
                    <p class="product-card-description text-gray-600" data-en="German quality, 4-chamber profile, optimal for standard apartments" data-ru="Немецкое качество, 4-камерный профиль, оптимален для стандартных квартир">Немецкое качество, 4-камерный профиль, оптимален для стандартных квартир</p>
                    <div class="flex justify-between items-center mb-4">
                        <div class="text-left">
                            <span class="text-lg font-bold"><span id="price-6">11 200</span> ₽/м²</span>
                        </div>
                        <button class="text-blue-600 hover:text-blue-800 flex items-center" onclick="showDetails('window6')" data-en="Details" data-ru="Подробнее">
                            <i class="fas fa-info-circle mr-1"></i> Подробнее
                        </button>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition duration-300 order-btn" data-product="Окно Köning 60" data-base-price="11200" data-en="Order" data-ru="Заказать">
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
                <h3 class="text-2xl font-bold" data-en="Order Window" data-ru="Заказ окна">Заказ окна</h3>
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
                    <label for="orderDimensions" class="block text-sm font-medium text-gray-700 mb-1" data-en="Window dimensions (width x height)" data-ru="Размеры окна (ширина x высота)">Размеры окна (ширина x высота)</label>
                    <input type="text" id="orderDimensions" name="dimensions" class="w-full px-4 py-2 border border-gray-300 rounded-lg" placeholder="1200 x 1500 мм" required>
                </div>
                
                <div>
                    <label for="windowType" class="block text-sm font-medium text-gray-700 mb-1" data-en="Window type" data-ru="Тип окна">Тип окна</label>
                    <select id="windowType" name="windowType" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="single" data-en="Single-leaf" data-ru="Одностворчатое">Одностворчатое</option>
                        <option value="double" data-en="Double-leaf" data-ru="Двухстворчатое">Двухстворчатое</option>
                        <option value="triple" data-en="Triple-leaf" data-ru="Трехстворчатое">Трехстворчатое</option>
                        <option value="balcony" data-en="Balcony block" data-ru="Балконный блок">Балконный блок</option>
                    </select>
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
                        <span data-en="City coefficient:" data-ru="Коэффициент города:">Коэффициент города:</span>
                        <span id="orderCoefficient" class="font-semibold">1.00</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span data-en="Area (m²):" data-ru="Площадь (м²):">Площадь (м²):</span>
                        <span><input type="number" id="orderArea" name="area" min="0.1" max="100" step="0.1" value="2.0" class="w-20 text-right border-b border-gray-300"> м²</span>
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
                <div class="message bot-message" data-en="Hello! I can help you choose the right window. What interests you?" data-ru="Здравствуйте! Помогу подобрать подходящее окно. Что вас интересует?">
                    Здравствуйте! Помогу подобрать подходящее окно. Что вас интересует?
                </div>
            </div>
            <div class="chat-quick-questions">
                <button class="quick-question" onclick="askQuestion('Подобрать пластиковое окно', 'Choose plastic window')">
                    <span data-en="Choose plastic window" data-ru="Подобрать пластиковое окно">Подобрать пластиковое окно</span>
                </button>
                <button class="quick-question" onclick="askQuestion('Рассчитать стоимость окна', 'Calculate window cost')">
                    <span data-en="Calculate window cost" data-ru="Рассчитать стоимость окна">Рассчитать стоимость окна</span>
                </button>
                <button class="quick-question" onclick="askQuestion('Узнать про алюминиевые окна', 'Learn about aluminum windows')">
                    <span data-en="Learn about aluminum windows" data-ru="Узнать про алюминиевые окна">Узнать про алюминиевые окна</span>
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
            const area = parseFloat(document.getElementById('orderArea').value) || 2.0;
            const total = Math.round(pricePerM2 * area);
            
            document.getElementById('orderTotalPrice').textContent = formatPrice(total) + ' ₽';
        }
        
        // Функция показа деталей товара
        function showDetails(windowId) {
            const details = {
                'window1': {
                    title: 'Окно WinPro SoftLine 82',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/wind/soft82.jpg" alt="Окно WinPro SoftLine 82" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="7 air chambers" data-ru="7 воздушных камер">7 воздушных камер</li>
                                        <li data-en="Profile width 82 mm" data-ru="Ширина профиля 82 мм">Ширина профиля 82 мм</li>
                                        <li data-en="Thermal protection 1.06 m²°C/W" data-ru="Теплозащита 1,06 м²°C/Вт">Теплозащита 1,06 м²°C/Вт</li>
                                        <li data-en="Class A profile" data-ru="Профиль класса А">Профиль класса А</li>
                                        <li data-en="German quality" data-ru="Немецкое качество">Немецкое качество</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile class" data-ru="Класс профиля">Класс профиля</td>
                                        <td>A</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Number of chambers" data-ru="Количество камер">Количество камер</td>
                                        <td>7</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Profile width" data-ru="Ширина профиля">Ширина профиля</td>
                                        <td>82 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Теплосопротивление">Теплосопротивление</td>
                                        <td>1.06 м²°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>42 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                        <td>10 лет</td>
                                    </tr>
                                </table>
                                <div class="stats-grid">
                                    <div class="stat-card">
                                        <div class="stat-value">7 камер</div>
                                        <div class="stat-label" data-en="Chambers" data-ru="Камер">Камер</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">1.06</div>
                                        <div class="stat-label" data-en="Thermal protection" data-ru="Теплозащита">Теплозащита</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">42 дБ</div>
                                        <div class="stat-label" data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</div>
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
                'window2': {
                    title: 'Окно WinPro SoftLine 70',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/wind/WHS_72_ugol-3.svg" alt="Окно WinPro SoftLine 70" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="5 air chambers" data-ru="5 воздушных камер">5 воздушных камер</li>
                                        <li data-en="Profile width 70 mm" data-ru="Ширина профиля 70 мм">Ширина профиля 70 мм</li>
                                        <li data-en="Thermal protection 0.78 m²°C/W" data-ru="Теплозащита 0,78 м²°C/Вт">Теплозащита 0,78 м²°C/Вт</li>
                                        <li data-en="Class A profile" data-ru="Профиль класса А">Профиль класса А</li>
                                        <li data-en="Optimal price-quality ratio" data-ru="Оптимальное соотношение цены и качества">Оптимальное соотношение цены и качества</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile class" data-ru="Класс профиля">Класс профиля</td>
                                        <td>A</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Number of chambers" data-ru="Количество камер">Количество камер</td>
                                        <td>5</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Profile width" data-ru="Ширина профиля">Ширина профиля</td>
                                        <td>70 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Теплосопротивление">Теплосопротивление</td>
                                        <td>0.78 м²°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>38 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                        <td>8 лет</td>
                                    </tr>
                                </table>
                                <div class="stats-grid">
                                    <div class="stat-card">
                                        <div class="stat-value">5 камер</div>
                                        <div class="stat-label" data-en="Chambers" data-ru="Камер">Камер</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">0.78</div>
                                        <div class="stat-label" data-en="Thermal protection" data-ru="Теплозащита">Теплозащита</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">38 дБ</div>
                                        <div class="stat-label" data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">8 лет</div>
                                        <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `
                },
                'window3': {
                    title: 'Окно WinPro Euroline',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/wind/j.jpg" alt="Окно WinPro Euroline" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="3 air chambers" data-ru="3 воздушные камеры">3 воздушные камеры</li>
                                        <li data-en="Profile width 58 mm" data-ru="Ширина профиля 58 мм">Ширина профиля 58 мм</li>
                                        <li data-en="Thermal protection 0.64 m²°C/W" data-ru="Теплозащита 0,64 м²°C/Вт">Теплозащита 0,64 м²°C/Вт</li>
                                        <li data-en="Class A profile" data-ru="Профиль класса А">Профиль класса А</li>
                                        <li data-en="Economy class" data-ru="Эконом-класс">Эконом-класс</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile class" data-ru="Класс профиля">Класс профиля</td>
                                        <td>A</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Number of chambers" data-ru="Количество камер">Количество камер</td>
                                        <td>3</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Profile width" data-ru="Ширина профиля">Ширина профиля</td>
                                        <td>58 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Теплосопротивление">Теплосопротивление</td>
                                        <td>0.64 м²°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>32 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                        <td>5 лет</td>
                                    </tr>
                                </table>
                                <div class="stats-grid">
                                    <div class="stat-card">
                                        <div class="stat-value">3 камеры</div>
                                        <div class="stat-label" data-en="Chambers" data-ru="Камер">Камер</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">0.64</div>
                                        <div class="stat-label" data-en="Thermal protection" data-ru="Теплозащита">Теплозащита</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">32 дБ</div>
                                        <div class="stat-label" data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</div>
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
                'window4': {
                    title: 'Окно WinPro WHS 72',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/wind/whs72.jpg" alt="Окно WinPro WHS 72" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="5 air chambers" data-ru="5 воздушных камер">5 воздушных камер</li>
                                        <li data-en="Profile width 72 mm" data-ru="Ширина профиля 72 мм">Ширина профиля 72 мм</li>
                                        <li data-en="Thermal protection 0.72 m²°C/W" data-ru="Теплозащита 0,72 м²°C/Вт">Теплозащита 0,72 м²°C/Вт</li>
                                        <li data-en="Class B profile" data-ru="Профиль класса Б">Профиль класса Б</li>
                                        <li data-en="Thermal break aluminum" data-ru="Алюминий с терморазрывом">Алюминий с терморазрывом</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile class" data-ru="Класс профиля">Класс профиля</td>
                                        <td>B</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Number of chambers" data-ru="Количество камер">Количество камер</td>
                                        <td>5</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Profile width" data-ru="Ширина профиля">Ширина профиля</td>
                                        <td>72 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Теплосопротивление">Теплосопротивление</td>
                                        <td>0.72 м²°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>40 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                        <td>7 лет</td>
                                    </tr>
                                </table>
                                <div class="stats-grid">
                                    <div class="stat-card">
                                        <div class="stat-value">5 камер</div>
                                        <div class="stat-label" data-en="Chambers" data-ru="Камер">Камер</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">0.72</div>
                                        <div class="stat-label" data-en="Thermal protection" data-ru="Теплозащита">Теплозащита</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">40 дБ</div>
                                        <div class="stat-label" data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</div>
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
                'window5': {
                    title: 'Окно WinPro WHS 60',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/wind/whs60.jpg" alt="Окно WinPro WHS 60" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="4 air chambers" data-ru="4 воздушные камеры">4 воздушные камеры</li>
                                        <li data-en="Profile width 60 mm" data-ru="Ширина профиля 60 мм">Ширина профиля 60 мм</li>
                                        <li data-en="Thermal protection 0.62 m²°C/W" data-ru="Теплозащита 0,62 м²°C/Вт">Теплозащита 0,62 м²°C/Вт</li>
                                        <li data-en="Class B profile" data-ru="Профиль класса Б">Профиль класса Б</li>
                                        <li data-en="Modern design" data-ru="Современный дизайн">Современный дизайн</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile class" data-ru="Класс профиля">Класс профиля</td>
                                        <td>B</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Number of chambers" data-ru="Количество камер">Количество камер</td>
                                        <td>4</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Profile width" data-ru="Ширина профиля">Ширина профиля</td>
                                        <td>60 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Теплосопротивление">Теплосопротивление</td>
                                        <td>0.62 м²°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>36 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                        <td>6 лет</td>
                                    </tr>
                                </table>
                                <div class="stats-grid">
                                    <div class="stat-card">
                                        <div class="stat-value">4 камеры</div>
                                        <div class="stat-label" data-en="Chambers" data-ru="Камер">Камер</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">0.62</div>
                                        <div class="stat-label" data-en="Thermal protection" data-ru="Теплозащита">Теплозащита</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">36 дБ</div>
                                        <div class="stat-label" data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">6 лет</div>
                                        <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `
                },
                'window6': {
                    title: 'Окно Köning 60',
                    content: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <img src="/images/wind/koning.jpg" alt="Окно Köning 60" class="w-full h-64 object-cover rounded-lg mb-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-bold mb-2" data-en="Features" data-ru="Особенности">Особенности:</h4>
                                    <ul class="list-disc pl-5 space-y-1">
                                        <li data-en="4 air chambers" data-ru="4 воздушные камеры">4 воздушные камеры</li>
                                        <li data-en="Profile width 60 mm" data-ru="Ширина профиля 60 мм">Ширина профиля 60 мм</li>
                                        <li data-en="Thermal protection 0.70 m²°C/W" data-ru="Теплозащита 0,70 м²°C/Вт">Теплозащита 0,70 м²°C/Вт</li>
                                        <li data-en="Class B profile" data-ru="Профиль класса Б">Профиль класса Б</li>
                                        <li data-en="German quality" data-ru="Немецкое качество">Немецкое качество</li>
                                    </ul>
                                </div>
                            </div>
                            <div>
                                <h4 class="font-bold mb-3" data-en="Technical Specifications" data-ru="Технические характеристики">Технические характеристики:</h4>
                                <table class="spec-table">
                                    <tr>
                                        <td data-en="Profile class" data-ru="Класс профиля">Класс профиля</td>
                                        <td>B</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Number of chambers" data-ru="Количество камер">Количество камер</td>
                                        <td>4</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Profile width" data-ru="Ширина профиля">Ширина профиля</td>
                                        <td>60 мм</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Thermal resistance" data-ru="Теплосопротивление">Теплосопротивление</td>
                                        <td>0.70 м²°C/Вт</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</td>
                                        <td>35 дБ</td>
                                    </tr>
                                    <tr>
                                        <td data-en="Warranty" data-ru="Гарантия">Гарантия</td>
                                        <td>5 лет</td>
                                    </tr>
                                </table>
                                <div class="stats-grid">
                                    <div class="stat-card">
                                        <div class="stat-value">4 камеры</div>
                                        <div class="stat-label" data-en="Chambers" data-ru="Камер">Камер</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">0.70</div>
                                        <div class="stat-label" data-en="Thermal protection" data-ru="Теплозащита">Теплозащита</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">35 дБ</div>
                                        <div class="stat-label" data-en="Sound insulation" data-ru="Звукоизоляция">Звукоизоляция</div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-value">5 лет</div>
                                        <div class="stat-label" data-en="Warranty" data-ru="Гарантия">Гарантия</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `
                }
            };

            const windowDetails = details[windowId] || {
                title: 'Детали товара',
                content: `
                    <div class="text-center py-8">
                        <p class="text-lg" data-en="Product information will be added soon." data-ru="Информация о товаре скоро будет добавлена.">Информация о товаре скоро будет добавлена.</p>
                        <div class="mt-6 stats-grid">
                            <div class="stat-card">
                                <div class="stat-value">15 лет</div>
                                <div class="stat-label" data-en="Average service life" data-ru="Средний срок службы">Средний срок службы</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">98%</div>
                                <div class="stat-label" data-en="Customer satisfaction" data-ru="Довольных клиентов">Довольных клиентов</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">24 ч</div>
                                <div class="stat-label" data-en="Response time" data-ru="Время ответа">Время ответа</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">5000+</div>
                                <div class="stat-label" data-en="Windows installed" data-ru="Установленных окон">Установленных окон</div>
                            </div>
                        </div>
                    </div>
                `
            };

            document.getElementById('detailTitle').textContent = windowDetails.title;
            document.getElementById('detailContent').innerHTML = windowDetails.content;
            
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
                if (questionRu === 'Подобрать пластиковое окно') {
                    response = currentLanguage === 'ru' ? 
                        'Для квартиры рекомендую окно VEKA SoftLine 70 - оптимальное соотношение цены и качества. Для частного дома лучше VEKA SoftLine 82 с максимальной теплоизоляцией. Для эконом-варианта подойдет VEKA Euroline.' :
                        'For an apartment, I recommend the VEKA SoftLine 70 window - optimal price-quality ratio. For a private house, VEKA SoftLine 82 with maximum thermal insulation is better. For an economical option, VEKA Euroline is suitable.';
                } else if (questionRu === 'Рассчитать стоимость окна') {
                    response = currentLanguage === 'ru' ? 
                        'Стоимость окна зависит от типа профиля, размеров и вашего местоположения. Цены указаны за м², конечная стоимость рассчитывается с учетом коэффициента для вашего города. Выберите интересующее окно и нажмите "Заказать" для точного расчета.' :
                        'The cost of the window depends on the profile type, size and your location. Prices are indicated per m², the final cost is calculated taking into account the coefficient for your city. Select the window you are interested in and click "Order" for an accurate calculation.';
                } else if (questionRu === 'Узнать про алюминиевые окна') {
                    response = currentLanguage === 'ru' ? 
                        'Алюминиевые окна VEKA WHS - это современные решения с терморазрывом. Они долговечны, не подвержены коррозии и идеально подходят для офисных зданий, торговых центров и современных домов. Имеют класс теплозащиты Б.' :
                        'VEKA WHS aluminum windows are modern solutions with thermal break. They are durable, not subject to corrosion and are ideal for office buildings, shopping centers and modern houses. They have class B thermal protection.';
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

            // Обновление общей стоимости при изменении площади
            document.getElementById('orderArea').addEventListener('input', calculateOrderTotal);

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