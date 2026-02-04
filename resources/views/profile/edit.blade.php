<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-ru="Редактирование профиля - Оконный завод WinPro" data-en="Edit Profile - WinPro Window Factory">Редактирование профиля - Оконный завод WinPro</title>
    <link rel="shortcut icon" href="/images/icons/favicon.ico" type="image/x-icon">
    <link rel="icon" href="/images/icons/favicon.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="/js/cities.js"></script>
    <style>
        /* ==================== CSS ПЕРЕМЕННЫЕ ==================== */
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
            
            /* Переменные для профильного меню */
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
            
            /* Переменные для профильного меню в темной теме */
            --profile-bg: #1f2937;
            --profile-border: #4b5563;
            --profile-text: #f9fafb;
            --profile-text-secondary: #d1d5db;
            --dropdown-bg: #374151;
            --dropdown-text: #e5e7eb;
            --dropdown-hover: #4b5563;
            --dropdown-divider: #4b5563;
        }

        /* ==================== ОСНОВНЫЕ СТИЛИ ==================== */
        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            transition: all 0.3s ease;
        }

        /* ==================== АНИМАЦИИ ДЛЯ БЛОКОВ ==================== */
        @keyframes jump {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-20px); }
            60% { transform: translateY(-10px); }
        }

        .jump-animation {
            animation: jump 0.5s ease;
        }

        .bounce-animation {
            animation: bounce 0.8s ease;
        }

        .profile-section {
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .profile-section:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .profile-section.selected {
            border-color: var(--text-accent);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .dark .profile-section.selected {
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.2);
        }

        /* ==================== СТИЛИ ДЛЯ ТЕМНОЙ ТЕМЫ ==================== */
        .dark nav a {
            color: var(--text-primary) !important;
        }
        .dark nav a:hover {
            color: var(--text-accent) !important;
        }

        .dark input,
        .dark select,
        .dark textarea {
            background: var(--bg-secondary) !important;
            color: var(--text-primary) !important;
            border-color: var(--border-color) !important;
        }

        .dark input:focus,
        .dark select:focus,
        .dark textarea:focus {
            border-color: var(--text-accent) !important;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1) !important;
        }

        .dark .bg-blue-50 {
            background-color: rgba(59, 130, 246, 0.1) !important;
        }

        .dark .bg-gray-50 {
            background-color: var(--bg-secondary) !important;
        }

        .dark .bg-white {
            background-color: var(--bg-primary) !important;
        }

        .dark .text-gray-900 {
            color: var(--text-primary) !important;
        }

        .dark .text-gray-700 {
            color: var(--text-secondary) !important;
        }

        .dark .text-gray-600 {
            color: var(--text-secondary) !important;
        }

        .dark .bg-gray-100 {
            background-color: var(--bg-tertiary) !important;
        }

        /* Специфические классы для Tailwind */
        .dark .hover\:bg-gray-50:hover {
            background-color: var(--bg-tertiary) !important;
        }

        .dark .border-gray-200 {
            border-color: var(--border-color) !important;
        }

        .dark .border-gray-300 {
            border-color: var(--border-color) !important;
        }

        .dark .shadow-lg {
            box-shadow: var(--shadow-lg) !important;
        }

        /* ==================== ПРОФИЛЬНОЕ МЕНЮ ==================== */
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

        /* ==================== СТИЛИ ДЛЯ КНОПОК ==================== */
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

        button.text-red-600 {
            color: #dc2626 !important;
            transition: color 0.3s ease;
        }

        button.text-red-600:hover {
            color: #b91c1c !important;
        }

        .dark button.text-red-600,
        .dark button.text-red-400 {
            color: #f87171 !important;
        }

        .dark button.text-red-600:hover,
        .dark button.text-red-400:hover {
            color: #ef4444 !important;
        }

        /* ==================== СТИЛИ ДЛЯ СТРАНИЦЫ РЕДАКТИРОВАНИЯ ПРОФИЛЯ ==================== */
        /* Кнопка назад */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-secondary);
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            background: var(--bg-tertiary);
            transition: all 0.3s;
            margin-bottom: 2rem;
        }

        .back-btn:hover {
            background: var(--text-accent);
            color: white;
            transform: translateX(-5px);
        }

        /* Секции профиля */
        .profile-section {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .profile-section h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--text-accent);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .profile-section h2 i {
            color: var(--text-accent);
        }

        /* Формы */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-primary);
            font-size: 0.875rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--text-accent);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .dark .form-input:focus {
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1);
        }

        /* Кнопки */
        .btn-primary {
            background: var(--text-accent);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 6px 12px rgba(37, 99, 235, 0.2);
        }

        .btn-secondary {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-secondary:hover {
            background: var(--border-color);
        }

        /* Контейнер аватара */
        .avatar-container {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            gap: 1.5rem;
        }

        .avatar-img-container {
            position: relative;
            display: inline-block;
        }

        .avatar-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--border-color);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .avatar-img:hover {
            border-color: var(--text-accent);
            transform: scale(1.05);
        }

        .avatar-initials {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            font-weight: bold;
            border: 4px solid var(--border-color);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .avatar-initials:hover {
            border-color: var(--text-accent);
            transform: scale(1.05);
        }

        .avatar-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .avatar-upload-btn {
            background: var(--text-accent);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-width: 180px;
        }

        .avatar-upload-btn:hover {
            background: #2563eb;
            transform: translateY(-2px);
        }

        .avatar-remove-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-width: 180px;
        }

        .avatar-remove-btn:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        /* Уведомления */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-info {
            background-color: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        .dark .alert-success {
            background-color: #064e3b;
            color: #a7f3d0;
            border-color: #065f46;
        }

        .dark .alert-error {
            background-color: #7f1d1d;
            color: #fecaca;
            border-color: #991b1b;
        }

        .dark .alert-info {
            background-color: #1e3a8a;
            color: #dbeafe;
            border-color: #1e40af;
        }

        /* Вспомогательные классы */
        .hidden {
            display: none;
        }

        .spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        /* ==================== СТИЛИ ДЛЯ КНОПКИ ГОРОДА ==================== */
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
            background: var(--bg-primary);
            width: 100%;
            justify-content: space-between;
            font-size: 1rem;
        }
        
        .city-button:hover {
            background-color: var(--bg-tertiary);
            color: var(--text-accent);
        }
        
        .city-select-container .city-button {
            width: 100%;
            justify-content: space-between;
            border: 1px solid var(--border-color);
            padding: 0.75rem 1rem;
        }
        
        .city-select-container .city-button:hover {
            border-color: var(--text-accent);
        }

        /* ==================== ОСТАЛЬНЫЕ КОМПОНЕНТЫ ==================== */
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

        /* ==================== ИСПРАВЛЕННЫЙ ЧАТ-БОТ ==================== */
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
            opacity: 0;
            visibility: hidden;
        }
        
        .to-top:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }
        
        .to-top.visible {
            opacity: 1;
            visibility: visible;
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
        
        /* ==================== ИСПРАВЛЕНИЯ ДЛЯ СВЕТЛОЙ ТЕМЫ ==================== */
        body {
            background-color: var(--bg-primary) !important;
        }
        
        main {
            background-color: var(--bg-primary) !important;
        }
        
        .profile-section {
            background-color: var(--bg-primary) !important;
        }
        
        .max-w-4xl {
            background-color: transparent !important;
        }
        
        .dark .max-w-4xl {
            background-color: transparent !important;
        }
        
        .dark .profile-section {
            background: var(--bg-primary) !important;
            border-color: var(--border-color) !important;
        }

        .dark .back-btn {
            background: var(--bg-tertiary) !important;
            color: var(--text-secondary) !important;
        }

        .dark .back-btn:hover {
            background: var(--text-accent) !important;
            color: white !important;
        }
    </style>
</head>
<body class="">
    <!-- Куки-баннер -->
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

    <!-- HEADER -->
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

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Кнопка назад -->
        <a href="{{ url()->previous() ?: route('home') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            <span data-en="Back" data-ru="Назад">Назад</span>
        </a>

        <!-- ЗАГОЛОВОК -->
        <h1 class="text-4xl font-bold text-gray-900 mb-8 text-center">
            <i class="fas fa-user-edit mr-3"></i>
            <span data-en="Profile Editing" data-ru="Редактирование профиля">Редактирование профиля</span>
        </h1>
        
        <!-- Уведомления -->
        <div id="profileAlert" class="mb-6"></div>
        
        <!-- Блок 1: Профиль -->
        <div class="profile-section" id="profileBlock" data-section="profile">
            <h2>
                <i class="fas fa-user"></i>
                <span data-en="Profile Information" data-ru="Информация профиля">Информация профиля</span>
            </h2>
            
            <!-- Аватар с кнопками слева и справа -->
            <div class="avatar-container">
                <!-- Аватар слева -->
                <div class="avatar-img-container">
                    @if($user->avatar)
    @php
        if (str_starts_with($user->avatar, 'avatar')) {
            $avatarUrl = asset('images/avatars/' . $user->avatar);
        } else {
            $avatarUrl = asset('images/customavatars/' . $user->avatar);
        }
    @endphp
    <img id="avatar-preview" 
         src="{{ $avatarUrl }}" 
         alt="{{ $user->name }}" 
         class="avatar-img"
         onerror="this.onerror=null; this.style.display='none'; document.getElementById('avatar-initials').style.display='flex';">
    <div id="avatar-initials" class="avatar-initials" style="display: none;">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
@else
    <div id="avatar-initials" class="avatar-initials">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
@endif
                </div>
                
                <!-- Кнопки справа -->
                <div class="avatar-buttons">
                    <label for="avatar-upload" class="avatar-upload-btn">
                        <i class="fas fa-upload"></i>
                        <span data-en="Upload File" data-ru="Загрузить файл">Загрузить файл</span>
                    </label>
                    <input type="file" id="avatar-upload" accept="image/*" class="hidden">
                    
                    <button id="remove-avatar" class="avatar-remove-btn">
                        <i class="fas fa-trash-alt"></i>
                        <span data-en="Remove Avatar" data-ru="Удалить аватар">Удалить аватар</span>
                    </button>
                </div>
            </div>
            
            <p class="text-center text-sm text-gray-600 mb-8">
                <span data-en="JPG, PNG or GIF. Maximum size 2MB" data-ru="JPG, PNG или GIF. Максимальный размер 2MB">JPG, PNG или GIF. Максимальный размер 2MB</span>
            </p>
            
            <!-- Форма профиля -->
            <form id="profile-form">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label class="form-label" for="name">
                            <span data-en="Name" data-ru="Имя">Имя</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ $user->name }}" required 
                               class="form-input" 
                               placeholder="Введите ваше имя"
                               data-ru-placeholder="Введите ваше имя"
                               data-en-placeholder="Enter your name">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="email">
                            <span data-en="Email" data-ru="Email">Email</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ $user->email }}" required 
                               class="form-input" 
                               placeholder="Введите ваш email"
                               data-ru-placeholder="Введите ваш email"
                               data-en-placeholder="Enter your email">
                    </div>
                    
                    <!-- Поле для города (скрытое) -->
                    <input type="hidden" id="city" name="city" value="{{ $user->city ?? '' }}">
                    
                    <!-- Кнопка выбора города -->
                    <div class="form-group">
                        <label class="form-label" for="cityButton">
                            <span data-en="City" data-ru="Город">Город</span>
                        </label>
                        <div class="city-select-container">
                            <button type="button" id="cityButton" class="city-button">
                                <span id="selectedCityText">{{ $user->city ?: 'Выберите город' }}</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="phone">
                            <span data-en="Phone" data-ru="Телефон">Телефон</span>
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ $user->phone ?? '' }}" 
                               class="form-input" 
                               placeholder="+7 (999) 999-99-99"
                               data-ru-placeholder="+7 (999) 999-99-99"
                               data-en-placeholder="+7 (999) 999-99-99">
                    </div>
                </div>
                
                <div class="mt-8">
                    <button type="submit" class="btn-primary w-full">
                        <i class="fas fa-save"></i>
                        <span id="profile-submit-text" data-en="Save Changes" data-ru="Сохранить изменения">Сохранить изменения</span>
                        <span id="profile-loading" class="hidden">
                            <i class="fas fa-spinner spinner"></i> 
                            <span data-en="Saving..." data-ru="Сохранение...">Сохранение...</span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Блок 2: Пароль -->
        <div class="profile-section" id="passwordBlock" data-section="password">
            <h2>
                <i class="fas fa-lock"></i>
                <span data-en="Change Password" data-ru="Смена пароля">Смена пароля</span>
            </h2>
            
            <p class="text-gray-600 mb-6">
                <span data-en="To change your password, enter your current password and new password" data-ru="Для смены пароля введите текущий пароль и новый пароль">Для смены пароля введите текущий пароль и новый пароль</span>
            </p>
            
            <form id="password-form">
                @csrf
                <div class="space-y-6">
                    <div class="form-group">
                        <label class="form-label" for="current_password">
                            <span data-en="Current Password" data-ru="Текущий пароль">Текущий пароль</span>
                        </label>
                        <input type="password" id="current_password" name="current_password" required 
                               class="form-input" 
                               placeholder="Введите текущий пароль"
                               data-ru-placeholder="Введите текущий пароль"
                               data-en-placeholder="Enter current password">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password">
                            <span data-en="New Password" data-ru="Новый пароль">Новый пароль</span>
                        </label>
                        <input type="password" id="password" name="password" required minlength="8" 
                               class="form-input" 
                               placeholder="Введите новый пароль (мин. 8 символов)"
                               data-ru-placeholder="Введите новый пароль (мин. 8 символов)"
                               data-en-placeholder="Enter new password (min. 8 characters)">
                        <p class="text-sm text-gray-500 mt-2">
                            <span data-en="Minimum 8 characters" data-ru="Минимум 8 символов">Минимум 8 символов</span>
                        </p>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">
                            <span data-en="Confirm Password" data-ru="Подтверждение пароля">Подтверждение пароля</span>
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required 
                               class="form-input" 
                               placeholder="Повторите новый пароль"
                               data-ru-placeholder="Повторите новый пароль"
                               data-en-placeholder="Repeat new password">
                    </div>
                </div>
                
                <div class="mt-8">
                    <button type="submit" class="btn-primary w-full">
                        <i class="fas fa-key"></i>
                        <span id="password-submit-text" data-en="Change Password" data-ru="Сменить пароль">Сменить пароль</span>
                        <span id="password-loading" class="hidden">
                            <i class="fas fa-spinner spinner"></i> 
                            <span data-en="Changing Password..." data-ru="Смена пароля...">Смена пароля...</span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </main>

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

    <!-- Кнопка "Якорь" (наверх) -->
    <div class="to-top-button">
        <button id="toTop" class="to-top opacity-0 invisible">
            <i class="fas fa-chevron-up"></i>
        </button>
    </div>

    <!-- ==================== ИСПРАВЛЕННЫЙ ЧАТ-БОТ ==================== -->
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

    <script>
        let currentLanguage = localStorage.getItem('language') || 'ru';
        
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
            if (languageText) {
                languageText.textContent = currentLanguage.toUpperCase();
            }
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
            
            const savedCity = localStorage.getItem('selectedCity');
            if (savedCity) {
                const currentCityElement = document.getElementById('currentCity');
                if (currentCityElement) {
                    currentCityElement.textContent = savedCity;
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (!localStorage.getItem('cookiesAccepted')) {
                setTimeout(() => {
                    const cookieBanner = document.getElementById('cookieBanner');
                    if (cookieBanner) {
                        cookieBanner.classList.add('show');
                    }
                }, 1000);
            }
            
            loadSettings();
            initCitySearch();
            
            // Анимация подпрыгивания для блоков профиля
            const profileSections = document.querySelectorAll('.profile-section');
            
            profileSections.forEach(section => {
                section.addEventListener('click', function(e) {
                    // Игнорируем клики по формам и кнопкам внутри
                    if (e.target.tagName === 'INPUT' || e.target.tagName === 'BUTTON' || e.target.tagName === 'A' || e.target.closest('button') || e.target.closest('a')) {
                        return;
                    }
                    
                    // Убираем выделение у всех секций
                    profileSections.forEach(s => s.classList.remove('selected'));
                    
                    // Добавляем выделение и анимацию текущей секции
                    this.classList.add('selected');
                    this.classList.add('jump-animation');
                    
                    // Убираем класс анимации после завершения
                    setTimeout(() => {
                        this.classList.remove('jump-animation');
                    }, 500);
                });
            });

            // Применяем язык сразу после загрузки DOM
            applyLanguage();
        });

        const languageToggle = document.getElementById('languageToggle');
        if (languageToggle) {
            languageToggle.addEventListener('click', toggleLanguage);
        }

        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', toggleTheme);
        }
        
        // Функция для поиска городов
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
                    document.getElementById('selectedCityText').textContent = selectedCityData.city;
                    document.getElementById('city').value = selectedCityData.city;
                    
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
                document.getElementById('selectedCityText').textContent = savedCity;
            } else {
                currentCity.textContent = 'Краснодар';
            }
        }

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

        window.addEventListener('scroll', function() {
            const toTop = document.getElementById('toTop');
            if (toTop) {
                if (window.pageYOffset > 300) {
                    toTop.classList.remove('opacity-0', 'invisible');
                    toTop.classList.add('visible');
                } else {
                    toTop.classList.remove('visible');
                    toTop.classList.add('opacity-0', 'invisible');
                }
            }
        });

        const toTopButton = document.getElementById('toTop');
        if (toTopButton) {
            toTopButton.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        const acceptCookies = document.getElementById('acceptCookies');
        if (acceptCookies) {
            acceptCookies.addEventListener('click', function() {
                localStorage.setItem('cookiesAccepted', 'true');
                const cookieBanner = document.getElementById('cookieBanner');
                if (cookieBanner) {
                    cookieBanner.classList.remove('show');
                }
            });
        }

        const cancelCookies = document.getElementById('cancelCookies');
        if (cancelCookies) {
            cancelCookies.addEventListener('click', function() {
                const cookieBanner = document.getElementById('cookieBanner');
                if (cookieBanner) {
                    cookieBanner.classList.remove('show');
                }
            });
        }

        // ==================== ИСПРАВЛЕННЫЙ КОД ЧАТ-БОТА ====================
        const chatButton = document.getElementById('chatButton');
        const chatWindow = document.getElementById('chatWindow');
        const closeChat = document.getElementById('closeChat');
        const sendMessage = document.getElementById('sendMessage');
        const chatInput = document.getElementById('chatInput');
        const chatBody = document.getElementById('chatBody');

        if (chatButton) {
            chatButton.addEventListener('click', function() {
                if (chatWindow) {
                    chatWindow.style.display = 'flex';
                }
            });
        }

        if (closeChat) {
            closeChat.addEventListener('click', function() {
                if (chatWindow) {
                    chatWindow.style.display = 'none';
                }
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

        // ==================== ФУНКЦИИ РЕДАКТИРОВАНИЯ ПРОФИЛЯ ====================
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const avatarUpload = document.getElementById('avatar-upload');
            const avatarPreview = document.getElementById('avatar-preview');
            const avatarInitials = document.getElementById('avatar-initials');
            const removeAvatarBtn = document.getElementById('remove-avatar');
            const profileForm = document.getElementById('profile-form');
            const passwordForm = document.getElementById('password-form');
            const cityButton = document.getElementById('cityButton');
            
            // Функция для показа уведомлений
            function showNotification(message, type = 'info') {
                const alertContainer = document.getElementById('profileAlert');
                const alert = document.createElement('div');
                alert.className = `alert alert-${type}`;
                alert.innerHTML = `
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                    <button class="ml-auto text-lg hover:opacity-70" onclick="this.parentElement.remove()">&times;</button>
                `;
                
                alertContainer.innerHTML = '';
                alertContainer.appendChild(alert);
                
                setTimeout(() => {
                    if (alert.parentElement) {
                        alert.remove();
                    }
                }, 5000);
            }
            
            // Загрузка аватара из файла
            if (avatarUpload) {
                avatarUpload.addEventListener('change', async function(e) {
                    if (!this.files || !this.files[0]) return;
                    
                    const file = this.files[0];
                    
                    // Проверка размера (2MB max)
                    if (file.size > 2 * 1024 * 1024) {
                        showNotification('Файл слишком большой. Максимальный размер 2MB.', 'error');
                        this.value = '';
                        return;
                    }
                    
                    // Проверка типа
                    const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    if (!validTypes.includes(file.type)) {
                        showNotification('Неверный формат файла. Допустимы JPG, PNG, GIF, WebP.', 'error');
                        this.value = '';
                        return;
                    }
                    
                    // Показываем превью
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (avatarPreview) {
                            avatarPreview.src = e.target.result;
                        } else if (avatarInitials) {
                            const img = document.createElement('img');
                            img.id = 'avatar-preview';
                            img.src = e.target.result;
                            img.className = 'avatar-img';
                            img.alt = 'Аватар пользователя';
                            avatarInitials.parentNode.replaceChild(img, avatarInitials);
                        }
                    };
                    reader.readAsDataURL(file);
                    
                    // Отправляем на сервер
                    try {
                        await uploadAvatar(file);
                    } catch (error) {
                        console.error('Ошибка загрузки аватара:', error);
                        showNotification('Ошибка при загрузке аватара. Пожалуйста, попробуйте снова.', 'error');
                    }
                });
            }
            
async function uploadAvatar(file) {
    const formData = new FormData();
    formData.append('avatar', file);
    formData.append('_token', csrfToken);
    
    try {
        showNotification('Загрузка аватара...', 'info');
        
        const response = await fetch('{{ route("profile.avatar.update") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Обновляем аватар в профиле
            const avatarPreview = document.getElementById('avatar-preview');
            const avatarInitials = document.getElementById('avatar-initials');
            
            if (avatarPreview) {
                avatarPreview.src = data.avatar_url + '?t=' + Date.now();
                avatarPreview.style.display = 'block';
                if (avatarInitials) {
                    avatarInitials.style.display = 'none';
                }
            } else if (avatarInitials) {
                const img = document.createElement('img');
                img.id = 'avatar-preview';
                img.src = data.avatar_url + '?t=' + Date.now();
                img.className = 'avatar-img';
                img.alt = '{{ $user->name }}';
                avatarInitials.parentNode.replaceChild(img, avatarInitials);
            }
            
            // Обновляем аватар в header
            const headerAvatar = document.getElementById('user-avatar-header');
            const headerInitials = document.getElementById('user-initials-header');
            
            if (headerAvatar) {
                headerAvatar.src = data.avatar_url + '?t=' + Date.now();
                headerAvatar.style.display = 'block';
                if (headerInitials) {
                    headerInitials.style.display = 'none';
                }
            } else if (headerInitials) {
                const img = document.createElement('img');
                img.id = 'user-avatar-header';
                img.src = data.avatar_url + '?t=' + Date.now();
                img.className = 'w-10 h-10 rounded-full object-cover border-2 border-blue-500';
                img.alt = '{{ Auth::user()->name }}';
                headerInitials.parentNode.replaceChild(img, headerInitials);
            }
            
            showNotification('Аватар успешно обновлен!', 'success');
            
        } else {
            showNotification(data.message || 'Ошибка при загрузке аватара', 'error');
        }
    } catch (error) {
        console.error('Ошибка загрузки аватара:', error);
        showNotification('Ошибка при загрузке файла', 'error');
    }
}
            
            // Функция обновления аватара в header
            function updateHeaderAvatar(avatarUrl, userName) {
                const headerAvatarContainer = document.querySelector('.relative .relative'); // Контейнер аватара в header
                if (!headerAvatarContainer) return;
                
                const existingImg = headerAvatarContainer.querySelector('img');
                const existingInitials = headerAvatarContainer.querySelector('#user-initials-header');
                
                if (avatarUrl) {
                    if (existingImg) {
                        // Обновляем существующее изображение
                        existingImg.src = avatarUrl;
                    } else if (existingInitials) {
                        // Заменяем инициалы на изображение
                        const img = document.createElement('img');
                        img.id = 'user-avatar-header';
                        img.src = avatarUrl;
                        img.className = 'w-10 h-10 rounded-full object-cover border-2 border-blue-500';
                        img.alt = userName;
                        existingInitials.parentNode.replaceChild(img, existingInitials);
                    }
                } else {
                    // Возвращаемся к инициалам
                    if (existingImg) {
                        const initialsDiv = document.createElement('div');
                        initialsDiv.id = 'user-initials-header';
                        initialsDiv.className = 'w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-lg border-2 border-blue-500';
                        initialsDiv.textContent = userName.charAt(0).toUpperCase();
                        existingImg.parentNode.replaceChild(initialsDiv, existingImg);
                    }
                }
            }
            
            // Удаление аватара
            if (removeAvatarBtn) {
                removeAvatarBtn.addEventListener('click', async function() {
                    if (!confirm('Вы уверены, что хотите удалить аватар?')) return;
                    
                    try {
                        const response = await fetch('{{ route("profile.avatar.remove") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                        
                        if (!response.ok) {
                            throw new Error('Ошибка сервера');
                        }
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            // Возвращаем инициалы
                            const avatarPreview = document.getElementById('avatar-preview');
                            const avatarInitials = document.getElementById('avatar-initials');
                            
                            if (avatarPreview && avatarInitials) {
                                avatarPreview.style.display = 'none';
                                avatarInitials.style.display = 'flex';
                                avatarInitials.textContent = '{{ strtoupper(substr($user->name, 0, 1)) }}';
                            }
                            
                            // Обновляем header
                            updateHeaderAvatar(null, '{{ Auth::user()->name }}');
                            
                            showNotification('Аватар успешно удален!', 'success');
                        } else {
                            showNotification(data.message || 'Ошибка при удалении аватара', 'error');
                        }
                    } catch (error) {
                        console.error('Ошибка:', error);
                        showNotification('Ошибка при удалении аватара', 'error');
                    }
                });
            }
            
            // Клик по аватару для загрузки
            document.addEventListener('click', function(e) {
                if (e.target.closest('.avatar-img-container')) {
                    avatarUpload.click();
                }
            });
            
            // Форма профиля
            if (profileForm) {
                profileForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const submitText = document.getElementById('profile-submit-text');
                    const loading = document.getElementById('profile-loading');
                    
                    // Показываем загрузку
                    submitText.classList.add('hidden');
                    loading.classList.remove('hidden');
                    submitBtn.disabled = true;
                    
                    try {
                        const formData = new FormData(this);
                        
                        const response = await fetch('{{ route("profile.update") }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                        
                        if (!response.ok) {
                            const errorData = await response.json().catch(() => ({}));
                            throw new Error(errorData.message || `Ошибка сервера: ${response.status}`);
                        }
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            // Обновляем имя в header
                            const userNameHeader = document.getElementById('user-name-header');
                            const userNameDropdown = document.getElementById('user-name-dropdown');
                            if (userNameHeader) userNameHeader.textContent = data.user.name;
                            if (userNameDropdown) userNameDropdown.textContent = data.user.name;
                            
                            // Обновляем email в dropdown
                            const userEmailDropdown = document.getElementById('user-email-dropdown');
                            if (userEmailDropdown) userEmailDropdown.textContent = data.user.email;
                            
                            // Обновляем инициалы если аватар не установлен
                            const avatarInitials = document.getElementById('avatar-initials');
                            if (avatarInitials && !avatarInitials.querySelector('img')) {
                                avatarInitials.textContent = data.user.name.charAt(0).toUpperCase();
                            }
                            
                            showNotification('Профиль успешно обновлен!', 'success');
                        } else {
                            showNotification(data.message || 'Ошибка при обновлении профиля', 'error');
                        }
                    } catch (error) {
                        console.error('Ошибка:', error);
                        showNotification(error.message || 'Ошибка при обновлении профиля', 'error');
                    } finally {
                        // Скрываем загрузку
                        submitText.classList.remove('hidden');
                        loading.classList.add('hidden');
                        submitBtn.disabled = false;
                    }
                });
            }
            
            // Форма пароля
            if (passwordForm) {
                passwordForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const submitText = document.getElementById('password-submit-text');
                    const loading = document.getElementById('password-loading');
                    
                    // Проверка совпадения паролей
                    const password = document.getElementById('password').value;
                    const confirmPassword = document.getElementById('password_confirmation').value;
                    
                    if (password !== confirmPassword) {
                        showNotification('Пароли не совпадают', 'error');
                        return;
                    }
                    
                    // Показываем загрузку
                    submitText.classList.add('hidden');
                    loading.classList.remove('hidden');
                    submitBtn.disabled = true;
                    
                    try {
                        const formData = new FormData(this);
                        
                        const response = await fetch('{{ route("profile.password.update") }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        });
                        
                        if (!response.ok) {
                            const errorData = await response.json().catch(() => ({}));
                            throw new Error(errorData.message || `Ошибка сервера: ${response.status}`);
                        }
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            showNotification('Пароль успешно изменен!', 'success');
                            this.reset();
                        } else {
                            showNotification(data.message || 'Ошибка при смене пароля', 'error');
                        }
                    } catch (error) {
                        console.error('Ошибка:', error);
                        showNotification(error.message || 'Ошибка при смене пароля', 'error');
                    } finally {
                        // Скрываем загрузку
                        submitText.classList.remove('hidden');
                        loading.classList.add('hidden');
                        submitBtn.disabled = false;
                    }
                });
            }
            
            // Обработка выбора города
            if (cityButton) {
                cityButton.addEventListener('click', function() {
                    const cityModal = document.getElementById('cityModal');
                    const cityInput = document.getElementById('cityInput');
                    
                    if (cityModal && cityInput) {
                        cityModal.style.display = 'flex';
                        cityInput.focus();
                    }
                });
            }
        });
    </script>
</body>
</html>