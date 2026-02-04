<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-ru="Новости - Оконный завод WinPro" data-en="News - WinPro Window Factory">Новости - Оконный завод WinPro</title>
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

        button.text-red-600 {
            color: #dc2626 !important;
        }

        button.text-red-600:hover {
            color: #b91c1c !important;
        }

        /* Стили для новостей */
        .news-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .news-status {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
        }

        .status-published {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-draft {
            background-color: #fef3c7;
            color: #92400e;
        }

        .news-content-modal {
            max-height: 70vh;
            overflow-y: auto;
        }

        .news-content-modal img {
            max-width: 100%;
            height: auto;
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

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div x-data="newsPage()" class="min-h-screen">
            <!-- Заголовок и кнопка для админа -->
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900" data-en="News" data-ru="Новости">Новости</h1>
                @auth
                    @if(Auth::user()->is_admin)
                        <button @click="openCreateModal" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            <span data-en="Create news" data-ru="Создать новость">Создать новость</span>
                        </button>
                    @endif
                @endauth
            </div>

            <!-- Список новостей -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($news as $item)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover-lift">
                        <!-- Изображение новости -->
                        <div class="h-48 overflow-hidden">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover news-image">
                        </div>
                        
                        <div class="p-6">
                            <!-- Заголовок и дата -->
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $item->title }}</h3>
                            
                            <!-- Мета-информация -->
                            <div class="flex flex-wrap items-center text-sm text-gray-600 mb-3 space-x-3">
                                <span class="flex items-center">
                                    <i class="far fa-calendar mr-1"></i>
                                    {{ $item->smart_date }}
                                </span>
                                <span class="flex items-center">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $item->reading_time }}
                                </span>
                                <span class="flex items-center">
                                    <i class="far fa-user mr-1"></i>
                                    {{ $item->author_name }}
                                </span>
                            </div>

                            <!-- Статус для админа -->
                            @auth
                                @if(Auth::user()->is_admin)
                                    <div class="mb-3">
                                        <span class="news-status {{ $item->is_published ? 'status-published' : 'status-draft' }}">
                                            {{ $item->status }}
                                        </span>
                                    </div>
                                @endif
                            @endauth

                            <!-- Краткое описание -->
                            <p class="text-gray-700 mb-4">{{ $item->excerpt ?? substr(strip_tags($item->content), 0, 150) }}...</p>

                            <!-- Счетчик просмотров и редактирования -->
                            <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                                <span>
                                    <i class="far fa-eye mr-1"></i>
                                    {{ $item->views }} просмотров
                                </span>
                                @if($item->is_edited)
                                    <span>
                                        <i class="far fa-edit mr-1"></i>
                                        {{ $item->edit_time }}
                                    </span>
                                @endif
                            </div>

                            <!-- Кнопки действий -->
                            <div class="flex justify-between items-center">
                                <button @click="openViewModal({{ $item->id }})" 
                                        class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                                    <i class="fas fa-external-link-alt mr-2"></i>
                                    <span data-en="Read more" data-ru="Подробнее">Подробнее</span>
                                </button>
                                
                                @auth
                                    @if(Auth::user()->is_admin)
                                        <div class="flex space-x-2">
                                            <button @click="openEditModal({{ $item->id }})" 
                                                    class="text-green-600 hover:text-green-800 p-2 rounded-full hover:bg-green-50">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button @click="deleteNews({{ $item->id }})" 
                                                    class="text-red-600 hover:text-red-800 p-2 rounded-full hover:bg-red-50">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <button @click="togglePublish({{ $item->id }})" 
                                                    class="text-blue-600 hover:text-blue-800 p-2 rounded-full hover:bg-blue-50">
                                                <i class="fas {{ $item->is_published ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                            </button>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Пагинация -->
            @if($news->hasPages())
                <div class="mt-8">
                    {{ $news->links() }}
                </div>
            @endif

            <!-- Модальное окно создания/редактирования новости (только для админа) -->
            @auth
                @if(Auth::user()->is_admin)
                    <div x-show="showCreateModal" 
                         x-transition 
                         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                            <div class="p-6">
                                <div class="flex justify-between items-center mb-6">
                                    <h3 class="text-2xl font-bold text-gray-900" x-text="editMode ? 'Редактировать новость' : 'Создать новость'"></h3>
                                    <button @click="closeCreateModal" class="text-gray-400 hover:text-gray-600">
                                        <i class="fas fa-times text-xl"></i>
                                    </button>
                                </div>

                                <form @submit.prevent="saveNews" enctype="multipart/form-data">
                                    <div class="space-y-4">
                                        <!-- Заголовок -->
                                        <div>
                                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Заголовок</label>
                                            <input type="text" id="title" x-model="form.title" required
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        </div>

                                        <!-- Краткое описание -->
                                        <div>
                                            <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">Краткое описание</label>
                                            <textarea id="excerpt" x-model="form.excerpt" rows="3"
                                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                        </div>

                                        <!-- Содержание -->
                                        <div>
                                            <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Содержание</label>
                                            <textarea id="content" x-model="form.content" rows="10" required
                                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                        </div>

                                        <!-- Изображение -->
                                        <div>
                                            <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Изображение</label>
                                            <input type="file" id="image" @change="handleImageUpload" 
                                                   accept="image/*"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <div x-show="form.imagePreview" class="mt-2">
                                                <img :src="form.imagePreview" alt="Preview" class="w-32 h-32 object-cover rounded">
                                            </div>
                                        </div>

                                        <!-- Статус публикации -->
                                        <div class="flex items-center">
                                            <input type="checkbox" id="is_published" x-model="form.is_published"
                                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                            <label for="is_published" class="ml-2 text-sm text-gray-700">Опубликовать сразу</label>
                                        </div>

                                        <!-- Кнопки -->
                                        <div class="flex justify-end space-x-3 pt-4">
                                            <button type="button" @click="closeCreateModal"
                                                    class="px-4 py-2 text-gray-700 hover:text-gray-900 font-medium">
                                                Отмена
                                            </button>
                                            <button type="submit" :disabled="loading"
                                                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50">
                                                <span x-show="!loading" x-text="editMode ? 'Сохранить' : 'Создать'"></span>
                                                <span x-show="loading">Сохранение...</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endauth

            <!-- Модальное окно просмотра новости -->
            <div x-show="showViewModal" 
                 x-transition 
                 @click.away="closeViewModal"
                 class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-6">
                            <div class="flex-1">
                                <h3 class="text-3xl font-bold text-gray-900 mb-2" x-text="viewNews.title"></h3>
                                
                                <!-- Мета-информация -->
                                <div class="flex flex-wrap items-center text-sm text-gray-600 space-x-4 mb-4">
                                    <span class="flex items-center">
                                        <i class="far fa-calendar mr-1"></i>
                                        <span x-text="viewNews.smart_date"></span>
                                    </span>
                                    <span class="flex items-center">
                                        <i class="far fa-clock mr-1"></i>
                                        <span x-text="viewNews.reading_time"></span>
                                    </span>
                                    <span class="flex items-center">
                                        <i class="far fa-user mr-1"></i>
                                        <span x-text="viewNews.author_name"></span>
                                    </span>
                                    <span class="flex items-center">
                                        <i class="far fa-eye mr-1"></i>
                                        <span x-text="viewNews.views + ' просмотров'"></span>
                                    </span>
                                    <span x-show="viewNews.is_edited" class="flex items-center">
                                        <i class="far fa-edit mr-1"></i>
                                        <span x-text="'Редактирована ' + viewNews.edit_time"></span>
                                    </span>
                                </div>
                            </div>
                            <button @click="closeViewModal" class="text-gray-400 hover:text-gray-600 ml-4">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>

                        <!-- Изображение -->
                        <div class="mb-6">
                            <img :src="viewNews.image_url" :alt="viewNews.title" 
                                 class="w-full h-64 md:h-96 object-cover rounded-lg">
                        </div>

                        <!-- Содержание -->
                        <div class="prose max-w-none news-content-modal" x-html="viewNews.content"></div>

                        <!-- Кнопки для админа -->
                        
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
    // Alpine.js компонент для управления новостями
    function newsPage() {
        return {
            // Состояние
            showCreateModal: false,
            showViewModal: false,
            editMode: false,
            loading: false,
            form: {
                id: null,
                title: '',
                excerpt: '',
                content: '',
                image: null,
                imagePreview: null,
                is_published: false
            },
            viewNews: {},

            // Методы
            openCreateModal() {
                this.editMode = false;
                this.form = {
                    id: null,
                    title: '',
                    excerpt: '',
                    content: '',
                    image: null,
                    imagePreview: null,
                    is_published: false
                };
                this.showCreateModal = true;
            },

            openEditModal(id) {
                this.editMode = true;
                this.loading = true;
                
                fetch(`/news/${id}/get`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.form = {
                                id: data.news.id,
                                title: data.news.title,
                                excerpt: data.news.excerpt,
                                content: data.news.content,
                                image: null,
                                imagePreview: data.news.image_url,
                                is_published: data.news.is_published
                            };
                            this.showCreateModal = true;
                        } else {
                            alert(data.message || 'Ошибка загрузки новости');
                        }
                    })
                    .catch(error => {
                        console.error('Ошибка:', error);
                        alert('Ошибка загрузки новости');
                    })
                    .finally(() => {
                        this.loading = false;
                    });
            },

            closeCreateModal() {
                this.showCreateModal = false;
            },

    async openViewModal(id) {
    this.loading = true;
    
    try {
        const response = await fetch(`/news/${id}/get`);
        const data = await response.json();
        
        if (data.success) {
            this.viewNews = data.news;
            this.showViewModal = true;
            
            // Сразу увеличиваем счетчик на 1 для мгновенного отображения
            const originalViews = this.viewNews.views;
            this.viewNews.views = originalViews + 1;
            
            // Затем отправляем запрос на сервер
            try {
                const viewsResponse = await fetch(`/news/${id}/views`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                });
                
                const viewsData = await viewsResponse.json();
                if (viewsData.success) {
                    // Обновляем счетчик просмотров в отображаемых данных
                    this.viewNews.views = viewsData.views;
                }
            } catch (viewsError) {
                console.error('Ошибка при увеличении просмотров:', viewsError);
                // Если запрос не удался, возвращаем оригинальное значение
                this.viewNews.views = originalViews;
            }
        } else {
            alert(data.message || 'Ошибка загрузки новости');
        }
    } catch (error) {
        console.error('Ошибка:', error);
        alert('Ошибка загрузки новости');
    } finally {
        this.loading = false;
    }
},
            closeViewModal() {
                this.showViewModal = false;
            },

            handleImageUpload(event) {
                const file = event.target.files[0];
                if (file) {
                    this.form.image = file;
                    this.form.imagePreview = URL.createObjectURL(file);
                }
            },

 saveNews() {
    this.loading = true;
    
    const formData = new FormData();
    formData.append('title', this.form.title);
    formData.append('excerpt', this.form.excerpt);
    formData.append('content', this.form.content);
    formData.append('is_published', this.form.is_published ? 1 : 0);
    
    if (this.form.image) {
        formData.append('image', this.form.image);
    }
    
    // Для обновления добавляем метод PUT в заголовки
    let url = '/news';
    let method = 'POST';
    
    if (this.editMode && this.form.id) {
        url = `/news/${this.form.id}`;
        method = 'POST'; // Laravel принимает POST с _method=PUT
        
        // Для Laravel используем _method для указания PUT
        formData.append('_method', 'PUT');
    }
    
    fetch(url, {
        method: method,
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            // Не добавляем Content-Type для FormData - браузер установит его автоматически
        }
    })
    .then(response => {
        // Проверяем успешность ответа
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            this.closeCreateModal();
            location.reload();
        } else {
            // Показываем ошибки валидации если есть
            if (data.errors) {
                const errorMessages = Object.values(data.errors).flat().join('\n');
                alert(`Ошибки валидации:\n${errorMessages}`);
            } else {
                alert(data.message || 'Ошибка сохранения новости');
            }
        }
    })
    .catch(error => {
        console.error('Ошибка:', error);
        alert('Ошибка сохранения новости: ' + error.message);
    })
    .finally(() => {
        this.loading = false;
    });
},

            deleteNews(id) {
                if (confirm('Вы уверены, что хотите удалить эту новость?')) {
                    fetch(`/news/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert(data.message || 'Ошибка удаления новости');
                        }
                    })
                    .catch(error => {
                        console.error('Ошибка:', error);
                        alert('Ошибка удаления новости');
                    });
                }
            },

            togglePublish(id) {
                fetch(`/news/${id}/toggle-publish`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Ошибка изменения статуса');
                    }
                })
                .catch(error => {
                    console.error('Ошибка:', error);
                    alert('Ошибка изменения статуса');
                });
            },

            editNews(id) {
                this.closeViewModal();
                this.openEditModal(id);
            }
        }
    }

    // Глобальные переменные и функции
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

    // Закрытие меню профиля при клике вне его
    document.addEventListener('click', function(event) {
        const profileMenu = document.querySelector('[x-data]');
        const profileButton = document.querySelector('button[onclick*="menuOpen"]');
        
        if (profileMenu && profileButton && !profileMenu.contains(event.target) && !profileButton.contains(event.target)) {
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
</script>
</body>
</html>