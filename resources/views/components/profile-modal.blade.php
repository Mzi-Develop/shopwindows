<div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-edit me-2"></i>Редактирование профиля
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <div id="profileAlert"></div>
                
                <ul class="nav nav-tabs mb-3">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabProfile">Профиль</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabPassword">Пароль</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabCustom">Внешний вид</button>
                    </li>
                </ul>
                
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tabProfile">
                        <div class="text-center mb-4">
                            <div class="avatar-container position-relative mx-auto" style="width: 120px; height: 120px; cursor: pointer;" onclick="document.getElementById('avatarInput').click()">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/avatars/' . Auth::user()->avatar) }}" 
                                         alt="{{ Auth::user()->name }}" 
                                         class="rounded-circle w-100 h-100 object-fit-cover border">
                                @else
                                    <div class="rounded-circle w-100 h-100 d-flex align-items-center justify-content-center bg-gradient-primary text-white fs-1 fw-bold border">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="position-absolute bottom-0 end-0 bg-primary rounded-circle p-2 border border-white">
                                    <i class="fas fa-camera text-white"></i>
                                </div>
                            </div>
                            <input type="file" id="avatarInput" class="d-none" accept="image/*">
                            <small class="text-muted">Нажмите для смены фото</small>
                        </div>
                        
                        <form id="profileForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Имя</label>
                                <input type="text" class="form-control" name="name" value="{{ Auth::user()->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ Auth::user()->email }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Аватар</label>
                                <input type="file" class="form-control" name="avatar" accept="image/*">
                                <small class="text-muted">JPG, PNG, GIF до 2MB</small>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Сохранить изменения</button>
                        </form>
                    </div>
                    
                    <div class="tab-pane fade" id="tabPassword">
                        <form id="passwordForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Текущий пароль</label>
                                <input type="password" class="form-control" name="current_password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Новый пароль</label>
                                <input type="password" class="form-control" name="password" required minlength="8">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Подтвердите пароль</label>
                                <input type="password" class="form-control" name="password_confirmation" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Сменить пароль</button>
                        </form>
                    </div>
                    
                    <div class="tab-pane fade" id="tabCustom">
                        <form id="customizationForm">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Тема</label>
                                    <select class="form-select" name="theme_mode">
                                        <option value="light" {{ (Auth::user()->theme_mode ?? 'light') == 'light' ? 'selected' : '' }}>Светлая</option>
                                        <option value="dark" {{ (Auth::user()->theme_mode ?? 'light') == 'dark' ? 'selected' : '' }}>Темная</option>
                                        <option value="auto" {{ (Auth::user()->theme_mode ?? 'light') == 'auto' ? 'selected' : '' }}>Авто</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Шрифт</label>
                                    <select class="form-select" name="font_family">
                                        <option value="Arial" {{ (Auth::user()->font_family ?? 'Arial') == 'Arial' ? 'selected' : '' }}>Arial</option>
                                        <option value="Helvetica" {{ (Auth::user()->font_family ?? 'Arial') == 'Helvetica' ? 'selected' : '' }}>Helvetica</option>
                                        <option value="Tahoma" {{ (Auth::user()->font_family ?? 'Arial') == 'Tahoma' ? 'selected' : '' }}>Tahoma</option>
                                        <option value="Verdana" {{ (Auth::user()->font_family ?? 'Arial') == 'Verdana' ? 'selected' : '' }}>Verdana</option>
                                        <option value="Georgia" {{ (Auth::user()->font_family ?? 'Arial') == 'Georgia' ? 'selected' : '' }}>Georgia</option>
                                        <option value="Times New Roman" {{ (Auth::user()->font_family ?? 'Arial') == 'Times New Roman' ? 'selected' : '' }}>Times New Roman</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Цвет фона</label>
                                    <input type="color" class="form-control form-control-color" name="bg_color" value="{{ Auth::user()->bg_color ?? '#ffffff' }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Цвет текста</label>
                                    <input type="color" class="form-control form-control-color" name="text_color" value="{{ Auth::user()->text_color ?? '#333333' }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Цвет акцента</label>
                                    <input type="color" class="form-control form-control-color" name="accent_color" value="{{ Auth::user()->accent_color ?? '#0d6efd' }}">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Скругление углов</label>
                                <select class="form-select" name="border_radius">
                                    <option value="0px" {{ (Auth::user()->border_radius ?? '10px') == '0px' ? 'selected' : '' }}>Без скругления</option>
                                    <option value="5px" {{ (Auth::user()->border_radius ?? '10px') == '5px' ? 'selected' : '' }}>Маленькое</option>
                                    <option value="10px" {{ (Auth::user()->border_radius ?? '10px') == '10px' ? 'selected' : '' }}>Среднее</option>
                                    <option value="15px" {{ (Auth::user()->border_radius ?? '10px') == '15px' ? 'selected' : '' }}>Большое</option>
                                    <option value="20px" {{ (Auth::user()->border_radius ?? '10px') == '20px' ? 'selected' : '' }}>Очень большое</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Сохранить настройки</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-control-color {
    height: 38px;
    padding: 3px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const avatarInput = document.getElementById('avatarInput');
    if (avatarInput) {
        avatarInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const avatarImg = document.querySelector('.avatar-container img');
                    const avatarDiv = document.querySelector('.avatar-container div:not(.position-absolute)');
                    
                    if (avatarImg) {
                        avatarImg.src = e.target.result;
                    } else if (avatarDiv) {
                        const newImg = document.createElement('img');
                        newImg.src = e.target.result;
                        newImg.className = 'rounded-circle w-100 h-100 object-fit-cover border';
                        avatarDiv.replaceWith(newImg);
                    }
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }
    
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Сохранение...';
            button.disabled = true;
            
            fetch('{{ route("profile.update") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                showAlert(data.success ? 'Профиль обновлен!' : data.message, data.success ? 'success' : 'danger');
                if (data.success && data.user) {
                    const nameElements = document.querySelectorAll('.profile-name');
                    nameElements.forEach(el => el.textContent = data.user.name);
                }
            })
            .catch(error => {
                showAlert('Ошибка сети', 'danger');
            })
            .finally(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            });
        });
    }
    
    const passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Смена...';
            button.disabled = true;
            
            fetch('{{ route("profile.password.update") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(Object.fromEntries(formData))
            })
            .then(response => response.json())
            .then(data => {
                showAlert(data.success ? 'Пароль изменен!' : data.message, data.success ? 'success' : 'danger');
                if (data.success) passwordForm.reset();
            })
            .catch(error => {
                showAlert('Ошибка сети', 'danger');
            })
            .finally(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            });
        });
    }
    
    const customizationForm = document.getElementById('customizationForm');
    if (customizationForm) {
        customizationForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Сохранение...';
            button.disabled = true;
            
            fetch('{{ route("profile.update") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(Object.fromEntries(formData))
            })
            .then(response => response.json())
            .then(data => {
                showAlert(data.success ? 'Настройки сохранены!' : data.message, data.success ? 'success' : 'danger');
                if (data.success) {
                    applyCustomization();
                    setTimeout(() => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('profileModal'));
                        if (modal) modal.hide();
                    }, 2000);
                }
            })
            .catch(error => {
                showAlert('Ошибка сети', 'danger');
            })
            .finally(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            });
        });
    }
});

