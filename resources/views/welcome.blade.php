<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="icon" href="{{ asset('icons8-window-16.png') }}" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Оконный завод WinPro</title>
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
        .dark nav a {
            color: var(--text-primary) !important;
        }
        .dark nav a:hover {
            color: var(--text-accent) !important;
        }
        .dark .window-type-option {
            background: var(--bg-secondary);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        .dark .window-preview {
            background: var(--bg-secondary);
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

        .dark .faq-answer {
            color: var(--text-secondary);
        }

        .dark .quick-question {
            background: var(--bg-tertiary);
            color: var(--text-primary);
        }

        .dark .quick-question:hover {
            background: var(--border-color);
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

.dark .faq-answer p {
    color: var(--text-secondary);
}

.dark .faq-answer ul {
    color: var(--text-secondary);
}

.dark .window-type-option {
    background: var(--bg-secondary);
    border-color: var(--border-color);
}

.dark .window-type-option.active {
    border-color: var(--text-accent);
    box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.2);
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

        .product-card, .advantage-card, .project-card, .profile-card {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }
        
        .product-card::before, .advantage-card::before, .project-card::before, .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 1rem;
        }
        
        .product-content, .advantage-content, .project-content, .profile-content {
            position: relative;
            z-index: 10;
        }

        .advantage-card::before {
            background: rgba(0, 0, 0, 0.4);
        }
        
        .project-card::before {
            border-radius: 0;
        }
        
        .profile-card::before {
            background: rgba(0, 0, 0, 0.6);
        }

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

        .faq-answer {
            line-height: 1.6;
        }
        .faq-answer p {
            margin-bottom: 1rem;
        }
        .faq-answer ul {
            list-style-type: disc;
            margin-left: 1.5rem;
            margin-bottom: 1rem;
        }
        .faq-answer li {
            margin-bottom: 0.5rem;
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

        .color-circle {
            display: inline-block;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 1px solid #ccc;
            margin-right: 5px;
        }
        .color-white {
            background-color: #ffffff;
        }
        .color-gray {
            background-color: #808080;
        }
        .color-black {
            background-color: #000000;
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
        .lamination-option {
    transition: all 0.3s ease;
    cursor: pointer;
    background: var(--bg-primary);
    border: 1px solid var(--border-color);
    color: var(--text-primary);
}

.lamination-option:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.lamination-option.active {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    transform: translateY(-2px);
}

#lamination-interior, #lamination-texture {
    transition: background-image 0.5s ease-in-out;
}

        .window-type-option {
            transition: all 0.3s ease;
            cursor: pointer;
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
        }
        .window-type-option:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        .window-type-option.active {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
        .window-preview {
            transition: all 0.3s ease;
            background: var(--bg-primary);
            color: var(--text-primary);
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

button.text-red-600.dark\:text-red-400:hover {
    color: #ef4444 !important;
}

/* Для светлой темы - оставляем стандартный красный */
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
            background: var(--text-accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid var(--profile-bg);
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
            background: linear-gradient(var(--profile-bg), var(--profile-bg)) padding-box,
                        linear-gradient(135deg, var(--text-accent), #8b5cf6) border-box;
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

<!-- resources/views/components/header.blade.php -->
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
                <div class="swiper-slide" style="background-image: url('/images/hero/slide1.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="WINPRO WINDOW FACTORY" data-ru="ОКОННЫЙ ЗАВОД WINPRO">ОКОННЫЙ ЗАВОД WINPRO</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Manufacturer of plastic windows and aluminum structures since 2014" data-ru="Производитель пластиковых окон и алюминиевых конструкций с 2014 года">Производитель пластиковых окон и алюминиевых конструкций с 2014 года</p>
                        <a href="#products" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="View Products" data-ru="Смотреть продукцию">Смотреть продукцию</a>
                    </div>
                </div>
                <div class="swiper-slide" style="background-image: url('/images/hero/slide2.jpg')">
                    <div class="text-center max-w-4xl mx-auto px-4">
                        <h1 class="text-5xl md:text-7xl font-bold mb-6" data-en="WinPro - leading global manufacturer of window systems" data-ru="WinPro - ведущий мировой производитель оконных систем">WinPro - ведущий мировой производитель оконных систем</h1>
                        <p class="text-xl md:text-2xl mb-10 opacity-90" data-en="Quality and innovation in every product" data-ru="Качество и инновации в каждом изделии">Качество и инновации в каждом изделии</p>
                        <a href="#about" class="bg-white text-blue-600 px-10 py-4 rounded-lg text-xl font-semibold hover:bg-gray-100 transition duration-300" data-en="Learn More" data-ru="Узнать больше">Узнать больше</a>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <section class="py-20 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl p-8 shadow-lg hover-lift">
                    <div class="text-center mb-6">
                        <i class="fas fa-clipboard-check text-blue-600 text-4xl mb-4"></i>
                        <h3 class="text-2xl font-bold text-gray-900" data-en="Quality Control" data-ru="Контроль качества">Контроль качества</h3>
                    </div>
                    <p class="text-gray-600 text-center" data-en="WinPro carries out complex multi-stage quality control of extrusion. All enterprises of the concern are connected via satellite communication with the central control panel of WINPRO AG." data-ru="WinPro осуществляет сложный многоступенчатый контроль качества экструзии. Все предприятия концерна через систему спутниковой связи связаны с центральным контрольным пультом WINPRO AG.">
                        WinPro осуществляет сложный многоступенчатый контроль качества экструзии. Все предприятия концерна через систему спутниковой связи связаны с центральным контрольным пультом WINPRO AG.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-lg hover-lift">
                    <div class="text-center mb-6">
                        <i class="fas fa-palette text-blue-600 text-4xl mb-4"></i>
                        <h3 class="text-2xl font-bold text-gray-900" data-en="Design and Durability" data-ru="Дизайн и долговечность">Дизайн и долговечность</h3>
                    </div>
                    <p class="text-gray-600 text-center" data-en="High-quality plastic, resistant to environmental influences, smooth surface in any color and design." data-ru="Высококачественный пластик, устойчивый к воздействиям внешней среды, ровная гладкая поверхность в любом цвете и дизайне.">
                        Высококачественный пластик, устойчивый к воздействиям внешней среды, ровная гладкая поверхность в любом цвете и дизайне.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-lg hover-lift">
                    <div class="text-center mb-6">
                        <i class="fas fa-shield-alt text-blue-600 text-4xl mb-4"></i>
                        <h3 class="text-2xl font-bold text-gray-900" data-en="Strength and Reliability" data-ru="Прочность и надёжность">Прочность и надёжность</h3>
                    </div>
                    <p class="text-gray-600 text-center" data-en="The use of special reinforcing amplifiers ensures high structural stability." data-ru="Использование специальных армирующих усилителей обеспечивает высокую стабильность конструкции.">
                        Использование специальных армирующих усилителей обеспечивает высокую стабильность конструкции.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-16 text-gray-900" data-en="Why Choose Us?" data-ru="Почему нас выбирают?">Почему нас выбирают?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="advantage-card rounded-2xl p-8 shadow-lg hover-lift text-center min-h-96" style="background-image: url('/images/advantages/production.jpg')">
                    <div class="advantage-content text-white h-full flex flex-col justify-center">
                        <h3 class="text-3xl font-bold mb-4">35 000 м²</h3>
                        <p class="text-lg" data-en="Modern production facilities" data-ru="Современные производственные мощности">Современные производственные мощности</p>
                    </div>
                </div>
                <div class="advantage-card rounded-2xl p-8 shadow-lg hover-lift text-center min-h-96" style="background-image: url('/images/advantages/products.jpg')">
                    <div class="advantage-content text-white h-full flex flex-col justify-center">
                        <h3 class="text-3xl font-bold mb-4">1000</h3>
                        <p class="text-lg" data-en="High productivity" data-ru="Высокая производительность">Высокая производительность</p>
                    </div>
                </div>
                <div class="advantage-card rounded-2xl p-8 shadow-lg hover-lift text-center min-h-96" style="background-image: url('/images/advantages/staff.jpg')">
                    <div class="advantage-content text-white h-full flex flex-col justify-center">
                        <h3 class="text-3xl font-bold mb-4">150</h3>
                        <p class="text-lg" data-en="Qualified specialists" data-ru="Квалифицированные специалисты">Квалифицированные специалисты</p>
                    </div>
                </div>
                <div class="advantage-card rounded-2xl p-8 shadow-lg hover-lift text-center min-h-96" style="background-image: url('/images/advantages/partners.jpg')">
                    <div class="advantage-content text-white h-full flex flex-col justify-center">
                        <h3 class="text-3xl font-bold mb-4">2 000</h3>
                        <p class="text-lg" data-en="Partners across Russia" data-ru="Партнёры по всей России">Партнёры по всей России</p>
                    </div>
                </div>
                <div class="advantage-card rounded-2xl p-8 shadow-lg hover-lift text-center min-h-96" style="background-image: url('/images/advantages/years.jpg')">
                    <div class="advantage-content text-white h-full flex flex-col justify-center">
                        <h3 class="text-3xl font-bold mb-4">10</h3>
                        <p class="text-lg" data-en="Years on the market" data-ru="Лет на рынке">Лет на рынке</p>
                    </div>
                </div>
                <div class="advantage-card rounded-2xl p-8 shadow-lg hover-lift text-center min-h-96" style="background-image: url('/images/advantages/logistics.jpg')">
                    <div class="advantage-content text-white h-full flex flex-col justify-center">
                        <h3 class="text-3xl font-bold mb-4" data-en="Own logistics" data-ru="Своя логистика">Своя логистика</h3>
                        <p class="text-lg" data-en="Fast delivery" data-ru="Быстрая доставка">Быстрая доставка</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-4xl font-bold mb-6 text-gray-900" data-en="About WinPro" data-ru="О компании WinPro">О компании WinPro</h2>
                <p class="text-lg text-gray-600 mb-6" data-en="WinPro is a leading global manufacturer of window systems, offering innovative solutions for glazing residential and commercial premises." data-ru="WinPro - ведущий мировой производитель оконных систем, предлагающий инновационные решения для остекления жилых и коммерческих помещений.">
                    WinPro - ведущий мировой производитель оконных систем, предлагающий инновационные решения 
                    для остекления жилых и коммерческих помещений.
                </p>
                <p class="text-lg text-gray-600 mb-8" data-en="Our company has been operating since 2014 and during this time has established itself as a reliable partner, offering quality products and professional service." data-ru="Наша компания работает с 2014 года и за это время зарекомендовала себя как надежный партнер, предлагающий качественную продукцию и профессиональный сервис.">
                    Наша компания работает с 2014 года и за это время зарекомендовала себя как надежный партнер, 
                    предлагающий качественную продукцию и профессиональный сервис.
                </p>
                <a href="{{ route('about') }}" class="inline-block">
                    <button class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift" data-en="More about company" data-ru="Подробнее о компании">
                        Подробнее о компании
                    </button>
                </a>
            </div>
            <div class="bg-cover bg-center rounded-2xl h-96" style="background-image: url('/images/about/factory.jpg')"></div>
        </div>
    </div>
</section>

<section id="calculator" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="success-message" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <strong class="font-bold">Успешно!</strong>
            <span class="block sm:inline">Ваша заявка отправлена. Менеджер свяжется с вами в ближайшее время.</span>
            <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <title>Close</title>
                    <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                </svg>
            </span>
        </div>
        
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="PVC Window Calculator" data-ru="Калькулятор окон ПВХ">Калькулятор окон ПВХ</h2>
        <p class="text-xl text-center text-gray-600 mb-16" data-en="On this page you can create a preliminary application, based on which the manager will make a calculation." data-ru="На этой странице можно сформировать предварительную заявку, на основании которой менеджер выполнит расчёт.">На этой странице можно сформировать предварительную заявку, на основании которой менеджер выполнит расчёт.</p>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1">
                <h3 class="text-2xl font-bold mb-6" data-en="Select Window Type" data-ru="Выберите тип окна">Выберите тип окна</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="window-type-option border-2 border-blue-500 bg-white rounded-xl p-4 text-center cursor-pointer hover-lift active"
                         data-type="single" data-img="/images/calculate/single.jpg" data-price="8500" data-name="Одностворчатое окно" data-name-en="Single-leaf window">
                        <img src="/images/calculate/single.jpg" alt="Одностворчатое окно" class="w-full h-32 object-cover rounded-lg mx-auto mb-3">
                        <span class="font-medium" data-en="Single-leaf" data-ru="Одностворчатое">Одностворчатое</span>
                    </div>
                    <div class="window-type-option border border-gray-300 bg-white rounded-xl p-4 text-center cursor-pointer hover-lift"
                         data-type="double" data-img="/images/calculate/double.jpg" data-price="12500" data-name="Двухстворчатое окно" data-name-en="Double-leaf window">
                        <img src="/images/calculate/double.jpg" alt="Двухстворчатое окно" class="w-full h-32 object-cover rounded-lg mx-auto mb-3">
                        <span class="font-medium" data-en="Double-leaf" data-ru="Двухстворчатое">Двухстворчатое</span>
                    </div>
                    <div class="window-type-option border border-gray-300 bg-white rounded-xl p-4 text-center cursor-pointer hover-lift"
                         data-type="triple" data-img="/images/calculate/triple.jpg" data-price="15200" data-name="Трехстворчатое окно" data-name-en="Triple-leaf window">
                        <img src="/images/calculate/triple.jpg" alt="Трехстворчатое окно" class="w-full h-32 object-cover rounded-lg mx-auto mb-3">
                        <span class="font-medium" data-en="Triple-leaf" data-ru="Трехстворчатое">Трехстворчатое</span>
                    </div>
                    <div class="window-type-option border border-gray-300 bg-white rounded-xl p-4 text-center cursor-pointer hover-lift"
                         data-type="balcony" data-img="/images/calculate/balcony.jpg" data-price="21000" data-name="Балконный блок" data-name-en="Balcony block">
                        <img src="/images/calculate/balcony.jpg" alt="Балконный блок" class="w-full h-32 object-cover rounded-lg mx-auto mb-3">
                        <span class="font-medium" data-en="Balcony block" data-ru="Балконный блок">Балконный блок</span>
                    </div>
                </div>

                <div class="mt-8 bg-gray-50 rounded-2xl p-6">
                    <h4 class="text-lg font-semibold mb-4" data-en="Window Parameters" data-ru="Параметры окна">Параметры окна</h4>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Width, mm" data-ru="Ширина, мм">Ширина, мм</label>
                            <input type="number" id="window-width" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="1300" min="400" max="3000">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Height, mm" data-ru="Высота, мм">Высота, мм</label>
                            <input type="number" id="window-height" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="1460" min="400" max="3000">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Glass Unit" data-ru="Стеклопакет">Стеклопакет</label>
                        <select id="glass-unit" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="2500" data-en="Single-chamber" data-ru="Однокамерный">Однокамерный</option>
                            <option value="3500" selected data-en="Double-chamber" data-ru="Двухкамерный">Двухкамерный</option>
                            <option value="4200" data-en="Energy-saving" data-ru="Энергосберегающий">Энергосберегающий</option>
                            <option value="4800" data-en="Soundproofing" data-ru="Шумоизоляционный">Шумоизоляционный</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2" data-en="Color" data-ru="Цвет">Цвет</label>
                        <select id="window-color" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="0" data-en="White" data-ru="Белый">Белый</option>
                            <option value="1500" data-en="Brown" data-ru="Коричневый">Коричневый</option>
                            <option value="2000" data-en="Golden oak" data-ru="Золотой дуб">Золотой дуб</option>
                            <option value="2500" data-en="Dark oak" data-ru="Темный дуб">Темный дуб</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-1 flex items-center justify-center">
                <div class="window-preview bg-white rounded-2xl p-8 shadow-lg w-full text-center">
                    <h3 class="text-xl font-bold mb-4" id="preview-window-type" data-en="Single-leaf window" data-ru="Одностворчатое окно">Одностворчатое окно</h3>
                    <div class="mb-4 text-gray-600" id="preview-window-size">1300 × 1460 мм</div>
                    <div id="window-image" class="mb-6">
                        <img id="selected-window-img" src="/images/calculate/single.jpg" alt="Выбранное окно" class="w-full h-auto rounded-lg">
                    </div>
                    
                    <div class="bg-gray-50 rounded-xl p-4 mb-6">
                        <h4 class="font-semibold mb-3" data-en="Sashes" data-ru="Створки">Створки</h4>
                        <div class="grid grid-cols-1 gap-2 text-sm" id="sashes-container">
                            <div class="bg-white p-2 rounded" data-en="1 sash<br>Swing" data-ru="1 створка<br>Поворотная">1 створка<br>Поворотная</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-1">
                <div class="bg-blue-50 rounded-2xl p-6 h-full">
                    <h3 class="text-2xl font-bold mb-6" data-en="Additional Options" data-ru="Дополнительные опции">Дополнительные опции</h3>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2" data-en="House Type" data-ru="Тип дома">Тип дома</label>
                        <select id="house-type" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="panel" data-en="Panel" data-ru="Панельный">Панельный</option>
                            <option value="brick" selected data-en="Brick" data-ru="Кирпичный">Кирпичный</option>
                            <option value="monolithic" data-en="Monolithic" data-ru="Монолитный">Монолитный</option>
                            <option value="wooden" data-en="Wooden" data-ru="Деревянный">Деревянный</option>
                        </select>
                    </div>
                    
                    <div class="space-y-3 mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" id="windowsill" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2" data-en="Windowsill" data-ru="Подоконник">Подоконник</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" id="drains" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2" data-en="Drains" data-ru="Отливы">Отливы</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" id="slopes" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2" data-en="Slopes" data-ru="Откосы">Откосы</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" id="mosquito-net" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2" data-en="Mosquito net" data-ru="Москитная сетка">Москитная сетка</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" id="installation" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" checked>
                            <span class="ml-2" data-en="Installation" data-ru="Монтаж">Монтаж</span>
                        </label>
                    </div>
                    
                    <div id="calculation-result" class="bg-white rounded-xl p-6 text-left space-y-4 mt-8 hidden">
                        <div class="flex justify-between">
                            <span class="window-type-text" data-en="Window:" data-ru="Окно:">Окно:</span>
                            <span class="font-semibold" id="window-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Glass unit:" data-ru="Стеклопакет:">Стеклопакет:</span>
                            <span class="font-semibold" id="glass-unit-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Color:" data-ru="Цвет:">Цвет:</span>
                            <span class="font-semibold" id="color-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Windowsill:" data-ru="Подоконник:">Подоконник:</span>
                            <span class="font-semibold" id="windowsill-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Drains:" data-ru="Отливы:">Отливы:</span>
                            <span class="font-semibold" id="drains-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Slopes:" data-ru="Откосы:">Откосы:</span>
                            <span class="font-semibold" id="slopes-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Mosquito net:" data-ru="Москитная сетка:">Москитная сетка:</span>
                            <span class="font-semibold" id="mosquito-net-cost">0 ₽</span>
                        </div>
                        <div class="flex justify-between">
                            <span data-en="Installation:" data-ru="Монтаж:">Монтаж:</span>
                            <span class="font-semibold" id="installation-cost">0 ₽</span>
                        </div>
                        <hr>
                        <div class="flex justify-between text-lg font-bold">
                            <span data-en="Total:" data-ru="Итого:">Итого:</span>
                            <span id="total-cost">0 ₽</span>
                        </div>
                    </div>
                    
                    <button id="calculate-btn" class="w-full mt-6 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300" data-en="Calculate" data-ru="Рассчитать">
                        Рассчитать
                    </button>
                    
                    <button id="submit-application" class="w-full mt-6 bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300 hidden" data-en="Submit Application" data-ru="Оставить заявку">
                        Оставить заявку
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const windowTypeOptions = document.querySelectorAll('.window-type-option');
    const calculateBtn = document.getElementById('calculate-btn');
    const submitBtn = document.getElementById('submit-application');
    const calculationResult = document.getElementById('calculation-result');
    const successMessage = document.getElementById('success-message');
    const sashesContainer = document.getElementById('sashes-container');
    
    const prices = {
        windowsill: 2500,
        drains: 1800,
        slopes: 3200,
        mosquitoNet: 850,
        installation: 3000
    };
    
    const sashesConfig = {
        single: [
            { number: 1, type: 'Поворотная', typeEn: 'Swing' }
        ],
        double: [
            { number: 1, type: 'Поворотная', typeEn: 'Swing' },
            { number: 2, type: 'Поворотная', typeEn: 'Swing' }
        ],
        triple: [
            { number: 1, type: 'Поворотная', typeEn: 'Swing' },
            { number: 2, type: 'Поворотная', typeEn: 'Swing' },
            { number: 3, type: 'Поворотная', typeEn: 'Swing' }
        ],
        balcony: [
            { number: 1, type: 'Поворотная', typeEn: 'Swing' },
            { number: 2, type: 'Поворотно-откидная', typeEn: 'Tilt and turn' }
        ]
    };
    
    function updateWindowPreview(selectedOption) {
        const windowType = selectedOption.getAttribute('data-type');
        const imgSrc = selectedOption.getAttribute('data-img');
        const windowName = selectedOption.getAttribute('data-name');
        const windowNameEn = selectedOption.getAttribute('data-name-en');
        
        document.getElementById('selected-window-img').src = imgSrc;
        
        const previewTitle = document.getElementById('preview-window-type');
        previewTitle.textContent = windowName;
        previewTitle.setAttribute('data-ru', windowName);
        previewTitle.setAttribute('data-en', windowNameEn);
        
        updateSashesPreview(windowType);
        
        document.querySelector('.window-type-text').textContent = windowName + ':';
    }
    
    function updateSashesPreview(windowType) {
        sashesContainer.innerHTML = '';
        
        const sashes = sashesConfig[windowType];
        
        let gridCols = 'grid-cols-1';
        if (sashes.length === 2) {
            gridCols = 'grid-cols-2';
        } else if (sashes.length >= 3) {
            gridCols = 'grid-cols-3';
        }
        
        sashesContainer.className = `grid ${gridCols} gap-2 text-sm`;
        
        sashes.forEach(sash => {
            const sashElement = document.createElement('div');
            sashElement.className = 'bg-white p-2 rounded';
            sashElement.innerHTML = `${sash.number} створка<br>${sash.type}`;
            sashElement.setAttribute('data-ru', `${sash.number} створка<br>${sash.type}`);
            sashElement.setAttribute('data-en', `${sash.number} sash<br>${sash.typeEn}`);
            sashesContainer.appendChild(sashElement);
        });
    }
    
    windowTypeOptions.forEach(option => {
        option.addEventListener('click', function() {
            windowTypeOptions.forEach(opt => {
                opt.classList.remove('active', 'border-2', 'border-blue-500');
                opt.classList.add('border', 'border-gray-300');
            });
            
            this.classList.add('active', 'border-2', 'border-blue-500');
            this.classList.remove('border', 'border-gray-300');
            
            updateWindowPreview(this);
        });
    });
    
    function updateWindowSize() {
        const width = document.getElementById('window-width').value;
        const height = document.getElementById('window-height').value;
        document.getElementById('preview-window-size').textContent = `${width} × ${height} мм`;
    }
    
    document.getElementById('window-width').addEventListener('input', updateWindowSize);
    document.getElementById('window-height').addEventListener('input', updateWindowSize);
    
    calculateBtn.addEventListener('click', function() {
        const activeWindowType = document.querySelector('.window-type-option.active');
        const windowPrice = parseInt(activeWindowType.getAttribute('data-price'));
        const width = parseInt(document.getElementById('window-width').value);
        const height = parseInt(document.getElementById('window-height').value);
        const area = (width * height) / 1000000;
        const glassUnitSelect = document.getElementById('glass-unit');
        const glassUnitPrice = parseInt(glassUnitSelect.options[glassUnitSelect.selectedIndex].value);
        const colorSelect = document.getElementById('window-color');
        const colorPrice = parseInt(colorSelect.options[colorSelect.selectedIndex].value);
        const windowCost = Math.round(windowPrice * area);
        const windowsillCost = document.getElementById('windowsill').checked ? prices.windowsill : 0;
        const drainsCost = document.getElementById('drains').checked ? prices.drains : 0;
        const slopesCost = document.getElementById('slopes').checked ? prices.slopes : 0;
        const mosquitoNetCost = document.getElementById('mosquito-net').checked ? prices.mosquitoNet : 0;
        const installationCost = document.getElementById('installation').checked ? prices.installation : 0;

        const totalCost = windowCost + glassUnitPrice + colorPrice + windowsillCost + drainsCost + 
                         slopesCost + mosquitoNetCost + installationCost;
        
        document.getElementById('window-cost').textContent = formatPrice(windowCost) + ' ₽';
        document.getElementById('glass-unit-cost').textContent = formatPrice(glassUnitPrice) + ' ₽';
        document.getElementById('color-cost').textContent = formatPrice(colorPrice) + ' ₽';
        document.getElementById('windowsill-cost').textContent = formatPrice(windowsillCost) + ' ₽';
        document.getElementById('drains-cost').textContent = formatPrice(drainsCost) + ' ₽';
        document.getElementById('slopes-cost').textContent = formatPrice(slopesCost) + ' ₽';
        document.getElementById('mosquito-net-cost').textContent = formatPrice(mosquitoNetCost) + ' ₽';
        document.getElementById('installation-cost').textContent = formatPrice(installationCost) + ' ₽';
        document.getElementById('total-cost').textContent = formatPrice(totalCost) + ' ₽';
        
        calculationResult.classList.remove('hidden');
        submitBtn.classList.remove('hidden');
        
        calculationResult.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
    
    submitBtn.addEventListener('click', function() {
        
        successMessage.classList.remove('hidden');
        
        successMessage.scrollIntoView({ behavior: 'smooth', block: 'start' });
        
        setTimeout(() => {
            successMessage.classList.add('hidden');
        }, 5000);
    });
    
    const closeMessageBtn = successMessage.querySelector('svg');
    closeMessageBtn.addEventListener('click', function() {
        successMessage.classList.add('hidden');
    });
    
    function formatPrice(price) {
        return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
    }
    
    const initialActiveOption = document.querySelector('.window-type-option.active');
    updateWindowPreview(initialActiveOption);
});
</script>

<style>
.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.hidden {
    display: none;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const windowTypeOptions = document.querySelectorAll('.window-type-option');
    const calculateBtn = document.getElementById('calculate-btn');
    const submitBtn = document.getElementById('submit-application');
    const calculationResult = document.getElementById('calculation-result');
    const successMessage = document.getElementById('success-message');
    
    const prices = {
        windowsill: 2500,
        drains: 1800,
        slopes: 3200,
        mosquitoNet: 850,
        installation: 3000
    };
    
    windowTypeOptions.forEach(option => {
        option.addEventListener('click', function() {
            windowTypeOptions.forEach(opt => {
                opt.classList.remove('active', 'border-2', 'border-blue-500');
                opt.classList.add('border', 'border-gray-300');
            });
            
            this.classList.add('active', 'border-2', 'border-blue-500');
            this.classList.remove('border', 'border-gray-300');
            
            const imgSrc = this.getAttribute('data-img');
            document.getElementById('selected-window-img').src = imgSrc;
            
            const windowTypeText = this.querySelector('span').textContent;
            document.getElementById('preview-window-type').textContent = windowTypeText;
            
            document.querySelector('.window-type-text').textContent = windowTypeText + ':';
        });
    });
    
    function updateWindowSize() {
        const width = document.getElementById('window-width').value;
        const height = document.getElementById('window-height').value;
        document.getElementById('preview-window-size').textContent = `${width} × ${height} мм`;
    }
    
    document.getElementById('window-width').addEventListener('input', updateWindowSize);
    document.getElementById('window-height').addEventListener('input', updateWindowSize);
    
    calculateBtn.addEventListener('click', function() {
        const activeWindowType = document.querySelector('.window-type-option.active');
        const windowPrice = parseInt(activeWindowType.getAttribute('data-price'));
        const width = parseInt(document.getElementById('window-width').value);
        const height = parseInt(document.getElementById('window-height').value);
        const area = (width * height) / 1000000;
        const glassUnitSelect = document.getElementById('glass-unit');
        const glassUnitPrice = parseInt(glassUnitSelect.options[glassUnitSelect.selectedIndex].value);
        const colorSelect = document.getElementById('window-color');
        const colorPrice = parseInt(colorSelect.options[colorSelect.selectedIndex].value);
        const windowCost = Math.round(windowPrice * area);
        const windowsillCost = document.getElementById('windowsill').checked ? prices.windowsill : 0;
        const drainsCost = document.getElementById('drains').checked ? prices.drains : 0;
        const slopesCost = document.getElementById('slopes').checked ? prices.slopes : 0;
        const mosquitoNetCost = document.getElementById('mosquito-net').checked ? prices.mosquitoNet : 0;
        const installationCost = document.getElementById('installation').checked ? prices.installation : 0;
        const totalCost = windowCost + glassUnitPrice + colorPrice + windowsillCost + drainsCost + 
                         slopesCost + mosquitoNetCost + installationCost;
        
        document.getElementById('window-cost').textContent = formatPrice(windowCost) + ' ₽';
        document.getElementById('glass-unit-cost').textContent = formatPrice(glassUnitPrice) + ' ₽';
        document.getElementById('color-cost').textContent = formatPrice(colorPrice) + ' ₽';
        document.getElementById('windowsill-cost').textContent = formatPrice(windowsillCost) + ' ₽';
        document.getElementById('drains-cost').textContent = formatPrice(drainsCost) + ' ₽';
        document.getElementById('slopes-cost').textContent = formatPrice(slopesCost) + ' ₽';
        document.getElementById('mosquito-net-cost').textContent = formatPrice(mosquitoNetCost) + ' ₽';
        document.getElementById('installation-cost').textContent = formatPrice(installationCost) + ' ₽';
        document.getElementById('total-cost').textContent = formatPrice(totalCost) + ' ₽';
        
        calculationResult.classList.remove('hidden');
        submitBtn.classList.remove('hidden');
        
        calculationResult.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
    
    submitBtn.addEventListener('click', function() {
        
        successMessage.classList.remove('hidden');
        
        successMessage.scrollIntoView({ behavior: 'smooth', block: 'start' });
        
        setTimeout(() => {
            successMessage.classList.add('hidden');
        }, 5000);
    });
    
    const closeMessageBtn = successMessage.querySelector('svg');
    closeMessageBtn.addEventListener('click', function() {
        successMessage.classList.add('hidden');
    });
    
    function formatPrice(price) {
        return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
    }
});
</script>

<style>
.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.hidden {
    display: none;
}
</style>

<section id="products" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-900" data-en="Products" data-ru="Продукция">Продукция</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="product-card rounded-2xl p-8 min-h-96 hover-lift" style="background-image: url('/images/products/windows.jpg')">
                <div class="product-content text-white h-full flex flex-col justify-between">
                    <div>
                        <h3 class="text-3xl font-bold mb-4" data-en="Plastic Windows" data-ru="Пластиковые окна">Пластиковые окна</h3>
                        <p class="text-lg mb-6 opacity-90" data-en="Energy-efficient PVC windows with multi-chamber profiles. Excellent thermal insulation, soundproofing, and protection from drafts. Various opening mechanisms and design options." data-ru="Энергоэффективные окна из ПВХ с многокамерными профилями. Отличная теплоизоляция, шумоподавление и защита от сквозняков. Различные механизмы открывания и варианты дизайна.">
                            Энергоэффективные окна из ПВХ с многокамерными профилями. Отличная теплоизоляция, шумоподавление и защита от сквозняков. Различные механизмы открывания и варианты дизайна.
                        </p>
                    </div>
                    <a href="{{ route('windows') }}" class="block">
                        <button class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift w-full" data-en="More details" data-ru="Подробнее">
                            Подробнее
                        </button>
                    </a>
                </div>
            </div>

            <div class="product-card rounded-2xl p-8 min-h-96 hover-lift" style="background-image: url('/images/products/doors.jpg')">
                <div class="product-content text-white h-full flex flex-col justify-between">
                    <div>
                        <h3 class="text-3xl font-bold mb-4" data-en="Doors" data-ru="Двери">Двери</h3>
                        <p class="text-lg mb-6 opacity-90" data-en="PVC entrance and interior doors. Enhanced burglary protection, durability, and weather resistance. Modern designs that combine security with aesthetic appeal." data-ru="ПВХ входные и межкомнатные двери. Повышенная защита от взлома, долговечность и устойчивость к погодным условиям. Современный дизайн, сочетающий безопасность с эстетикой.">
                            ПВХ входные и межкомнатные двери. Повышенная защита от взлома, долговечность и устойчивость к погодным условиям. Современный дизайн, сочетающий безопасность с эстетикой.
                        </p>
                    </div>
                    <a href="{{ route('doors') }}" class="block">
                        <button class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift w-full" data-en="More details" data-ru="Подробнее">
                            Подробнее
                        </button>
                    </a>
                </div>
            </div>

            <div class="product-card rounded-2xl p-8 min-h-96 hover-lift" style="background-image: url('/images/products/aluminum.jpg')">
                <div class="product-content text-white h-full flex flex-col justify-between">
                    <div>
                        <h3 class="text-3xl font-bold mb-4" data-en="Aluminum Profile" data-ru="Алюминиевый профиль">Алюминиевый профиль</h3>
                        <p class="text-lg mb-6 opacity-90" data-en="Lightweight and durable aluminum profile systems for facades, partitions, and panoramic glazing. Corrosion resistant, suitable for large openings and modern architectural solutions." data-ru="Лёгкие и прочные алюминиевые профильные системы для фасадов, перегородок и панорамного остекления. Устойчивы к коррозии, подходят для больших проёмов и современных архитектурных решений.">
                            Лёгкие и прочные алюминиевые профильные системы для фасадов, перегородок и панорамного остекления. Устойчивы к коррозии, подходят для больших проёмов и современных архитектурных решений.
                        </p>
                    </div>
                    <a href="{{ route('aluminum') }}" class="block">
                        <button class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift w-full" data-en="More details" data-ru="Подробнее">
                            Подробнее
                        </button>
                    </a>
                </div>
            </div>

            <div class="product-card rounded-2xl p-8 min-h-96 hover-lift" style="background-image: url('/images/products/glass.jpg')">
                <div class="product-content text-white h-full flex flex-col justify-between">
                    <div>
                        <h3 class="text-3xl font-bold mb-4" data-en="Glass Units" data-ru="Стеклопакеты">Стеклопакеты</h3>
                        <p class="text-lg mb-6 opacity-90" data-en="Modern double-glazed windows with different numbers of chambers, filled with inert gas. Provide high thermal insulation, reduce heat loss, and prevent condensation." data-ru="Современные стеклопакеты с разным количеством камер, заполненные инертным газом. Обеспечивают высокую теплоизоляцию, снижают теплопотери и предотвращают образование конденсата.">
                            Современные стеклопакеты с разным количеством камер, заполненные инертным газом. Обеспечивают высокую теплоизоляцию, снижают теплопотери и предотвращают образование конденсата.
                        </p>
                    </div>
                    <a href="{{ route('glass') }}" class="block">
                        <button class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift w-full" data-en="More details" data-ru="Подробнее">
                            Подробнее
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-900" data-en="PVC Profiles Comparison" data-ru="Сравнение ПВХ профилей">Сравнение ПВХ профилей</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="profile-card relative rounded-2xl p-6 shadow-lg hover-lift min-h-96 overflow-hidden">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/images/profiles/softline82.jpg')"></div>
                <div class="absolute inset-0 bg-black bg-opacity-40"></div>
                <div class="profile-content text-white h-full flex flex-col justify-between relative z-10">
                    <div>
                        <h3 class="text-2xl font-bold mb-4">WinPro Softline 82</h3>
                        <p class="text-blue-200 mb-4" data-en="Perfect for large cottages" data-ru="Идеально для больших коттеджей">Идеально для больших коттеджей</p>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span data-en="Installation width:" data-ru="Монтажная ширина:">Монтажная ширина:</span>
                                <span class="font-semibold">82 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Glass unit:" data-ru="Стеклопакет:">Стеклопакет:</span>
                                <span class="font-semibold">44 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Air chambers:" data-ru="Воздушные камеры:">Воздушные камеры:</span>
                                <span class="font-semibold">7</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Thermal protection:" data-ru="Теплозащита:">Теплозащита:</span>
                                <span class="font-semibold">1.06 м²°C/Вт</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="System class:" data-ru="Класс системы:">Класс системы:</span>
                                <span class="font-semibold">А класс</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Profile color:" data-ru="Цвет массы профиля:">Цвет массы профиля:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-white"></span>
                                    <span class="font-semibold ml-2" data-en="White" data-ru="Белый">Белый</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Seal color:" data-ru="Цвет уплотнителя:">Цвет уплотнителя:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-black"></span>
                                    <span class="font-semibold ml-2" data-en="Black" data-ru="Черный">Черный</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift w-full" data-en="More details" data-ru="Подробнее">
                        Подробнее
                    </button>
                </div>
            </div>

            <div class="profile-card relative rounded-2xl p-6 shadow-lg hover-lift min-h-96 overflow-hidden">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/images/profiles/softline70.jpg')"></div>
                <div class="absolute inset-0 bg-black bg-opacity-40"></div>
                <div class="profile-content text-white h-full flex flex-col justify-between relative z-10">
                    <div>
                        <h3 class="text-2xl font-bold mb-4">WinPro Softline 70</h3>
                        <p class="text-blue-200 mb-4" data-en="Perfect for large cottages" data-ru="Идеально для больших коттеджей">Идеально для больших коттеджей</p>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span data-en="Installation width:" data-ru="Монтажная ширина:">Монтажная ширина:</span>
                                <span class="font-semibold">70 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Glass unit:" data-ru="Стеклопакет:">Стеклопакет:</span>
                                <span class="font-semibold">32/40 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Air chambers:" data-ru="Воздушные камеры:">Воздушные камеры:</span>
                                <span class="font-semibold">5</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Thermal protection:" data-ru="Теплозащита:">Теплозащита:</span>
                                <span class="font-semibold">0.78 м²°C/Вт</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="System class:" data-ru="Класс системы:">Класс системы:</span>
                                <span class="font-semibold">А класс</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Profile color:" data-ru="Цвет массы профиля:">Цвет массы профиля:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-white"></span>
                                    <span class="font-semibold ml-2" data-en="White" data-ru="Белый">Белый</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Seal color:" data-ru="Цвет уплотнителя:">Цвет уплотнителя:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-black"></span>
                                    <span class="font-semibold ml-2" data-en="Black" data-ru="Черный">Черный</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift w-full" data-en="More details" data-ru="Подробнее">
                        Подробнее
                    </button>
                </div>
            </div>

            <div class="profile-card relative rounded-2xl p-6 shadow-lg hover-lift min-h-96 overflow-hidden">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/images/profiles/euroline.jpg')"></div>
                <div class="absolute inset-0 bg-black bg-opacity-40"></div>
                <div class="profile-content text-white h-full flex flex-col justify-between relative z-10">
                    <div>
                        <h3 class="text-2xl font-bold mb-4">WinPro Euroline</h3>
                        <p class="text-blue-300 mb-4" data-en="Perfect for stylish country cottages" data-ru="Идеально для стильных загородных коттеджей">Идеально для стильных загородных коттеджей</p>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span data-en="Installation width:" data-ru="Монтажная ширина:">Монтажная ширина:</span>
                                <span class="font-semibold">58 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Glass unit:" data-ru="Стеклопакет:">Стеклопакет:</span>
                                <span class="font-semibold">24 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Air chambers:" data-ru="Воздушные камеры:">Воздушные камеры:</span>
                                <span class="font-semibold">3</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Thermal protection:" data-ru="Теплозащита:">Теплозащита:</span>
                                <span class="font-semibold">0.64 м²°C/Вт</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="System class:" data-ru="Класс системы:">Класс системы:</span>
                                <span class="font-semibold">А класс</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Profile color:" data-ru="Цвет массы профиля:">Цвет массы профиля:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-white"></span>
                                    <span class="font-semibold ml-2" data-en="White" data-ru="Белый">Белый</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Seal color:" data-ru="Цвет уплотнителя:">Цвет уплотнителя:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-black"></span>
                                    <span class="font-semibold ml-2" data-en="Black" data-ru="Черный">Черный</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift w-full" data-en="More details" data-ru="Подробнее">
                        Подробнее
                    </button>
                </div>
            </div>

            <div class="profile-card relative rounded-2xl p-6 shadow-lg hover-lift min-h-96 overflow-hidden">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/images/profiles/koning60.jpg')"></div>
                <div class="absolute inset-0 bg-black bg-opacity-40"></div>
                <div class="profile-content text-white h-full flex flex-col justify-between relative z-10">
                    <div>
                        <h3 class="text-2xl font-bold mb-4">Köning 60</h3>
                        <p class="text-blue-200 mb-4" data-en="Perfect for balcony block" data-ru="Идеально для балконного блока">Идеально для балконного блока</p>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span data-en="Installation width:" data-ru="Монтажная ширина:">Монтажная ширина:</span>
                                <span class="font-semibold">60 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Glass unit:" data-ru="Стеклопакет:">Стеклопакет:</span>
                                <span class="font-semibold">24/32 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Air chambers:" data-ru="Воздушные камеры:">Воздушные камеры:</span>
                                <span class="font-semibold">4</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Thermal protection:" data-ru="Теплозащита:">Теплозащита:</span>
                                <span class="font-semibold">0.70 м²°C/Вт</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="System class:" data-ru="Класс системы:">Класс системы:</span>
                                <span class="font-semibold">Б класс</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Profile color:" data-ru="Цвет массы профиля:">Цвет массы профиля:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-white"></span>
                                    <span class="font-semibold ml-2" data-en="White" data-ru="Белый">Белый</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Seal color:" data-ru="Цвет уплотнителя:">Цвет уплотнителя:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-black"></span>
                                    <span class="font-semibold ml-2" data-en="Black" data-ru="Черный">Черный</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift w-full" data-en="More details" data-ru="Подробнее">
                        Подробнее
                    </button>
                </div>
            </div>

            <div class="profile-card relative rounded-2xl p-6 shadow-lg hover-lift min-h-96 overflow-hidden">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/images/profiles/whs72.jpg')"></div>
                <div class="absolute inset-0 bg-black bg-opacity-40"></div>
                <div class="profile-content text-white h-full flex flex-col justify-between relative z-10">
                    <div>
                        <h3 class="text-2xl font-bold mb-4">WinPro WHS 72</h3>
                        <p class="text-blue-200 mb-4" data-en="Perfect for large cottages" data-ru="Идеально для больших коттеджей">Идеально для больших коттеджей</p>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span data-en="Installation width:" data-ru="Монтажная ширина:">Монтажная ширина:</span>
                                <span class="font-semibold">72 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Glass unit:" data-ru="Стеклопакет:">Стеклопакет:</span>
                                <span class="font-semibold">32/44 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Air chambers:" data-ru="Воздушные камеры:">Воздушные камеры:</span>
                                <span class="font-semibold">5</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Thermal protection:" data-ru="Теплозащита:">Теплозащита:</span>
                                <span class="font-semibold">0.72 м²°C/Вт</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="System class:" data-ru="Класс системы:">Класс системы:</span>
                                <span class="font-semibold">Б класс</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Profile color:" data-ru="Цвет массы профиля:">Цвет массы профиля:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-white"></span>
                                    <span class="font-semibold ml-2" data-en="White" data-ru="Белый">Белый</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Seal color:" data-ru="Цвет уплотнителя:">Цвет уплотнителя:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-black"></span>
                                    <span class="font-semibold ml-2" data-en="Black" data-ru="Черный">Черный</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift w-full" data-en="More details" data-ru="Подробнее">
                        Подробнее
                    </button>
                </div>
            </div>

            <div class="profile-card relative rounded-2xl p-6 shadow-lg hover-lift min-h-96 overflow-hidden">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/images/profiles/whs60.jpg')"></div>
                <div class="absolute inset-0 bg-black bg-opacity-40"></div>
                <div class="profile-content text-white h-full flex flex-col justify-between relative z-10">
                    <div>
                        <h3 class="text-2xl font-bold mb-4">WinPro WHS 60</h3>
                        <p class="text-blue-200 mb-4" data-en="Perfect for spacious loggia and panoramic glazing" data-ru="Идеально для просторной лоджии и панорамного остекления">Идеально для просторной лоджии и панорамного остекления</p>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span data-en="Installation width:" data-ru="Монтажная ширина:">Монтажная ширина:</span>
                                <span class="font-semibold">60 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Glass unit:" data-ru="Стеклопакет:">Стеклопакет:</span>
                                <span class="font-semibold">24/32 мм</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Air chambers:" data-ru="Воздушные камеры:">Воздушные камеры:</span>
                                <span class="font-semibold">4</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="Thermal protection:" data-ru="Теплозащита:">Теплозащита:</span>
                                <span class="font-semibold">0.62 м²°C/Вт</span>
                            </div>
                            <div class="flex justify-between">
                                <span data-en="System class:" data-ru="Класс системы:">Класс системы:</span>
                                <span class="font-semibold">Б класс</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Profile color:" data-ru="Цвет массы профиля:">Цвет массы профиля:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-white"></span>
                                    <span class="font-semibold ml-2" data-en="White" data-ru="Белый">Белый</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span data-en="Seal color:" data-ru="Цвет уплотнителя:">Цвет уплотнителя:</span>
                                <div class="flex items-center">
                                    <span class="color-circle color-black"></span>
                                    <span class="font-semibold ml-2" data-en="Black" data-ru="Черный">Черный</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium transition duration-300 hover-lift w-full" data-en="More details" data-ru="Подробнее">
                        Подробнее
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2);
}

.color-circle {
    display: inline-block;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid white;
}

.color-white {
    background-color: white;
}

.color-black {
    background-color: black;
}

.color-gray {
    background-color: #6b7280;
}

.profile-card {
    transition: all 0.3s ease;
}
</style>
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Lamination Selection" data-ru="Выбор ламинации">Выбор ламинации</h2>
            <p class="text-xl text-center text-gray-600 mb-12" data-en="Dark oak and other finishing options" data-ru="Темный дуб и другие варианты отделки">Темный дуб и другие варианты отделки</p>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <div class="flex flex-col gap-8">
                    <div>
                        <h3 class="text-2xl font-bold mb-4" data-en="Interior with selected lamination" data-ru="Интерьер с выбранной ламинацией">Интерьер с выбранной ламинацией</h3>
                        <div id="lamination-interior" class="w-full h-96 bg-cover bg-center rounded-2xl shadow-xl hover-lift" style="background-image: url('/images/interier/interier-dark-oak.png')"></div>
                    </div>
                    
                    <div>
                        <h3 class="text-2xl font-bold mb-4" data-en="Material texture" data-ru="Текстура материала">Текстура материала</h3>
                        <div id="lamination-texture" class="w-full h-48 bg-cover bg-center rounded-2xl shadow-xl hover-lift" style="background-image: url('/images/lamination/texture-dark-oak.jpg')"></div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-2xl font-bold mb-6" data-en="Lamination colors:" data-ru="Цвета ламинации:">Цвета ламинации:</h3>
                    <div class="grid grid-cols-2 gap-4">
    <div data-option="1" 
         class="lamination-option border border-gray-300 bg-white rounded-xl p-4 text-center cursor-pointer hover-lift"
         onclick="selectLamination(1, 'Золотой дуб', '/images/interier/interier-golden-oak.jpg', '/images/lamination/texture-golden-oak.jpg')">
        <div class="w-20 h-20 bg-cover bg-center rounded-lg mx-auto mb-3" style="background-image: url('/images/lamination/texture-golden-oak.jpg')"></div>
        <span class="font-medium" data-en="Golden oak" data-ru="Золотой дуб">Золотой дуб</span>
    </div>
    <div data-option="2" 
         class="lamination-option border-2 border-blue-500 bg-white rounded-xl p-4 text-center cursor-pointer hover-lift"
         onclick="selectLamination(2, 'Темный дуб', '/images/interier/interier-dark-oak.jpg', '/images/lamination/texture-dark-oak.jpg')">
        <div class="w-20 h-20 bg-cover bg-center rounded-lg mx-auto mb-3" style="background-image: url('/images/lamination/texture-dark-oak.jpg')"></div>
        <span class="font-medium" data-en="Dark oak" data-ru="Темный дуб">Темный дуб</span>
    </div>
    <div data-option="3" 
         class="lamination-option border border-gray-300 bg-white rounded-xl p-4 text-center cursor-pointer hover-lift"
         onclick="selectLamination(3, 'Орех', '/images/interier/interier-walnut.jpg', '/images/lamination/texture-walnut.jpg')">
        <div class="w-20 h-20 bg-cover bg-center rounded-lg mx-auto mb-3" style="background-image: url('/images/lamination/texture-walnut.jpg')"></div>
        <span class="font-medium" data-en="Walnut" data-ru="Орех">Орех</span>
    </div>
    <div data-option="4" 
         class="lamination-option border border-gray-300 bg-white rounded-xl p-4 text-center cursor-pointer hover-lift"
         onclick="selectLamination(4, 'Темно-серый', '/images/interier/interier-dark-gray.jpg', '/images/lamination/texture-dark-gray.jpg')">
        <div class="w-20 h-20 bg-cover bg-center rounded-lg mx-auto mb-3" style="background-image: url('/images/lamination/texture-dark-gray.jpg')"></div>
        <span class="font-medium" data-en="Dark gray" data-ru="Темно-серый">Темно-серый</span>
    </div>
    <div data-option="5" 
         class="lamination-option border border-gray-300 bg-white rounded-xl p-4 text-center cursor-pointer hover-lift"
         onclick="selectLamination(5, 'Махагон', '/images/interier/interier-mahogany.jpg', '/images/lamination/texture-mahogany.jpg')">
        <div class="w-20 h-20 bg-cover bg-center rounded-lg mx-auto mb-3" style="background-image: url('/images/lamination/texture-mahogany.jpg')"></div>
        <span class="font-medium" data-en="Mahogany" data-ru="Махагон">Махагон</span>
    </div>
</div>
                    
                    <div class="mt-8 bg-gray-50 rounded-2xl p-6 hover-lift">
                        <h4 class="text-lg font-semibold mb-4" id="lamination-title" data-en="Dark oak" data-ru="Темный дуб">Темный дуб</h4>
                        <p class="text-gray-600" id="lamination-description" data-en="Noble dark oak shade gives the interior solidity and elegance. Perfectly combined with classical and modern style of decoration." data-ru="Благородный темный оттенок дуба придает интерьеру солидность и элегантность. Идеально сочетается с классическим и современным стилем оформления.">
                            Благородный темный оттенок дуба придает интерьеру солидность и элегантность. 
                            Идеально сочетается с классическим и современным стилем оформления.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Our Works" data-ru="Наши работы">Наши работы</h2>
            <p class="text-xl text-center text-gray-600 mb-16" data-en="What we are proud of" data-ru="То, чем стоит гордиться">То, чем стоит гордиться</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="project-card rounded-2xl shadow-lg overflow-hidden hover-lift h-96" style="background-image: url('/images/projects/dogma-park.jpg')">
                    <div class="project-content text-white h-full flex flex-col justify-end p-6">
                        <h3 class="text-xl font-bold mb-2" data-en="Glazing of Dogma Park Residential Complex" data-ru="Остекление ЖК Dogma Парк">Остекление ЖК Dogma Парк</h3>
                        <p class="mb-4" data-en="Krasnodar" data-ru="г. Краснодар">г. Краснодар</p>
                        <p class="text-sm" data-en="Aluminum stained-glass windows" data-ru="Алюминиевые витражи">Алюминиевые витражи</p>
                    </div>
                </div>
                <div class="project-card rounded-2xl shadow-lg overflow-hidden hover-lift h-96" style="background-image: url('/images/projects/proekt.jpg')">
                    <div class="project-content text-white h-full flex flex-col justify-end p-6">
                        <h3 class="text-xl font-bold mb-2" data-en="Joint design" data-ru="Совместное проектирование">Совместное проектирование</h3>
                        <p class="mb-4" data-en="Modern solutions" data-ru="Современные решения">Современные решения</p>
                        <p class="text-sm" data-en="Innovative technologies" data-ru="Инновационные технологии">Инновационные технологии</p>
                    </div>
                </div>
                <div class="project-card rounded-2xl shadow-lg overflow-hidden hover-lift h-96" style="background-image: url('/images/projects/complex.jpg')">
                    <div class="project-content text-white h-full flex flex-col justify-end p-6">
                        <h3 class="text-xl font-bold mb-2" data-en="Apartment building" data-ru="Многоквартирный дом">Многоквартирный дом</h3>
                        <p class="mb-4" data-en="Full glazing" data-ru="Полное остекление">Полное остекление</p>
                        <p class="text-sm" data-en="Quality materials" data-ru="Качественные материалы">Качественные материалы</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <button class="bg-blue-600 text-white px-8 py-4 rounded-xl text-lg font-semibold hover:bg-blue-700 transition duration-300 hover-lift" data-en="Show all works" data-ru="Показать все работы">
                    Показать все работы
                </button>
            </div>
        </div>
    </section>

<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-4 text-gray-900" data-en="Frequently Asked Questions About Plastic Windows" data-ru="Самые частые вопросы про пластиковые окна">Самые частые вопросы про пластиковые окна</h2>
        <p class="text-xl text-center text-gray-600 mb-16" data-en="Answers to popular questions from our customers" data-ru="Ответы на популярные вопросы наших клиентов">Ответы на популярные вопросы наших клиентов</p>
        
        <div class="space-y-6">
            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="How long does it take to manufacture plastic windows?" data-ru="Сколько по времени занимает изготовление пластиковых окон?">Сколько по времени занимает изготовление пластиковых окон?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="The time for manufacturing plastic windows can be calculated after measuring the window openings by a company specialist. After that, technical documentation is drawn up (up to 2 days depending on the workload and complexity of the order), on the basis of which the structures will be manufactured in the workshop." data-ru="Высчитывать срок изготовления пластиковых окон можно после проведения замеров оконных проемов специалистом компании. После этого составляется техническая документация (до 2 дней в зависимости от загруженности и сложности заказа), на основе которой в цехе будут изготавливаться конструкции.">Высчитывать срок изготовления пластиковых окон можно после проведения замеров оконных проемов специалистом компании. После этого составляется техническая документация (до 2 дней в зависимости от загруженности и сложности заказа), на основе которой в цехе будут изготавливаться конструкции.</p>
                    <p data-en="It is worth noting that this process is fully automated, no one draws with a pencil on paper anymore. All sketches are developed through software and then transferred to CNC format-cutting centers." data-ru="Стоит отметить, что данный процесс полностью автоматизирован, сейчас уже никто не чертит карандашом на бумаге. Все эскизы разрабатываются через ПО, а затем передаются на форматно-раскроечные центры с ЧПУ.">Стоит отметить, что данный процесс полностью автоматизирован, сейчас уже никто не чертит карандашом на бумаге. Все эскизы разрабатываются через ПО, а затем передаются на форматно-раскроечные центры с ЧПУ.</p>
                    <p data-en="Errors and miscalculations with this method are unacceptable. The same applies to manual machines/cutting tools. The plant has complex technical and fully automated equipment through software." data-ru="Ошибки и просчеты при таком методе недопустимы. Тоже касается и ручных станков/режущих инструментов. На заводе установлено сложнотехническое и полностью автоматизированное через программное обеспечение оборудование.">Ошибки и просчеты при таком методе недопустимы. Тоже касается и ручных станков/режущих инструментов. На заводе установлено сложнотехническое и полностью автоматизированное через программное обеспечение оборудование.</p>
                </div>
            </div>
            
            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="Can plastic windows be repaired?" data-ru="Можно ли отремонтировать пластиковые окна?">Можно ли отремонтировать пластиковые окна?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="Yes, plastic windows are repairable - if necessary, all damaged or worn window components, except for the frame, are replaced. To replace the frame, complete window dismantling is required - this can no longer be called repair." data-ru="Да, пластиковые окна ремонтопригодны — при необходимости все поврежденные или изношенные компоненты окон, кроме рамы, заменяют. Для замены рамы необходим полный демонтаж окна — ремонтом такую замену назвать уже нельзя.">Да, пластиковые окна ремонтопригодны — при необходимости все поврежденные или изношенные компоненты окон, кроме рамы, заменяют. Для замены рамы необходим полный демонтаж окна — ремонтом такую замену назвать уже нельзя.</p>
                    <p data-en="Replacing a broken handle, rubber seals that have lost elasticity, or worn locking mechanisms is routine repair that does not take much time. Sometimes it is necessary to replace a cracked or lost sealed glass unit." data-ru="Замена сломанной ручки, потерявших эластичность резиновых уплотнителей или изношенных запорных механизмов — рутинный ремонт, которые не отнимает много времени. Иногда приходится заменить треснувший или потерявший герметичность стеклопакет.">Замена сломанной ручки, потерявших эластичность резиновых уплотнителей или изношенных запорных механизмов — рутинный ремонт, которые не отнимает много времени. Иногда приходится заменить треснувший или потерявший герметичность стеклопакет.</p>
                    <p data-en="More serious malfunctions during normal window operation are rare. To prevent expensive repairs, windows must be regularly serviced - no less than once a year - cleaned of dirt, lubricated and adjusted mechanisms and fittings." data-ru="Более серьезные неисправности при нормальной эксплуатации окон возникают редко. Чтобы предупредить дорогостоящий ремонт, окна необходимо регулярно — не реже, чем раз в год — обслуживать: очищать от грязи, смазывать и регулировать механизмы и фурнитуру.">Более серьезные неисправности при нормальной эксплуатации окон возникают редко. Чтобы предупредить дорогостоящий ремонт, окна необходимо регулярно — не реже, чем раз в год — обслуживать: очищать от грязи, смазывать и регулировать механизмы и фурнитуру.</p>
                </div>
            </div>

            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="How to choose a good window manufacturer? What to look for?" data-ru="Как выбрать нормального производителя окна? На что обратить внимание?">Как выбрать нормального производителя окна? На что обратить внимание?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="Before choosing plastic windows, it is advisable to check if the manufacturer has representative offices in your city. It is best to order windows and installation from the same company. The quality of installation determines the convenience of operation and the service life of the window." data-ru="Перед тем, как выбрать пластиковые окна, желательно посмотреть, имеются ли представительства производителя в вашем городе. Заказывать окна и монтаж лучше всего в одной компании. От качества монтажа зависит удобство эксплуатации и срок службы окна.">Перед тем, как выбрать пластиковые окна, желательно посмотреть, имеются ли представительства производителя в вашем городе. Заказывать окна и монтаж лучше всего в одной компании. От качества монтажа зависит удобство эксплуатации и срок службы окна.</p>
                    <p data-en="You can evaluate the manufacturer's rating by several criteria:" data-ru="Оценить рейтинг производителя можно по нескольким критериям:">Оценить рейтинг производителя можно по нескольким критериям:</p>
                    <ul class="list-disc pl-5 mt-2 space-y-2">
                        <li data-en="Produces windows with a wide range of functional and consumer properties" data-ru="Производит окна с широким набором функциональных и потребительских свойств">Производит окна с широким набором функциональных и потребительских свойств</li>
                        <li data-en="Consults on the selection and ordering of window systems" data-ru="Консультирует по выбору и заказу оконных систем">Консультирует по выбору и заказу оконных систем</li>
                        <li data-en="Has certificates for products and components" data-ru="Имеет сертификаты на продукцию и комплектующие">Имеет сертификаты на продукцию и комплектующие</li>
                        <li data-en="Cooperates with certified distributors" data-ru="Сотрудничает с сертифицированными дистрибьюторами">Сотрудничает с сертифицированными дистрибьюторами</li>
                        <li data-en="Provides warranty on structures and service services" data-ru="Предоставляет гарантию на конструкции и сервисные услуги">Предоставляет гарантию на конструкции и сервисные услуги</li>
                        <li data-en="Has long-term market experience, portfolio of implemented solutions and positive reviews" data-ru="Имеет долгий срок работы на рынке, портфолио реализованных решений и положительные отзывы">Имеет долгий срок работы на рынке, портфолио реализованных решений и положительные отзывы</li>
                    </ul>
                </div>
            </div>

            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="Is it possible to reinstall windows in winter?" data-ru="Можно ли переустанавливать окна в зимнее время?">Можно ли переустанавливать окна в зимнее время?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="Don't be afraid to change windows in winter. Modern technologies used by our partners allow installing structures even in winter, at temperatures not lower than -20 degrees." data-ru="Не стоит бояться менять окна в зимнее время. Современные технологии, которые применяют наши партнеры, позволяют устанавливать конструкции и в зимнее время, при температуре не ниже -20 градусов.">Не стоит бояться менять окна в зимнее время. Современные технологии, которые применяют наши партнеры, позволяют устанавливать конструкции и в зимнее время, при температуре не ниже -20 градусов.</p>
                    <p data-en="Moreover, in winter there is no such rush as in summer, so the order will be manufactured much faster. Also, companies during this period have promotional offers that can be used for savings." data-ru="Кроме того, в зимний период нет такого ажиотажа, как летом, а потому заказ будет изготовлен значительно быстрее. Также у компаний в этот период есть акционные предложения, которыми можно воспользоваться в целях экономии.">Кроме того, в зимний период нет такого ажиотажа, как летом, а потому заказ будет изготовлен значительно быстрее. Также у компаний в этот период есть акционные предложения, которыми можно воспользоваться в целях экономии.</p>
                    <p data-en="But the quality of installation will not suffer from this." data-ru="Но качество монтажа от этого не пострадает.">Но качество монтажа от этого не пострадает.</p>
                </div>
            </div>

            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="Why can some companies have quite inexpensive windows?" data-ru="Почему у ряда компаний могут быть достаточно недорогие по цене окна?">Почему у ряда компаний могут быть достаточно недорогие по цене окна?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="Over the time that has passed since plastic windows entered the market, their manufacturing technologies have been worked out and optimized. It is possible to reduce the cost of finished products only through the use of cheaper components - primarily profile and fittings." data-ru="За время, прошедшее с момента выхода пластиковых окон на рынок технологии их изготовления отработана и оптимизирована. Снизить себестоимость готовых изделий можно только за счет использования более дешевых комплектующих — в первую очередь профиля и фурнитуры.">За время, прошедшее с момента выхода пластиковых окон на рынок технологии их изготовления отработана и оптимизирована. Снизить себестоимость готовых изделий можно только за счет использования более дешевых комплектующих — в первую очередь профиля и фурнитуры.</p>
                    <p data-en="By ordering windows at a low price, the buyer risks getting a product from a profile that will not last long. Externally, windows made of cheap profile look the same as those made of more expensive ones. The difference will appear during operation, when an insufficiently rigid sash deforms under the weight of the glass unit, the window stops closing tightly and starts to blow from it." data-ru="Заказывая окна по низкой цене, покупатель рискует получить изделие из профиля, который долго не прослужит. Внешне окна из дешевого профиля выглядят так же, как и из более дорогого. Разница проявится в эксплуатации, когда недостаточно жесткая створка деформируется под весом стеклопакета, окно перестанет плотно закрываться и из него начнет дуть.">Заказывая окна по низкой цене, покупатель рискует получить изделие из профиля, который долго не прослужит. Внешне окна из дешевого профиля выглядят так же, как и из более дорогого. Разница проявится в эксплуатации, когда недостаточно жесткая створка деформируется под весом стеклопакета, окно перестанет плотно закрываться и из него начнет дуть.</p>
                    <p data-en="Buying windows at a low price is justified only in one case - as temporary ones, for example, during the capital repair of a house." data-ru="Покупка окон по низкой цене оправдана только в одном случае — в качестве временных, например, на время капитального ремонта дома.">Покупка окон по низкой цене оправдана только в одном случае — в качестве временных, например, на время капитального ремонта дома.</p>
                </div>
            </div>

            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="Is it possible to install windows yourself?" data-ru="Можно ли устанавливать окна самостоятельно?">Можно ли устанавливать окна самостоятельно?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="Yes, you can. There are enough articles on the Internet that describe the window installation procedure in detail. However, during self-installation, due to lack of experience, you risk making mistakes: if the features of a particular window opening force you to deviate from the standard technology, you may simply not find the right solution." data-ru="Да, можно. В интернете достаточно статей, в которых процедура монтажа окон подробно описана. Однако при самостоятельном монтаже из-за недостатка опыта вы рискуете наделать ошибок: если особенности конкретного оконного проема заставят отойти от стандартной технологии, вы можете просто не найти нужного решения.">Да, можно. В интернете достаточно статей, в которых процедура монтажа окон подробно описана. Однако при самостоятельном монтаже из-за недостатка опыта вы рискуете наделать ошибок: если особенности конкретного оконного проема заставят отойти от стандартной технологии, вы можете просто не найти нужного решения.</p>
                    <p data-en="Remember: with self-installation there is no warranty on the installation. Moreover, if something happens to the window itself due to improper installation, this is also a non-warranty case, since the manufacturer of the translucent structure is responsible only for manufacturing defects, but not for defects caused by incompetent installation." data-ru="Помните: при самостоятельной установке гарантии на монтаж нет. Более того, если из-за неправильного монтажа что-то случится с самим окном, это тоже не гарантийный случай, так как изготовитель светопрозрачной конструкции несет ответственность только за производственный брак, но не за дефекты, вызванные некомпетентной установкой.">Помните: при самостоятельной установке гарантии на монтаж нет. Более того, если из-за неправильного монтажа что-то случится с самим окном, это тоже не гарантийный случай, так как изготовитель светопрозрачной конструкции несет ответственность только за производственный брак, но не за дефекты, вызванные некомпетентной установкой.</p>
                </div>
            </div>

            <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden hover-lift">
                <button 
                    @click="open = !open" 
                    class="w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition duration-300"
                >
                    <span class="text-xl font-semibold" data-en="For how many years is the warranty given and for what?" data-ru="На сколько лет дается гарантия и на что?">На сколько лет дается гарантия и на что?</span>
                    <span x-show="!open" class="text-gray-500 text-2xl">+</span>
                    <span x-show="open" class="text-gray-500 text-2xl">−</span>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 text-gray-600 faq-answer">
                    <p data-en="In accordance with GOST 30674-99 'Window blocks made of polyvinyl chloride profiles', the warranty period for plastic windows is at least 3 years, provided that they are stored, installed and operated correctly." data-ru="В соответствии с ГОСТ 30674-99 «Блоки оконные из поливинилхлоридных профилей» гарантийный срок службы пластиковых окон составляет не менее 3 лет, при условии правильного хранения, монтажа и эксплуатации.">В соответствии с ГОСТ 30674-99 «Блоки оконные из поливинилхлоридных профилей» гарантийный срок службы пластиковых окон составляет не менее 3 лет, при условии правильного хранения, монтажа и эксплуатации.</p>
                    <p data-en="The window manufacturer at its discretion may increase this period by specifying it in the supply contract. For example, our company provides a lifetime warranty on finished windows if they are purchased from sellers included in our warranty program." data-ru="Изготовитель окон по своему усмотрению может увеличить этот срок, указав его в договоре на поставку. Например, наша компания дает бессрочную гарантию на готовые окна, если они приобретены у продавцов, включенных в нашу гарантийную программу.">Изготовитель окон по своему усмотрению может увеличить этот срок, указав его в договоре на поставку. Например, наша компания дает бессрочную гарантию на готовые окна, если они приобретены у продавцов, включенных в нашу гарантийную программу.</p>
                    <p data-en="In case of a claim, our specialists will assess the condition of the windows, and if the problem appeared due to poor-quality manufacturing of the windows, they will repair them free of charge or replace them entirely. The warranty for fittings is also 3 years." data-ru="В случае рекламации наши специалисты оценят состояние окон, и если проблема появилась из-за некачественного изготовления окон, бесплатно отремонтируют их или заменят целиком. Гарантия на фурнитуру составляет также 3 года.">В случае рекламации наши специалисты оценят состояние окон, и если проблема появилась из-за некачественного изготовления окон, бесплатно отремонтируют их или заменят целиком. Гарантия на фурнитуру составляет также 3 года.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-900" data-en="Become Our Partner" data-ru="Стать нашим партнером">Стать нашим партнером</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <div class="bg-white rounded-2xl p-6 shadow-lg hover-lift h-full">
                <h3 class="text-2xl font-bold mb-6 text-center" data-en="Leave a request" data-ru="Оставить заявку">Оставить заявку</h3>
                
                <form class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1" data-en="Your name" data-ru="Ваше имя">Ваше имя</label>
                        <input type="text" id="name" name="name" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                               placeholder="Андрей" 
                               data-ru-placeholder="Андрей"
                               data-en-placeholder="Andrew"
                               required>
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1" data-en="Phone" data-ru="Телефон">Телефон</label>
                        <input type="tel" id="phone" name="phone" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                               placeholder="+7 (999) 638-00-51" 
                               data-ru-placeholder="+7 (999) 638-00-51"
                               data-en-placeholder="+7 (999) 638-00-51"
                               required>
                    </div>
                    
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1" data-en="Message" data-ru="Сообщение">Сообщение</label>
                        <textarea id="message" name="message" rows="3" 
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                  placeholder="Хочу стать вашим партнером, интересует условия сотрудничества."
                                  data-ru-placeholder="Хочу стать вашим партнером, интересует условия сотрудничества."
                                  data-en-placeholder="I want to become your partner, interested in cooperation terms."></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300" data-en="Become a partner" data-ru="Стать партнёром">
                        Стать партнёром
                    </button>
                </form>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-lg hover-lift h-full">
                <h3 class="text-2xl font-bold mb-6 text-center" data-en="Our location" data-ru="Наше местоположение">Наше местоположение</h3>
                <div class="h-80 rounded-xl overflow-hidden">
                    <div id="yandex-map" class="w-full h-full">
                        <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A876a2221fd693e3bbc6f9dcdffbe77a840b68a597d344321330ec88397a75671&amp;width=100%&amp;height=100%&amp;lang=ru_RU&amp;scroll=true"></script>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <p class="text-gray-600" data-en="Belorechensk, Chehova St.50" data-ru="г. Белореченск, ул. Чехова 50">г. Белореченск, ул. Чехова 50</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.getElementById('phone');
    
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
    
    phoneInput.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace') {
            const cursorPosition = e.target.selectionStart;
            const value = e.target.value;
            
            if (cursorPosition <= 4) {
                e.preventDefault();
                return;
            }
            
            let digitPosition = -1;
            for (let i = cursorPosition - 1; i >= 0; i--) {
                if (/\d/.test(value[i])) {
                    digitPosition = i;
                    break;
                }
            }
            
            if (digitPosition !== -1) {
                const newValue = value.substring(0, digitPosition) + value.substring(digitPosition + 1);
                e.target.value = newValue;
                e.target.setSelectionRange(cursorPosition - 1, cursorPosition - 1);
                e.preventDefault();
            }
        }
    });
});
function detectLanguage(text) {
    const cyrillicPattern = /[а-яё]/i;
    const latinPattern = /[a-z]/i;
    
    const hasCyrillic = cyrillicPattern.test(text);
    const hasLatin = latinPattern.test(text);
    
    if (hasCyrillic && !hasLatin) return 'ru';
    if (hasLatin && !hasCyrillic) return 'en';
    
    return 'ru';
}

function splitCitiesByLanguage(cities) {
    const russianCities = [];
    const englishCities = [];
    
    cities.forEach(city => {

        const cityLang = detectLanguage(city.city);
        
        if (cityLang === 'ru') {
            russianCities.push(city);
        } else {
            englishCities.push(city);
        }
    });
    
    return { russianCities, englishCities };
}

let ruCities = [];
let enCities = [];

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

    if (typeof russianCities === 'undefined') {
        console.error('Массив russianCities не загружен. Убедитесь, что cities.js подключен правильно.');
        
        window.russianCities = [
            { city: 'Москва', region: 'Московская область', full_name: 'г. Москва, Московская область' },
            { city: 'Санкт-Петербург', region: 'Ленинградская область', full_name: 'г. Санкт-Петербург, Ленинградская область' },
            { city: 'Краснодар', region: 'Краснодарский край', full_name: 'г. Краснодар, Краснодарский край' },
            { city: 'Moscow', region: 'Moscow Oblast', full_name: 'Moscow, Moscow Oblast' },
            { city: 'Saint Petersburg', region: 'Leningrad Oblast', full_name: 'Saint Petersburg, Leningrad Oblast' },
            { city: 'Krasnodar', region: 'Krasnodar Krai', full_name: 'Krasnodar, Krasnodar Krai' }
        ];
    }

    console.log('Загружено городов:', russianCities.length);

    const separatedCities = splitCitiesByLanguage(russianCities);
    ruCities = separatedCities.russianCities;
    enCities = separatedCities.englishCities;
    
    console.log('Русских городов:', ruCities.length);
    console.log('Английских городов:', enCities.length);

    let selectedCityData = null;
    let searchTimeout = null;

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

                const queryLanguage = detectLanguage(query);
                console.log('Определен язык запроса:', queryLanguage);
            
                const searchArray = queryLanguage === 'ru' ? ruCities : enCities;
                const filteredCities = searchArray.filter(city => {
                    const searchFields = [city.city, city.region, city.full_name];
                    return searchFields.some(field => 
                        field.toLowerCase().includes(query.toLowerCase())
                    );
                });
                
                console.log(`Найдено городов (${queryLanguage}):`, filteredCities.length);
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

document.addEventListener('DOMContentLoaded', function() {

    setTimeout(() => {
        initCitySearch();
    }, 100);
});
</script>

<style>
.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.15);
}

