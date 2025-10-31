<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit();
}

// Определяем активную вкладку
$active_tab = $_GET['tab'] ?? 'profile';
?>

<!-- ================================== Profile Page Start =========================== -->
<section class="profile-section" style="padding: 2rem 0; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">
    <div class="container">
        <div class="row g-4">
            <!-- Боковое меню -->
            <div class="col-lg-3">
                <div class="profile-sidebar" style="background: white; border-radius: 1rem; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); padding: 1.5rem; height: fit-content; position: sticky; top: 2rem;">
                    <div class="user-info text-center mb-4">
                        <div class="profile-avatar" style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-user text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h5 class="profile-name text-dark mb-1" style="font-weight: 600;"><?= htmlspecialchars($_SESSION['user']['name']) ?></h5>
                        <p class="profile-email text-muted mb-2" style="font-size: 0.9rem;"><?= htmlspecialchars($_SESSION['user']['email']) ?></p>
                        <span class="badge bg-success rounded-pill" style="font-size: 0.75rem;">Активен</span>
                    </div>
                    
                    <nav class="sidebar-nav" style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <a href="?page=user_profile&tab=profile" class="nav-item <?= $active_tab == 'profile' ? 'active' : '' ?>" style="display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.5rem; text-decoration: none; color: #6b7280; transition: all 0.3s ease; <?= $active_tab == 'profile' ? 'background: #667eea; color: white;' : '' ?>">
                            <i class="fas fa-user-circle me-2"></i>
                            Профиль
                        </a>
                        <button type="button" class="nav-item orders-btn <?= $active_tab == 'orders' ? 'active' : '' ?>" style="display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.5rem; text-decoration: none; color: #6b7280; transition: all 0.3s ease; border: none; background: <?= $active_tab == 'orders' ? '#667eea' : 'transparent' ?>; color: <?= $active_tab == 'orders' ? 'white' : '#6b7280' ?>; text-align: left; width: 100%;">
                            <i class="fas fa-clipboard-list me-2"></i>
                            Мои заказы
                        </button>
                        <a href="?page=user_profile&tab=edit" class="nav-item <?= $active_tab == 'edit' ? 'active' : '' ?>" style="display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.5rem; text-decoration: none; color: #6b7280; transition: all 0.3s ease; <?= $active_tab == 'edit' ? 'background: #667eea; color: white;' : '' ?>">
                            <i class="fas fa-edit me-2"></i>
                            Редактировать профиль
                        </a>
                        <a href="event_user/logout.php" class="nav-item text-danger" style="display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.5rem; text-decoration: none; color: #dc3545; transition: all 0.3s ease;">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            Выйти
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Основной контент -->
            <div class="col-lg-9">
                <div class="profile-content" style="background: white; border-radius: 1rem; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); padding: 2rem;">
                    
                    <?php if ($active_tab == 'profile'): ?>
                        <!-- Вкладка Профиль -->
                        <div class="tab-pane active">
                            <?php if (isset($_SESSION['message'])): ?>
                                <div class="alert alert-success mb-4" style="border-radius: 0.75rem;">
                                    <?= $_SESSION['message']; unset($_SESSION['message']); ?>
                                </div>
                            <?php endif; ?>
        
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="tab-title text-dark mb-0" style="font-size: 1.5rem; font-weight: 700;">Общая информация</h4>
                                <a href="?page=user_profile&tab=edit" class="btn btn-outline-main btn-sm" style="border: 2px solid #667eea; color: #667eea; background: transparent; padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; display: inline-flex; align-items: center; transition: all 0.3s ease;">
                                    <i class="fas fa-edit me-1"></i>Редактировать
                                </a>
                            </div>

                            <!-- Карточки статистики -->
                            <div class="row g-4 mb-5">
                                <div class="col-md-4">
                                    <div class="stat-card" style="background: rgba(13, 110, 253, 0.1); border-radius: 0.75rem; padding: 1.5rem; text-align: center; border: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease; height: 100%;">
                                        <div class="stat-icon mb-3">
                                            <i class="fas fa-calendar-check text-primary" style="font-size: 2.5rem;"></i>
                                        </div>
                                        <h4 class="stat-number text-dark mb-1" style="font-size: 2rem; font-weight: 700;">5</h4>
                                        <p class="stat-text text-muted mb-0">Мероприятий</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stat-card" style="background: rgba(25, 135, 84, 0.1); border-radius: 0.75rem; padding: 1.5rem; text-align: center; border: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease; height: 100%;">
                                        <div class="stat-icon mb-3">
                                            <i class="fas fa-star text-success" style="font-size: 2.5rem;"></i>
                                        </div>
                                        <h4 class="stat-number text-dark mb-1" style="font-size: 2rem; font-weight: 700;">4.8</h4>
                                        <p class="stat-text text-muted mb-0">Рейтинг</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stat-card" style="background: rgba(255, 193, 7, 0.1); border-radius: 0.75rem; padding: 1.5rem; text-align: center; border: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease; height: 100%;">
                                        <div class="stat-icon mb-3">
                                            <i class="fas fa-heart text-warning" style="font-size: 2.5rem;"></i>
                                        </div>
                                        <h4 class="stat-number text-dark mb-1" style="font-size: 2rem; font-weight: 700;">12</h4>
                                        <p class="stat-text text-muted mb-0">Избранных</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Детальная информация -->
                            <div class="profile-details">
                                <h5 class="section-title text-dark mb-4" style="font-size: 1.25rem; font-weight: 600;">Информация об аккаунте</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="info-item" style="background: #f8f9fa; border-radius: 0.75rem; padding: 1rem; border: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease;">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-id-card me-3" style="font-size: 1.5rem; color: #667eea;"></i>
                                                <div>
                                                    <p class="info-label text-muted mb-0" style="font-size: 0.85rem;">ID пользователя</p>
                                                    <p class="info-value text-dark mb-0 fw-semibold">#<?= $_SESSION['user']['id'] ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item" style="background: #f8f9fa; border-radius: 0.75rem; padding: 1rem; border: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease;">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-tag me-3" style="font-size: 1.5rem; color: #667eea;"></i>
                                                <div>
                                                    <p class="info-label text-muted mb-0" style="font-size: 0.85rem;">Роль</p>
                                                    <p class="info-value text-dark mb-0 fw-semibold">Пользователь</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item" style="background: #f8f9fa; border-radius: 0.75rem; padding: 1rem; border: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease;">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-calendar me-3" style="font-size: 1.5rem; color: #667eea;"></i>
                                                <div>
                                                    <p class="info-label text-muted mb-0" style="font-size: 0.85rem;">Дата регистрации</p>
                                                    <p class="info-value text-dark mb-0 fw-semibold"><?= date('d.m.Y', strtotime($_SESSION['user']['registration_date'] ?? 'now')) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item" style="background: #f8f9fa; border-radius: 0.75rem; padding: 1rem; border: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease;">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-shield-alt me-3" style="font-size: 1.5rem; color: #667eea;"></i>
                                                <div>
                                                    <p class="info-label text-muted mb-0" style="font-size: 0.85rem;">Статус аккаунта</p>
                                                    <p class="info-value text-dark mb-0 fw-semibold">Подтвержден</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php elseif ($active_tab == 'orders'): ?>
                        <!-- Вкладка Мои заказы -->
                        <div class="tab-pane active">
                            <h4 class="tab-title text-dark mb-4" style="font-size: 1.5rem; font-weight: 700;">Мои заказы</h4>
                            
                            <?php
                            // Получаем заказы пользователя из базы данных
                            require('../connect.php');
                            $user_id = $_SESSION['user']['id'];
                            $orders_query = $link->query("SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY created_date DESC");
                            $orders = mysqli_fetch_all($orders_query, MYSQLI_ASSOC);
                            ?>

                            <?php if (count($orders) > 0): ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-clipboard-check text-success" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                                    <h5 class="text-success">У вас <?= count($orders) ?> заказ(ов)</h5>
                                    <p class="text-muted">Для просмотра деталей заказов нажмите кнопку ниже</p>
                                    <button type="button" class="btn btn-primary btn-lg" id="showOrdersModalBtn">
                                        <i class="fas fa-eye me-2"></i>Просмотреть все заказы
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-clipboard-list" style="font-size: 3rem; color: #6c757d; margin-bottom: 1rem;"></i>
                                    <h5 class="text-muted">Заказов пока нет</h5>
                                    <p class="text-muted">После оформления заказа он появится в этом разделе</p>
                                    <a href="index.php?page=occasion-decoration" class="btn btn-main" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none; display: inline-block;">Перейти к услугам</a>
                                </div>
                            <?php endif; ?>
                        </div>

                    <?php elseif ($active_tab == 'edit'): ?>
                        <!-- Вкладка Редактирование профиля -->
                        <div class="tab-pane active">
                            <h4 class="tab-title text-dark mb-4" style="font-size: 1.5rem; font-weight: 700;">Редактирование профиля</h4>
                             <?php if (isset($_SESSION['error_profile'])): ?>
                                <div class="alert alert-danger mb-4" style="border-radius: 0.75rem;">
                                    <?= $_SESSION['error_profile']; unset($_SESSION['error_profile']); ?>
                                </div>
                            <?php endif; ?>

                            <?php if (isset($_SESSION['message_profile'])): ?>
                                <div class="alert alert-success mb-4" style="border-radius: 0.75rem;">
                                    <?= $_SESSION['message_profile']; unset($_SESSION['message_profile']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <form action="event_user/update_profile.php" method="POST" class="needs-validation" novalidate>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name" class="form-label fw-semibold text-dark mb-2">Полное имя</label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="name" 
                                                   id="name" 
                                                   value="<?= htmlspecialchars($_SESSION['user']['name']) ?>"
                                                   required
                                                   style="border-radius: 0.5rem; padding: 0.75rem; border: 1px solid #dee2e6;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email" class="form-label fw-semibold text-dark mb-2">Email адрес</label>
                                            <input type="email" 
                                                   class="form-control" 
                                                   name="email" 
                                                   id="email" 
                                                   value="<?= htmlspecialchars($_SESSION['user']['email']) ?>"
                                                   required
                                                   style="border-radius: 0.5rem; padding: 0.75rem; border: 1px solid #dee2e6;">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="current_password" class="form-label fw-semibold text-dark mb-2">Текущий пароль (для подтверждения изменений)</label>
                                            <input type="password" 
                                                   class="form-control" 
                                                   name="current_password" 
                                                   id="current_password"
                                                   placeholder="Введите текущий пароль"
                                                   style="border-radius: 0.5rem; padding: 0.75rem; border: 1px solid #dee2e6;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="new_password" class="form-label fw-semibold text-dark mb-2">Новый пароль</label>
                                            <input type="password" 
                                                   class="form-control" 
                                                   name="new_password" 
                                                   id="new_password"
                                                   placeholder="Оставьте пустым, если не хотите менять"
                                                   style="border-radius: 0.5rem; padding: 0.75rem; border: 1px solid #dee2e6;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="confirm_password" class="form-label fw-semibold text-dark mb-2">Подтверждение пароля</label>
                                            <input type="password" 
                                                   class="form-control" 
                                                   name="confirm_password" 
                                                   id="confirm_password"
                                                   placeholder="Повторите новый пароль"
                                                   style="border-radius: 0.5rem; padding: 0.75rem; border: 1px solid #dee2e6;">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex gap-3">
                                            <button type="submit" class="btn btn-main" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; display: inline-flex; align-items: center;">
                                                <i class="fas fa-save me-2"></i>Сохранить изменения
                                            </button>
                                            <a href="?page=user_profile&tab=profile" class="btn btn-outline-secondary" style="border: 2px solid #6c757d; color: #6c757d; background: transparent; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none; display: inline-flex; align-items: center;">Отмена</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Модальное окно списка заказов -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderDetailsModalLabel">Мои заказы</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Загрузка...</span>
                        </div>
                        <p class="mt-2">Загрузка заказов...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Обработчик для кнопки "Мои заказы" в боковом меню
    const ordersBtn = document.querySelector('.orders-btn');
    if (ordersBtn) {
        ordersBtn.addEventListener('click', function() {
            loadAllOrders();
            const orderDetailsModal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
            orderDetailsModal.show();
        });
    }

    // Обработчик для кнопки "Просмотреть все заказы" в контенте
    const showOrdersModalBtn = document.getElementById('showOrdersModalBtn');
    if (showOrdersModalBtn) {
        showOrdersModalBtn.addEventListener('click', function() {
            loadAllOrders();
            const orderDetailsModal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
            orderDetailsModal.show();
        });
    }

    // Автоматически открываем модальное окно при загрузке вкладки "Мои заказы"
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab');
    
    if (activeTab === 'orders') {
        setTimeout(() => {
            loadAllOrders();
            const orderDetailsModal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
            orderDetailsModal.show();
        }, 300);
    }

    // Функция загрузки всех заказов
    function loadAllOrders() {
        const modalBody = document.querySelector('#orderDetailsModal .modal-body');
        modalBody.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Загрузка...</span>
                </div>
                <p class="mt-2">Загрузка заказов...</p>
            </div>
        `;

        fetch('event_user/get_all_orders.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    displayAllOrders(data.orders);
                } else {
                    console.error('Ошибка при загрузке заказов:', data.message);
                    modalBody.innerHTML = `
                        <div class="alert alert-danger text-center">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Ошибка при загрузке заказов: ${data.message}
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                modalBody.innerHTML = `
                    <div class="alert alert-danger text-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Произошла ошибка при загрузке заказов. Пожалуйста, попробуйте позже.
                    </div>
                `;
            });
    }

    // Функция отображения всех заказов
    function displayAllOrders(orders) {
        const modalBody = document.querySelector('#orderDetailsModal .modal-body');
        
        if (orders && orders.length > 0) {
            let html = `
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 text-dark">Всего заказов: <span class="text-primary">${orders.length}</span></h5>
                    <span class="badge bg-success">Активный пользователь</span>
                </div>
                <div class="orders-container">
            `;
            
            orders.forEach(order => {
                const statusClass = {
                    'pending': 'warning',
                    'confirmed': 'info', 
                    'in_progress': 'primary',
                    'completed': 'success',
                    'cancelled': 'danger'
                }[order.status] || 'secondary';
                
                const statusText = {
                    'pending': 'Обрабатывается',
                    'confirmed': 'Подтвержден',
                    'in_progress': 'В работе',
                    'completed': 'Завершен',
                    'cancelled': 'Отменен'
                }[order.status] || order.status;

                html += `
                    <div class="order-item mb-4 p-4 border rounded" style="background: #f8f9fa; transition: all 0.3s ease;">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="text-primary mb-2">Заказ #${order.id}</h5>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p class="mb-2"><i class="fas fa-calendar me-2 text-muted"></i><strong>Дата:</strong> ${new Date(order.created_date).toLocaleString('ru-RU')}</p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="mb-2"><i class="fas fa-ruble-sign me-2 text-muted"></i><strong>Сумма:</strong> <span class="fw-bold text-success">${new Intl.NumberFormat('ru-RU').format(order.total_amount)} ₽</span></p>
                                    </div>
                                </div>
                                <p class="mb-0"><i class="fas fa-tag me-2 text-muted"></i><strong>Статус:</strong> <span class="badge bg-${statusClass}">${statusText}</span></p>
                            </div>
                            <div class="col-md-4 text-end">
                                <button class="btn btn-outline-primary view-order-details" data-order-id="${order.id}" style="border-radius: 0.5rem; padding: 0.5rem 1rem;">
                                    <i class="fas fa-list me-1"></i>Детали заказа
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            modalBody.innerHTML = html;

            // Добавляем обработчики для кнопок деталей
            document.querySelectorAll('.view-order-details').forEach(button => {
                button.addEventListener('click', function() {
                    const orderId = this.getAttribute('data-order-id');
                    loadOrderDetails(orderId);
                });
            });

            // Добавляем hover эффекты для карточек заказов
            document.querySelectorAll('.order-item').forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
                });
                item.addEventListener('mouseleave', function() {
                    this.style.transform = '';
                    this.style.boxShadow = '';
                });
            });
        } else {
            modalBody.innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-clipboard-list fa-4x text-muted mb-4"></i>
                    <h4 class="text-muted mb-3">Заказов пока нет</h4>
                    <p class="text-muted mb-4">После оформления заказа он появится в этом разделе</p>
                    <a href="index.php?page=occasion-decoration" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 0.5rem; padding: 0.75rem 2rem;">
                        <i class="fas fa-shopping-cart me-2"></i>Перейти к услугам
                    </a>
                </div>
            `;
        }
    }

    // Функция загрузки деталей конкретного заказа
    function loadOrderDetails(orderId) {
        const modalBody = document.querySelector('#orderDetailsModal .modal-body');
        modalBody.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Загрузка...</span>
                </div>
                <p class="mt-2">Загрузка деталей заказа...</p>
            </div>
        `;

        fetch(`event_user/get_order_details.php?order_id=${orderId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Закрываем текущее модальное окно
                    const currentModal = bootstrap.Modal.getInstance(document.getElementById('orderDetailsModal'));
                    if (currentModal) {
                        currentModal.hide();
                    }
                    
                    // Показываем детали в новом модальном окне
                    showOrderDetailsModal(data.order, data.items);
                } else {
                    alert('Ошибка при загрузке деталей заказа: ' + data.message);
                    // Перезагружаем список заказов
                    loadAllOrders();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Произошла ошибка при загрузке деталей заказа');
                // Перезагружаем список заказов
                loadAllOrders();
            });
    }

    // Функция показа модального окна с деталями заказа
    function showOrderDetailsModal(order, items) {
        // Создаем или получаем модальное окно для деталей
        let detailsModal = document.getElementById('orderDetailsModal2');
        if (!detailsModal) {
            detailsModal = document.createElement('div');
            detailsModal.id = 'orderDetailsModal2';
            detailsModal.className = 'modal fade';
            detailsModal.innerHTML = `
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title">Детали заказа #<span id="details-order-id">${order.id}</span></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" id="orderDetailsContent2" style="max-height: 70vh; overflow-y: auto;">
                            <!-- Контент будет заполнен ниже -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                            <button type="button" class="btn btn-primary" onclick="backToOrdersList()">
                                <i class="fas fa-arrow-left me-1"></i>Назад к списку
                            </button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(detailsModal);
        }

        // Заполняем контент
        const content = document.getElementById('orderDetailsContent2');
        
        let itemsHtml = '';
        if (items && items.length > 0) {
            let total = 0;
            itemsHtml = `
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Услуга/Товар</th>
                                <th class="text-center">Количество</th>
                                <th class="text-end">Цена</th>
                                <th class="text-end">Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            items.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                itemsHtml += `
                    <tr>
                        <td>${item.title || 'Неизвестный товар'}</td>
                        <td class="text-center">${item.quantity || 1}</td>
                        <td class="text-end">${new Intl.NumberFormat('ru-RU').format(item.price || 0)} ₽</td>
                        <td class="text-end fw-bold">${new Intl.NumberFormat('ru-RU').format(itemTotal)} ₽</td>
                    </tr>
                `;
            });
            
            itemsHtml += `
                        </tbody>
                        <tfoot class="table-group-divider">
                            <tr class="table-success">
                                <td colspan="3" class="text-end fw-bold fs-5">Итого:</td>
                                <td class="text-end fw-bold fs-5">${new Intl.NumberFormat('ru-RU').format(total)} ₽</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            `;
        } else {
            itemsHtml = '<div class="alert alert-info text-center"><i class="fas fa-info-circle me-2"></i>Информация о товарах заказа временно недоступна</div>';
        }

        const statusClass = {
            'pending': 'warning',
            'confirmed': 'info', 
            'in_progress': 'primary',
            'completed': 'success',
            'cancelled': 'danger'
        }[order.status] || 'secondary';
        
        const statusText = {
            'pending': 'Обрабатывается',
            'confirmed': 'Подтвержден',
            'in_progress': 'В работе',
            'completed': 'Завершен',
            'cancelled': 'Отменен'
        }[order.status] || order.status;

        content.innerHTML = `
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header bg-transparent">
                            <h6 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Информация о заказе</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-2"><strong>Дата создания:</strong> ${new Date(order.created_date).toLocaleString('ru-RU')}</p>
                            <p class="mb-2"><strong>Статус:</strong> <span class="badge bg-${statusClass}">${statusText}</span></p>
                            <p class="mb-0"><strong>ID заказа:</strong> #${order.id}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header bg-transparent">
                            <h6 class="card-title mb-0"><i class="fas fa-receipt me-2"></i>Финансовая информация</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-2"><strong>Общая сумма:</strong></p>
                            <h4 class="text-primary mb-0">${new Intl.NumberFormat('ru-RU').format(order.total_amount || 0)} ₽</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-transparent">
                    <h6 class="card-title mb-0"><i class="fas fa-list-alt me-2"></i>Состав заказа</h6>
                </div>
                <div class="card-body p-0">
                    ${itemsHtml}
                </div>
            </div>
        `;

        // Показываем модальное окно
        const modal = new bootstrap.Modal(detailsModal);
        modal.show();
    }

    // Глобальная функция для возврата к списку заказов
    window.backToOrdersList = function() {
        // Закрываем текущее модальное окно
        const currentModal = bootstrap.Modal.getInstance(document.getElementById('orderDetailsModal2'));
        if (currentModal) {
            currentModal.hide();
        }
        
        // Снова открываем основное модальное окно со списком заказов
        const orderDetailsModal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
        orderDetailsModal.show();
    }

    // Валидация формы редактирования профиля
    const editForm = document.querySelector('form');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                alert('Пароли не совпадают!');
                document.getElementById('confirm_password').focus();
                return false;
            }
            
            if (newPassword && newPassword.length < 6) {
                e.preventDefault();
                alert('Пароль должен содержать минимум 6 символов!');
                document.getElementById('new_password').focus();
                return false;
            }
        });
    }

    // Добавляем hover эффекты для навигации
    document.querySelectorAll('.nav-item:not(.active)').forEach(item => {
        item.addEventListener('mouseenter', function() {
            if (!this.classList.contains('active')) {
                this.style.background = 'rgba(102, 126, 234, 0.1)';
                this.style.color = '#667eea';
            }
        });
        item.addEventListener('mouseleave', function() {
            if (!this.classList.contains('active')) {
                this.style.background = '';
                this.style.color = '#6b7280';
            }
        });
    });

    // Эффекты для карточек статистики
    document.querySelectorAll('.stat-card, .info-item').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.1)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });

    // Обработка закрытия модальных окон
    document.getElementById('orderDetailsModal')?.addEventListener('hidden.bs.modal', function () {
        // Дополнительная логика при закрытии модального окна
    });
});
</script>