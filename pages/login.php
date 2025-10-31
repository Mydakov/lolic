<?php
session_start();
?>

<!-- ================================== Login Page Start =========================== -->
<section class="login-section padding-y-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="login-card bg-white rounded-4 shadow-sm p-5">
                    <!-- Заголовок -->
                    <div class="text-center mb-5">
                        
                        <h2 class="login-title text-dark mb-3">С возвращением!</h2>
                        <p class="text-muted">Рады видеть вас снова</p>
                    </div>

                    <!-- Блок для сообщений об ошибках -->
                    <?php if (isset($_SESSION['error_login'])): ?>
                        <div class="alert alert-danger mb-4 rounded-3">
                            <div class="d-flex align-items-center">
                                <i class="las la-exclamation-circle me-2 fs-5"></i>
                                <?= $_SESSION['error_login']; unset($_SESSION['error_login']); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Блок для успешных сообщений -->
                    <?php if (isset($_SESSION['message'])): ?>
                        <div class="alert alert-success mb-4 rounded-3">
                            <div class="d-flex align-items-center">
                                <i class="las la-check-circle me-2 fs-5"></i>
                                <?= $_SESSION['message']; unset($_SESSION['message']); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Форма входа -->
                    <form action="event_user/login.php" method="post" class="needs-validation" novalidate>
                        <div class="row gy-4">
                            <!-- Поле email -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="email" class="form-label fw-semibold text-dark mb-2">Email адрес</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="las la-envelope text-muted"></i>
                                        </span>
                                        <input type="email" 
                                               class="form-control" 
                                               name="email" 
                                               id="email" 
                                               placeholder="your@email.com"
                                               required>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Поле пароля -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="password" class="form-label fw-semibold text-dark mb-2">Пароль</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="las la-lock text-muted"></i>
                                        </span>
                                        <input type="password" 
                                               class="form-control password-input" 
                                               name="password" 
                                               id="password" 
                                               placeholder="Введите ваш пароль"
                                               required>
                                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password">
                                            <i class="las la-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Запомнить меня и забыли пароль -->
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="keepMe">
                                        <label class="form-check-label text-muted" for="keepMe">
                                            Запомнить меня
                                        </label>
                                    </div>
                                    <a href="#" class="text-main text-decoration-none fw-semibold">
                                        Забыли пароль?
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Кнопка входа -->
                            <div class="col-12">
                                <button type="submit" class="btn btn-main btn-lg w-100 rounded-3 py-3 fw-semibold">
                                    <i class="las la-sign-in-alt me-2"></i>
                                    Войти в аккаунт
                                </button>
                            </div>
                            
                            <!-- Ссылка на регистрацию -->
                            <div class="col-12 text-center">
                                <div class="border-top pt-4 mt-3">
                                    <p class="text-muted mb-0">
                                        Вы у нас первый раз? 
                                        <a href="index.php?page=register" class="text-main fw-semibold text-decoration-none">
                                            Создать аккаунт
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.login-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
}

.login-card {
    border: 1px solid rgba(0,0,0,0.1);
    backdrop-filter: blur(10px);
}

.login-title {
    font-size: 2rem;
    font-weight: 700;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    font-size: 0.95rem;
    color: #2d3748;
}

.form-control {
    border: 2px solid #e2e8f0;
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fff;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: #fff;
}

.input-group-text {
    border: 2px solid #e2e8f0;
    border-right: none;
    background: #f8fafc;
    border-radius: 0.5rem 0 0 0.5rem;
}

.input-group .form-control {
    border-left: none;
    border-radius: 0 0.5rem 0.5rem 0;
}

.input-group .form-control:focus {
    border-left: none;
}

.btn-main {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-main:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.toggle-password {
    border: 2px solid #e2e8f0;
    border-left: none;
    border-radius: 0 0.5rem 0.5rem 0;
    background: #f8fafc;
    color: #64748b;
    transition: all 0.3s ease;
}

.toggle-password:hover {
    background: #e2e8f0;
    color: #475569;
}

.alert {
    border: none;
    border-radius: 0.75rem;
    padding: 1rem 1.25rem;
    font-weight: 500;
}

.alert-success {
    background: rgba(34, 197, 94, 0.1);
    color: #16a34a;
    border-left: 4px solid #16a34a;
}

.alert-danger {
    background: rgba(239, 68, 68, 0.1);
    color: #dc2626;
    border-left: 4px solid #dc2626;
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.form-check-input:focus {
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.25);
}

.text-main {
    color: #667eea !important;
}

.shadow-sm {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08) !important;
}

.rounded-4 {
    border-radius: 1rem !important;
}

/* Анимации */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-card {
    animation: fadeIn 0.6s ease-out;
}

