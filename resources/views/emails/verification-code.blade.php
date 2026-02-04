<!DOCTYPE html>
<html>
<head>
    <title>Введите код подтверждения</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 400px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; }
        .code-input { 
            font-size: 24px; 
            text-align: center; 
            letter-spacing: 5px; 
            padding: 10px; 
            margin: 10px 0; 
            width: 100%;
        }
        .btn { 
            background: #3b82f6; 
            color: white; 
            border: none; 
            padding: 10px 20px; 
            border-radius: 5px; 
            cursor: pointer; 
        }
        .debug { 
            background: #fef3c7; 
            padding: 10px; 
            margin: 10px 0; 
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Введите код из письма</h2>
        
        @if(session('status'))
            <p style="color: green;">{{ session('status') }}</p>
        @endif
        
        @if(session('error'))
            <p style="color: red;">{{ session('error') }}</p>
        @endif
        
        @if(session('debug_code'))
        <div class="debug">
            <strong>Режим отладки</strong><br>
            Код: <strong>{{ session('debug_code') }}</strong><br>
            Email: {{ session('debug_email') }}
        </div>
        @endif

        <form method="POST" action="{{ route('verification.code.verify') }}">
            @csrf
            
            <input 
                type="text" 
                name="code" 
                class="code-input" 
                maxlength="6" 
                placeholder="123456" 
                required
                autofocus
            >
            
            @error('code')
                <p style="color: red;">{{ $message }}</p>
            @enderror
            
            <div style="margin-top: 20px;">
                <button type="submit" class="btn">Подтвердить</button>
                <button type="button" onclick="document.getElementById('resend-form').submit()" 
                        style="margin-left: 10px; background: #6b7280;">
                    Отправить код повторно
                </button>
            </div>
        </form>
        
        <form id="resend-form" action="{{ route('verification.code.resend') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
    
    <script>
        // Ограничиваем ввод только цифрами
        document.querySelector('.code-input').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '').substring(0, 6);
        });
    </script>
</body>
</html>