#yandex-map iframe {
    border: none;
    border-radius: 12px;
}

#phone {
    font-family: monospace;
    }
</style>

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

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="/js/cities.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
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
});

        document.addEventListener('DOMContentLoaded', function() {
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

            if (!localStorage.getItem('cookiesAccepted')) {
                setTimeout(() => {
                    document.getElementById('cookieBanner').classList.add('show');
                }, 1000);
            }

            initWindowTypeSelection();
            initCitySearch();
            loadSettings();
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
        
        function initWindowTypeSelection() {
            const windowTypeOptions = document.querySelectorAll('.window-type-option');
            
            windowTypeOptions.forEach(option => {
                option.addEventListener('click', function() {
                    windowTypeOptions.forEach(opt => {
                        opt.classList.remove('active', 'border-2', 'border-blue-500');
                        opt.classList.add('border', 'border-gray-300');
                    });
                    
                    this.classList.add('active', 'border-2', 'border-blue-500');
                    this.classList.remove('border', 'border-gray-300');
                    
                    const type = this.getAttribute('data-type');
                    const imgSrc = this.getAttribute('data-img');
                    
                    document.getElementById('selected-window-img').src = imgSrc;
                    
                    updateWindowSashes(type);
                });
            });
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
            { city: 'Новосибирск', region: 'Новосибирская область', full_name: 'г. Новосибирск, Новосибирская область' }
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
    }
}

        function updateWindowSashes(type) {
            const sashesContainer = document.getElementById('sashes-container');
            let sashesHTML = '';
            
            switch(type) {
                case 'single':
                    sashesHTML = `
                        <div class="bg-white p-2 rounded" data-en="1 sash<br>Swing" data-ru="1 створка<br>Поворотное">1 створка<br>Поворотное</div>
                    `;
                    break;
                case 'double':
                    sashesHTML = `
                        <div class="bg-white p-2 rounded" data-en="1 sash<br>Swing" data-ru="1 створка<br>Поворотное">1 створка<br>Поворотное</div>
                        <div class="bg-white p-2 rounded" data-en="2 sash<br>Swing" data-ru="2 створка<br>Поворотное">2 створка<br>Поворотное</div>
                    `;
                    break;
                case 'triple':
                    sashesHTML = `
                        <div class="bg-white p-2 rounded" data-en="1 sash<br>Swing" data-ru="1 створка<br>Поворотное">1 створка<br>Поворотное</div>
                        <div class="bg-white p-2 rounded" data-en="2 sash<br>Swing" data-ru="2 створка<br>Поворотное">2 створка<br>Поворотное</div>
                        <div class="bg-white p-2 rounded" data-en="3 sash<br>Swing" data-ru="3 створка<br>Поворотное">3 створка<br>Поворотное</div>
                    `;
                    break;
                case 'balcony':
                    sashesHTML = `
                        <div class="bg-white p-2 rounded" data-en="Window<br>Swing" data-ru="Окно<br>Поворотное">Окно<br>Поворотное</div>
                        <div class="bg-white p-2 rounded" data-en="Door<br>Swing" data-ru="Дверь<br>Распашная">Дверь<br>Распашная</div>
                    `;
                    break;
            }
            
            sashesContainer.innerHTML = sashesHTML;
            applyLanguage();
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

function selectLamination(optionId, optionName, interiorImageUrl, textureImageUrl) {
    const interiorContainer = document.getElementById('lamination-interior');
    const textureContainer = document.getElementById('lamination-texture');
    const titleElement = document.getElementById('lamination-title');
    const descriptionElement = document.getElementById('lamination-description');

    interiorContainer.style.opacity = '0.7';
    textureContainer.style.opacity = '0.7';
    
    setTimeout(() => {
        interiorContainer.style.backgroundImage = `url('${interiorImageUrl}')`;
        textureContainer.style.backgroundImage = `url('${textureImageUrl}')`;
        
        interiorContainer.style.opacity = '1';
        textureContainer.style.opacity = '1';
    }, 200);
    
    const selectedOption = document.querySelector(`[data-option="${optionId}"] span`);
    if (selectedOption) {
        const nameRu = selectedOption.getAttribute('data-ru');
        const nameEn = selectedOption.getAttribute('data-en');
        
        if (currentLanguage === 'ru') {
            titleElement.textContent = nameRu;
            titleElement.setAttribute('data-ru', nameRu);
            titleElement.setAttribute('data-en', nameEn);
        } else {
            titleElement.textContent = nameEn;
            titleElement.setAttribute('data-ru', nameRu);
            titleElement.setAttribute('data-en', nameEn);
        }
    }
    
    const descriptions = {
        'Золотой дуб': {
            ru: 'Теплый золотистый оттенок дуба создает уютную атмосферу в помещении. Идеально подходит для классических и современных интерьеров.',
            en: 'Warm golden oak shade creates a cozy atmosphere in the room. Perfect for classic and modern interiors.'
        },
        'Темный дуб': {
            ru: 'Благородный темный оттенок дуба придает интерьеру солидность и элегантность. Идеально сочетается с классическим и современным стилем оформления.',
            en: 'Noble dark oak shade gives the interior solidity and elegance. Perfectly combined with classical and modern style of decoration.'
        },
        'Орех': {
            ru: 'Богатая текстура ореха добавляет интерьеру глубины и роскоши. Отлично смотрится в кабинетах и гостиных.',
            en: 'Rich walnut texture adds depth and luxury to the interior. Looks great in offices and living rooms.'
        },
        'Темно-серый': {
            ru: 'Современный темно-серый цвет подчеркивает минимализм и технологичность. Идеален для современных интерьеров в стиле лофт или хай-тек.',
            en: 'Modern dark gray color emphasizes minimalism and high technology. Ideal for modern interiors in loft or hi-tech style.'
        },
        'Махагон': {
            ru: 'Благородный красноватый оттенок махагона придает интерьеру эксклюзивность и роскошь. Прекрасно сочетается с классической мебелью.',
            en: 'Noble reddish mahogany shade gives the interior exclusivity and luxury. Perfectly combined with classic furniture.'
        }
    };
    
    const description = descriptions[optionName];
    if (description) {
        if (currentLanguage === 'ru') {
            descriptionElement.textContent = description.ru;
            descriptionElement.setAttribute('data-ru', description.ru);
            descriptionElement.setAttribute('data-en', description.en);
        } else {
            descriptionElement.textContent = description.en;
            descriptionElement.setAttribute('data-ru', description.ru);
            descriptionElement.setAttribute('data-en', description.en);
        }
    }
    
    document.querySelectorAll('.lamination-option').forEach(opt => {
        opt.classList.remove('active', 'border-2', 'border-blue-500');
        opt.classList.add('border', 'border-gray-300');
    });
    const selectedOptionElement = document.querySelector(`[data-option="${optionId}"]`);
    selectedOptionElement.classList.add('active', 'border-2', 'border-blue-500');
    selectedOptionElement.classList.remove('border', 'border-gray-300');
}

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


        document.getElementById('acceptCookies').addEventListener('click', function() {
            localStorage.setItem('cookiesAccepted', 'true');
            document.getElementById('cookieBanner').classList.remove('show');
        });

        document.getElementById('cancelCookies').addEventListener('click', function() {
            document.getElementById('cookieBanner').classList.remove('show');
        });

        const chatButton = document.getElementById('chatButton');
        const chatWindow = document.getElementById('chatWindow');
        const closeChat = document.getElementById('closeChat');
        const sendMessage = document.getElementById('sendMessage');
        const chatInput = document.getElementById('chatInput');
        const chatBody = document.getElementById('chatBody');

        chatButton.addEventListener('click', function() {
            chatWindow.style.display = 'flex';
        });

        closeChat.addEventListener('click', function() {
            chatWindow.style.display = 'none';
        });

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
                        'Спасибо за ваш вопрос! Для получения более подробной информации свяжитесь с нашими специалистами по телефону +7(989) 850-50-50.' :
                        'Thank you for your question! For more information, contact our specialists at +7(989) 850-50-50.';
                }
                
                botMessage.textContent = response;
                chatBody.appendChild(botMessage);
                
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 2000);
        }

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



        citySelectButton.addEventListener('click', function() {
            cityModal.style.display = 'flex';
            cityInput.focus();
        });

        closeCityModal.addEventListener('click', function() {
            cityModal.style.display = 'none';
            citySuggestions.innerHTML = '';
            cityInput.value = '';
            confirmCity.disabled = true;
        });

        cityInput.addEventListener('input', function() {
            const inputValue = this.value.trim().toLowerCase();
            citySuggestions.innerHTML = '';
            
            if (inputValue.length > 0) {
                const filteredCities = popularCities.filter(city => 
                    city.toLowerCase().startsWith(inputValue)
                );
                
                if (filteredCities.length > 0) {
                    filteredCities.forEach(city => {
                        const suggestion = document.createElement('div');
                        suggestion.className = 'city-suggestion';
                        suggestion.textContent = city;
                        suggestion.addEventListener('click', function() {
                            cityInput.value = city;
                            citySuggestions.innerHTML = '';
                            confirmCity.disabled = false;
                        });
                        citySuggestions.appendChild(suggestion);
                    });
                } else {
                    const noResults = document.createElement('div');
                    noResults.className = 'city-suggestion';
                    noResults.textContent = currentLanguage === 'ru' ? 'Город не найден' : 'City not found';
                    citySuggestions.appendChild(noResults);
                }
            }
            
            confirmCity.disabled = inputValue.length < 2;
        });

        confirmCity.addEventListener('click', function() {
            const selectedCity = cityInput.value.trim();
            if (selectedCity) {
                currentCity.textContent = selectedCity;
                cityModal.style.display = 'none';
                cityInput.value = '';
                citySuggestions.innerHTML = '';
                confirmCity.disabled = true;
                
                localStorage.setItem('selectedCity', selectedCity);
            }
        });

        window.addEventListener('click', function(e) {
            if (e.target === cityModal) {
                cityModal.style.display = 'none';
                citySuggestions.innerHTML = '';
                cityInput.value = '';
                confirmCity.disabled = true;
            }
        });

        document.getElementById('languageToggle').addEventListener('click', toggleLanguage);
        document.getElementById('themeToggle').addEventListener('click', toggleTheme);
    </script>
</body>
</html>