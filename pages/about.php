<?php
session_start();
require('../connect.php');

// Проверка авторизации
if (!isset($_SESSION['user'])) {
    header('Location: ../index.php?page=login');
    exit();
}

$user_id = $_SESSION['user']['id_user'];
$user_email = $_SESSION['user']['email'];

// Получение данных пользователя
$user_data = mysqli_fetch_assoc($link->query("SELECT * FROM `users` WHERE `id` = '$user_id'"));
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - <?= htmlspecialchars($user_data['name']) ?></title>
    <style>
        /* Стили для личного кабинета */
        .dashboard {
            background: #f8f9fa;
            min-height: 100vh;
        }
        .dashboard__inner {
            display: flex;
        }
        .dashboard-sidebar {
            width: 280px;
            background: #fff;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        .dashboard-body {
            flex: 1;
            margin-left: 280px;
            min-height: 100vh;
        }
        .dashboard-nav {
            padding: 15px 30px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .sidebar-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-list__item {
            margin-bottom: 5px;
        }
        .sidebar-list__link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .sidebar-list__link:hover,
        .sidebar-list__link.active {
            background: #672b83;
            color: #fff;
        }
        .sidebar-list__icon {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        .cover-photo {
            height: 300px;
            background: linear-gradient(135deg, #672b83, #8a56ac);
            position: relative;
        }
        .profile-content-wrapper {
            margin-top: -100px;
        }
        .profile-info {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .avatar-upload {
            position: relative;
            display: inline-block;
        }
        .avatar-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            border: 5px solid #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .dashboard-card {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .nav-pills .nav-link.active {
            background: #672b83;
            color: #fff;
        }
        .nav-pills .nav-link {
            color: #333;
            margin-right: 20px;
            border-radius: 25px;
            padding: 10px 25px;
        }
        .common-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        .btn-main {
            background: #672b83;
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-main:hover {
            background: #5a2373;
            transform: translateY(-2px);
        }
        .profile-info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .profile-info-list__item {
            display: flex;
            justify-content: between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .profile-info-list__content {
            flex: 1;
        }
        .profile-info-list__info {
            color: #672b83;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- ==================== Preloader ==================== -->
    <div class="loader-mask">
        <div class="loader">
            <div></div>
            <div></div>
        </div>
    </div>

    <!-- ==================== Dashboard Start ==================== -->
    <section class="dashboard">
        <div class="dashboard__inner d-flex">

            <!-- ==================== Dashboard Sidebar ==================== -->
            <div class="dashboard-sidebar">
                <div class="dashboard-sidebar__inner">
                    <a href="../index.php" class="logo mb-48" style="display: block; text-align: center; padding: 20px;">
                        <h3 style="color: #672b83; margin: 0;">Event Decor</h3>
                    </a>

                    <ul class="sidebar-list">
                        <li class="sidebar-list__item">
                            <a href="?page=user" class="sidebar-list__link active">
                                <span class="sidebar-list__icon">📊</span>
                                <span class="text">Главная</span>
                            </a>
                        </li>
                        <li class="sidebar-list__item">
                            <a href="?page=profile" class="sidebar-list__link">
                                <span class="sidebar-list__icon">👤</span>
                                <span class="text">Профиль</span>
                            </a>
                        </li>
                        <li class="sidebar-list__item">
                            <a href="?page=orders" class="sidebar-list__link">
                                <span class="sidebar-list__icon">📦</span>
                                <span class="text">Мои заказы</span>
                            </a>
                        </li>
                        <li class="sidebar-list__item">
                            <a href="?page=events" class="sidebar-list__link">
                                <span class="sidebar-list__icon">🎉</span>
                                <span class="text">Мои мероприятия</span>
                            </a>
                        </li>
                        <li class="sidebar-list__item">
                            <a href="?page=settings" class="sidebar-list__link">
                                <span class="sidebar-list__icon">⚙️</span>
                                <span class="text">Настройки</span>
                            </a>
                        </li>
                        <li class="sidebar-list__item">
                            <a href="../logout.php" class="sidebar-list__link">
                                <span class="sidebar-list__icon">🚪</span>
                                <span class="text">Выйти</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- ==================== Dashboard Body ==================== -->
            <div class="dashboard-body">
                
                <!-- Dashboard Navigation -->
                <div class="dashboard-nav bg-white flx-between">
                    <div class="dashboard-nav__left flx-align">
                        <h4 style="margin: 0; color: #672b83;">Добро пожаловать, <?= htmlspecialchars($user_data['name']) ?>!</h4>
                    </div>
                    <div class="dashboard-nav__right">
                        <div class="user-profile">
                            <span class="user-profile__thumb" style="width: 40px; height: 40px; border-radius: 50%; background: #672b83; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: bold;">
                                <?= strtoupper(substr($user_data['name'], 0, 1)) ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="dashboard-body__content" style="padding: 30px;">
                    
                    <?php
                    // Определяем какую страницу показывать
                    $page = $_GET['page'] ?? 'user';
                    
                    switch($page) {
                        case 'profile':
                            include('user_profile.php');
                            break;
                        case 'orders':
                            include('user_orders.php');
                            break;
                        case 'events':
                            include('user_events.php');
                            break;
                        case 'settings':
                            include('user_settings.php');
                            break;
                        default:
                            include('user_dashboard.php');
                    }
                    ?>

                </div>
            </div>
        </div>
    </section>

    <script>
        // Preloader
        window.addEventListener('load', function() {
            document.querySelector('.loader-mask').style.display = 'none';
        });

        // Активация пунктов меню
        document.querySelectorAll('.sidebar-list__link').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelectorAll('.sidebar-list__link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>