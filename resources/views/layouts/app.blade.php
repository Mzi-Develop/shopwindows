<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    
    <!-- Стили и скрипты -->
    @yield('styles')
    
    <style>
    :root {
        --user-bg-color: {{ Auth::check() && Auth::user()->bg_color ? Auth::user()->bg_color : '#ffffff' }};
        --user-text-color: {{ Auth::check() && Auth::user()->text_color ? Auth::user()->text_color : '#333333' }};
        --user-accent-color: {{ Auth::check() && Auth::user()->accent_color ? Auth::user()->accent_color : '#0d6efd' }};
        --user-border-radius: {{ Auth::check() && Auth::user()->border_radius ? Auth::user()->border_radius : '10px' }};
        --user-font-family: {{ Auth::check() && Auth::user()->font_family ? Auth::user()->font_family : 'Arial, sans-serif' }};
    }

    body {
        font-family: var(--user-font-family);
        background-color: var(--user-bg-color);
        color: var(--user-text-color);
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background-color: var(--user-accent-color) !important;
    }
    
    .border-radius-custom {
        border-radius: var(--user-border-radius);
    }
    </style>
</head>
<body>
    @include('components.header')
    
    @yield('content')
    
    @include('components.footer')
    
    <!-- Скрипты -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
    // Применяем настройки пользователя при загрузке страницы
    document.addEventListener('DOMContentLoaded', function() {
        // Применяем тему
        const savedTheme = localStorage.getItem('theme') || 'light';
        const userTheme = '{{ Auth::check() && Auth::user()->theme_mode ? Auth::user()->theme_mode : "light" }}';
        
        let themeToApply = savedTheme;
        if (userTheme !== 'light') {
            themeToApply = userTheme === 'auto' ? 
                (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') : 
                userTheme;
        }
        
        if (themeToApply === 'dark') {
            document.body.classList.add('dark');
            const themeIcon = document.getElementById('themeIcon');
            if (themeIcon) {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        }
        
        // Настройки перевода
        const currentLanguage = localStorage.getItem('language') || 'ru';
        document.querySelectorAll('[data-ru], [data-en]').forEach(element => {
            if (element.hasAttribute(`data-${currentLanguage}`)) {
                const text = element.getAttribute(`data-${currentLanguage}`);
                if (element.tagName !== 'INPUT' && element.tagName !== 'SELECT' && element.tagName !== 'OPTION' && element.tagName !== 'TEXTAREA') {
                    element.textContent = text;
                }
            }
        });
        
        // Обновляем текст кнопки языка
        const languageText = document.getElementById('languageText');
        if (languageText) {
            languageText.textContent = currentLanguage.toUpperCase();
        }
    });
    document.addEventListener('DOMContentLoaded', function() {
    // Принудительное обновление аватара при навигации
    const avatarUpdate = sessionStorage.getItem('avatarUpdated');
    
    if (avatarUpdate === 'true') {
        const avatarElements = document.querySelectorAll('[id*="user-avatar"], [id*="user-initials"]');
        
        avatarElements.forEach(element => {
            if (element.tagName === 'IMG') {
                const src = element.src.split('?')[0];
                element.src = src + '?t=' + new Date().getTime();
            }
        });
        
        sessionStorage.removeItem('avatarUpdated');
    }
    
    // При обновлении аватара на странице профиля
    const avatarForm = document.getElementById('avatar-form');
    if (avatarForm) {
        avatarForm.addEventListener('submit', function() {
            sessionStorage.setItem('avatarUpdated', 'true');
        });
    }
});
    // Функция переключения темы
    function toggleTheme() {
        const body = document.body;
        const themeIcon = document.getElementById('themeIcon');
        let newTheme;
        
        if (body.classList.contains('dark')) {
            body.classList.remove('dark');
            themeIcon.classList.remove('fa-sun');
            themeIcon.classList.add('fa-moon');
            newTheme = 'light';
        } else {
            body.classList.add('dark');
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
            newTheme = 'dark';
        }
        
        localStorage.setItem('theme', newTheme);
        
        // Сохраняем в базу если пользователь авторизован
        if ({{ Auth::check() ? 'true' : 'false' }}) {
            fetch('{{ route("profile.update") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ theme_mode: newTheme })
            }).catch(console.error);
        }
    }
    
    // Функция переключения языка
    function toggleLanguage() {
        const currentLanguage = localStorage.getItem('language') || 'ru';
        const newLanguage = currentLanguage === 'ru' ? 'en' : 'ru';
        localStorage.setItem('language', newLanguage);
        
        // Применяем перевод
        document.querySelectorAll('[data-ru], [data-en]').forEach(element => {
            if (element.hasAttribute(`data-${newLanguage}`)) {
                const text = element.getAttribute(`data-${newLanguage}`);
                if (element.tagName !== 'INPUT' && element.tagName !== 'SELECT' && element.tagName !== 'OPTION' && element.tagName !== 'TEXTAREA') {
                    element.textContent = text;
                }
            }
        });
        
        // Обновляем текст кнопки языка
        const languageText = document.getElementById('languageText');
        if (languageText) {
            languageText.textContent = newLanguage.toUpperCase();
        }
    }
    
    // Назначаем обработчики
    document.addEventListener('DOMContentLoaded', function() {
        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', toggleTheme);
        }
        
        const languageToggle = document.getElementById('languageToggle');
        if (languageToggle) {
            languageToggle.addEventListener('click', toggleLanguage);
        }
    });
    </script>
    
    @yield('scripts')
</body>
</html>