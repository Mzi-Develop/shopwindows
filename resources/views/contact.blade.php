<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-ru="Контакты - Оконный завод WinPro" data-en="Contacts - WinPro Window Factory">Контакты - Оконный завод WinPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="/js/cities.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Стили из политики конфиденциальности, которые нужно добавить в контакты */

/* Переменные для профиля */
:root:not(.dark) {
    --profile-bg: #ffffff;
    --profile-border: #e5e7eb;
    --profile-text: #1f2937;
    --profile-text-secondary: #6b7280;

    --profile-bg: #ffffff;
            --profile-border: #e5e7eb;
            --profile-text: #1f2937;
            --profile-text-secondary: #6b7280;
            --dropdown-bg: #ffffff;
            --dropdown-text: #374151;
            --dropdown-hover: #f3f4f6;
            --dropdown-divider: #e5e7eb;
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
.dark {
    --profile-bg: #1f2937;
    --profile-border: #4b5563;
    --profile-text: #f9fafb;
    --profile-text-secondary: #d1d5db;

    --profile-bg: #1f2937;
            --profile-border: #4b5563;
            --profile-text: #f9fafb;
            --profile-text-secondary: #d1d5db;
            --dropdown-bg: #374151;
            --dropdown-text: #e5e7eb;
            --dropdown-hover: #4b5563;
            --dropdown-divider: #4b5563;
}

/* Стили профиля с использованием переменных */
.profile-menu {
    background-color: var(--profile-bg) !important;
    border-color: var(--profile-border) !important;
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
    color: var(--profile-text-secondary) !important;
}

.profile-menu-item:hover {
    background-color: var(--bg-tertiary) !important;
    color: var(--profile-text) !important;
}

/* Исправление Alpine.js меню профиля */
[class*="dark:bg-gray-800"] {
    background-color: var(--profile-bg) !important;
}

[class*="dark:text-gray-100"] {
    color: var(--profile-text) !important;
}

[class*="dark:text-gray-300"] {
    color: var(--profile-text-secondary) !important;
}

[class*="dark:hover:bg-gray-700"]:hover {
    background-color: var(--bg-tertiary) !important;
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

/* Стили для dropdown */
.dropdown-profile {
    min-width: 200px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: white;
    z-index: 1000;
}

.dropdown-item {
    padding: 12px 20px;
    display: flex;
    align-items: center;
    transition: all 0.2s;
    color: #4b5563;
    font-weight: 500;
}

.dropdown-item:hover {
    background: #f3f4f6;
    color: #1f2937;
    transform: translateX(3px);
}

/* Аватар */
.avatar-container {
    position: relative;
    display: inline-block;
}

.avatar-upload {
    position: absolute;
    bottom: -5px;
    right: -5px;
    width: 24px;
    height: 24px;
    background: #3b82f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    cursor: pointer;
    transition: all 0.2s;
    border: 2px solid white;
}

.avatar-upload:hover {
    background: #2563eb;
    transform: scale(1.1);
}

.avatar-upload input[type="file"] {
    display: none;
}

/* Стили для аватара с обводкой */
.avatar-border {
    border: 3px solid transparent;
    background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, #3b82f6, #8b5cf6) border-box;
}

/* Темная тема для dropdown */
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

/* Явные стили для красного цвета в темной теме */
.dark .text-red-600 {
    color: #f87171 !important;
}

.dark .text-red-400 {
    color: #f87171 !important;
}

.dark .hover\:text-red-700:hover {
    color: #ef4444 !important;
}

/* Стили для светлой темы профиля */
body:not(.dark) .profile-header {
    background-color: #ffffff;
    border-color: #e5e7eb;
}

body:not(.dark) .profile-menu {
    background-color: #ffffff;
    border-color: #e5e7eb;
}

body:not(.dark) .profile-menu-item {
    color: #4b5563;
}

body:not(.dark) .profile-menu-item:hover {
    background-color: #f3f4f6;
    color: #1f2937;
}

body:not(.dark) .profile-name {
    color: #1f2937;
}

body:not(.dark) .profile-email {
    color: #6b7280;
}

/* Темная тема для профиля */
.dark .profile-header {
    background-color: var(--bg-primary);
    border-color: var(--border-color);
}

.dark .profile-menu {
    background-color: var(--bg-primary);
    border-color: var(--border-color);
}

.dark .profile-menu-item {
    color: var(--text-secondary);
}

.dark .profile-menu-item:hover {
    background-color: var(--bg-tertiary);
    color: var(--text-primary);
}

.dark .profile-name {
    color: var(--text-primary);
}

.dark .profile-email {
    color: var(--text-secondary);
}

/* Дополнительные стили для кнопки выхода */
button.text-red-600.dark\:text-red-400 {
    transition: color 0.3s ease;
}

button.text-red-600.dark\:text-red-400:hover {
    color: #ef4444 !important;
}

/* Для светлой темы - оставляем стандартный красный */
button.text-red-600 {
    color: #dc2626 !important;
}

button.text-red-600:hover {
    color: #b91c1c !important;
}
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f9fafb;
            --bg-tertiary: #f3f4f6;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --text-accent: #3b82f6;
            --border-color: #e5e7eb;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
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
        }

        .dark nav a {
            color: var(--text-primary) !important;
        }

        .dark nav a:hover {
            color: var(--text-accent) !important;
        }
        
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

        .bg-white {
            background-color: var(--bg-primary) !important;
        }

        .bg-gray-50 {
            background-color: var(--bg-secondary) !important;
        }

        .bg-gray-100 {
            background-color: var(--bg-tertiary) !important;
        }

        .text-gray-900 {
            color: var(--text-primary) !important;
        }

        .text-gray-600, .text-gray-700 {
            color: var(--text-secondary) !important;
        }

        .border-gray-200, .border-gray-300 {
            border-color: var(--border-color) !important;
        }

        .shadow-lg {
            box-shadow: var(--shadow) !important;
        }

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

        #yandex-map iframe {
            border: none;
            border-radius: 12px;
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
        /* Стили для выпадающего меню профиля в темной теме */
.dark .dropdown-item {
    color: var(--text-secondary) !important;
}

.dark .dropdown-item:hover {
    background: var(--bg-tertiary) !important;
    color: var(--text-primary) !important;
}

/* Стили для ссылок в выпадающем меню в темной теме */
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

/* Стили для разделительной линии */
.dark .border-gray-200 {
    border-color: var(--border-color) !important;
}

.dark .border-gray-700 {
    border-color: var(--border-color) !important;
}

/* Стили для текста в меню профиля */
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

/* Стили для контейнера меню профиля в темной теме */
.dark .bg-white {
    background-color: var(--bg-primary) !important;
}

.dark .border {
    border-color: var(--border-color) !important;
}

/* Стили для страницы политики конфиденциальности в темной теме */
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

/* Стили для ссылок в темной теме */
.dark a.text-blue-600 {
    color: var(--text-accent) !important;
}

.dark a.text-blue-600:hover {
    color: #93c5fd !important;
}
.profile-header {
            background-color: #ffffff;
            border-color: #e5e7eb;
        }
        
        .profile-menu {
            background-color: #ffffff;
            border-color: #e5e7eb;
        }
        
        .profile-menu-item {
            color: #4b5563;
        }
        
        .profile-menu-item:hover {
            background-color: #f3f4f6;
            color: #1f2937;
        }
        
        .profile-name {
            color: #1f2937;
        }
        
        .profile-email {
            color: #6b7280;
        }
        
        .dark .profile-header {
            background-color: var(--bg-primary);
            border-color: var(--border-color);
        }
        
        .dark .profile-menu {
            background-color: var(--bg-primary);
            border-color: var(--border-color);
        }
        
        .dark .profile-menu-item {
            color: var(--text-secondary);
        }
        
        .dark .profile-menu-item:hover {
            background-color: var(--bg-tertiary);
            color: var(--text-primary);
        }
        
        .dark .profile-name {
            color: var(--text-primary);
        }
        
        .dark .profile-email {
            color: var(--text-secondary);
        }
        button.text-red-600.dark\:text-red-400:hover {
    color: #ef4444 !important;
}

/* Для светлой темы - оставляем стандартный красный */
button.text-red-600 {
    color: #dc2626 !important;
}

button.text-red-600:hover {
    color: #b91c1c !important;
}

/* Стили для единого блока карты и информации (как в доставке) */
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

/* Градиентный блок как в доставке */
.bg-gradient-to-br.from-blue-50.to-white {
    background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%);
    position: relative;
}

