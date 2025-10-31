<?php
session_start();
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ballo - Home 1</title>
  <link rel="icon" href="assets/img/favicon.png">
  <!-- CSS only -->
  <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
  <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">
  <!-- fancybox -->
  <link rel="stylesheet" href="assets/css/jquery.fancybox.min.css">
  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="assets/css/fontawesome.min.css">
  <!-- style -->
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- responsive -->
  <link rel="stylesheet" href="assets/css/responsive.css">
  <!-- color -->
  <link rel="stylesheet" href="assets/css/color.css">
</head>
<body>
<header>
  <div class="container">
    <div class="center-ber">
      <div class="logo">
        <a href="index.html" class="d-flex align-items-center text-decoration-none">
          <img alt="logo" src="assets/img/fun-facts-3.png" style="height: 35px; width: auto;">
          <span class="h5 mb-0 ms-2 text-dark fw-bold" style="font-size: 1.25rem !important; color: #ffffffff !important; font-weight: 700 !important;">Wеселей</span>
        </a>
      </div>
      <div class="login-bar d-flex">
        <div class="header-right__inner gap-3 flx-align d-lg-flex d-none">
          <!-- Кнопка входа/профиля -->
          <a href="index.php?page=<?php
          if (isset($_SESSION['user'])) {
              echo 'user_profile';
          } else {
              echo 'login';
          }
          ?>" class="btn-main pill" style="
              background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
              color: white;
              border: none;
              padding: 0.5rem 1.5rem;
              border-radius: 50px;
              text-decoration: none;
              display: inline-flex;
              align-items: center;
              gap: 0.5rem;
              font-weight: 500;
              transition: all 0.3s ease;
              cursor: pointer;
          ">
            <span class="icon-left icon">
              <i class="fas fa-user"></i>
            </span>
            <?php if (isset($_SESSION['user'])): ?>
              <?= htmlspecialchars($_SESSION['user']['name']) ?>
            <?php else: ?>
              Войти
            <?php endif; ?>
          </a>
        
          <!-- Корзина -->
          <a href="?page=shop-cart" class="btn-main pill" style="
              background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
              color: white;
              border: none;
              padding: 0.5rem 1.5rem;
              border-radius: 50px;
              text-decoration: none;
              display: inline-flex;
              align-items: center;
              gap: 0.5rem;
              font-weight: 500;
              transition: all 0.3s ease;
              cursor: pointer;
              position: relative;
          ">
            <span class="icon-left icon">
              <i class="fas fa-shopping-cart"></i>
            </span>
            Корзина
            <span class="qty-badge" style="
                background: #ff3394;
                color: white;
                border-radius: 50%;
                width: 20px;
                height: 20px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                margin-left: 5px;
                font-weight: bold;
            ">
              <?php 
              // Простая логика для счетчика корзины
              $cart_count = 0;
              if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                  $cart_count = count($_SESSION['cart']);
              }
              echo $cart_count > 0 ? $cart_count : '0';
              ?>
            </span>
          </a>
        </div>
      </div>
      <div class="bar-menu">
        <i class="fa-solid fa-bars"></i>
      </div>
    </div>
  </div>
  <div class="nav-bar">
    <div class="container">
      <nav class="navbar">
        <ul class="navbar-links">
          <li class="navbar-dropdown menu-item-children">
            <a href="?page=main">Главная</a>
            <div class="dropdown">
              <a href="?page=main#about">О нас</a>
              <a href="?page=main#advantages">Наши преимущества</a>
              <a href="?page=main#contacts">Контакты</a>
              <a href="?page=main#reviews">Отзывы</a>
            </div>
          </li>
          <li class="navbar-dropdown">
            <a href="?page=occasion-decoration">Каталог</a>
          </li>
          <li class="navbar-dropdown">
            <a href="?page=packages">Портфолио</a>
          </li>
        </ul>
        <a class="phone" href="callto:+78001234567">
          <i>
            <svg height="112" viewBox="0 0 24 24" width="112" xmlns="http://www.w3.org/2000/svg">
              <g clip-rule="evenodd" fill="rgb(255255,255)" fill-rule="evenodd">
                <path d="m7 2.75c-.41421 0-.75.33579-.75.75v17c0 .4142.33579.75.75.75h10c.4142 0 .75-.3358.75-.75v-17c0-.41421-.3358-.75-.75-.75zm-2.25.75c0-1.24264 1.00736-2.25 2.25-2.25h10c1.2426 0 2.25 1.00736 2.25 2.25v17c0 1.2426-1.0074 2.25-2.25 2.25h-10c-1.24264 0-2.25-1.0074-2.25-2.25z"></path>
                <path d="m10.25 5c0-.41421.3358-.75.75-.75h2c.4142 0 .75.33579.75.75s-.3358.75-.75.75h-2c-.4142 0-.75-.33579-.75-.75z"></path>
                <path d="m9.25 19c0-.4142.33579-.75.75-.75h4c.4142 0 .75.3358.75.75s-.3358.75-.75.75h-4c-.41421 0-.75-.3358-.75-.75z"></path>
              </g>
            </svg>
          </i> 
          +7 800 123-45-67
        </a>
      </nav>
    </div>
  </div>
</header>

<style>
    /* Общие стили для кнопок */
    .btn-main.pill {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 0.5rem 1.5rem;
        border-radius: 50px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
        transition: all 0.3s ease;
        cursor: pointer;
        font-size: 0.9rem;
    }
    
    .btn-main.pill:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .qty-badge {
        background: #ff3394;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        margin-left: 5px;
        font-weight: bold;
    }
    
    .login-bar {
        gap: 1rem;
        align-items: center;
    }
    
    .header-right__inner {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    /* Адаптивность */
    @media (max-width: 768px) {
        .header-right__inner.d-lg-flex {
            display: none !important;
        }
        
        .btn-main.pill {
            padding: 0.4rem 1rem;
            font-size: 0.8rem;
        }
        
        .qty-badge {
            width: 18px;
            height: 18px;
            font-size: 10px;
        }
    }

    @media (max-width: 576px) {
        .header-right__inner {
            gap: 0.5rem;
        }
        
        .btn-main.pill {
            padding: 0.35rem 0.8rem;
            font-size: 0.75rem;
        }
        
        .btn-main.pill .icon {
            margin-right: 0.25rem;
        }
    }
</style>

<!-- Подключение JavaScript для Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Функция для обновления счетчика корзины
function updateCartCounter(count) {
    const counter = document.querySelector('.qty-badge');
    if (count > 0) {
        counter.textContent = count;
        counter.style.display = 'flex';
    } else {
        counter.textContent = '0';
    }
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    console.log('Header loaded successfully');
    
    // Здесь можно добавить логику для обновления корзины
    // Например, через AJAX запросы или из localStorage
});
</script>