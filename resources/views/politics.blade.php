<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-ru="Политика конфиденциальности - Оконный завод WinPro" data-en="Privacy Policy - WinPro Window Factory">Политика конфиденциальности - Оконный завод WinPro</title>
    <link rel="shortcut icon" href="/images/icons/favicon.ico" type="image/x-icon">
    <link rel="icon" href="/images/icons/favicon.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="/js/cities.js"></script>
    <style>
        :root:not(.dark) {
    --profile-bg: #ffffff;
    --profile-border: #e5e7eb;
    --profile-text: #1f2937;
    --profile-text-secondary: #6b7280;
}

.dark {
    --profile-bg: #1f2937;
    --profile-border: #4b5563;
    --profile-text: #f9fafb;
    --profile-text-secondary: #d1d5db;
}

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

/* Исправьте Alpine.js меню профиля */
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
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f9fafb;
            --bg-tertiary: #f3f4f6;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --text-accent: #3b82f6;
            --border-color: #e5e7eb;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);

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

            --profile-bg: #1f2937;
            --profile-border: #4b5563;
            --profile-text: #f9fafb;
            --profile-text-secondary: #d1d5db;
            --dropdown-bg: #374151;
            --dropdown-text: #e5e7eb;
            --dropdown-hover: #4b5563;
            --dropdown-divider: #4b5563;
        }

        .dark nav a {
            color: var(--text-primary) !important;
        }
        .dark nav a:hover {
            color: var(--text-accent) !important;
        }

        .dark input, .dark select, .dark textarea {
            background: var(--bg-secondary);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        .dark input:focus, .dark select:focus, .dark textarea:focus {
            border-color: var(--text-accent);
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1);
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

        .dark .bg-white.rounded-2xl {
            background-color: var(--bg-secondary) !important;
            border-color: var(--border-color) !important;
        }

        .dark .bg-white.rounded-2xl:hover {
            background-color: var(--bg-tertiary) !important;
            transform: translateY(-2px);
        }

        .dark .hover\:bg-gray-50:hover {
            background-color: var(--bg-tertiary) !important;
        }

        .dark .text-gray-600.faq-answer {
            color: var(--text-secondary) !important;
        }

        .dark .text-gray-600.faq-answer p,
        .dark .text-gray-600.faq-answer ul,
        .dark .text-gray-600.faq-answer li {
            color: var(--text-secondary) !important;
        }

        .dark .text-xl.font-semibold {
            color: var(--text-primary) !important;
        }

        .dark .text-gray-500.text-2xl {
            color: var(--text-secondary) !important;
        }

        .dark .text-gray-500.text-2xl:hover {
            color: var(--text-accent) !important;
        }

        .dark .border-gray-200 {
            border-color: var(--border-color) !important;
        }

        .prose ul {
            list-style-type: disc;
            margin-left: 1.5rem;
            margin-bottom: 1rem;
        }

        .prose li {
            margin-bottom: 0.5rem;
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
        
        /* Исправленные цвета для светлой темы */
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
 .consent-section {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px;
            margin-top: 32px;
            background: var(--bg-secondary);
        }

        .consent-checkbox {
            display: flex;
            align-items: flex-start;
            margin-bottom: 16px;
            cursor: pointer;
        }

        .consent-checkbox input {
            margin-top: 4px;
            margin-right: 12px;
            cursor: pointer;
        }

        .consent-label {
            font-size: 16px;
            color: var(--text-primary);
            line-height: 1.5;
        }

        .consent-subtext {
            font-size: 14px;
            color: var(--text-secondary);
            margin-top: 4px;
            display: block;
        }

        .consent-buttons {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .success-message {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 16px;
            border-radius: 8px;
            display: none;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
        }

        .success-message.show {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            border-radius: 50%;
            font-weight: bold;
            margin-right: 12px;
            font-size: 14px;
        }

        .policy-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: var(--bg-secondary);
            border-radius: 8px;
            overflow: hidden;
        }

        .policy-table th,
        .policy-table td {
            padding: 16px;
            text-align: left;
            border: 1px solid var(--border-color);
        }

        .policy-table th {
            background: var(--bg-tertiary);
            font-weight: 600;
            color: var(--text-primary);
        }

        .policy-table td {
            color: var(--text-secondary);
        }


    </style>
</head>
<body class="bg-gray-50">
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

<main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="rounded-2xl shadow-lg p-8 hover-lift">
            <h1 class="text-4xl font-bold text-gray-900 mb-8 text-center" data-en="Privacy Policy" data-ru="Политика конфиденциальности">Политика конфиденциальности</h1>
            
            <div class="prose prose-lg max-w-none">
                <p class="text-gray-600 mb-6 no-translate" data-en="Last updated: " data-ru="Последнее обновление: ">
    Последнее обновление: <strong>20.12.2024</strong>
</p>

                <div class="policy-content">
    <p data-ru="Настоящая Политика конфиденциальности персональной информации (далее – Политика) разработана в целях соблюдения требований статьи 18.1 Федерального закона от 27.07.2006 № 152-ФЗ «О персональных данных» и регулирует правоотношения по обработке персональной информации между Пользователем сайта https://okna-winpro.ru/ (далее – Сайт) сети «Интернет» и Администрацией сайта."
       data-en="This Privacy Policy of personal information (hereinafter referred to as the Policy) is developed to comply with the requirements of Article 18.1 of the Federal Law of July 27, 2006 No. 152-FZ 'On Personal Data' and governs the legal relations for the processing of personal information between the User of the website https://okna-winpro.ru/ (hereinafter referred to as the Site) of the 'Internet' network and the Site Administration.">
        Настоящая Политика конфиденциальности персональной информации (далее – Политика) разработана в целях соблюдения требований статьи 18.1 Федерального закона от 27.07.2006 № 152-ФЗ «О персональных данных» и регулирует правоотношения по обработке персональной информации между Пользователем сайта https://okna-winpro.ru/ (далее – Сайт) сети «Интернет» и Администрацией сайта.
    </p>
    
    <p data-ru="Использование Сайта означает безоговорочное согласие Пользователя с настоящей Политикой и указанными в ней условиями обработки его персональной информации. В случае несогласия с этими условиями Пользователь должен воздержаться от использования Сайта."
       data-en="Use of the Site implies unconditional acceptance of this Policy and the terms of processing of personal information specified therein. In case of disagreement with these terms, the User must refrain from using the Site.">
        Использование Сайта означает безоговорочное согласие Пользователя с настоящей Политикой и указанными в ней условиями обработки его персональной информации. В случае несогласия с этими условиями Пользователь должен воздержаться от использования Сайта.
    </p>
    
    <h2 data-ru="1. ОБЩИЕ ПОЛОЖЕНИЯ" data-en="1. GENERAL PROVISIONS">1. ОБЩИЕ ПОЛОЖЕНИЯ</h2>
    
    <p data-ru="1.1. Основные понятия, используемые в Политике:"
       data-en="1.1. Basic concepts used in the Policy:">
        1.1. Основные понятия, используемые в Политике:
    </p>
    
    <p data-ru="1.1.1. «Администрация сайта» – Общество с ограниченной ответственностью «Оконный завод WinPro» (ОГРН 1232300020490, ИНН 2311347993, КПП 231101001, адрес: 350039, Краснодарский край, г.о. город Краснодар, г. Краснодар, ул. им. Калинина, д. 1, помещ. 25)."
       data-en="1.1.1. 'Site Administration' – Limited Liability Company 'WinPro Window Factory' (PSRN 1232300020490, TIN 2311347993, TRC 231101001, address: 350039, Krasnodar Krai, Krasnodar, Kalinina str., 1, room 25).">
        1.1.1. «Администрация сайта» – Общество с ограниченной ответственностью «Оконный завод WinPro» (ОГРН 1232300020490, ИНН 2311347993, КПП 231101001, адрес: 350039, Краснодарский край, г.о. город Краснодар, г. Краснодар, ул. им. Калинина, д. 1, помещ. 25).
    </p>
    
    <p data-ru="1.1.2. «Персональная информация» Пользователя. Персональная информация, которую Пользователь предоставляет о себе самостоятельно в процессе использования Сайта, включая персональные данные Пользователя. Обязательная для предоставления информация помечена специальным образом. Иная информация предоставляется Пользователем на его усмотрение. В число персональных данных Пользователя входят данные, которые Пользователь может предоставить о себе: фамилия, имя, отчество; номер телефона; адрес электронной почты; сведения, собираемые посредством метрических программ; иная информация, указываемая самостоятельно Пользователем на Сайте. Данные, которые автоматически передаются сервисам Сайта в процессе их использования с помощью установленного на устройстве Пользователя программного обеспечения, в том числе IP-адрес, данные файлов cookie, информация о браузере Пользователя (или иной программе, с помощью которой осуществляется доступ к сервисам), технические характеристики оборудования и программного обеспечения, используемых Пользователем, дата и время доступа к сервисам, адреса запрашиваемых страниц и иная подобная информация. Пользователь соглашается на использование и обработку его персональной информации системой аналитики Яндекс.Метрика."
       data-en="1.1.2. 'Personal Information' of the User. Personal information that the User provides about themselves independently while using the Site, including the User's personal data. Information required to be provided is marked in a special way. Other information is provided by the User at their discretion. The User's personal data includes data that the User can provide about themselves: last name, first name, patronymic; phone number; email address; information collected through metric programs; other information specified by the User independently on the Site. Data that is automatically transmitted to the Site's services during their use through the software installed on the User's device, including IP address, cookie data, information about the User's browser (or other program used to access the services), technical characteristics of the equipment and software used by the User, date and time of access to services, addresses of requested pages and other similar information. The User agrees to the use and processing of their personal information by the Yandex.Metrica analytics system.">
        1.1.2. «Персональная информация» Пользователя. Персональная информация, которую Пользователь предоставляет о себе самостоятельно в процессе использования Сайта, включая персональные данные Пользователя. Обязательная для предоставления информация помечена специальным образом. Иная информация предоставляется Пользователем на его усмотрение. В число персональных данных Пользователя входят данные, которые Пользователь может предоставить о себе: фамилия, имя, отчество; номер телефона; адрес электронной почты; сведения, собираемые посредством метрических программ; иная информация, указываемая самостоятельно Пользователем на Сайте. Данные, которые автоматически передаются сервисам Сайта в процессе их использования с помощью установленного на устройстве Пользователя программного обеспечения, в том числе IP-адрес, данные файлов cookie, информация о браузере Пользователя (или иной программе, с помощью которой осуществляется доступ к сервисам), технические характеристики оборудования и программного обеспечения, используемых Пользователем, дата и время доступа к сервисам, адреса запрашиваемых страниц и иная подобная информация. Пользователь соглашается на использование и обработку его персональной информации системой аналитики Яндекс.Метрика.
    </p>
    
    <p data-ru="1.1.3. «Автоматизированная обработка персональных данных» – обработка персональных данных с помощью средств вычислительной техники."
       data-en="1.1.3. 'Automated processing of personal data' – processing of personal data using computer technology.">
        1.1.3. «Автоматизированная обработка персональных данных» – обработка персональных данных с помощью средств вычислительной техники.
    </p>
    
    <p data-ru="1.1.4. «Блокирование персональных данных» – временное прекращение обработки персональных данных (за исключением случаев, если обработка необходима для уточнения персональных данных)."
       data-en="1.1.4. 'Blocking of personal data' – temporary cessation of processing of personal data (except for cases where processing is necessary to clarify personal data).">
        1.1.4. «Блокирование персональных данных» – временное прекращение обработки персональных данных (за исключением случаев, если обработка необходима для уточнения персональных данных).
    </p>
    
    <p data-ru="1.1.5. «Информационная система персональных данных» — совокупность содержащихся в базах данных персональных данных, и обеспечивающих их обработку информационных технологий и технических средств."
       data-en="1.1.5. 'Personal data information system' — a set of personal data contained in databases, and information technologies and technical means ensuring their processing.">
        1.1.5. «Информационная система персональных данных» — совокупность содержащихся в базах данных персональных данных, и обеспечивающих их обработку информационных технологий и технических средств.
    </p>
    
    <p data-ru="1.1.6. «Обработка персональных данных» – любое действие (операция) или совокупность действий (операций), совершаемых с использованием средств автоматизации или без использования таких средств с персональными данными, включая сбор, запись, систематизацию, накопление, хранение, уточнение (обновление, изменение), извлечение, использование, передачу (распространение, предоставление, доступ), блокирование, удаление, уничтожение персональных данных."
       data-en="1.1.6. 'Processing of personal data' – any action (operation) or set of actions (operations) performed with personal data using automation tools or without using such means, including collection, recording, systematization, accumulation, storage, clarification (updating, modification), extraction, use, transfer (distribution, provision, access), blocking, deletion, destruction of personal data.">
        1.1.6. «Обработка персональных данных» – любое действие (операция) или совокупность действий (операций), совершаемых с использованием средств автоматизации или без использования таких средств с персональными данными, включая сбор, запись, систематизацию, накопление, хранение, уточнение (обновление, изменение), извлечение, использование, передачу (распространение, предоставление, доступ), блокирование, удаление, уничтожение персональных данных.
    </p>
    
    <p data-ru="1.1.7. «Трансграничная передача персональных данных» – передача персональных данных на территорию иностранного государства органу власти иностранного государства, иностранному физическому или иностранному юридическому лицу."
       data-en="1.1.7. 'Cross-border transfer of personal data' – transfer of personal data to the territory of a foreign state to a foreign state authority, foreign individual or foreign legal entity.">
        1.1.7. «Трансграничная передача персональных данных» – передача персональных данных на территорию иностранного государства органу власти иностранного государства, иностранному физическому или иностранному юридическому лицу.
    </p>
    
    <p data-ru="1.1.8. «Уничтожение персональных данных» – любые действия, в результате которых персональные данные уничтожаются безвозвратно с невозможностью дальнейшего восстановления содержания персональных данных в информационной системе персональных данных и (или) уничтожаются материальные носители персональных данных."
       data-en="1.1.8. 'Destruction of personal data' – any actions as a result of which personal data are destroyed irrevocably with the impossibility of further restoration of the content of personal data in the personal data information system and (or) material carriers of personal data are destroyed.">
        1.1.8. «Уничтожение персональных данных» – любые действия, в результате которых персональные данные уничтожаются безвозвратно с невозможностью дальнейшего восстановления содержания персональных данных в информационной системе персональных данных и (или) уничтожаются материальные носители персональных данных.
    </p>
    
    <p data-ru="1.2. Настоящая Политика конфиденциальности применяется только к Сайту https://okna-/winpro.ru/. Сайт не контролирует и не несет ответственности за сайты третьих лиц, на которые Пользователь может перейти по ссылкам, доступным на Сайте."
       data-en="1.2. This Privacy Policy applies only to the Site https://okna-winpro.ru/. The Site does not control and is not responsible for third-party websites that the User may follow through links available on the Site.">
        1.2. Настоящая Политика конфиденциальности применяется только к Сайту https://okna-/winpro.ru/. Сайт не контролирует и не несет ответственности за сайты третьих лиц, на которые Пользователь может перейти по ссылкам, доступным на Сайте.
    </p>
    
    <h2 data-ru="2. ЦЕЛЬ И ПРАВОВЫЕ ОСНОВАНИЯ ОБРАБОТКИ ПЕРСОНАЛЬНОЙ ИНФОРМАЦИИ ПОЛЬЗОВАТЕЛЕЙ"
        data-en="2. PURPOSE AND LEGAL BASIS FOR PROCESSING USERS' PERSONAL INFORMATION">
        2. ЦЕЛЬ И ПРАВОВЫЕ ОСНОВАНИЯ ОБРАБОТКИ ПЕРСОНАЛЬНОЙ ИНФОРМАЦИИ ПОЛЬЗОВАТЕЛЕЙ
    </h2>
    
    <p data-ru="2.1. Сайт собирает и хранит только ту персональную информацию, которая необходима для предоставления сервисов или исполнения соглашений и договоров с Пользователем, за исключением случаев, когда законодательством предусмотрено обязательное хранение персональной информации в течение определенного законом срока."
       data-en="2.1. The Site collects and stores only that personal information which is necessary for the provision of services or the execution of agreements and contracts with the User, except in cases where the legislation provides for mandatory storage of personal information for a period specified by law.">
        2.1. Сайт собирает и хранит только ту персональную информацию, которая необходима для предоставления сервисов или исполнения соглашений и договоров с Пользователем, за исключением случаев, когда законодательством предусмотрено обязательное хранение персональной информации в течение определенного законом срока.
    </p>
    
    <p data-ru="2.2. Персональную информацию Пользователя Сайт обрабатывает с целью осуществления гражданско-правовых отношений, в том числе подготовки, заключения и исполнения гражданско-правовых договоров."
       data-en="2.2. The Site processes the User's personal information for the purpose of carrying out civil law relations, including preparation, conclusion and execution of civil law contracts.">
        2.2. Персональную информацию Пользователя Сайт обрабатывает с целью осуществления гражданско-правовых отношений, в том числе подготовки, заключения и исполнения гражданско-правовых договоров.
    </p>
    
    <p data-ru="2.3. Правовыми основаниями обработки Персональной информации Пользователя Сайта являются:"
       data-en="2.3. The legal grounds for processing the User's Personal Information by the Site are:">
        2.3. Правовыми основаниями обработки Персональной информации Пользователя Сайта являются:
    </p>
    
    <p data-ru="2.3.1. Договор (оферта), заключаемый между Администрацией сайта и Пользователем."
       data-en="2.3.1. The contract (offer) concluded between the Site Administration and the User.">
        2.3.1. Договор (оферта), заключаемый между Администрацией сайта и Пользователем.
    </p>
    
    <p data-ru="2.3.2. Согласие Пользователя на обработку его персональных данных."
       data-en="2.3.2. The User's consent to the processing of their personal data.">
        2.3.2. Согласие Пользователя на обработку его персональных данных.
    </p>
    
    <h2 data-ru="3. УСЛОВИЯ ОБРАБОТКИ ПЕРСОНАЛЬНОЙ ИНФОРМАЦИИ ПОЛЬЗОВАТЕЛЕЙ. РЕАЛИЗУЕМЫЕ ТРЕБОВАНИЯ К ЗАЩИТЕ ПЕРСОНАЛЬНЫХ ДАННЫХ"
        data-en="3. TERMS OF PROCESSING USERS' PERSONAL INFORMATION. IMPLEMENTED REQUIREMENTS FOR PERSONAL DATA PROTECTION">
        3. УСЛОВИЯ ОБРАБОТКИ ПЕРСОНАЛЬНОЙ ИНФОРМАЦИИ ПОЛЬЗОВАТЕЛЕЙ. РЕАЛИЗУЕМЫЕ ТРЕБОВАНИЯ К ЗАЩИТЕ ПЕРСОНАЛЬНЫХ ДАННЫХ
    </h2>
    
    <p data-ru="3.1. Сайт хранит персональную информацию Пользователей в соответствии с внутренними регламентами Администрации сайта."
       data-en="3.1. The Site stores Users' personal information in accordance with the internal regulations of the Site Administration.">
        3.1. Сайт хранит персональную информацию Пользователей в соответствии с внутренними регламентами Администрации сайта.
    </p>
    
    <p data-ru="3.2. В отношении персональной информации Пользователя сохраняется ее конфиденциальность."
       data-en="3.2. The confidentiality of the User's personal information is maintained.">
        3.2. В отношении персональной информации Пользователя сохраняется ее конфиденциальность.
    </p>
    
    <p data-ru="3.3. Сайт вправе передать персональную информацию Пользователя третьим лицам в следующих случаях:"
       data-en="3.3. The Site has the right to transfer the User's personal information to third parties in the following cases:">
        3.3. Сайт вправе передать персональную информацию Пользователя третьим лицам в следующих случаях:
    </p>
    
    <p data-ru="3.3.1. Пользователь выразил согласие на такие действия."
       data-en="3.3.1. The User has expressed consent to such actions.">
        3.3.1. Пользователь выразил согласие на такие действия.
    </p>
    
    <p data-ru="3.3.2. Передача необходима для использования Пользователем определенного сервиса либо для исполнения определенного соглашения или договора с Пользователем."
       data-en="3.3.2. The transfer is necessary for the User to use a specific service or to execute a specific agreement or contract with the User.">
        3.3.2. Передача необходима для использования Пользователем определенного сервиса либо для исполнения определенного соглашения или договора с Пользователем.
    </p>
    
    <p data-ru="3.3.3. Передача предусмотрена законодательством в рамках установленной законодательством процедуры."
       data-en="3.3.3. The transfer is provided for by legislation within the framework of the procedure established by law.">
        3.3.3. Передача предусмотрена законодательством в рамках установленной законодательством процедуры.
    </p>
    
    <p data-ru="3.4. Обработка персональных данных Пользователя осуществляется любым законным способом, в том числе в информационных системах персональных данных с использованием средств автоматизации или без использования таких средств. Обработка персональных данных Пользователей осуществляется в соответствии с Федеральным законом от 27.07.2006 № 152-ФЗ «О персональных данных»."
       data-en="3.4. The processing of the User's personal data is carried out in any lawful way, including in personal data information systems using automation tools or without using such means. The processing of Users' personal data is carried out in accordance with the Federal Law of July 27, 2006 No. 152-FZ 'On Personal Data'.">
        3.4. Обработка персональных данных Пользователя осуществляется любым законным способом, в том числе в информационных системах персональных данных с использованием средств автоматизации или без использования таких средств. Обработка персональных данных Пользователей осуществляется в соответствии с Федеральным законом от 27.07.2006 № 152-ФЗ «О персональных данных».
    </p>
    
    <p data-ru="3.5. При утрате или разглашении персональных данных Администрация сайта информирует Пользователя об утрате или разглашении персональных данных."
       data-en="3.5. In case of loss or disclosure of personal data, the Site Administration informs the User about the loss or disclosure of personal data.">
        3.5. При утрате или разглашении персональных данных Администрация сайта информирует Пользователя об утрате или разглашении персональных данных.
    </p>
    
    <p data-ru="3.6. Администрация сайта принимает необходимые организационные и технические меры для защиты персональной информации Пользователя от неправомерного или случайного доступа, уничтожения, изменения, блокирования, копирования, распространения, а также от иных неправомерных действий третьих лиц, в том числе реализует следующие требования к защите персональных данных:"
       data-en="3.6. The Site Administration takes the necessary organizational and technical measures to protect the User's personal information from unauthorized or accidental access, destruction, modification, blocking, copying, distribution, as well as from other unlawful actions of third parties, including implementing the following requirements for personal data protection:">
        3.6. Администрация сайта принимает необходимые организационные и технические меры для защиты персональной информации Пользователя от неправомерного или случайного доступа, уничтожения, изменения, блокирования, копирования, распространения, а также от иных неправомерных действий третьих лиц, в том числе реализует следующие требования к защите персональных данных:
    </p>
    
    <p data-ru="3.6.1. назначение ответственного за организацию обработки персональных данных;"
       data-en="3.6.1. appointment of a person responsible for organizing the processing of personal data;">
        3.6.1. назначение ответственного за организацию обработки персональных данных;
    </p>
    
    <p data-ru="3.6.2. издание документов, определяющих политику в отношении обработки персональных данных, локальных актов по вопросам обработки персональных данных, а также локальных актов, устанавливающих процедуры, направленные на предотвращение и выявление нарушений законодательства Российской Федерации, устранение последствий таких нарушений;"
       data-en="3.6.2. issuance of documents defining the policy regarding the processing of personal data, local acts on the processing of personal data, as well as local acts establishing procedures aimed at preventing and detecting violations of the legislation of the Russian Federation, eliminating the consequences of such violations;">
        3.6.2. издание документов, определяющих политику в отношении обработки персональных данных, локальных актов по вопросам обработки персональных данных, а также локальных актов, устанавливающих процедуры, направленные на предотвращение и выявление нарушений законодательства Российской Федерации, устранение последствий таких нарушений;
    </p>
    
    <p data-ru="3.6.3. осуществление внутреннего контроля соответствия обработки персональных данных Федеральному закону от 27.07.2006 № 152-ФЗ «О персональных данных» и принятым в соответствии с ним нормативным правовым актам, требованиям к защите персональных данных, политике в отношении обработки персональных данных, локальным актам оператора;"
       data-en="3.6.3. implementation of internal control over compliance of personal data processing with the Federal Law of July 27, 2006 No. 152-FZ 'On Personal Data' and regulatory legal acts adopted in accordance with it, requirements for personal data protection, policy regarding the processing of personal data, local acts of the operator;">
        3.6.3. осуществление внутреннего контроля соответствия обработки персональных данных Федеральному закону от 27.07.2006 № 152-ФЗ «О персональных данных» и принятым в соответствии с ним нормативным правовым актам, требованиям к защите персональных данных, политике в отношении обработки персональных данных, локальным актам оператора;
    </p>
    
    <p data-ru="3.6.4. оценка вреда, который может быть причинен субъектам персональных данных в случае нарушения Федерального закона от 27.07.2006 № 152-ФЗ «О персональных данных», соотношение указанного вреда и принимаемых мер, направленных на обеспечение выполнения обязанностей, предусмотренных Федеральным законом от 27.07.2006 № 152-ФЗ «О персональных данных»;"
       data-en="3.6.4. assessment of the harm that may be caused to personal data subjects in case of violation of the Federal Law of July 27, 2006 No. 152-FZ 'On Personal Data', the ratio of the specified harm and the measures taken aimed at ensuring the fulfillment of obligations provided for by the Federal Law of July 27, 2006 No. 152-FZ 'On Personal Data';">
        3.6.4. оценка вреда, который может быть причинен субъектам персональных данных в случае нарушения Федерального закона от 27.07.2006 № 152-ФЗ «О персональных данных», соотношение указанного вреда и принимаемых мер, направленных на обеспечение выполнения обязанностей, предусмотренных Федеральным законом от 27.07.2006 № 152-ФЗ «О персональных данных»;
    </p>
    
    <p data-ru="3.6.5. ознакомление работников, непосредственно осуществляющих обработку персональных данных, с положениями законодательства Российской Федерации о персональных данных, в том числе требованиями к защите персональных данных, документами, определяющими политику оператора в отношении обработки персональных данных, локальными актами по вопросам обработки персональных данных, и обучение указанных работников;"
       data-en="3.6.5. familiarization of employees directly involved in the processing of personal data with the provisions of the legislation of the Russian Federation on personal data, including requirements for the protection of personal data, documents defining the operator's policy regarding the processing of personal data, local acts on the processing of personal data, and training of these employees;">
        3.6.5. ознакомление работников, непосредственно осуществляющих обработку персональных данных, с положениями законодательства Российской Федерации о персональных данных, в том числе требованиями к защите персональных данных, документами, определяющими политику оператора в отношении обработки персональных данных, локальными актами по вопросам обработки персональных данных, и обучение указанных работников;
    </p>
    
    <p data-ru="3.6.6. определение угроз безопасности персональных данных при их обработке в информационных системах персональных данных;"
       data-en="3.6.6. determination of threats to the security of personal data during their processing in personal data information systems;">
        3.6.6. определение угроз безопасности персональных данных при их обработке в информационных системах персональных данных;
    </p>
    
    <p data-ru="3.6.7. применение организационных и технических мер по обеспечению безопасности персональных данных при их обработке в информационных системах персональных данных, необходимых для выполнения требований к защите персональных данных, исполнение которых обеспечивает установленные Правительством Российской Федерации уровни защищенности персональных данных;"
       data-en="3.6.7. application of organizational and technical measures to ensure the security of personal data during their processing in personal data information systems, necessary to fulfill the requirements for personal data protection, the implementation of which ensures the levels of personal data protection established by the Government of the Russian Federation;">
        3.6.7. применение организационных и технических мер по обеспечению безопасности персональных данных при их обработке в информационных системах персональных данных, необходимых для выполнения требований к защите персональных данных, исполнение которых обеспечивает установленные Правительством Российской Федерации уровни защищенности персональных данных;
    </p>
    
    <p data-ru="3.6.8. применение прошедших в установленном порядке процедуру оценки соответствия средств защиты информации;"
       data-en="3.6.8. application of information protection means that have passed the conformity assessment procedure in the prescribed manner;">
        3.6.8. применение прошедших в установленном порядке процедуру оценки соответствия средств защиты информации;
    </p>
    
    <p data-ru="3.6.9. учет машинных носителей персональных данных;"
       data-en="3.6.9. accounting of machine carriers of personal data;">
        3.6.9. учет машинных носителей персональных данных;
    </p>
    
    <p data-ru="3.6.10. обнаружение фактов несанкционированного доступа к персональным данным и принятием мер, в том числе мер по обнаружению, предупреждению и ликвидации последствий компьютерных атак на информационные систем персональных данных и по реагированию на компьютерные инциденты в них;"
       data-en="3.6.10. detection of facts of unauthorized access to personal data and taking measures, including measures to detect, prevent and eliminate the consequences of computer attacks on personal data information systems and to respond to computer incidents in them;">
        3.6.10. обнаружение фактов несанкционированного доступа к персональным данным и принятием мер, в том числе мер по обнаружению, предупреждению и ликвидации последствий компьютерных атак на информационные систем персональных данных и по реагированию на компьютерные инциденты в них;
    </p>
    
    <p data-ru="3.6.11. восстановление персональных данных, модифицированных или уничтоженных вследствие несанкционированного доступа к ним;"
       data-en="3.6.11. restoration of personal data modified or destroyed as a result of unauthorized access to them;">
        3.6.11. восстановление персональных данных, модифицированных или уничтоженных вследствие несанкционированного доступа к ним;
    </p>
    
    <p data-ru="3.6.12. установление правил доступа к персональным данным, обрабатываемым в информационных системах персональных данных, а также обеспечение регистрации и учета всех действий, совершаемых с персональными данными в информационных системах персональных данных;"
       data-en="3.6.12. establishment of rules for access to personal data processed in personal data information systems, as well as ensuring registration and accounting of all actions performed with personal data in personal data information systems;">
        3.6.12. установление правил доступа к персональным данным, обрабатываемым в информационных системах персональных данных, а также обеспечение регистрации и учета всех действий, совершаемых с персональными данными в информационных системах персональных данных;
    </p>
    
    <p data-ru="3.6.13. контроль за принимаемыми мерами по обеспечению безопасности персональных данных и уровня защищенности информационных систем персональных данных."
       data-en="3.6.13. control over the measures taken to ensure the security of personal data and the level of protection of personal data information systems.">
        3.6.13. контроль за принимаемыми мерами по обеспечению безопасности персональных данных и уровня защищенности информационных систем персональных данных.
    </p>
    
    <p data-ru="3.7. Срок обработки персональных данных Пользователя: с момента предоставления согласия до момента его отзыва в письменной форме или прекращения договора (оферты), предусмотренного пунктом 2.3.1 настоящей Политики конфиденциальности."
       data-en="3.7. The period of processing of the User's personal data: from the moment of providing consent until its withdrawal in writing or termination of the contract (offer) provided for in clause 2.3.1 of this Privacy Policy.">
        3.7. Срок обработки персональных данных Пользователя: с момента предоставления согласия до момента его отзыва в письменной форме или прекращения договора (оферты), предусмотренного пунктом 2.3.1 настоящей Политики конфиденциальности.
    </p>
    
    <p data-ru="После достижения цели обработки персональных данных Администрация сайта прекращает обработку персональных данных (обеспечивает ее прекращение (если обработка персональных данных осуществляется другим лицом, действующим по поручению Администрации сайта) и уничтожает персональные данные (обеспечивает их уничтожение (если обработка персональных данных осуществляется другим лицом, действующим по поручению Администрация сайта) в срок, не превышающий тридцати дней с даты достижения цели обработки персональных данных, если иное не предусмотрено договором, стороной которого, выгодоприобретателем или поручителем по которому является Пользователь, иным соглашением между Администрацией сайта и Пользователем либо если Администрация сайта не вправе осуществлять обработку персональных данных без согласия Пользователя на основаниях, предусмотренных Федеральным законом от 27.07.2006 № 152-ФЗ «О персональных данных» или другими федеральными законами."
       data-en="After achieving the purpose of processing personal data, the Site Administration ceases the processing of personal data (ensures its cessation (if the processing of personal data is carried out by another person acting on behalf of the Site Administration) and destroys personal data (ensures their destruction (if the processing of personal data is carried out by another person acting on behalf of the Site Administration) within a period not exceeding thirty days from the date of achieving the purpose of processing personal data, unless otherwise provided by the contract, of which the User is a party, beneficiary or guarantor, other agreement between the Site Administration and the User, or if the Site Administration is not entitled to process personal data without the User's consent on the grounds provided for by the Federal Law of July 27, 2006 No. 152-FZ 'On Personal Data' or other federal laws.">
        После достижения цели обработки персональных данных Администрация сайта прекращает обработку персональных данных (обеспечивает ее прекращение (если обработка персональных данных осуществляется другим лицом, действующим по поручению Администрации сайта) и уничтожает персональные данные (обеспечивает их уничтожение (если обработка персональных данных осуществляется другим лицом, действующим по поручению Администрация сайта) в срок, не превышающий тридцати дней с даты достижения цели обработки персональных данных, если иное не предусмотрено договором, стороной которого, выгодоприобретателем или поручителем по которому является Пользователь, иным соглашением между Администрацией сайта и Пользователем либо если Администрация сайта не вправе осуществлять обработку персональных данных без согласия Пользователя на основаниях, предусмотренных Федеральным законом от 27.07.2006 № 152-ФЗ «О персональных данных» или другими федеральными законами.
    </p>
    
    <p data-ru="3.8. Пользователь вправе изменить свои персональные данные на Сайте или потребовать их удаления, направив электронное письмо по адресу: <strong>okna.zavod.winpro@gmail.com</strong>."
       data-en="3.8. The User has the right to change their personal data on the Site or demand their deletion by sending an email to: <strong>okna.zavod.winpro@gmail.com</strong>.">
        3.8. Пользователь вправе изменить свои персональные данные на Сайте или потребовать их удаления, направив электронное письмо по адресу: <strong>okna.zavod.winpro@gmail.com</strong>.
    </p>
    
    <h2 data-ru="4. ТРАНСГРАНИЧНАЯ ПЕРЕДАЧА ПЕРСОНАЛЬНЫХ ДАННЫХ"
        data-en="4. CROSS-BORDER TRANSFER OF PERSONAL DATA">
        4. ТРАНСГРАНИЧНАЯ ПЕРЕДАЧА ПЕРСОНАЛЬНЫХ ДАННЫХ
    </h2>
    
    <p data-ru="4.1. Администрация сайта не осуществляет трансграничную передачу персональных данных."
       data-en="4.1. The Site Administration does not carry out cross-border transfer of personal data.">
        4.1. Администрация сайта не осуществляет трансграничную передачу персональных данных.
    </p>
    
    <h2 data-ru="5. ОБЯЗАТЕЛЬСТВА СТОРОН" data-en="5. OBLIGATIONS OF THE PARTIES">5. ОБЯЗАТЕЛЬСТВА СТОРОН</h2>
    
    <p data-ru="5.1. Пользователь обязан:"
       data-en="5.1. The User is obliged to:">
        5.1. Пользователь обязан:
    </p>
    
    <p data-ru="5.1.1. Предоставить информацию о персональных данных, необходимую для пользования Сайтом."
       data-en="5.1.1. Provide information about personal data necessary for using the Site.">
        5.1.1. Предоставить информацию о персональных данных, необходимую для пользования Сайтом.
    </p>
    
    <p data-ru="5.1.2. Обновлять, дополнять предоставленную информацию о персональных данных в случае изменения данной информации."
       data-en="5.1.2. Update, supplement the provided information about personal data in case of changes to this information.">
        5.1.2. Обновлять, дополнять предоставленную информацию о персональных данных в случае изменения данной информации.
    </p>
    
    <p data-ru="5.2. Администрация сайта обязана:"
       data-en="5.2. The Site Administration is obliged to:">
        5.2. Администрация сайта обязана:
    </p>
    
    <p data-ru="5.2.1. Использовать полученную информацию исключительно для цели, указанной в настоящей Политике конфиденциальности."
       data-en="5.2.1. Use the received information exclusively for the purpose specified in this Privacy Policy.">
        5.2.1. Использовать полученную информацию исключительно для цели, указанной в настоящей Политике конфиденциальности.
    </p>
    
    <p data-ru="5.2.2. Обеспечить хранение конфиденциальной информации в тайне, не разглашать без предварительного письменного разрешения Пользователя, а также не осуществлять продажу, обмен, опубликование либо разглашение иными возможными способами переданных персональных данных Пользователя."
       data-en="5.2.2. Ensure the storage of confidential information in secret, not disclose it without the prior written permission of the User, and also not sell, exchange, publish or disclose the transferred personal data of the User in other possible ways.">
        5.2.2. Обеспечить хранение конфиденциальной информации в тайне, не разглашать без предварительного письменного разрешения Пользователя, а также не осуществлять продажу, обмен, опубликование либо разглашение иными возможными способами переданных персональных данных Пользователя.
    </p>
    
    <p data-ru="5.2.3. Принимать меры предосторожности для защиты конфиденциальности персональных данных Пользователя согласно порядку, обычно используемому для защиты такого рода информации в существующем деловом обороте."
       data-en="5.2.3. Take precautions to protect the confidentiality of the User's personal data in accordance with the procedure usually used to protect this kind of information in existing business transactions.">
        5.2.3. Принимать меры предосторожности для защиты конфиденциальности персональных данных Пользователя согласно порядку, обычно используемому для защиты такого рода информации в существующем деловом обороте.
    </p>
    
    <p data-ru="5.2.4. Осуществить блокирование персональных данных, относящихся к соответствующему Пользователю, с момента обращения или запроса Пользователя или его законного представителя либо уполномоченного органа по защите прав субъектов персональных данных на период проверки в случае выявления недостоверных персональных данных или неправомерных действий."
       data-en="5.2.4. Block personal data relating to the relevant User from the moment of application or request by the User or his legal representative or authorized body for the protection of the rights of personal data subjects for the period of verification in case of identification of inaccurate personal data or unlawful actions.">
        5.2.4. Осуществить блокирование персональных данных, относящихся к соответствующему Пользователю, с момента обращения или запроса Пользователя или его законного представителя либо уполномоченного органа по защите прав субъектов персональных данных на период проверки в случае выявления недостоверных персональных данных или неправомерных действий.
    </p>
    
    <h2 data-ru="6. ОТВЕТСТВЕННОСТЬ СТОРОН" data-en="6. LIABILITY OF THE PARTIES">6. ОТВЕТСТВЕННОСТЬ СТОРОН</h2>
    
    <p data-ru="6.1. Администрация сайта, не исполнившая свои обязательства, несет ответственность за убытки, понесенные Пользователем в связи с неправомерным использованием персональных данных, в соответствии с законодательством Российской Федерации."
       data-en="6.1. The Site Administration that has not fulfilled its obligations is liable for losses incurred by the User in connection with the unlawful use of personal data, in accordance with the legislation of the Russian Federation.">
        6.1. Администрация сайта, не исполнившая свои обязательства, несет ответственность за убытки, понесенные Пользователем в связи с неправомерным использованием персональных данных, в соответствии с законодательством Российской Федерации.
    </p>
    
    <p data-ru="6.2. В случае утраты или разглашения конфиденциальной информации Администрация сайта не несет ответственности, если данная конфиденциальная информация:"
       data-en="6.2. In case of loss or disclosure of confidential information, the Site Administration is not responsible if this confidential information:">
        6.2. В случае утраты или разглашения конфиденциальной информации Администрация сайта не несет ответственности, если данная конфиденциальная информация:
    </p>
    
    <p data-ru="6.2.1. Стала публичным достоянием до ее утраты или разглашения."
       data-en="6.2.1. Became publicly available before its loss or disclosure.">
        6.2.1. Стала публичным достоянием до ее утраты или разглашения.
    </p>
    
    <p data-ru="6.2.2. Была получена от третьей стороны до момента ее получения Администрацией сайта."
       data-en="6.2.2. Was received from a third party before it was received by the Site Administration.">
        6.2.2. Была получена от третьей стороны до момента ее получения Администрацией сайта.
    </p>
    
    <p data-ru="6.2.3. Была разглашена с согласия Пользователя."
       data-en="6.2.3. Was disclosed with the consent of the User.">
        6.2.3. Была разглашена с согласия Пользователя.
    </p>
    
    <h2 data-ru="7. РАЗРЕШЕНИЕ СПОРОВ" data-en="7. DISPUTE RESOLUTION">7. РАЗРЕШЕНИЕ СПОРОВ</h2>
    
    <p data-ru="7.1. До обращения в суд с иском по спорам, возникающим из отношений между Пользователем Сайта и Администрацией сайта, обязательным является предъявление претензии (письменного предложения о добровольном урегулировании спора)."
       data-en="7.1. Before going to court with a claim on disputes arising from the relationship between the User of the Site and the Site Administration, it is mandatory to file a claim (a written proposal for voluntary settlement of the dispute).">
        7.1. До обращения в суд с иском по спорам, возникающим из отношений между Пользователем Сайта и Администрацией сайта, обязательным является предъявление претензии (письменного предложения о добровольном урегулировании спора).
    </p>
    
    <p data-ru="7.2. Получатель претензии в течение 10 дней со дня получения претензии письменно уведомляет заявителя претензии о результатах рассмотрения претензии."
       data-en="7.2. The recipient of the claim, within 10 days from the date of receipt of the claim, notifies the claimant in writing of the results of the consideration of the claim.">
        7.2. Получатель претензии в течение 10 дней со дня получения претензии письменно уведомляет заявителя претензии о результатах рассмотрения претензии.
    </p>
    
    <p data-ru="7.3. При недостижении соглашения спор будет передан на рассмотрение в суд в соответствии с действующим законодательством Российской Федерации."
       data-en="7.3. If no agreement is reached, the dispute will be submitted to the court for consideration in accordance with the current legislation of the Russian Federation.">
        7.3. При недостижении соглашения спор будет передан на рассмотрение в суд в соответствии с действующим законодательством Российской Федерации.
    </p>
    
    <p data-ru="7.4. К настоящей Политике конфиденциальности и отношениям между Пользователем и Администрацией сайта применяется действующее законодательство Российской Федерации."
       data-en="7.4. The current legislation of the Russian Federation applies to this Privacy Policy and the relationship between the User and the Site Administration.">
        7.4. К настоящей Политике конфиденциальности и отношениям между Пользователем и Администрацией сайта применяется действующее законодательство Российской Федерации.
    </p>
    
    <h2 data-ru="8. ДОПОЛНИТЕЛЬНЫЕ УСЛОВИЯ" data-en="8. ADDITIONAL TERMS">8. ДОПОЛНИТЕЛЬНЫЕ УСЛОВИЯ</h2>
    
    <p data-ru="8.1. Администрация сайта вправе вносить изменения в настоящую Политику конфиденциальности без согласия Пользователя."
       data-en="8.1. The Site Administration has the right to make changes to this Privacy Policy without the consent of the User.">
        8.1. Администрация сайта вправе вносить изменения в настоящую Поликтику конфиденциальности без согласия Пользователя.
    </p>
    
    <p data-ru="8.2. Новая Политика конфиденциальности вступает в силу с момента ее размещения на Сайте, если иное не предусмотрено новой редакцией Политики конфиденциальности. Политика действует бессрочно до замены ее новой Политикой."
       data-en="8.2. The new Privacy Policy comes into force from the moment it is posted on the Site, unless otherwise provided by the new version of the Privacy Policy. The Policy is valid indefinitely until it is replaced by a new Policy.">
        8.2. Новая Политика конфиденциальности вступает в силу с момента ее размещения на Сайте, если иное не предусмотрено новой редакцией Политики конфиденциальности. Политика действует бессрочно до замены ее новой Политикой.
    </p>
    
    <p data-ru="8.3. Все предложения или вопросы по настоящей Политике конфиденциальности следует направлять по адресу: okna.zavod.winpro@gmail.com"
       data-en="8.3. All suggestions or questions regarding this Privacy Policy should be sent to: okna.zavod.winpro@gmail.com">
        8.3. Все предложения или вопросы по настоящей Политике конфиденциальности следует направлять по адресу: <strong>okna.zavod.winpro@gmail.com</strong>
    </p>
    
    <p data-ru="8.4. Действующая Политика конфиденциальности размещена на Сайте по адресу: https://okna-winpro.ru/politika/ сети «Интернет»."
       data-en="8.4. The current Privacy Policy is posted on the Site at: https://okna-winpro.ru/politika/ of the 'Internet' network.">
        8.4. Действующая Политика конфиденциальности размещена на Сайте по адресу: https://okna-winpro.ru/politika/</strong> сети «Интернет».
    </p>
</div>

                <!-- Блок согласия -->
                <div class="consent-section">
                    <h3 class="text-xl font-bold text-gray-900 mb-6" data-en="Consent to Data Processing" data-ru="Согласие на обработку данных">Согласие на обработку данных</h3>
                    
                    <div class="space-y-4">
                        <label class="consent-checkbox">
                            <input type="checkbox" id="consentPrivacy" class="form-checkbox h-5 w-5 text-blue-600">
                            <div>
                                <span class="consent-label" data-en="I have read and agree to the Privacy Policy" data-ru="Я прочитал(а) и соглашаюсь с Политикой конфиденциальности">Я прочитал(а) и соглашаюсь с Политикой конфиденциальности</span>
                                <span class="consent-subtext" data-en="Your personal data will be processed in accordance with this policy" data-ru="Ваши персональные данные будут обрабатываться в соответствии с настоящей политикой">Ваши персональные данные будут обрабатываться в соответствии с настоящей политикой</span>
                            </div>
                        </label>
                        
                        <label class="consent-checkbox">
                            <input type="checkbox" id="consentMarketing" class="form-checkbox h-5 w-5 text-blue-600">
                            <div>
                                <span class="consent-label" data-en="I agree to receive marketing communications" data-ru="Я соглашаюсь получать маркетинговые сообщения">Я соглашаюсь получать маркетинговые сообщения</span>
                                <span class="consent-subtext" data-en="Special offers, news about products and promotions by email and SMS" data-ru="Специальные предложения, новости о продукции и акциях по email и SMS">Специальные предложения, новости о продукции и акциях по email и SMS</span>
                            </div>
                        </label>
                        
                        <label class="consent-checkbox">
                            <input type="checkbox" id="consentCookies" class="form-checkbox h-5 w-5 text-blue-600">
                            <div>
                                <span class="consent-label" data-en="I accept the use of cookies" data-ru="Я принимаю использование cookie-файлов">Я принимаю использование cookie-файлов</span>
                                <span class="consent-subtext" data-en="Cookies are used to improve the site and personalize content" data-ru="Cookie-файлы используются для улучшения работы сайта и персонализации контента">Cookie-файлы используются для улучшения работы сайта и персонализации контента</span>
                            </div>
                        </label>
                        
                        <label class="consent-checkbox">
                            <input type="checkbox" id="consentDataSharing" class="form-checkbox h-5 w-5 text-blue-600">
                            <div>
                                <span class="consent-label" data-en="I agree to share data with partners for order fulfillment" data-ru="Я соглашаюсь на передачу данных партнерам для исполнения заказа">Я соглашаюсь на передачу данных партнерам для исполнения заказа</span>
                                <span class="consent-subtext" data-en="Necessary for delivery and installation of products" data-ru="Необходимо для доставки и установки продукции">Необходимо для доставки и установки продукции</span>
                            </div>
                        </label>
                        
                        <label class="consent-checkbox">
                            <input type="checkbox" id="consentAnalytics" class="form-checkbox h-5 w-5 text-blue-600">
                            <div>
                                <span class="consent-label" data-en="I agree to anonymous data collection for analytics" data-ru="Я соглашаюсь на сбор анонимных данных для аналитики">Я соглашаюсь на сбор анонимных данных для аналитики</span>
                                <span class="consent-subtext" data-en="Helps improve our services and user experience" data-ru="Помогает улучшать наши услуги и пользовательский опыт">Помогает улучшать наши услуги и пользовательский опыт</span>
                            </div>
                        </label>
                    </div>
                    
                    <div class="consent-buttons">
                        <button onclick="saveConsentPreferences()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium transition duration-300 flex-1" data-en="Save Preferences" data-ru="Сохранить настройки">
                            Сохранить настройки
                        </button>
                        <button onclick="selectAllConsents()" class="bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 font-medium transition duration-300" data-en="Select All" data-ru="Выбрать все">
                            Выбрать все
                        </button>
                        <button onclick="deselectAllConsents()" class="bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 font-medium transition duration-300" data-en="Deselect All" data-ru="Снять все">
                            Снять все
                        </button>
                    </div>
                    
                    <div id="successMessage" class="success-message">
                        <i class="fas fa-check-circle text-xl"></i>
                        <div>
                            <div class="font-semibold" data-en="Preferences saved successfully!" data-ru="Настройки успешно сохранены!">Настройки успешно сохранены!</div>
                            <div class="text-sm opacity-90" data-en="Your consent preferences have been updated" data-ru="Ваши предпочтения согласия были обновлены">Ваши предпочтения согласия были обновлены</div>
                        </div>
                    </div>
                </div>

                <!-- Информационный блок в конце -->
                <div class="mt-8 p-6 bg-blue-50 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-600 text-xl mr-4 mt-1"></i>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2" data-en="Important Information" data-ru="Важная информация">Важная информация</h4>
                            <p class="text-gray-700 text-sm" data-en="By submitting an application on the Website, the User confirms their consent to the processing of personal data in accordance with this Privacy Policy. You can withdraw your consent at any time by contacting us." data-ru="Нажимая кнопку «Отправить заявку» на Сайте, Пользователь подтверждает свое согласие на обработку персональных данных в соответствии с настоящей Политикой конфиденциальности. Вы можете отозвать свое согласие в любое время, обратившись к нам.">
                                Нажимая кнопку «Отправить заявку» на Сайте, Пользователь подтверждает свое согласие на обработку персональных данных в соответствии с настоящей Политикой конфиденциальности. Вы можете отозвать свое согласие в любое время, обратившись к нам.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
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
    let currentLanguage = localStorage.getItem('language') || 'ru';
    
    function toggleLanguage() {
        currentLanguage = currentLanguage === 'ru' ? 'en' : 'ru';
        localStorage.setItem('language', currentLanguage);
        applyLanguage();
        updateLanguageButton();
    }
    
    function applyLanguage() {
    document.querySelectorAll('[data-ru], [data-en]').forEach(element => {
        // Пропускаем элементы с классом no-translate
        if (element.classList.contains('no-translate')) {
            return;
        }
        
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

    // Закрытие меню профиля при клике вне его
    document.addEventListener('click', function(event) {
        const profileMenu = document.querySelector('[x-data]');
        const profileButton = document.querySelector('button[onclick*="menuOpen"]');
        
        if (profileMenu && profileButton && !profileMenu.contains(event.target) && !profileButton.contains(event.target)) {
            // Если клик был вне меню и кнопки, закрываем меню
            const menuState = Alpine.$data(profileMenu);
            if (menuState && menuState.menuOpen) {
                menuState.menuOpen = false;
            }
        }
    });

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
    
    // Функция для поиска городов (оставлена без изменений)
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
    function toggleAccordion(element) {
            const content = element.nextElementSibling;
            const icon = element.querySelector('i');
            
            content.classList.toggle('open');
            icon.classList.toggle('rotate-180');
        }

        // Функции для работы с согласием
        function selectAllConsents() {
            const checkboxes = document.querySelectorAll('.consent-section input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
        }

        function deselectAllConsents() {
            const checkboxes = document.querySelectorAll('.consent-section input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
        }

        function saveConsentPreferences() {
            const preferences = {
                privacy: document.getElementById('consentPrivacy').checked,
                marketing: document.getElementById('consentMarketing').checked,
                cookies: document.getElementById('consentCookies').checked,
                dataSharing: document.getElementById('consentDataSharing').checked,
                analytics: document.getElementById('consentAnalytics').checked,
                savedAt: new Date().toISOString()
            };

            // Сохраняем в localStorage
            localStorage.setItem('privacyConsent', JSON.stringify(preferences));

            // Показываем сообщение об успехе
            const successMessage = document.getElementById('successMessage');
            successMessage.classList.add('show');

            // Скрываем сообщение через 5 секунд
            setTimeout(() => {
                successMessage.classList.remove('show');
            }, 5000);

            // Также обновляем общее согласие на cookies, если установлен соответствующий флажок
            if (preferences.cookies) {
                localStorage.setItem('cookiesAccepted', 'true');
                const cookieBanner = document.getElementById('cookieBanner');
                if (cookieBanner && cookieBanner.classList.contains('show')) {
                    cookieBanner.classList.remove('show');
                }
            }

            console.log('Consent preferences saved:', preferences);
        }

        // Загружаем сохраненные настройки при загрузке страницы
        document.addEventListener('DOMContentLoaded', function() {
            const savedConsent = localStorage.getItem('privacyConsent');
            if (savedConsent) {
                try {
                    const preferences = JSON.parse(savedConsent);
                    document.getElementById('consentPrivacy').checked = preferences.privacy || false;
                    document.getElementById('consentMarketing').checked = preferences.marketing || false;
                    document.getElementById('consentCookies').checked = preferences.cookies || false;
                    document.getElementById('consentDataSharing').checked = preferences.dataSharing || false;
                    document.getElementById('consentAnalytics').checked = preferences.analytics || false;
                } catch (e) {
                    console.error('Error loading consent preferences:', e);
                }
            }

            // Устанавливаем дату обновления
        });

        // Добавляем анимацию для иконок аккордеона
        document.querySelectorAll('.accordion-header i').forEach(icon => {
            icon.style.transition = 'transform 0.3s ease';
        });

        document.addEventListener('click', function(event) {
            if (event.target.closest('.accordion-header')) {
                const icon = event.target.closest('.accordion-header').querySelector('i');
                if (icon) {
                    icon.classList.toggle('rotate-180');
                }
            }
        });
</script>
</body>
</html>