.dark .bg-gradient-to-br.from-blue-50.to-white {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), var(--bg-primary));
}

.dark .bg-gradient-to-br.from-blue-50.to-white .text-gray-700 {
    color: #e5e7eb !important;
}

.bg-gradient-to-br.from-blue-50.to-white .text-gray-700 {
    color: #374151 !important;
}
    </style>
</head>
<body class="bg-gray-50">
    <div id="flashMessage" class="flash-message">
        <i class="fas fa-check-circle text-2xl"></i>
        <div>
            <div class="font-bold text-lg" id="flashTitle">Спасибо за обратную связь!</div>
            <div id="flashText">Сотрудник свяжется с вами в течение 15 минут</div>
        </div>
    </div>
    
    <div class="cookie-banner" id="cookieBanner">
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

    <main class="min-h-screen">

        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold text-center mb-16 text-gray-900" data-en="Contacts" data-ru="Контакты">Контакты</h1>    
                
                <!-- Единый блок для карты и информации (как в доставке) -->
                <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl p-8 shadow-lg hover-lift mb-12">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                        <div>
                            <h2 class="text-2xl font-bold mb-6 text-gray-900" data-en="Contact Information" data-ru="Контактная информация">Контактная информация</h2>
                            
                            <div class="space-y-6">
                                <div class="flex items-start">
                                    <div class="bg-blue-100 p-3 rounded-lg mr-4">
                                        <i class="fas fa-phone text-blue-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold mb-1" data-en="Phone" data-ru="Телефон">Телефон</h3>
                                        <p class="text-gray-700">+7(989) 850-50-50</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="bg-blue-100 p-3 rounded-lg mr-4">
                                        <i class="fas fa-envelope text-blue-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold mb-1" data-en="Email" data-ru="Электронная почта">Электронная почта</h3>
                                        <p class="text-gray-700">okna.zavod.winpro@gmail.com</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="bg-blue-100 p-3 rounded-lg mr-4">
                                        <i class="fas fa-clock text-blue-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold mb-1" data-en="Working Hours" data-ru="Время работы">Время работы</h3>
                                        <p class="text-gray-700" data-en="Daily from 9:00 to 20:00" data-ru="Ежедневно с 9:00 до 20:00">Ежедневно с 9:00 до 20:00</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <div class="bg-blue-100 p-3 rounded-lg mr-4">
                                        <i class="fas fa-map-marker-alt text-blue-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold mb-1" data-en="Address" data-ru="Адрес">Адрес</h3>
                                        <p class="text-gray-700" data-en="Belorechensk, Chehova St.50" data-ru="г. Белореченск, ул. Чехова 50">г. Белореченск, ул. Чехова 50</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-8">
                                <h3 class="text-lg font-semibold mb-4" data-en="We are in social networks" data-ru="Мы в соцсетях">Мы в соцсетях</h3>
                                <div class="flex space-x-4">
                                    <a href="#" class="text-blue-600 hover:text-blue-800 transition duration-300">
                                        <i class="fab fa-vk text-2xl"></i>
                                    </a>
                                    <a href="#" class="text-blue-600 hover:text-blue-800 transition duration-300">
                                        <i class="fab fa-telegram text-2xl"></i>
                                    </a>
                                    <a href="#" class="text-blue-600 hover:text-blue-800 transition duration-300">
                                        <i class="fab fa-whatsapp text-2xl"></i>
                                    </a>
                                    <a href="#" class="text-blue-600 hover:text-blue-800 transition duration-300">
                                        <i class="fab fa-youtube text-2xl"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="yandex-map-container">
                            <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A876a2221fd693e3bbc6f9dcdffbe77a840b68a597d344321330ec88397a75671&amp;width=100%&amp;height=100%&amp;lang=ru_RU&amp;scroll=true"></script>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Our Team" data-ru="Наша команда">Наша команда</h2>
                <p class="text-xl text-center text-gray-600 mb-16" data-en="Professional team ready to help you" data-ru="Профессиональная команда, готовая помочь вам">Профессиональная команда, готовая помочь вам</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="employee-card hover-lift" style="background-image: url('/images/employees/employee.jpg')">
                        <div class="employee-content">
                            <h3 class="text-2xl font-bold mb-2" data-ru="Иванов Иван Иванович" data-en="Ivanov Ivan Ivanovich">Иванов Иван Иванович</h3>
                            <p class="text-blue-200 mb-4" data-ru="Генеральный директор" data-en="General Director">Генеральный директор</p>
                            <p class="text-white font-semibold mb-4">+7(996) 276-54-34</p>
                            <button class="contact-button" onclick="openContactModal('Иванов Иван Иванович', 'Генеральный директор')">
                                <span data-en="Contact" data-ru="Связаться">Связаться</span>
                            </button>
                        </div>
                    </div>

                    <div class="employee-card hover-lift" style="background-image: url('/images/employees/employee.jpg')">
                        <div class="employee-content">
                            <h3 class="text-2xl font-bold mb-2" data-ru="Петров Петр Петрович" data-en="Petrov Petr Petrovich">Петров Петр Петрович</h3>
                            <p class="text-blue-200 mb-2" data-ru="Коммерческий директор" data-en="Commercial Director">Коммерческий директор</p>
                            <p class="text-white font-semibold mb-4">+7(995) 003-60-03</p>
                            <button class="contact-button" onclick="openContactModal('Петров Петр Петрович', 'Коммерческий директор', '+7(995) 003-60-03')">
                                <span data-en="Contact" data-ru="Связаться">Связаться</span>
                            </button>
                        </div>
                    </div>

                    <div class="employee-card hover-lift" style="background-image: url('/images/employees/employee.jpg')">
                        <div class="employee-content">
                            <h3 class="text-2xl font-bold mb-2" data-ru="Сидоров Сидор Сидорович" data-en="Sidorov Sidor Sidorovich">Сидоров Сидор Сидорович</h3>
                            <p class="text-blue-200 mb-4" data-ru="Заместитель генерального директора по производству" data-en="Deputy General Director for Production">Заместитель генерального директора по производству</p>
                            <p class="text-white font-semibold mb-4">+7(996) 312-09-67</p>
                            <button class="contact-button" onclick="openContactModal('Сидоров Сидор Сидорович', 'Заместитель генерального директора по производству')">
                                <span data-en="Contact" data-ru="Связаться">Связаться</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-bold text-center mb-16 text-gray-900" data-en="Company Details" data-ru="Реквизиты компании">Реквизиты компании</h2>
                
                <div class="bg-gray-50 rounded-2xl p-8 max-w-4xl mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h3 class="text-2xl font-bold mb-6 text-gray-900" data-en="Legal Information" data-ru="Юридическая информация">Юридическая информация</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <p class="font-semibold text-gray-700" data-en="Full legal name:" data-ru="Полное юридическое название:">Полное юридическое название:</p>
                                    <p class="text-gray-600" data-en="LIMITED LIABILITY COMPANY «WINPRO»"data-ru="ОБЩЕСТВО С ОГРАНИЧЕННОЙ ОТВЕТСТВЕННОСТЬЮ «WINPRO»"></p>
                                </div>
                                
                                <div>
                                    <p class="font-semibold text-gray-700" data-en="Leader:" data-ru="Руководитель:">Руководитель:</p>
                                    <p class="text-gray-600" data-en="GENERAL MANAGER-IVANOV IVAN IVANOVICH"data-ru="ГЕНЕРАЛЬНЫЙ ДИРЕКТОР-ИВАНОВ ИВАН ИВАНОВИЧ"></p>
                                </div>
                                
                                <div>
                                    <p class="font-semibold text-gray-700"data-en="INN/CHECKPOINT:"data-ru="ИНН / КПП:"></p>
                                    <p class="text-gray-600">2311347993 / 231010001</p>
                                </div>
                                
                                <div>
                                    <p class="font-semibold text-gray-700">Р/с:</p>
                                    <p class="text-gray-600">40702810526020014650 «WINPRO»</p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-2xl font-bold mb-6 text-gray-900" data-en="Documents" data-ru="Документы">Документы</h3>
                            
                            <div class="bg-white rounded-xl p-6 border border-gray-200">
                                <div class="flex items-center mb-4">
                                    <i class="fas fa-file-pdf text-red-500 text-2xl mr-3"></i>
                                    <div>
                                        <p class="font-semibold text-gray-700"data-en="Limited liability company «WINPRO»"data-ru="Общество с ограниченной ответственностью «WINPRO»"></p>
                                        <p class="text-gray-500 text-sm"data-en="PDF document" data-ru="PDF документ"></p>
                                    </div>
                                </div>
                                <button class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                                    <span data-en="Download" data-ru="Скачать">Скачать</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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

    <div class="to-top-button">
        <button id="toTop" class="to-top opacity-0 invisible">
            <i class="fas fa-chevron-up"></i>
        </button>
    </div>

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

        function closeContactModal() {
            const modal = document.getElementById('contactModal');
            modal.classList.remove('active');
            
            document.body.style.overflow = 'auto';
            
            setTimeout(() => {
                document.getElementById('contactForm').reset();
            }, 300);
        }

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

        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contactForm');
            const sendContactButton = document.getElementById('sendContact');
            const closeModalButton = document.getElementById('closeModal');
            const modalOverlay = document.getElementById('contactModal');

            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const contactName = document.getElementById('contactName').value;
                    const contactPhone = document.getElementById('contactPhone').value;
                    const contactMessage = document.getElementById('contactMessage').value;
                    
                    if (!contactName || !contactPhone) {
                        alert(currentLanguage === 'ru' ? 'Пожалуйста, заполните обязательные поля' : 'Please fill in required fields');
                        return;
                    }
                    
                    sendContactButton.classList.add('loading');
                    sendContactButton.disabled = true;
                    
                    setTimeout(() => {

                        closeContactModal();
                        
                        sendContactButton.classList.remove('loading');
                        sendContactButton.disabled = false;
                        
                        showFlashMessage();
                    }, 1500);
                });
            }

            if (closeModalButton) {
                closeModalButton.addEventListener('click', closeContactModal);
            }

            if (modalOverlay) {
                modalOverlay.addEventListener('click', function(e) {
                    if (e.target === modalOverlay) {
                        closeContactModal();
                    }
                });
            }

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeContactModal();
                }
            });
        });

        document.querySelectorAll('.contact-button').forEach(button => {
            button.addEventListener('click', function() {

                this.classList.add('ripple');
                setTimeout(() => {
                    this.classList.remove('ripple');
                }, 600);
            });
        });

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
            
            // Обновляем язык кнопок и других элементов
            updateLanguageButton();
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

            const currentDate = new Date();
            const formattedDate = currentDate.toLocaleDateString('ru-RU', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
            const currentDateElement = document.getElementById('currentDate');
            if (currentDateElement) {
                currentDateElement.textContent = formattedDate;
            }
        }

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
                    toTop.classList.add('opacity-100', 'visible');
                } else {
                    toTop.classList.remove('opacity-100', 'visible');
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
        });

        const languageToggle = document.getElementById('languageToggle');
        if (languageToggle) {
            languageToggle.addEventListener('click', toggleLanguage);
        }

        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', toggleTheme);
        }
    </script>
</body>
</html>