/* Адаптивность */
@media (max-width: 768px) {
    .login-card {
        padding: 2rem 1.5rem !important;
        margin: 1rem;
    }
    
    .login-title {
        font-size: 1.75rem;
    }
    
    .col-12 .d-flex {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
}

/* Дополнительные стили для улучшения UX */
.form-control::placeholder {
    color: #9ca3af;
    opacity: 1;
}

.btn-main:active {
    transform: translateY(0);
}

/* Стили для состояний загрузки */
.btn-loading {
    position: relative;
    color: transparent;
}

.btn-loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    top: 50%;
    left: 50%;
    margin-left: -10px;
    margin-top: -10px;
    border: 2px solid #ffffff;
    border-radius: 50%;
    border-right-color: transparent;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    // Функция для переключения видимости пароля
    function initPasswordToggle() {
        const toggleButtons = document.querySelectorAll('.toggle-password');
        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const target = document.querySelector(this.getAttribute('data-target'));
                const icon = this.querySelector('i');
                
                if (target.type === 'password') {
                    target.type = 'text';
                    icon.classList.remove('la-eye');
                    icon.classList.add('la-eye-slash');
                } else {
                    target.type = 'password';
                    icon.classList.remove('la-eye-slash');
                    icon.classList.add('la-eye');
                }
            });
        });
    }
    
    // Валидация формы
    form.addEventListener('submit', function(e) {
        e.preventDefault(); // Предотвращаем стандартную отправку
        
        const submitButton = this.querySelector('button[type="submit"]');
        const inputs = this.querySelectorAll('input[required]');
        let isValid = true;
        
        // Проверяем обязательные поля
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });
        
        if (isValid) {
            // Добавляем анимацию загрузки
            submitButton.classList.add('btn-loading');
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="las la-spinner la-spin me-2"></i>Вход...';
            
            // Отправляем AJAX запрос
            const formData = new FormData(this);
            
            fetch('event_user/login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Редирект в зависимости от роли
                    if (data.is_admin) {
                        window.location.href = 'index.php?page=admin_profile';
                    } else {
                        window.location.href = 'index.php?page=user_profile';
                    }
                } else {
                    // Показываем ошибку
                    showError(data.message);
                    submitButton.classList.remove('btn-loading');
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="las la-sign-in-alt me-2"></i>Войти в аккаунт';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Произошла ошибка при входе');
                submitButton.classList.remove('btn-loading');
                submitButton.disabled = false;
                submitButton.innerHTML = '<i class="las la-sign-in-alt me-2"></i>Войти в аккаунт';
            });
        } else {
            // Плавная прокрутка к первой ошибке
            const firstError = this.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
                firstError.focus();
            }
        }
    });
    
    // Функция показа ошибок
    function showError(message) {
        // Создаем или находим контейнер для ошибок
        let errorContainer = document.querySelector('.error-container');
        if (!errorContainer) {
            errorContainer = document.createElement('div');
            errorContainer.className = 'error-container';
            form.prepend(errorContainer);
        }
        
        errorContainer.innerHTML = `
            <div class="alert alert-danger mb-4 rounded-3">
                <div class="d-flex align-items-center">
                    <i class="las la-exclamation-circle me-2 fs-5"></i>
                    ${message}
                </div>
            </div>
        `;
        
        // Прокручиваем к ошибке
        errorContainer.scrollIntoView({ 
            behavior: 'smooth', 
            block: 'center' 
        });
    }
    
    // Убираем класс ошибки при вводе
    const inputs = form.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                // Убираем сообщение об ошибке при вводе
                const errorContainer = document.querySelector('.error-container');
                if (errorContainer) {
                    errorContainer.remove();
                }
            } else {
                this.classList.remove('is-valid');
            }
        });
    });
    
    // Автозаполнение для демонстрации (можно удалить в продакшене)
    function autoFillDemo() {
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        
        // Заполняем демо-данными только если поля пустые
        if (!emailInput.value && !passwordInput.value) {
            emailInput.value = 'demo@example.com';
            passwordInput.value = 'demopassword';
        }
    }
    
    // Раскомментируйте следующую строку, если хотите добавить демо-данные
    // autoFillDemo();
    
    // Инициализация переключения пароля
    initPasswordToggle();
    
    // Добавляем плавную анимацию для всех инпутов
    const formControls = form.querySelectorAll('.form-control');
    formControls.forEach(control => {
        control.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        control.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });
    
    // Добавляем эффект при наведении на карточку
    const loginCard = document.querySelector('.login-card');
    loginCard.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
        this.style.transition = 'transform 0.3s ease';
    });
    
    loginCard.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});

</script>