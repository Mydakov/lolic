<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit();
}

// Определяем активную вкладку
$active_tab = $_GET['tab'] ?? 'profile';
?>

<!-- ================================== Admin Panel Start =========================== -->
<section class="admin-section" style="padding: 2rem 0; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); min-height: 100vh;">
    <div class="container">
        <div class="row g-4">
            <!-- Боковое меню -->
            <div class="col-lg-3">
                <div class="admin-sidebar" style="background: white; border-radius: 1rem; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); padding: 1.5rem; height: fit-content; position: sticky; top: 2rem;">
                    <div class="admin-info text-center mb-4">
                        <div class="admin-avatar" style="width: 80px; height: 80px; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-crown text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h5 class="admin-name text-dark mb-1" style="font-weight: 600;"><?= htmlspecialchars($_SESSION['user']['name']) ?></h5>
                        <p class="admin-email text-muted mb-2" style="font-size: 0.9rem;"><?= htmlspecialchars($_SESSION['user']['email']) ?></p>
                        <span class="badge bg-danger rounded-pill" style="font-size: 0.75rem;">Администратор</span>
                    </div>
                    
                    <nav class="sidebar-nav" style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <a href="?page=admin_profile&tab=orders" class="nav-item <?= $active_tab == 'orders' ? 'active' : '' ?>" style="display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.5rem; text-decoration: none; color: #6b7280; transition: all 0.3s ease; <?= $active_tab == 'orders' ? 'background: #dc3545; color: white;' : '' ?>">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Управление заказами
                        </a>
                        <a href="?page=admin_profile&tab=users" class="nav-item <?= $active_tab == 'users' ? 'active' : '' ?>" style="display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.5rem; text-decoration: none; color: #6b7280; transition: all 0.3s ease; <?= $active_tab == 'users' ? 'background: #dc3545; color: white;' : '' ?>">
                            <i class="fas fa-users me-2"></i>
                            Пользователи
                        </a>
                        <a href="?page=admin_profile&tab=catalog" class="nav-item <?= $active_tab == 'catalog' ? 'active' : '' ?>" style="display: flex; align-items: center; padding: 0.75rem 1rem; border-radius: 0.5rem; text-decoration: none; color: #6b7280; transition: all 0.3s ease; <?= $active_tab == 'catalog' ? 'background: #dc3545; color: white;' : '' ?>">
                            <i class="fas fa-boxes me-2"></i>
                            Каталог товаров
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
                <div class="admin-content" style="background: white; border-radius: 1rem; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); padding: 2rem;">
                    
                    <?php if ($active_tab == 'orders'): ?>
                        <!-- Вкладка Управление заказами -->
                        <div class="tab-pane active">
                            <h4 class="tab-title text-dark mb-4" style="font-size: 1.5rem; font-weight: 700;">Управление заказами</h4>
                            
                            <!-- Фильтры -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Фильтры</h5>
                                    <form id="ordersFilterForm">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label for="userFilter" class="form-label">Пользователь</label>
                                                <select class="form-select" id="userFilter" name="user_id">
                                                    <option value="">Все пользователи</option>
                                                    <?php
                                                    require('../connect.php');
                                                    $users_query = $link->query("SELECT id, name, email FROM users WHERE role = 0 ORDER BY name");
                                                    while ($user = mysqli_fetch_assoc($users_query)) {
                                                        echo "<option value=\"{$user['id']}\">{$user['name']} ({$user['email']})</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="dateFrom" class="form-label">Дата с</label>
                                                <input type="date" class="form-control" id="dateFrom" name="date_from">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="dateTo" class="form-label">Дата по</label>
                                                <input type="date" class="form-control" id="dateTo" name="date_to">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="statusFilter" class="form-label">Статус</label>
                                                <select class="form-select" id="statusFilter" name="status">
                                                    <option value="">Все статусы</option>
                                                    <option value="pending">Обрабатывается</option>
                                                    <option value="confirmed">Подтвержден</option>
                                                    <option value="in_progress">В работе</option>
                                                    <option value="completed">Завершен</option>
                                                    <option value="cancelled">Отменен</option>
                                                </select>
                                            </div>
                                            <div class="col-md-8 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger me-2" id="applyFilters">
                                                    <i class="fas fa-filter me-1"></i>Применить фильтры
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary" id="resetFilters">
                                                    <i class="fas fa-redo me-1"></i>Сбросить
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Таблица заказов -->
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover" id="ordersTable">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Пользователь</th>
                                                    <th>Дата</th>
                                                    <th>Сумма</th>
                                                    <th>Статус</th>
                                                    <th>Действия</th>
                                                </tr>
                                            </thead>
                                            <tbody id="ordersTableBody">
                                                <tr>
                                                    <td colspan="6" class="text-center py-4">
                                                        <div class="spinner-border text-danger" role="status">
                                                            <span class="visually-hidden">Загрузка...</span>
                                                        </div>
                                                        <p class="mt-2">Загрузка заказов...</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php elseif ($active_tab == 'users'): ?>
                        <!-- Вкладка Пользователи -->
                        <div class="tab-pane active">
                            <h4 class="tab-title text-dark mb-4" style="font-size: 1.5rem; font-weight: 700;">Управление пользователями</h4>
                            
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Имя</th>
                                                    <th>Email</th>
                                                    <th>Дата регистрации</th>
                                                    <th>Роль</th>
                                                    <th>Действия</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $users_query = $link->query("SELECT * FROM users ORDER BY registration_date DESC");
                                                while ($user = mysqli_fetch_assoc($users_query)) {
                                                    $role_text = $user['role'] == 1 ? 'Администратор' : 'Пользователь';
                                                    $role_class = $user['role'] == 1 ? 'danger' : 'success';
                                                    
                                                    echo "<tr>";
                                                    echo "<td>{$user['id']}</td>";
                                                    echo "<td>{$user['name']}</td>";
                                                    echo "<td>{$user['email']}</td>";
                                                    echo "<td>" . date('d.m.Y H:i', strtotime($user['registration_date'])) . "</td>";
                                                    echo "<td><span class='badge bg-{$role_class}'>{$role_text}</span></td>";
                                                    echo "<td>";
                                                    if ($user['role'] == 0 && $user['id'] != $_SESSION['user']['id']) {
                                                        echo "<button class='btn btn-sm btn-outline-danger delete-user' data-user-id='{$user['id']}' data-user-name='{$user['name']}'>
                                                                <i class='fas fa-trash'></i>
                                                              </button>";
                                                    } else {
                                                        echo "<span class='text-muted'>-</span>";
                                                    }
                                                    echo "</td>";
                                                    echo "</tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php elseif ($active_tab == 'catalog'): ?>
                        <!-- Вкладка Каталог товаров -->
                        <div class="tab-pane active">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="tab-title text-dark mb-0" style="font-size: 1.5rem; font-weight: 700;">Каталог товаров и услуг</h4>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addProductModal">
                                    <i class="fas fa-plus me-1"></i>Добавить товар
                                </button>
                            </div>

                            <!-- Таблица товаров -->
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Название</th>
                                                    <th>Категория</th>
                                                    <th>Цена</th>
                                                    <th>Класс</th>
                                                    <th>Действия</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $products_query = $link->query("
                                                    SELECT p.*, c.name_category 
                                                    FROM products_for_event p 
                                                    LEFT JOIN category c ON p.id_category = c.id_category 
                                                    ORDER BY p.id_products_for_event
                                                ");
                                                while ($product = mysqli_fetch_assoc($products_query)) {
                                                    echo "<tr>";
                                                    echo "<td>{$product['id_products_for_event']}</td>";
                                                    echo "<td>{$product['name_products_for_event']}</td>";
                                                    echo "<td>{$product['name_category']}</td>";
                                                    echo "<td>" . number_format($product['price'], 0, ',', ' ') . " ₽</td>";
                                                    echo "<td><span class='badge bg-info'>{$product['class_of_product']}</span></td>";
                                                    echo "<td>
                                                            <button class='btn btn-sm btn-outline-primary edit-product' 
                                                                    data-product-id='{$product['id_products_for_event']}'
                                                                    data-bs-toggle='modal' 
                                                                    data-bs-target='#editProductModal'>
                                                                <i class='fas fa-edit'></i>
                                                            </button>
                                                            <button class='btn btn-sm btn-outline-danger delete-product' 
                                                                    data-product-id='{$product['id_products_for_event']}'
                                                                    data-product-name='{$product['name_products_for_event']}'>
                                                                <i class='fas fa-trash'></i>
                                                            </button>
                                                          </td>";
                                                    echo "</tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно добавления товара -->
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Добавить новый товар/услугу</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="pages/add_product.php" method="POST" enctype="multipart/form-data">

                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Название</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Категория</label>
                                <select class="form-select" name="category_id" required>
                                    <option value="">Выберите категорию</option>
                                    <?php
                                    $categories = $link->query("SELECT * FROM category");
                                    while ($cat = mysqli_fetch_assoc($categories)) {
                                        echo "<option value='{$cat['id_category']}'>{$cat['name_category']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Цена</label>
                                <input type="number" class="form-control" name="price" required min="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Класс товара</label>
                                <input type="text" class="form-control" name="class" required placeholder="Торты, Украшения и т.д.">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Описание</label>
                                <textarea class="form-control" name="description" rows="3" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Изображение</label>
                                <input type="file" class="form-control" name="photo" accept="image/*">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                        <button type="submit" class="btn btn-danger">Добавить товар</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Модальное окно редактирования товара -->
    <div class="modal fade" id="editProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Редактировать товар</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
               <form action="pages/edit_product.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body" id="editProductForm">
                        <!-- Форма будет заполнена через JavaScript -->
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    
document.addEventListener('DOMContentLoaded', function() {
    // Загрузка заказов при открытии вкладки
    if (document.querySelector('#ordersTableBody')) {
        loadOrders();
    }

    // Применение фильтров
    document.getElementById('applyFilters')?.addEventListener('click', loadOrders);
    
    // Сброс фильтров
    document.getElementById('resetFilters')?.addEventListener('click', function() {
        document.getElementById('ordersFilterForm').reset();
        loadOrders();
    });

    // Удаление пользователя
    document.querySelectorAll('.delete-user').forEach(btn => {
        btn.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            const userName = this.getAttribute('data-user-name');
            
            if (confirm(`Вы уверены, что хотите удалить пользователя "${userName}"?`)) {
                deleteUser(userId);
            }
        });
    });

    // Удаление товара
    document.querySelectorAll('.delete-product').forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const productName = this.getAttribute('data-product-name');
            
            if (confirm(`Вы уверены, что хотите удалить товар "${productName}"?`)) {
                deleteProduct(productId);
            }
        });
    });

    // Редактирование товара
    document.querySelectorAll('.edit-product').forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            loadProductData(productId);
        });
    });

    // Взаимодействие фильтров
    const userFilter = document.getElementById('userFilter');
    const dateFrom = document.getElementById('dateFrom');
    const dateTo = document.getElementById('dateTo');
    const statusFilter = document.getElementById('statusFilter');

    [userFilter, dateFrom, dateTo, statusFilter].forEach(element => {
        element?.addEventListener('change', function() {
            // Можно добавить логику синхронизации фильтров
        });
    });
});