function showAlert(message, type = 'success') {
    const alertContainer = document.getElementById('profileAlert');
    const alertId = 'alert-' + Date.now();
    
    const alertHtml = `
        <div id="${alertId}" class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    alertContainer.innerHTML = alertHtml;
    
    setTimeout(() => {
        const alertElement = document.getElementById(alertId);
        if (alertElement) {
            bootstrap.Alert.getOrCreateInstance(alertElement).close();
        }
    }, 5000);
}

function applyCustomization() {
    const bgColor = document.querySelector('input[name="bg_color"]')?.value || '{{ Auth::user()->bg_color ?? "#ffffff" }}';
    const textColor = document.querySelector('input[name="text_color"]')?.value || '{{ Auth::user()->text_color ?? "#333333" }}';
    const accentColor = document.querySelector('input[name="accent_color"]')?.value || '{{ Auth::user()->accent_color ?? "#0d6efd" }}';
    const borderRadius = document.querySelector('select[name="border_radius"]')?.value || '{{ Auth::user()->border_radius ?? "10px" }}';
    const fontFamily = document.querySelector('select[name="font_family"]')?.value || '{{ Auth::user()->font_family ?? "Arial" }}';
    const themeMode = document.querySelector('select[name="theme_mode"]')?.value || '{{ Auth::user()->theme_mode ?? "light" }}';
    
    const root = document.documentElement;
    root.style.setProperty('--user-bg-color', bgColor);
    root.style.setProperty('--user-text-color', textColor);
    root.style.setProperty('--user-accent-color', accentColor);
    root.style.setProperty('--user-border-radius', borderRadius);
    root.style.setProperty('--user-font-family', fontFamily);
    
    localStorage.setItem('userCustomization', JSON.stringify({
        bg_color: bgColor,
        text_color: textColor,
        accent_color: accentColor,
        border_radius: borderRadius,
        font_family: fontFamily,
        theme_mode: themeMode
    }));
}
</script>