<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-en="Delivery - WinPro Window Factory" data-ru="Доставка - Оконный завод WinPro">Доставка - Оконный завод WinPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="/js/cities.js"></script>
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
            -profile-bg: #1f2937;
            --profile-border: #4b5563;
            --profile-text: #f9fafb;
            --profile-text-secondary: #d1d5db;
            --dropdown-bg: #374151;
            --dropdown-text: #e5e7eb;
            --dropdown-hover: #4b5563;
            --dropdown-divider: #4b5563;
        }
        
        /* Основной фон */
        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            transition: all 0.3s ease;
        }
        
        /* Переопределяем Tailwind классы для темной темы */
        .dark body.bg-gray-50 {
            background-color: var(--bg-primary) !important;
        }
        
        .dark .bg-gray-50 {
            background-color: var(--bg-secondary) !important;
        }
        
        .dark .bg-white {
            background-color: var(--bg-primary) !important;
        }
        
        .dark .bg-gray-100 {
            background-color: var(--bg-tertiary) !important;
        }
        
        /* Навигация */
        .dark nav a {
            color: var(--text-primary) !important;
        }
        .dark nav a:hover {
            color: var(--text-accent) !important;
        }
        
        /* Формы */
        .dark input, .dark select, .dark textarea {
            background: var(--bg-secondary);
            color: var(--text-primary);
            border-color: var(--border-color);
        }
        
        /* Текст */
        .dark .text-gray-900 {
            color: var(--text-primary) !important;
        }
        .dark .text-gray-700 {
            color: var(--text-secondary) !important;
        }
        .dark .text-gray-600 {
            color: var(--text-secondary) !important;
        }
        .dark .text-gray-500 {
            color: var(--text-secondary) !important;
        }
        
        /* FAQ */
        .dark #faq {
            background-color: var(--bg-primary) !important;
        }
        .dark #faq button {
            background-color: var(--bg-primary);
            color: var(--text-primary) !important;
        }
        .dark #faq button:hover {
            background-color: var(--bg-tertiary) !important;
        }
        .dark .faq-answer {
            color: var(--text-secondary) !important;
        }
        .dark .faq-answer p {
            color: var(--text-secondary) !important;
        }
        .dark .faq-answer ul {
            color: var(--text-secondary) !important;
        }
        .dark .bg-white.rounded-2xl {
            background-color: var(--bg-primary) !important;
            border-color: var(--border-color) !important;
        }
        
        /* Быстрые вопросы в чате */
        .dark .quick-question {
            background-color: var(--bg-tertiary) !important;
            color: var(--text-primary) !important;
        }
        .dark .quick-question:hover {
            background-color: var(--border-color) !important;
        }
        
        /* Упаковка товаров */
        .dark .packaging-item {
            background-color: var(--bg-primary) !important;
            border-color: var(--border-color) !important;
        }
        
        /* О компании */
        .dark #about-company {
            background-color: var(--bg-primary) !important;
        }
        
        /* Логистика */
        .dark .logistics-card {
            background-color: var(--bg-primary) !important;
            border-color: var(--border-color) !important;
        }
        .dark .logistics-card:hover {
            border-color: var(--text-accent) !important;
        }
        
        /* График доставки */
        .dark #schedule {
            background-color: var(--bg-secondary) !important;
        }
        .dark .delivery-schedule-table tr:nth-child(even) {
            background-color: var(--bg-tertiary) !important;
        }
        .dark .delivery-schedule-table tr:hover {
            background-color: var(--bg-secondary) !important;
        }
        .dark .delivery-schedule-table th {
            background: linear-gradient(135deg, #1e40af, #1e3a8a) !important;
        }
        .dark .delivery-schedule-table td {
            color: var(--text-secondary) !important;
            border-bottom-color: var(--border-color) !important;
        }
        
        /* Синие фоны */
        .dark .bg-blue-50 {
            background-color: rgba(59, 130, 246, 0.1) !important;
        }
        
        /* Градиентный блок */
        .dark .bg-gradient-to-br.from-blue-50.to-white {
            background: linear-gradient(135deg, 
                rgba(59, 130, 246, 0.1), 
                var(--bg-primary)) !important;
        }
        .dark .bg-gradient-to-br.from-blue-50.to-white .text-gray-700 {
            color: #e5e7eb !important;
        }
        
        /* Кнопки */
        .dark .contact-button {
            background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
        }
        .dark .contact-button:hover {
            background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
        }
        
        /* Выбор типа окон */
        .dark .window-type-option {
            background: var(--bg-secondary);
            border-color: var(--border-color);
        }
        .dark .window-type-option.active {
            border-color: var(--text-accent);
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.2);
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

        /* FAQ стили */
        .faq-answer {
            line-height: 1.6;
        }
        .faq-answer p {
            margin-bottom: 1rem;
            color: inherit;
        }
        .faq-answer ul {
            list-style-type: disc;
            margin-left: 1.5rem;
            margin-bottom: 1rem;
            color: inherit;
        }
        .faq-answer li {
            margin-bottom: 0.5rem;
            color: inherit;
        }

        /* Cookie баннер */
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

        /* Выбор города */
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
        
        /* Чат-бот и кнопка наверх */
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
        .chat-button:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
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
        .to-top:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }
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
        
        /* Чат-инпут */
        .chat-input {
            display: flex;
            padding: 15px;
            border-top: 1px solid var(--border-color);
            background: var(--bg-primary);
            margin-top: auto;
        }
        
        .chat-input input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            outline: none;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-size: 14px;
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
            transition: background 0.2s;
        }
        
        .chat-input button:hover {
            background: #2563eb;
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

        /* Переключатели темы и языка */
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

        /* Анимации */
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

        /* Стили для логистики */
        .logistics-card {
            transition: all 0.3s ease;
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
        }
        
        .logistics-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: var(--text-accent);
        }
        
        .logistics-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .logistics-content {
            padding: 24px;
        }

        /* Стили для упаковки */
        .packaging-item {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            transition: all 0.3s ease;
        }

        .packaging-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .packaging-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .packaging-content {
            padding: 24px;
        }

        /* Яндекс карта - ИСПРАВЛЕНО ДЛЯ ТЕМНОЙ ТЕМЫ */
        .yandex-map-container {
            width: 100%;
            height: 400px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            position: relative;
        }
        
        /* Светлая тема */
        body:not(.dark) .yandex-map-container iframe {
            filter: brightness(0.95) contrast(1.05);
        }
        
        /* Темная тема - ИСПРАВЛЕННЫЕ СТИЛИ */
        .dark .yandex-map-container {
            border: 1px solid var(--border-color);
            background-color: var(--bg-secondary);
        }
        
        .dark .yandex-map-container iframe {
            filter: 
                invert(1) 
                hue-rotate(180deg) 
                brightness(1.1) 
                contrast(1.2) 
                saturate(0.8);
            border: none;
        }
        
        /* Дополнительный затемняющий слой для лучшей читаемости */
        .dark .yandex-map-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(31, 41, 55, 0.3);
            z-index: 1;
            pointer-events: none;
            border-radius: 12px;
        }
        
        /* Градиентный блок */
        .bg-gradient-to-br.from-blue-50.to-white {
            position: relative;
        }
        
        .dark .bg-gradient-to-br.from-blue-50.to-white .text-gray-700 {
            color: #e5e7eb !important;
        }

        .bg-gradient-to-br.from-blue-50.to-white .text-gray-700 {
            color: #374151 !important;
        }
        
        /* Стили для графиков доставки */
        .delivery-schedule-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .delivery-schedule-table th {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .delivery-schedule-table td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .delivery-schedule-table tr:nth-child(even) {
            background: var(--bg-secondary);
        }
        
        .delivery-schedule-table tr:hover {
            background: var(--bg-tertiary);
        }
        
        /* Блок профессиональной команды логистов */
        .logistics-features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }
        
        @media (max-width: 1024px) {
            .logistics-features {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 640px) {
            .logistics-features {
                grid-template-columns: 1fr;
            }
        }
        
        .logistics-feature {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .logistics-feature:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }
        
        .logistics-feature h4 {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: var(--text-primary);
        }
        
        .logistics-feature p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        /* Стили для упаковки товаров */
        .packaging-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        
        @media (max-width: 1024px) {
            .packaging-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 640px) {
            .packaging-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Стили для модального окна контактов */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: var(--bg-primary);
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-width: 500px;
            width: 90%;
            transform: scale(0.8) translateY(20px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
        }

        .modal-overlay.active .modal-content {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        .modal-header {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            padding: 20px;
            position: relative;
        }

        .modal-body {
            padding: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-primary);
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--bg-primary);
            color: var(--text-primary);
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--text-accent);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            transform: translateY(-2px);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn.loading {
            pointer-events: none;
        }

        .submit-btn.loading:after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .close-modal:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .employee-info {
            background: var(--bg-secondary);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .employee-name {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 5px;
        }

        .employee-position {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .contact-button {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
            position: relative;
            overflow: hidden;
        }

        .contact-button:hover {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        .contact-button:active {
            transform: translateY(0);
        }

        .contact-button:after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }

        .contact-button:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }

        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }

        /* Flash message */
        .flash-message {
            position: fixed;
            top: 100px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10000;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            display: none;
            align-items: center;
            gap: 15px;
            animation: slideInDown 0.6s ease-out, pulse 2s infinite;
            max-width: 500px;
            width: 90%;
        }

        .flash-message.show {
            display: flex;
        }

        @keyframes slideInDown {
            from {
                transform: translateX(-50%) translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(-50%) translateY(0);
                opacity: 1;
            }
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            }
            50% {
                box-shadow: 0 15px 35px rgba(16, 185, 129, 0.4);
            }
            100% {
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            }
        }

        .flash-message.hide {
            animation: slideOutUp 0.6s ease-in;
        }

        @keyframes slideOutUp {
            from {
                transform: translateX(-50%) translateY(0);
                opacity: 1;
            }
            to {
                transform: translateX(-50%) translateY(-100%);
                opacity: 0;
            }
        }

        /* Стили для карточек сотрудников */
        .employee-card {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            border-radius: 1rem;
            overflow: hidden;
            min-height: 400px;
            transition: all 0.3s ease;
        }
        
        .employee-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 1rem;
            transition: all 0.3s ease;
        }
        
        .employee-card:hover::before {
            background: rgba(0, 0, 0, 0.3);
        }
        
        .employee-content {
            position: relative;
            z-index: 10;
            color: white;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 2rem;
        }
        
        /* Специфичные исправления для секций в темной теме */
        .dark section {
            transition: background-color 0.3s ease;
        }
        
        .dark section.bg-white {
            background-color: var(--bg-primary) !important;
        }
        
        .dark section.bg-gray-50 {
            background-color: var(--bg-secondary) !important;
        }
        
        /* Заголовки в темной теме */
        .dark h1, .dark h2, .dark h3, .dark h4, .dark h5, .dark h6 {
            color: var(--text-primary) !important;
        }
        
        /* Абзацы в темной теме */
        .dark p {
            color: var(--text-secondary) !important;
        }
        
        /* Футер в темной теме */
        .dark footer#contacts {
            background-color: #111827 !important;
            border-top: 1px solid var(--border-color);
        }
        
        /* Убираем границы между секциями в темной теме */
        .dark section + section {
            border-top: 1px solid var(--border-color);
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
    <!-- Flash message -->
    <div id="flashMessage" class="flash-message">
        <i class="fas fa-check-circle text-2xl"></i>
        <div>
            <div class="font-bold text-lg" id="flashTitle">Спасибо за обратную связь!</div>
            <div id="flashText">Сотрудник свяжется с вами в течение 15 минут</div>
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

    <!-- Hero Section -->
    <section class="relative bg-blue-600 text-white overflow-hidden">
        <div class="swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide" style="background-image: url('/images/hero/slide3.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="DELIVERY AND LOGISTICS" data-ru="ДОСТАВКА И ЛОГИСТИКА">ДОСТАВКА И ЛОГИСТИКА</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Fast and reliable delivery throughout Russia" data-ru="Быстрая и надежная доставка по всей России">Быстрая и надежная доставка по всей России</p>
                        <a href="#regions" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View Delivery Regions" data-ru="Посмотреть регионы доставки">Посмотреть регионы доставки</a>
                    </div>
                </div>
                <div class="swiper-slide" style="background-image: url('/images/hero/slide4.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="PROFESSIONAL LOGISTICS" data-ru="ПРОФЕССИОНАЛЬНАЯ ЛОГИСТИКА">ПРОФЕССИОНАЛЬНАЯ ЛОГИСТИКА</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Own fleet of vehicles and reliable packaging" data-ru="Собственный автопарк и надежная упаковка">Собственный автопарк и надежная упаковка</p>
                        <a href="#logistics" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="Our Logistics" data-ru="Наша логистика">Наша логистика</a>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <!-- Регионы доставки -->
    <section id="regions" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-16 text-gray-900" data-en="Delivery Regions" data-ru="Регионы доставки">Регионы доставки</h2>
            
            <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl p-8 shadow-lg hover-lift mb-12">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <h3 class="text-2xl font-bold mb-4 text-blue-800" data-en="FACTORY IN KRASNODAR" data-ru="ЗАВОД Г. КРАСНОДАР">ЗАВОД Г. КРАСНОДАР</h3>
                        <p class="text-lg mb-4 text-gray-700">350038, г. Краснодар, ул. имени Каличина, 1/25</p>
                        <p class="text-lg mb-4 text-gray-700">
                            <strong class="text-gray-900" data-en="Working hours:" data-ru="Режим работы:">Режим работы:</strong><br>
                            <span data-en="Mon – Fri from 09:00 to 18:00" data-ru="ПН – ПТ с 09:00 до 18:00">ПН – ПТ с 09:00 до 18:00</span>
                        </p>
                        <p class="text-lg mb-6 text-gray-700">
                            +7 (989) 850-50-50<br>
                            okna.zanovka@gmail.com
                        </p>
                        <p class="text-lg mb-8 text-gray-700" data-en="Interested in delivery regions? Leave a request, our manager will offer individual conditions." data-ru="Интересующий регионы доставки? Оставьте заявку, наш менеджер предложит индивидуальные условия.">
                            Интересующий регионы доставки?<br>
                            Оставьте заявку, наш менеджер предложит индивидуальные условия.
                        </p>
                        <button class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift" onclick="openRequestModal()" data-en="Leave a request" data-ru="Оставить заявку">
                            Оставить заявку
                        </button>
                    </div>
                    <div class="yandex-map-container">
                        <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A876a2221fd693e3bbc6f9dcdffbe77a840b68a597d344321330ec88397a75671&amp;width=100%&amp;height=100%&amp;lang=ru_RU&amp;scroll=true"></script>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- График доставки -->
    <section id="schedule" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-16 text-gray-900" data-en="Delivery Schedule" data-ru="График доставки">График доставки</h2>
            
            <div class="mb-12">
                <h3 class="text-2xl font-bold mb-8 text-center text-blue-800" data-en="KRASNODAR REGION" data-ru="КРАСНОДАРСКИЙ КРАЙ">КРАСНОДАРСКИЙ КРАЙ</h3>
                <p class="text-lg text-center text-gray-600 mb-6" data-en="Departure from Krasnodar. Vehicle schedule by days of the week:" data-ru="Отправление из Краснодара. График движения транспорта по дням недели:">
                    Отправление из Краснодара. График движения транспорта по дням недели:
                </p>
                
                <!-- Армавирское направление -->
                <div class="mb-10">
                    <h4 class="text-xl font-bold mb-4 text-blue-700" data-en="Armavir direction (Mon, Wed, Fri)" data-ru="Армавирское направление (пн, ср, пт)">Армавирское направление (пн, ср, пт)</h4>
                    <div class="overflow-x-auto rounded-xl shadow-lg">
                        <table class="delivery-schedule-table">
                            <thead>
                                <tr>
                                    <th data-en="Departure point" data-ru="Пункт отправления">Пункт отправления</th>
                                    <th data-en="Destination points" data-ru="Конечные пункты">Конечные пункты</th>
                                    <th data-en="Departure time" data-ru="Время отправления">Время отправления</th>
                                    <th data-en="Estimated arrival time" data-ru="Примерное время прибытия">Примерное время прибытия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Starokorsunskaya, Ust-Labinsk, Khatukai" data-ru="Старокорсунская, Усть-Лабинск, Хатукай">Старокорсунская, Усть-Лабинск, Хатукай</td>
                                    <td>08:00</td>
                                    <td>10:30-12:00</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Krasnogvardeyskoye, Kropotkin, Gulkevichi" data-ru="Красногвардейское, Кропоткин, Гулькевичи">Красногвардейское, Кропоткин, Гулькевичи</td>
                                    <td>09:30</td>
                                    <td>12:00-14:00</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Novokubansk, Armavir, Prikubansky" data-ru="Новокубанск, Армавир, Прикубанский">Новокубанск, Армавир, Прикубанский</td>
                                    <td>11:00</td>
                                    <td>14:00-16:00</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Konokovo, Uspenskoye, Vasyurinskaya" data-ru="Коноково, Успенское, Васюринская">Коноково, Успенское, Васюринская</td>
                                    <td>13:00</td>
                                    <td>16:00-18:00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Майкопское направление -->
                <div class="mb-10">
                    <h4 class="text-xl font-bold mb-4 text-blue-700" data-en="Maykop direction (Mon, Wed, Fri)" data-ru="Майкопское направление (пн, ср, пт)">Майкопское направление (пн, ср, пт)</h4>
                    <div class="overflow-x-auto rounded-xl shadow-lg">
                        <table class="delivery-schedule-table">
                            <thead>
                                <tr>
                                    <th data-en="Departure point" data-ru="Пункт отправления">Пункт отправления</th>
                                    <th data-en="Destination points" data-ru="Конечные пункты">Конечные пункты</th>
                                    <th data-en="Departure time" data-ru="Время отправления">Время отправления</th>
                                    <th data-en="Estimated arrival time" data-ru="Примерное время прибытия">Примерное время прибытия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Adygeysk, Plaginskaya, Belorechensk" data-ru="Адыгейск, Плагинская, Белореченск">Адыгейск, Плагинская, Белореченск</td>
                                    <td>08:30</td>
                                    <td>10:00-12:00</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Maykop, Kamennonostsky, Khamyshki" data-ru="Майкоп, Каменноностский, Хамьшхи">Майкоп, Каменноностский, Хамьшхи</td>
                                    <td>10:00</td>
                                    <td>12:30-14:30</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Labinsk, Mostovskoy, Psebay" data-ru="Лабинск, Мостовской, Псебай">Лабинск, Мостовской, Псебай</td>
                                    <td>11:30</td>
                                    <td>14:00-16:30</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Apsheronsk, Khadyzhensk, Novye Polyany" data-ru="Апшеронск, Хадыженск, Новые поляны">Апшеронск, Хадыженск, Новые поляны</td>
                                    <td>13:30</td>
                                    <td>16:00-18:30</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Туапсинское направление -->
                <div class="mb-10">
                    <h4 class="text-xl font-bold mb-4 text-blue-700" data-en="Tuapse direction (Mon, Wed, Fri)" data-ru="Туапсинское направление (пн, ср, пт)">Туапсинское направление (пн, ср, пт)</h4>
                    <div class="overflow-x-auto rounded-xl shadow-lg">
                        <table class="delivery-schedule-table">
                            <thead>
                                <tr>
                                    <th data-en="Departure point" data-ru="Пункт отправления">Пункт отправления</th>
                                    <th data-en="Destination points" data-ru="Конечные пункты">Конечные пункты</th>
                                    <th data-en="Departure time" data-ru="Время отправления">Время отправления</th>
                                    <th data-en="Estimated arrival time" data-ru="Примерное время прибытия">Примерное время прибытия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Molkino, Goryachy Klyuch, Fanagoriyskoye" data-ru="Молькино, Горячий Ключ, Фанагорийское">Молькино, Горячий Ключ, Фанагорийское</td>
                                    <td>09:00</td>
                                    <td>11:00-13:00</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Defanovka, Dzubga, Tuapse" data-ru="Дефановка, Джубга, Туапсе">Дефановка, Джубга, Туапсе</td>
                                    <td>10:30</td>
                                    <td>13:30-15:30</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Georgiyevskoye, Krivenkovskoye, Shepsi" data-ru="Георгиевское, Кривеньковское, Шепси">Георгиевское, Кривеньковское, Шепси</td>
                                    <td>12:00</td>
                                    <td>15:00-17:00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Сочинское направление -->
                <div class="mb-10">
                    <h4 class="text-xl font-bold mb-4 text-blue-700" data-en="Sochi direction (Mon, Wed, Fri)" data-ru="Сочинское направление (пн, ср, пт)">Сочинское направление (пн, ср, пт)</h4>
                    <div class="overflow-x-auto rounded-xl shadow-lg">
                        <table class="delivery-schedule-table">
                            <thead>
                                <tr>
                                    <th data-en="Departure point" data-ru="Пункт отправления">Пункт отправления</th>
                                    <th data-en="Destination points" data-ru="Конечные пункты">Конечные пункты</th>
                                    <th data-en="Departure time" data-ru="Время отправления">Время отправления</th>
                                    <th data-en="Estimated arrival time" data-ru="Примерное время прибытия">Примерное время прибытия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Lazarevskoye, Loo, Dagomys" data-ru="Лазаревское, Лоо, Дагоныс">Лазаревское, Лоо, Дагоныс</td>
                                    <td>07:30</td>
                                    <td>11:00-13:00</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Sochi, Khosta, Kudepsta" data-ru="Сочи, Хоста, Кудепста">Сочи, Хоста, Кудепста</td>
                                    <td>09:00</td>
                                    <td>13:00-15:00</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Moldovka, Adler, Nizhnyaya Shilovka" data-ru="Молдовка, Адлер, Нижняя Шиловка">Молдовка, Адлер, Нижняя Шиловка</td>
                                    <td>10:30</td>
                                    <td>14:30-16:30</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Cherevnya, Golovinka, Krasnaya Polyana" data-ru="Черешня, Головинка, Красная Поляна">Черешня, Головинка, Красная Поляна</td>
                                    <td>12:00</td>
                                    <td>16:00-18:30</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Ейское направление -->
                <div class="mb-10">
                    <h4 class="text-xl font-bold mb-4 text-blue-700" data-en="Yeysk direction (Mon, Wed, Fri)" data-ru="Ейское направление (пн, ср, пт)">Ейское направление (пн, ср, пт)</h4>
                    <div class="overflow-x-auto rounded-xl shadow-lg">
                        <table class="delivery-schedule-table">
                            <thead>
                                <tr>
                                    <th data-en="Departure point" data-ru="Пункт отправления">Пункт отправления</th>
                                    <th data-en="Destination points" data-ru="Конечные пункты">Конечные пункты</th>
                                    <th data-en="Departure time" data-ru="Время отправления">Время отправления</th>
                                    <th data-en="Estimated arrival time" data-ru="Примерное время прибытия">Примерное время прибытия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Novotitarovskaya, Kalininskaya, Medvedovskaya" data-ru="Новотитаровская, Калининская, Медведовская">Новотитаровская, Калининская, Медведовская</td>
                                    <td>08:00</td>
                                    <td>10:00-12:00</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Timashevsk, Kanevskaya, Leningradskaya" data-ru="Тимашевск, Каневская, Ленинградская">Тимашевск, Каневская, Ленинградская</td>
                                    <td>09:30</td>
                                    <td>12:00-14:00</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Starominskaya, Staroshcherbinovskaya, Glafirovka" data-ru="Староминская, Старощербиновская, Глафировка">Староминская, Старощербиновская, Глафировка</td>
                                    <td>11:00</td>
                                    <td>14:00-16:00</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Yeysk, Kanshevatskaya, Dolzhanskaya" data-ru="Ейск, Каньшеватская, Должанская">Ейск, Каньшеватская, Должанская</td>
                                    <td>12:30</td>
                                    <td>15:30-17:30</td>
                                </tr>
                                <tr>
                                    <td data-en="Krasnodar (Factory)" data-ru="Краснодар (Завод)">Краснодар (Завод)</td>
                                    <td data-en="Yasenskaya, Primorsko-Akhtarsk" data-ru="Ясенская, Приморско-Ахтарск">Ясенская, Приморско-Ахтарск</td>
                                    <td>14:00</td>
                                    <td>17:00-19:00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Блок "О транспортировке WinPro" -->
    <section id="about-company" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold mb-8 text-gray-900">О транспортировке WinPro</h2>
                    <div class="text-lg text-gray-600 space-y-4">
                        <p>Бережная доставка окон, дверей и аксессуаров до клиентов - наше главное достоинство. Мы упаковываем каждое изделие от нашей компании в 6 этапов защиты, ниже вы можете видеть, что входит в неё.
                            Не менее важная деталь - расстояние от нас до клиента, в разных регионах страны - разные цены, учитывайте каждый пункт.
                        </p>
                    </div>
                </div>
                <div class="bg-cover bg-center rounded-2xl h-96" style="background-image: url('/images/about/workers.jpg')"></div>
            </div>
        </div>
    </section>

    <!-- Упаковка товаров -->
    <section id="packaging" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-16 text-gray-900" data-en="Product Packaging" data-ru="Упаковка товаров">Упаковка товаров</h2>
            
            <div class="packaging-grid">
                <div class="packaging-item hover-lift">
                    <img src="/images/deliv/obreshetka.jpg" alt="Обрешетка" class="packaging-image">
                    <div class="packaging-content">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4" data-en="CRATING" data-ru="ОБРЕШЕТКА">ОБРЕШЕТКА</h3>
                        <p class="text-gray-600" data-en="Preserves product geometry until received by the customer." data-ru="Сохраняет геометрию продукции до момента ее получения заказчиком.">
                            Сохраняет геометрию продукции до момента ее получения заказчиком.
                        </p>
                    </div>
                </div>

                <div class="packaging-item hover-lift">
                    <img src="/images/deliv/stratch.jpg" alt="Стретч-пленка" class="packaging-image">
                    <div class="packaging-content">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4" data-en="STRETCH FILM" data-ru="СТРЕТЧ-ПЛЕНКА">СТРЕТЧ-ПЛЕНКА</h3>
                        <p class="text-gray-600" data-en="Prevents dust and moisture from getting on the finished product." data-ru="Предотвращает попадание пыли и влаги на готовое изделие.">
                            Предотвращает попадание пыли и влаги на готовое изделие.
                        </p>
                    </div>
                </div>

                <div class="packaging-item hover-lift">
                    <img src="/images/deliv/pallete.jpg" alt="Паллета" class="packaging-image">
                    <div class="packaging-content">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4" data-en="PALLET" data-ru="ПАЛЛЕТА">ПАЛЛЕТА</h3>
                        <p class="text-gray-600" data-en="Allows easy loading and unloading of products from the factory and to the site." data-ru="Позволяет легко грузить и разгружать продукцию с завода и на объект.">
                            Позволяет легко грузить и разгружать продукцию с завода и на объект.
                        </p>
                    </div>
                </div>
                
                <div class="packaging-item hover-lift">
                    <img src="/images/deliv/ugolki.jpg" alt="Защитные уголки" class="packaging-image">
                    <div class="packaging-content">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4" data-en="PROTECTIVE CORNERS" data-ru="ЗАЩИТНЫЕ УГОЛКИ">ЗАЩИТНЫЕ УГОЛКИ</h3>
                        <p class="text-gray-600" data-en="Protect product corners from damage during transportation." data-ru="Защищают углы продукции от повреждений при транспортировке.">
                            Защищают углы продукции от повреждений при транспортировке.
                        </p>
                    </div>
                </div>
                
                <div class="packaging-item hover-lift">
                    <img src="/images/deliv/puzir.jpg" alt="Пузырчатая пленка" class="packaging-image">
                    <div class="packaging-content">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4" data-en="BUBBLE WRAP" data-ru="ПУЗЫРЧАТАЯ ПЛЕНКА">ПУЗЫРЧАТАЯ ПЛЕНКА</h3>
                        <p class="text-gray-600" data-en="Provides additional cushioning and impact protection." data-ru="Обеспечивает дополнительную амортизацию и защиту от ударов.">
                            Обеспечивает дополнительную амортизацию и защиту от ударов.
                        </p>
                    </div>
                </div>
                
                <div class="packaging-item hover-lift">
                    <img src="/images/deliv/cartbox.jpg" alt="Картонные коробки" class="packaging-image">
                    <div class="packaging-content">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4" data-en="CARDBOARD BOXES" data-ru="КАРТОННЫЕ КОРОБКИ">КАРТОННЫЕ КОРОБКИ</h3>
                        <p class="text-gray-600" data-en="For packing small parts and accessories. Ensure protection from mechanical damage." data-ru="Для упаковки мелких деталей и аксессуаров. Обеспечивают защиту от механических повреждений.">
                            Для упаковки мелких деталей и аксессуаров. Обеспечивают защиту от механических повреждений.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Наша логистика -->
    <section id="logistics" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-16 text-gray-900" data-en="Our Logistics" data-ru="Наша логистика">Наша логистика</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="logistics-card hover-lift">
                    <img src="/images/auto/scania.jpg" alt="SCANIA" class="logistics-image">
                    <div class="logistics-content">
                        <div class="text-5xl font-bold text-blue-600 mb-4">6</div>
                        <h3 class="text-2xl font-bold mb-4">SCANIA</h3>
                        <p class="text-gray-600 mb-4" data-en="Load capacity up to 20 tons" data-ru="Грузоподъемность до 20 тонн">
                            Грузоподъемность до 20 тонн
                        </p>
                        <div class="mt-4 p-3 bg-gray-100 rounded-lg">
                            <p class="text-sm text-gray-600" data-en="For large shipments and long distances" data-ru="Для крупных партий и дальних перевозок">
                                Для крупных партий и дальних перевозок
                            </p>
                        </div>
                    </div>
                </div>

                <div class="logistics-card hover-lift">
                    <img src="/images/auto/gazelle.jpg" alt="GAZELLE" class="logistics-image">
                    <div class="logistics-content">
                        <div class="text-5xl font-bold text-blue-600 mb-4">9</div>
                        <h3 class="text-2xl font-bold mb-4">GAZELLE</h3>
                        <p class="text-gray-600 mb-4" data-en="Load capacity up to 1.5 tons" data-ru="Грузоподъемность до 1.5 тонн">
                            Грузоподъемность до 1.5 тонн
                        </p>
                        <div class="mt-4 p-3 bg-gray-100 rounded-lg">
                            <p class="text-sm text-gray-600" data-en="For urban and suburban deliveries" data-ru="Для городских и пригородных доставок">
                                Для городских и пригородных доставок
                            </p>
                        </div>
                    </div>
                </div>

                <div class="logistics-card hover-lift">
                    <img src="/images/auto/hyunday.jpg" alt="HYUNDAI" class="logistics-image">
                    <div class="logistics-content">
                        <div class="text-5xl font-bold text-blue-600 mb-4">15</div>
                        <h3 class="text-2xl font-bold mb-4">HYUNDAI</h3>
                        <p class="text-gray-600 mb-4" data-en="Load capacity up to 5 tons" data-ru="Грузоподъемность до 5 тонн">
                            Грузоподъемность до 5 тонн
                        </p>
                        <div class="mt-4 p-3 bg-gray-100 rounded-lg">
                            <p class="text-sm text-gray-600" data-en="For regional and intercity deliveries" data-ru="Для региональных и междугородних перевозок">
                                Для региональных и междугородних перевозок
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Профессиональная команда логистов -->
            <div class="mt-16">
                <h3 class="text-3xl font-bold text-center mb-12 text-gray-900" data-en="Professional Logistics Team" data-ru="Профессиональная команда логистов">Профессиональная команда логистов</h3>
                
                
                <div class="logistics-features">
                    <div class="logistics-feature hover-lift">
                        <div class="text-blue-600 text-3xl mb-3">
                            <i class="fas fa-route"></i>
                        </div>
                        <h4 class="font-bold text-lg mb-2" data-en="Route optimization" data-ru="Оптимизация маршрутов">Оптимизация маршрутов</h4>
                        <p class="text-gray-600" data-en="Specialists lay out optimal routes to save time and fuel" data-ru="Специалисты прокладывают оптимальные маршруты для экономии времени и топлива">Специалисты прокладывают оптимальные маршруты для экономии времени и топлива</p>
                    </div>
                    <div class="logistics-feature hover-lift">
                        <div class="text-blue-600 text-3xl mb-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4 class="font-bold text-lg mb-2" data-en="Deadline control" data-ru="Контроль сроков">Контроль сроков</h4>
                        <p class="text-gray-600" data-en="Real-time delivery monitoring and strict adherence to deadlines" data-ru="Мониторинг доставки в реальном времени и строгое соблюдение сроков">Мониторинг доставки в реальном времени и строгое соблюдение сроков</p>
                    </div>
                    <div class="logistics-feature hover-lift">
                        <div class="text-blue-600 text-3xl mb-3">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="font-bold text-lg mb-2" data-en="Safety guarantee" data-ru="Гарантия сохранности">Гарантия сохранности</h4>
                        <p class="text-gray-600" data-en="Responsibility for cargo safety at all stages of transportation" data-ru="Ответственность за сохранность груза на всех этапах транспортировки">Ответственность за сохранность груза на всех этапах транспортировки</p>
                    </div>
                    <div class="logistics-feature hover-lift">
                        <div class="text-blue-600 text-3xl mb-3">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4 class="font-bold text-lg mb-2" data-en="24/7 support" data-ru="Круглосуточная поддержка">Круглосуточная поддержка</h4>
                        <p class="text-gray-600" data-en="Prompt resolution of any delivery-related issues" data-ru="Оперативное решение любых вопросов, связанных с доставкой">Оперативное решение любых вопросов, связанных с доставкой</p>
                    </div>
                </div>

                <!-- Блок с тремя сотрудниками -->
                <div class="mt-16">
                    <h3 class="text-3xl font-bold text-center mb-12 text-gray-900" data-en="Our Logistics Specialists" data-ru="Наши специалисты по логистике">Наши специалисты по логистике</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Сотрудник 1 -->
                        <div class="employee-card hover-lift" style="background-image: url('/images/employees/employee.jpg')">
                            <div class="employee-content">
                                <h3 class="text-2xl font-bold mb-2" data-ru="Иванов Иван Иванович" data-en="Ivanov Ivan Ivanovich">Иванов Иван Иванович</h3>
                                <p class="text-blue-200 mb-4" data-ru="Генеральный директор" data-en="General Director">Генеральный директор</p>
                                <p class="text-white font-semibold mb-4">+7(996) 276-54-34</p>
                                <button class="contact-button" onclick="openContactModal('Иванов Иван Иванович', 'Генеральный директор', '+7(996) 276-54-34')">
                                    <span data-en="Contact" data-ru="Связаться">Связаться</span>
                                </button>
                            </div>
                        </div>

                        <!-- Сотрудник 2 -->
                        <div class="employee-card hover-lift" style="background-image: url('/images/employees/employee.jpg')">
                            <div class="employee-content">
                                <h3 class="text-2xl font-bold mb-2" data-ru="Петров Петр Петрович" data-en="Petrov Petr Petrovich">Петров Петр Петрович</h3>
                                <p class="text-blue-200 mb-4" data-ru="Коммерческий директор" data-en="Commercial Director">Коммерческий директор</p>
                                <p class="text-white font-semibold mb-4">+7(995) 003-60-03</p>
                                <button class="contact-button" onclick="openContactModal('Петров Петр Петрович', 'Коммерческий директор', '+7(995) 003-60-03')">
                                    <span data-en="Contact" data-ru="Связаться">Связаться</span>
                                </button>
                            </div>
                        </div>

                        <!-- Сотрудник 3 -->
                        <div class="employee-card hover-lift" style="background-image: url('/images/employees/employee.jpg')">
                            <div class="employee-content">
                                <h3 class="text-2xl font-bold mb-2" data-ru="Сидоров Сидор Сидорович" data-en="Sidorov Sidor Sidorovich">Сидоров Сидор Сидорович</h3>
                                <p class="text-blue-200 mb-4" data-ru="Заместитель генерального директора по производству" data-en="Deputy General Director for Production">Заместитель генерального директора по производству</p>
                                <p class="text-white font-semibold mb-4">+7(996) 312-09-67</p>
                                <button class="contact-button" onclick="openContactModal('Сидоров Сидор Сидорович', 'Заместитель генерального директора по производству', '+7(996) 312-09-67')">
                                    <span data-en="Contact" data-ru="Связаться">Связаться</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Часто задаваемые вопросы -->
    <section id="faq" class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Frequently Asked Questions" data-ru="Часто задаваемые вопросы">Часто задаваемые вопросы</h2>
            <p class="text-xl text-center text-gray-600 mb-16" data-en="Answers to popular questions about delivery" data-ru="Ответы на популярные вопросы по доставке">Ответы на популярные вопросы по доставке</p>
            
            <div class="space-y-6">
                <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                    <button 
                        @click="open = !open" 
                        class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                    >
                        <span class="text-xl font-semibold" data-en="How quickly will the order be delivered?" data-ru="Как быстро будет доставлен заказ?">Как быстро будет доставлен заказ?</span>
                        <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                        <span x-show="open" class="text-gray-500 text-2xl">−</span>
                    </button>
                    <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                        <p data-en="Order delivery times are from 5 to 5 days. But much depends on the region of shipment and the volume of supplied products. Also, structures can be delivered longer." data-ru="Сроки доставки заказа от 5 до 5 дней. Но многое зависит от региона отправки и объема поставки продукции. Также конструкции могут доставляться дольше.">
                            Сроки доставки заказа от 5 до 5 дней. Но многое зависит от региона отправки и объема поставки продукции. Также конструкции могут доставляться дольше.
                        </p>
                    </div>
                </div>
                
                <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                    <button 
                        @click="open = !open" 
                        class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                    >
                        <span class="text-xl font-semibold" data-en="Is individual packaging possible?" data-ru="Индивидуальная упаковка возможна?">Индивидуальная упаковка возможна?</span>
                        <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                        <span x-show="open" class="text-gray-500 text-2xl">−</span>
                    </button>
                    <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                        <p data-en="Individual packaging of the order is possible. To do this, contact the logisticians and describe what kind of packaging you need. We will select convenient packaging formats for you." data-ru="Индивидуальная упаковка заказа возможна. Для этого свяжитесь с логистами и опишите, какая именно вам необходима упаковка. Подберем для вас удобные форматы упаковок.">
                            Индивидуальная упаковка заказа возможна. Для этого свяжитесь с логистами и опишите, какая именно вам необходима упаковка. Подберем для вас удобные форматы упаковок.
                        </p>
                    </div>
                </div>

                <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                    <button 
                        @click="open = !open" 
                        class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                    >
                        <span class="text-xl font-semibold" data-en="My region is not listed, what should I do?" data-ru="Мой регион не указан, как быть?">Мой регион не указан, как быть?</span>
                        <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                        <span x-show="open" class="text-gray-500 text-2xl">−</span>
                    </button>
                    <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                        <p data-en="For delivery to other regions, contact our logisticians, we will offer individual conditions for delivery of your order." data-ru="Для доставки в другие регионы свяжитесь с нашими логистами, предложим индивидуальные условия доставки вашего заказа.">
                            Для доставки в другие регионы свяжитесь с нашими логистами, предложим индивидуальные условия доставки вашего заказа.
                        </p>
                    </div>
                </div>

                <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                    <button 
                        @click="open = !open" 
                        class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                    >
                        <span class="text-xl font-semibold" data-en="Where are the company details located?" data-ru="Где находятся реквизиты компании?">Где находятся реквизиты компании?</span>
                        <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                        <span x-show="open" class="text-gray-500 text-2xl">−</span>
                    </button>
                    <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                        <p data-en="Details are in the contacts section." data-ru="Реквизиты находятся в разделе контакты.">
                            Реквизиты находятся в разделе контакты.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Модальное окно для заявки -->
    <div id="requestModal" class="city-modal">
        <div class="city-modal-content">
            <div class="city-modal-header">
                <h2 class="text-2xl font-bold" data-en="Leave a request" data-ru="Оставить заявку">Оставить заявку</h2>
                <button id="closeRequestModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="city-modal-body">
                <form id="deliveryRequestForm" class="space-y-4">
                    <div>
                        <label for="request-name" class="block text-sm font-medium text-gray-700 mb-1" data-en="Your name" data-ru="Ваше имя">Ваше имя</label>
                        <input type="text" id="request-name" name="name" 
                               class="city-input" 
                               placeholder="Андрей" 
                               data-ru-placeholder="Андрей"
                               data-en-placeholder="Andrew"
                               required>
                    </div>
                    
                    <div>
                        <label for="request-phone" class="block text-sm font-medium text-gray-700 mb-1" data-en="Phone number" data-ru="Номер телефона">Номер телефона</label>
                        <input type="tel" id="request-phone" name="phone" 
                               class="city-input" 
                               placeholder="+7 (999) 638-00-51" 
                               data-ru-placeholder="+7 (999) 638-00-51"
                               data-en-placeholder="+7 (999) 638-00-51"
                               required>
                    </div>
                    
                    <div>
                        <label for="request-email" class="block text-sm font-medium text-gray-700 mb-1" data-en="Email" data-ru="Электронная почта">Электронная почта</label>
                        <input type="email" id="request-email" name="email" 
                               class="city-input" 
                               placeholder="example@mail.ru" 
                               data-ru-placeholder="example@mail.ru"
                               data-en-placeholder="example@mail.ru">
                    </div>
                    
                    <div>
                        <label for="request-region" class="block text-sm font-medium text-gray-700 mb-1" data-en="Delivery region" data-ru="Регион доставки">Регион доставки</label>
                        <input type="text" id="request-region" name="region" 
                               class="city-input" 
                               placeholder="Краснодар" 
                               data-ru-placeholder="Краснодар"
                               data-en-placeholder="Krasnodar"
                               required>
                    </div>
                    
                    <div>
                        <label for="request-message" class="block text-sm font-medium text-gray-700 mb-1" data-en="Your message" data-ru="Ваше сообщение">Ваше сообщение</label>
                        <textarea id="request-message" name="message" rows="3" 
                                  class="city-input" 
                                  placeholder="Опишите ваш вопрос или заказ..."
                                  data-ru-placeholder="Опишите ваш вопрос или заказ..."
                                  data-en-placeholder="Describe your question or order..."></textarea>
                    </div>
                    
                    <button type="submit" class="city-confirm-btn" data-en="Send request" data-ru="Отправить заявку">
                        Отправить заявку
                    </button>
                </form>
                
                <div id="request-success" class="hidden mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium" data-en="Request sent successfully! Our manager will contact you soon." data-ru="Заявка успешно отправлена! Наш менеджер свяжется с вами в ближайшее время.">Заявка успешно отправлена! Наш менеджер свяжется с вами в ближайшее время.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно для связи с сотрудниками -->
    <div class="modal-overlay" id="contactModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="text-xl font-bold" data-en="Contact Employee" data-ru="Связь с сотрудником">Связь с сотрудником</h3>
                <button class="close-modal" id="closeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="employee-info">
                    <div class="employee-name" id="employeeName"></div>
                    <div class="employee-position" id="employeePosition"></div>
                    <div class="employee-phone mt-2 text-sm" id="employeePhone"></div>
                </div>
                
                <form id="contactForm">
                    <div class="form-group">
                        <label for="contactName" class="form-label" data-en="Your Name" data-ru="Ваше имя">Ваше имя</label>
                        <input type="text" id="contactName" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contactPhone" class="form-label" data-en="Your Phone" data-ru="Ваш телефон">Ваш телефон</label>
                        <input type="tel" id="contactPhone" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contactMessage" class="form-label" data-en="Message" data-ru="Сообщение">Сообщение</label>
                        <textarea id="contactMessage" rows="4" class="form-input form-textarea"></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="sendContact" data-en="Send" data-ru="Отправить">
                        Отправить
                    </button>
                </form>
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
                <button class="quick-question" onclick="askQuestion('Рассчитать стоимость доставки', 'Calculate delivery cost')">
                    <span data-en="Calculate delivery cost" data-ru="Рассчитать стоимость доставки">Рассчитать стоимость доставки</span>
                </button>
                <button class="quick-question" onclick="askQuestion('Узнать о доставке и упаковке', 'Learn about delivery and packaging')">
                    <span data-en="Learn about delivery and packaging" data-ru="Узнать о доставке и упаковке">Узнать о доставке и упаковке</span>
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

    <!-- Скрипты -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Инициализация Swiper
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

            // Показать cookie баннер
            if (!localStorage.getItem('cookiesAccepted')) {
                setTimeout(() => {
                    document.getElementById('cookieBanner').classList.add('show');
                }, 1000);
            }

            // Загрузка настроек
            loadSettings();
            
            // Инициализация выбора города
            initCitySearch();
            
            // Инициализация FAQ
            initFAQ();
            
            // Инициализация плавной прокрутки
            initSmoothScroll();
            
            // Инициализация кнопки "Наверх"
            initToTopButton();
            
            // Инициализация чат-бота
            initChatBot();
            
            // Инициализация cookie баннера
            initCookieBanner();
            
            // Инициализация модального окна заявки
            initRequestModal();
            
            // Инициализация модального окна для связи с сотрудниками
            initContactModal();
        });

        // Глобальные переменные
        let currentLanguage = localStorage.getItem('language') || 'ru';
        
        // Функции для переключения языка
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
        
        // Функции для переключения темы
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
        
        // Загрузка настроек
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
            } else {
                document.getElementById('currentCity').textContent = 'Краснодар';
            }
        }
        
        // Инициализация выбора города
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
                cityInput.focus();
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
                }
            });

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
        
        // Инициализация FAQ
        function initFAQ() {
            const faqItems = document.querySelectorAll('[x-data]');
            
            faqItems.forEach(item => {
                const button = item.querySelector('button');
                const content = item.querySelector('[x-show]');
                
                button.addEventListener('click', function() {
                    setTimeout(() => {
                        if (content.style.display !== 'none') {
                            item.classList.add('faq-open');
                            item.classList.remove('faq-closed');
                        } else {
                            item.classList.add('faq-closed');
                            item.classList.remove('faq-open');
                        }
                    }, 50);
                });
            });
        }
        
        // Инициализация плавной прокрутки
        function initSmoothScroll() {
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
        }
        
        // Инициализация кнопки "Наверх"
        function initToTopButton() {
            const toTop = document.getElementById('toTop');
            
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
        
        // Инициализация чат-бота
        function initChatBot() {
            const chatButton = document.getElementById('chatButton');
            const chatWindow = document.getElementById('chatWindow');
            const closeChat = document.getElementById('closeChat');
            const sendMessage = document.getElementById('sendMessage');
            const chatInput = document.getElementById('chatInput');
            const chatBody = document.getElementById('chatBody');

            if (chatButton) {
                chatButton.addEventListener('click', function() {
                    chatWindow.style.display = 'flex';
                });
            }

            if (closeChat) {
                closeChat.addEventListener('click', function() {
                    chatWindow.style.display = 'none';
                });
            }

            function askQuestion(questionRu, questionEn) {
                const question = currentLanguage === 'ru' ? questionRu : questionEn;
                
                const userMessage = document.createElement('div');
                userMessage.className = 'message user-message';
                userMessage.textContent = question;
                if (chatBody) {
                    chatBody.appendChild(userMessage);
                }
                
                const typingIndicator = document.createElement('div');
                typingIndicator.className = 'message bot-message typing-indicator';
                typingIndicator.innerHTML = currentLanguage === 'ru' ? 
                    'печатает<span class="typing-dots"><span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span></span>' :
                    'typing<span class="typing-dots"><span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span></span>';
                if (chatBody) {
                    chatBody.appendChild(typingIndicator);
                }
                
                if (chatBody) {
                    chatBody.scrollTop = chatBody.scrollHeight;
                }
                
                setTimeout(() => {
                    if (typingIndicator.parentNode) {
                        typingIndicator.remove();
                    }
                    
                    const botMessage = document.createElement('div');
                    botMessage.className = 'message bot-message';
                    
                    let response = '';
                    if (questionRu === 'Получить консультацию') {
                        response = currentLanguage === 'ru' ? 
                            'Для получения консультации свяжитесь с нашими специалистами по телефону +7(989) 850-50-50 или оставьте заявку на сайте. Мы перезвоним вам в течение 15 минут!' :
                            'To get a consultation, contact our specialists by phone +7(989) 850-50-50 or leave a request on the website. We will call you back within 15 minutes!';
                    } else if (questionRu === 'Рассчитать стоимость доставки') {
                        response = currentLanguage === 'ru' ? 
                            'Для расчета стоимости доставки свяжитесь с нашими логистами. Стоимость зависит от региона, объема груза и срочности доставки. Мы предложим оптимальный вариант!' :
                            'To calculate the delivery cost, contact our logisticians. The cost depends on the region, volume of cargo and urgency of delivery. We will offer the optimal option!';
                    } else if (questionRu === 'Узнать о доставке и упаковке') {
                        response = currentLanguage === 'ru' ? 
                            'Мы используем профессиональную упаковку: обрешетку, стреч-пленку и паллеты для сохранности вашего заказа. Доставка осуществляется нашим собственным транспортом по всему Краснодарскому краю и России.' :
                            'We use professional packaging: crating, stretch film and pallets to preserve your order. Delivery is carried out by our own transport throughout the Krasnodar Territory and Russia.';
                    } else {
                        response = currentLanguage === 'ru' ? 
                            'Спасибо за ваш вопрос! Для получения более подробной информации свяжитесь с нашими специалистами по телефону +7(989) 850-50-50.' :
                            'Thank you for your question! For more information, contact our specialists at +7(989) 850-50-50.';
                    }
                    
                    botMessage.textContent = response;
                    if (chatBody) {
                        chatBody.appendChild(botMessage);
                    }
                    
                    if (chatBody) {
                        chatBody.scrollTop = chatBody.scrollHeight;
                    }
                }, 2000);
            }

            if (sendMessage) {
                sendMessage.addEventListener('click', function() {
                    const message = chatInput.value.trim();
                    if (message) {
                        askQuestion(message, message);
                        chatInput.value = '';
                    }
                });
            }

            if (chatInput) {
                chatInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        if (sendMessage) {
                            sendMessage.click();
                        }
                    }
                });
            }

            // Добавляем обработчики для быстрых вопросов
            document.querySelectorAll('.quick-question').forEach(button => {
                button.addEventListener('click', function() {
                    const questionRu = this.querySelector('span').textContent;
                    const questionEn = this.querySelector('span').getAttribute('data-en') || questionRu;
                    askQuestion(questionRu, questionEn);
                });
            });
        }
        
        // Инициализация cookie баннера
        function initCookieBanner() {
            document.getElementById('acceptCookies').addEventListener('click', function() {
                localStorage.setItem('cookiesAccepted', 'true');
                document.getElementById('cookieBanner').classList.remove('show');
            });

            document.getElementById('cancelCookies').addEventListener('click', function() {
                document.getElementById('cookieBanner').classList.remove('show');
            });
        }
        
        // Инициализация модального окна заявки
        function initRequestModal() {
            const requestModal = document.getElementById('requestModal');
            const closeRequestModal = document.getElementById('closeRequestModal');
            const requestForm = document.getElementById('deliveryRequestForm');
            const requestSuccess = document.getElementById('request-success');
            
            if (closeRequestModal) {
                closeRequestModal.addEventListener('click', function() {
                    requestModal.style.display = 'none';
                });
            }
            
            if (requestForm) {
                requestForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Сбор данных формы
                    const formData = {
                        name: document.getElementById('request-name').value,
                        phone: document.getElementById('request-phone').value,
                        email: document.getElementById('request-email').value,
                        region: document.getElementById('request-region').value,
                        message: document.getElementById('request-message').value
                    };
                    
                    // Здесь будет отправка данных на сервер
                    console.log('Заявка на доставку отправлена:', formData);
                    
                    // Показать сообщение об успехе
                    requestSuccess.classList.remove('hidden');
                    
                    // Скрыть форму
                    requestForm.classList.add('hidden');
                    
                    // Скрыть сообщение через 5 секунд и закрыть модальное окно
                    setTimeout(() => {
                        requestModal.style.display = 'none';
                        requestSuccess.classList.add('hidden');
                        requestForm.classList.remove('hidden');
                        requestForm.reset();
                    }, 5000);
                });
            }
            
            // Маска для телефона
            const phoneInput = document.getElementById('request-phone');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    
                    if (value.length > 0) {
                        if (value[0] === '7' || value[0] === '8') {
                            value = '7' + value.substring(1);
                        }
                        
                        let formattedValue = '+7';
                        
                        if (value.length > 1) {
                            formattedValue += ' (' + value.substring(1, 4);
                        }
                        if (value.length > 4) {
                            formattedValue += ') ' + value.substring(4, 7);
                        }
                        if (value.length > 7) {
                            formattedValue += '-' + value.substring(7, 9);
                        }
                        if (value.length > 9) {
                            formattedValue += '-' + value.substring(9, 11);
                        }
                        
                        e.target.value = formattedValue;
                    }
                });
            }
            
            // Закрытие модального окна по клику вне его
            window.addEventListener('click', function(e) {
                if (e.target === requestModal) {
                    requestModal.style.display = 'none';
                    requestSuccess.classList.add('hidden');
                    requestForm.classList.remove('hidden');
                    requestForm.reset();
                }
            });
        }
        
        // Инициализация модального окна для связи с сотрудниками
        function initContactModal() {
            const contactModal = document.getElementById('contactModal');
            const closeModalButton = document.getElementById('closeModal');
            const contactForm = document.getElementById('contactForm');
            const sendContactButton = document.getElementById('sendContact');
            
            if (closeModalButton) {
                closeModalButton.addEventListener('click', closeContactModal);
            }
            
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const contactName = document.getElementById('contactName').value;
                    const contactPhone = document.getElementById('contactPhone').value;
                    const contactMessage = document.getElementById('contactMessage').value;
                    const employeeName = document.getElementById('employeeName').textContent;
                    
                    if (!contactName || !contactPhone) {
                        alert(currentLanguage === 'ru' ? 'Пожалуйста, заполните обязательные поля' : 'Please fill in required fields');
                        return;
                    }
                    
                    sendContactButton.classList.add('loading');
                    sendContactButton.disabled = true;
                    
                    // Здесь будет отправка данных на сервер
                    const formData = {
                        employee: employeeName,
                        name: contactName,
                        phone: contactPhone,
                        message: contactMessage
                    };
                    
                    console.log('Заявка на связь с сотрудником отправлена:', formData);
                    
                    setTimeout(() => {
                        closeContactModal();
                        
                        sendContactButton.classList.remove('loading');
                        sendContactButton.disabled = false;
                        
                        showFlashMessage();
                    }, 1500);
                });
            }
            
            // Маска для телефона
            const contactPhoneInput = document.getElementById('contactPhone');
            if (contactPhoneInput) {
                contactPhoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    
                    if (value.length > 0) {
                        if (value[0] === '7' || value[0] === '8') {
                            value = '7' + value.substring(1);
                        }
                        
                        let formattedValue = '+7';
                        
                        if (value.length > 1) {
                            formattedValue += ' (' + value.substring(1, 4);
                        }
                        if (value.length > 4) {
                            formattedValue += ') ' + value.substring(4, 7);
                        }
                        if (value.length > 7) {
                            formattedValue += '-' + value.substring(7, 9);
                        }
                        if (value.length > 9) {
                            formattedValue += '-' + value.substring(9, 11);
                        }
                        
                        e.target.value = formattedValue;
                    }
                });
            }
            
            // Закрытие модального окна по клику вне его
            window.addEventListener('click', function(e) {
                if (e.target === contactModal) {
                    closeContactModal();
                }
            });
            
            // Закрытие по клавише Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeContactModal();
                }
            });
        }
        
        // Функция открытия модального окна для связи с сотрудниками
        function openContactModal(employeeName, employeePosition, employeePhone = '') {
            const modal = document.getElementById('contactModal');
            const employeeNameElement = document.getElementById('employeeName');
            const employeePositionElement = document.getElementById('employeePosition');
            const employeePhoneElement = document.getElementById('employeePhone');
            
            employeeNameElement.textContent = employeeName;
            employeePositionElement.textContent = employeePosition;
            
            if (employeePhone) {
                employeePhoneElement.textContent = `Телефон: ${employeePhone}`;
                employeePhoneElement.style.display = 'block';
            } else {
                employeePhoneElement.style.display = 'none';
            }
            
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        // Функция закрытия модального окна для связи с сотрудниками
        function closeContactModal() {
            const modal = document.getElementById('contactModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
            
            setTimeout(() => {
                document.getElementById('contactForm').reset();
            }, 300);
        }
        
        // Функция показа flash-сообщения
        function showFlashMessage() {
            const flashMessage = document.getElementById('flashMessage');
            const flashTitle = document.getElementById('flashTitle');
            const flashText = document.getElementById('flashText');
            
            if (currentLanguage === 'ru') {
                flashTitle.textContent = 'Спасибо за обратную связь!';
                flashText.textContent = 'Сотрудник свяжется с вами в течение 15 минут';
            } else {
                flashTitle.textContent = 'Thank you for your feedback!';
                flashText.textContent = 'The employee will contact you within 15 minutes';
            }
            
            flashMessage.classList.add('show');
            
            setTimeout(() => {
                flashMessage.classList.remove('show');
                flashMessage.classList.add('hide');
                setTimeout(() => {
                    flashMessage.classList.remove('hide');
                }, 600);
            }, 5000);
        }

        // Функция открытия модального окна заявки
        function openRequestModal() {
            const requestModal = document.getElementById('requestModal');
            const requestSuccess = document.getElementById('request-success');
            const requestForm = document.getElementById('deliveryRequestForm');
            
            requestModal.style.display = 'flex';
            requestSuccess.classList.add('hidden');
            requestForm.classList.remove('hidden');
            
            // Автозаполнение региона, если город выбран
            const currentCity = document.getElementById('currentCity').textContent;
            if (currentCity && currentCity !== 'Краснодар') {
                document.getElementById('request-region').value = currentCity;
            }
        }

        // Привязка событий к переключателям
        document.getElementById('languageToggle').addEventListener('click', toggleLanguage);
        document.getElementById('themeToggle').addEventListener('click', toggleTheme);
    </script>
</body>
</html>