// Функция загрузки заказов
function loadOrders() {
   console.log('loadOrders вызвана');
    const filterData  = new FormData(document.getElementById('ordersFilterForm'));
    const params = new URLSearchParams(filterData );
    
    fetch(`pages/get_orders.php?${params}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('ordersTableBody');
             console.log('tbody элемент:', tbody); // ← ДОБАВЬТЕ ЭТО
            if (data.success && data.orders.length > 0) {
                let html = '';
                data.orders.forEach(order => {
                    console.log('Обрабатываю заказ:', order); // ← ДОБАВЬТЕ ЭТО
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
                        <tr>
                            <td>#${order.id}</td>
                            <td>${order.user_name || 'Неизвестно'}</td>
                            <td>${new Date(order.created_date).toLocaleDateString('ru-RU')}</td>
                            <td>${new Intl.NumberFormat('ru-RU').format(order.total_amount)} ₽</td>
                            <td>
                                <select class="form-select form-select-sm status-select" data-order-id="${order.id}" style="width: auto;">
                                    <option value="pending" ${order.status == 'pending' ? 'selected' : ''}>Обрабатывается</option>
                                    <option value="confirmed" ${order.status == 'confirmed' ? 'selected' : ''}>Подтвержден</option>
                                    <option value="in_progress" ${order.status == 'in_progress' ? 'selected' : ''}>В работе</option>
                                    <option value="completed" ${order.status == 'completed' ? 'selected' : ''}>Завершен</option>
                                    <option value="cancelled" ${order.status == 'cancelled' ? 'selected' : ''}>Отменен</option>
                                </select>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary view-order" data-order-id="${order.id}">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;

                // Добавляем обработчики для изменения статуса
                document.querySelectorAll('.status-select').forEach(select => {
                    select.addEventListener('change', function() {
                        updateOrderStatus(this.getAttribute('data-order-id'), this.value);
                    });
                });

                // Обработчики для просмотра заказов
                document.querySelectorAll('.view-order').forEach(btn => {
                    btn.addEventListener('click', function() {
                        // Реализация просмотра деталей заказа
                        alert('Просмотр деталей заказа #' + this.getAttribute('data-order-id'));
                    });
                });

            } else {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">Заказы не найдены</td></tr>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('ordersTableBody').innerHTML = '<tr><td colspan="6" class="text-center py-4 text-danger">Ошибка загрузки</td></tr>';
        });
}

// Функция обновления статуса заказа
function updateOrderStatus(orderId, newStatus) {
    const statusData = new FormData();
    statusData.append('order_id', orderId);
    statusData.append('status', newStatus);

   fetch('pages/update_order_status.php', {
        method: 'POST',
        body: statusData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Статус заказа обновлен', 'success');
        } else {
            showNotification('Ошибка обновления статуса', 'error');
            loadOrders(); // Перезагружаем для восстановления правильного статуса
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Ошибка сети', 'error');
        loadOrders();
    });
}

// Функция удаления пользователя
function deleteUser(userId) {
fetch(`pages/delete_user.php?user_id=${userId}`)        
.then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Пользователь удален', 'success');
                location.reload();
            } else {
                showNotification(data.message || 'Ошибка удаления', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Ошибка сети', 'error');
        });
}

// Функция удаления товара
function deleteProduct(productId) {
// ПРАВИЛЬНО:
fetch(`pages/delete_product.php?product_id=${productId}`)    
.then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Товар удален', 'success');
                location.reload();
            } else {
                showNotification(data.message || 'Ошибка удаления', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Ошибка сети', 'error');
        });
}

// Функция загрузки данных товара для редактирования
function loadProductData(productId) {
    fetch(`pages/get_product.php?product_id=${productId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const form = document.getElementById('editProductForm');
                form.innerHTML = `
                    <input type="hidden" name="product_id" value="${data.product.id_products_for_event}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Название</label>
                            <input type="text" class="form-control" name="name" value="${data.product.name_products_for_event}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Категория</label>
                            <select class="form-select" name="category_id" required>
                                ${data.categories.map(cat => 
                                    `<option value="${cat.id_category}" ${cat.id_category == data.product.id_category ? 'selected' : ''}>${cat.name_category}</option>`
                                ).join('')}
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Цена</label>
                            <input type="number" class="form-control" name="price" value="${data.product.price}" required min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Класс товара</label>
                            <input type="text" class="form-control" name="class" value="${data.product.class_of_product}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Описание</label>
                            <textarea class="form-control" name="description" rows="3" required>${data.product.description_products_for_event}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Текущее изображение</label>
                            <div>
                                <img src="../../${data.product.photo_products_for_event}" style="max-height: 100px;" class="mb-2">
                            </div>
                            <label class="form-label">Новое изображение (оставьте пустым, чтобы не менять)</label>
                            <input type="file" class="form-control" name="photo" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                        <button type="submit" class="btn btn-danger">Сохранить изменения</button>
                    </div>
                `;
            } else {
                alert('Ошибка загрузки данных товара');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ошибка сети');
        });
}

// Функция показа уведомлений
function showNotification(message, type = 'info') {
    const alertClass = {
        'success': 'alert-success',
        'error': 'alert-danger',
        'info': 'alert-info',
        'warning': 'alert-warning'
    }[type] || 'alert-info';

    const notification = document.createElement('div');
    notification.className = `alert ${alertClass} alert-dismissible fade show`;
    notification.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
    
}

</script>