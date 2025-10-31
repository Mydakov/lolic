<?php
// pages/main.php
require('../connect.php');

// Получение популярных услуг для отображения на главной
$sql_popular_services = "SELECT s.*, c.name_category 
                         FROM services s 
                         LEFT JOIN category c ON s.id_category = c.id_category 
                         WHERE s.is_available = 1 
                         ORDER BY s.id DESC 
                         LIMIT 6";
$result_popular_services = mysqli_query($link, $sql_popular_services);
$popular_services = [];
if ($result_popular_services) {
    $popular_services = mysqli_fetch_all($result_popular_services, MYSQLI_ASSOC);
} else {
    error_log('Ошибка запроса услуг: ' . mysqli_error($link));
}

// Получение последних мероприятий для отображения
$sql_recent_events = "SELECT e.*, c.name_category 
                      FROM events e 
                      LEFT JOIN category c ON e.id_category = c.id_category 
                      ORDER BY e.created_at DESC 
                      LIMIT 3";
$result_recent_events = mysqli_query($link, $sql_recent_events);
$recent_events = [];
if ($result_recent_events) {
    $recent_events = mysqli_fetch_all($result_recent_events, MYSQLI_ASSOC);
} else {
    error_log('Ошибка запроса мероприятий: ' . mysqli_error($link));
}

// Получение категорий для навигации
$sql_categories = "SELECT * FROM category ORDER BY name_category";
$result_categories = mysqli_query($link, $sql_categories);
$categories = [];
if ($result_categories) {
    $categories = mysqli_fetch_all($result_categories, MYSQLI_ASSOC);
} else {
    error_log('Ошибка запроса категорий: ' . mysqli_error($link));
}
?>

<!-- Секция слайдера с акциями -->
<section class="slider-home-1 owl-carousel owl-theme" id="main">
  <div class="hero-section item" style="background-image: url(assets/img/wedding_premium.jpg); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="featured-area">
            <span>Акция месяца</span>
            <h3>Свадьба Премиум!</h3>
            <h5>Со скидкой 20%</h5>
            <p>Полная организация свадьбы: площадка, ведущий, фотограф, декор, кейтеринг. Фото и видеосъемка в подарок!</p>
            <a href="?page=catalog&id_cat=1" class="btn btn-primary mt-3">Подробнее</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="hero-section item" style="background-image: url(assets/img/corporate_party.jpg); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="featured-area">
            <span>Выгода</span>
            <h3>Корпоративный вечер</h3>
            <h5>120 000 ₽</h5>
            <p>Организуем выездной корпоратив для вашей команды: кейтеринг, ведущий, музыка и развлечения уже входят в стоимость!</p>
            <a href="?page=catalog&id_cat=4" class="btn btn-primary mt-3">Подробнее</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="hero-section item" style="background-image: url(assets/img/kids_birthday.jpg); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="featured-area">
            <span>Новинка</span>
            <h3>Детский день рождения</h3>
            <h5>35 000 ₽</h5>
            <p>Тематический детский праздник с аниматорами и играми. Подарим вашему ребенку незабываемый праздник!</p>
            <a href="?page=catalog&id_cat=3" class="btn btn-primary mt-3">Подробнее</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Секция "О компании" -->
<section class="py-5" style="padding-top: 100px !important;" id="about">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <img src="assets/img/about.png" alt="Организация мероприятий" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6">
        <h2 class="mb-4 fw-bold">О Wеселей</h2>
        <p class="lead">
          Мы - команда профессионалов, которая превращает ваши мечты о идеальном мероприятии в реальность. 
          С 2015 года мы организуем незабываемые события, которые дарят радость и остаются в памяти навсегда.
        </p>
        <p>
          Наш подход основан на глубоком понимании потребностей клиентов, внимании к деталям и креативном 
          решении задач. Мы берем на себя все организационные вопросы, чтобы вы могли полностью погрузиться 
          в атмосферу праздника.
        </p>
        <div class="row mt-4">
          <div class="col-4 text-center">
            <h3 class="counter-number fw-bold text-dark">8+</h3>
            <p class="text-muted">лет опыта</p>
          </div>
          <div class="col-4 text-center">
            <h3 class="counter-number fw-bold text-dark">200+</h3>
            <p class="text-muted">успешных мероприятий</p>
          </div>
          <div class="col-4 text-center">
            <h3 class="counter-number fw-bold text-dark">98%</h3>
            <p class="text-muted">довольных клиентов</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Секция "Наши услуги" -->
<section class="py-5 bg-light" id="services">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="display-5 fw-bold text-dark mb-3">Наши услуги</h2>
      <p class="lead text-muted">Широкий спектр услуг для организации вашего идеального мероприятия</p>
    </div>
    
    <div class="row g-4">
      <?php if (!empty($popular_services)): ?>
        <?php foreach ($popular_services as $service): ?>
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm hover-card">
              <div class="card-img-top position-relative overflow-hidden" style="height: 200px;">
                <?php if (!empty($service['image_url'])): ?>
                  <img src="<?= htmlspecialchars($service['image_url']) ?>" class="card-img-top h-100" alt="<?= htmlspecialchars($service['title']) ?>" style="object-fit: cover;">
                <?php else: ?>
                  <div class="d-flex align-items-center justify-content-center h-100 bg-secondary text-white">
                    <i class="bi bi-image fs-1"></i>
                  </div>
                <?php endif; ?>
                <div class="position-absolute top-0 end-0 m-2">
                  <span class="badge bg-primary"><?= htmlspecialchars($service['name_category']) ?></span>
                </div>
              </div>
              <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold"><?= htmlspecialchars($service['title']) ?></h5>
                <p class="card-text flex-grow-1"><?= htmlspecialchars(mb_strimwidth($service['description'], 0, 100, '...')) ?></p>
                <div class="d-flex justify-content-between align-items-center mt-auto">
                  <span class="h5 mb-0 text-primary"><?= number_format($service['price'], 0, ',', ' ') ?> ₽</span>
                  <a href="?page=service-details&id=<?= $service['id'] ?>" class="btn btn-outline-primary btn-sm">Подробнее</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center">
          <p class="text-muted">Услуги временно недоступны</p>
        </div>
      <?php endif; ?>
    </div>
    
    <div class="text-center mt-5">
      <a href="?page=catalog" class="btn btn-primary btn-lg">Смотреть все услуги</a>
    </div>
  </div>
</section>

<!-- Секция "Примеры мероприятий" -->
<section class="py-5" id="events">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="display-5 fw-bold text-dark mb-3">Примеры наших мероприятий</h2>
      <p class="lead text-muted">Реализованные проекты, которые вдохновляют</p>
    </div>
    
    <div class="row g-4">
      <?php if (!empty($recent_events)): ?>
        <?php foreach ($recent_events as $event): ?>
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm hover-card">
              <div class="card-img-top position-relative overflow-hidden" style="height: 250px;">
                <?php 
                $photo_urls = json_decode($event['photo_urls'] ?? '[]', true);
                $first_photo = !empty($photo_urls) ? $photo_urls[0] : null;
                ?>
                <?php if (!empty($first_photo)): ?>
                  <img src="<?= htmlspecialchars($first_photo) ?>" class="card-img-top h-100" alt="<?= htmlspecialchars($event['title']) ?>" style="object-fit: cover;">
                <?php else: ?>
                  <div class="d-flex align-items-center justify-content-center h-100 bg-secondary text-white">
                    <i class="bi bi-calendar-event fs-1"></i>
                  </div>
                <?php endif; ?>
                <div class="position-absolute top-0 end-0 m-2">
                  <span class="badge bg-primary"><?= htmlspecialchars($event['name_category']) ?></span>
                </div>
                <div class="position-absolute bottom-0 start-0 m-2">
                  <span class="badge bg-dark"><?= date('d.m.Y', strtotime($event['event_date'])) ?></span>
                </div>
              </div>
              <div class="card-body">
                <h5 class="card-title fw-bold"><?= htmlspecialchars($event['title']) ?></h5>
                <p class="card-text"><?= htmlspecialchars(mb_strimwidth($event['description'], 0, 120, '...')) ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center">
          <p class="text-muted">Примеры мероприятий временно недоступны</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Секция "Почему выбирают нас" -->
<section class="py-5 bg-light" id="advantages">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="display-5 fw-bold text-dark mb-3">Почему выбирают нас</h2>
      <p class="lead text-muted">Комплексный подход к организации вашего идеального мероприятия</p>
    </div>
    
    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <div class="card-body text-center p-4">
            <div class="text-primary mb-3">
              <i class="bi bi-check-circle-fill fs-1"></i>
            </div>
            <h5 class="card-title fw-bold">Под ключ</h5>
            <p class="card-text text-muted">Полный цикл организации: от идеи до реализации. Вы получаете готовое мероприятие без лишних хлопот.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <div class="card-body text-center p-4">
            <div class="text-primary mb-3">
              <i class="bi bi-lightning-charge-fill fs-1"></i>
            </div>
            <h5 class="card-title fw-bold">Экономим время</h5>
            <p class="card-text text-muted">Организуем любое мероприятие за 7-14 дней. Быстрый подбор площадки и подрядчиков.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <div class="card-body text-center p-4">
            <div class="text-primary mb-3">
              <i class="bi bi-cash-coin fs-1"></i>
            </div>
            <h5 class="card-title fw-bold">Прозрачный бюджет</h5>
            <p class="card-text text-muted">Фиксированная стоимость без скрытых платежей. Детальная смета перед началом работ.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <div class="card-body text-center p-4">
            <div class="text-primary mb-3">
              <i class="bi bi-person-badge-fill fs-1"></i>
            </div>
            <h5 class="card-title fw-bold">Персональный менеджер</h5>
            <p class="card-text text-muted">Выделенный специалист сопровождает ваш проект на всех этапах и всегда на связи.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <div class="card-body text-center p-4">
            <div class="text-primary mb-3">
              <i class="bi bi-award-fill fs-1"></i>
            </div>
            <h5 class="card-title fw-bold">Опыт 8+ лет</h5>
            <p class="card-text text-muted">Более 200 успешных мероприятий разного масштаба. Знаем все подводные камни.</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <div class="card-body text-center p-4">
            <div class="text-primary mb-3">
              <i class="bi bi-stars fs-1"></i>
            </div>
            <h5 class="card-title fw-bold">Креативные решения</h5>
            <p class="card-text text-muted">Уникальные сценарии и нестандартные подходы. Ваше мероприятие будет незабываемым.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Секция "Категории мероприятий" -->
<section class="py-5" id="categories">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="display-5 fw-bold text-dark mb-3">Категории мероприятий</h2>
      <p class="lead text-muted">Мы организуем праздники для любых поводов</p>
    </div>
    
    <div class="row g-4">
      <?php if (!empty($categories)): ?>
        <?php foreach ($categories as $category): ?>
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm hover-card">
              <div class="card-body text-center p-4">
                <div class="text-primary mb-3">
                  <?php 
                  $icons = [
                    1 => 'bi-heart-fill', // Свадьба
                    2 => 'bi-gift-fill', // День рождения
                    3 => 'bi-balloon-fill', // День рождения (детский)
                    4 => 'bi-people-fill', // Корпоратив
                    5 => 'bi-tree-fill' // Новый год
                  ];
                  $icon = $icons[$category['id_category']] ?? 'bi-calendar-event';
                  ?>
                  <i class="bi <?= $icon ?> fs-1"></i>
                </div>
                <h5 class="card-title fw-bold"><?= htmlspecialchars($category['name_category']) ?></h5>
                <a href="?page=catalog&id_cat=<?= $category['id_category'] ?>" class="btn btn-outline-primary mt-3">Смотреть услуги</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center">
          <p class="text-muted">Категории временно недоступны</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Секция "Контакты" и форма обратной связи -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="display-5 fw-bold text-dark mb-3">Контакты</h2>
      <p class="lead text-muted">Свяжитесь с нами любым удобным способом</p>
    </div>
    
    <div class="row g-4 mb-5" id="contacts">
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <div class="card-body text-center p-4">
            <div class="text-primary mb-3">
              <i class="bi bi-telephone-fill fs-1"></i>
            </div>
            <h5 class="card-title fw-bold">Телефон</h5>
            <p class="card-text">
              <a href="tel:+78001234567" class="text-decoration-none text-dark fw-semibold fs-5">+7 800 123-45-67</a>
            </p>
            <small class="text-muted">Бесплатный звонок по России</small>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <div class="card-body text-center p-4">
            <div class="text-primary mb-3">
              <i class="bi bi-geo-alt-fill fs-1"></i>
            </div>
            <h5 class="card-title fw-bold">Адрес</h5>
            <p class="card-text text-dark fw-semibold">г. Нижний Новгород, ул. Горького, д. 252</p>
            <small class="text-muted">Пн-Пт: 9:00-20:00<br>Сб-Вс: 8:00-22:00</small>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm hover-card">
          <div class="card-body text-center p-4">
            <div class="text-primary mb-3">
              <i class="bi bi-envelope-fill fs-1"></i>
            </div>
            <h5 class="card-title fw-bold">Почта</h5>
            <p class="card-text">
              <a href="mailto:info@eventcompany.ru" class="text-decoration-none text-dark fw-semibold">info@eventcompany.ru</a>
            </p>
            <small class="text-muted">Ответим в течение 2 часов</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Карта -->
    <div class="row mb-5">
      <div class="col-12">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-0">
            <div class="ratio ratio-16x9">
              <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2212.218215714922!2d43.99273427680659!3d56.31823207325915!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4151d6d5e3c7c997%3A0x7e5e3e9c7c8b3b1a!2z0YPQuy4g0JPQvtGA0YzQutC-0LLRgdC60L7Qs9C-LCAyNTIsINCd0LjQttC90LjQuSDQvdC-0LLRi9GB0YLQsNCy0LAsINCg0LXRgdC_Liwg0KDQvtGB0YHQuNGPLCA2MDMwMDA!5e0!3m2!1sru!2sru!4v1690000000000!5m2!1sru!2sru" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Форма обратной связи -->
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-5">
            <h3 class="card-title text-center mb-4">Форма обратной связи</h3>
            
            <!-- Сообщения об успехе/ошибке -->
            <div id="formMessage" class="alert d-none" role="alert"></div>
            
            <form id="contactForm">
              <div class="mb-3">
                <label for="name" class="form-label">Имя *</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Введите ваше имя" required>
                <div class="invalid-feedback">Пожалуйста, введите ваше имя</div>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email *</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Введите ваш email" required>
                <div class="invalid-feedback">Пожалуйста, введите корректный email</div>
              </div>
              <div class="mb-4">
                <label for="message" class="form-label">Сообщение *</label>
                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Введите ваше сообщение" required></textarea>
                <div class="invalid-feedback">Пожалуйста, введите ваше сообщение</div>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                  <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                  Отправить
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Секция "Отзывы" -->
<section class="py-5 bg-light" id="reviews">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="display-5 fw-bold">Отзывы наших клиентов</h2>
      <p class="lead text-muted">Что говорят о нас те, кто уже доверил нам свой праздник</p>
    </div>
    <div class="row feedback-slider owl-carousel owl-theme">
      <div class="col-lg-12 item">
        <div class="customer-feedback text-center p-4">
          <i><img class="quote mb-3" alt="quote" src="assets/img/quote.png"></i>
          <p class="fs-5">Огромное спасибо команде за организацию детского дня рождения! Все было на высшем уровне - от оформления до развлекательной программы. Дети были в восторге!</p>
          <h5 class="fw-bold mt-3">Мария Иванова</h5>
          <span class="text-muted">11 сентября 2023</span>
          <div class="star text-warning mt-2">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-12 item">
        <div class="customer-feedback text-center p-4">
          <i><img class="quote mb-3" alt="quote" src="assets/img/quote.png"></i>
          <p class="fs-5">Заказывали корпоратив на 50 человек. Все прошло идеально! Отдельное спасибо за креативный сценарий и внимательное отношение к каждой детали.</p>
          <h5 class="fw-bold mt-3">Александр Петров</h5>
          <span class="text-muted">5 сентября 2023</span>
          <div class="star text-warning mt-2">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-12 item">
        <div class="customer-feedback text-center p-4">
          <i><img class="quote mb-3" alt="quote" src="assets/img/quote.png"></i>
          <p class="fs-5">Свадьба мечты! Все именно так, как мы и хотели. Профессионализм команды на каждом этапе - от планирования до реализации. Рекомендуем всем!</p>
          <h5 class="fw-bold mt-3">Анна и Дмитрий</h5>
          <span class="text-muted">28 августа 2023</span>
          <div class="star text-warning mt-2">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-12 item">
        <div class="customer-feedback text-center p-4">
          <i><img class="quote mb-3" alt="quote" src="assets/img/quote.png"></i>
          <p class="fs-5">Организовали выпускной для дочери. Родители и дети в полном восторге! Учли все пожелания и уложились в бюджет. Обязательно обратимся еще!</p>
          <h5 class="fw-bold mt-3">Елена Смирнова</h5>
          <span class="text-muted">15 августа 2023</span>
          <div class="star text-warning mt-2">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const formMessage = document.getElementById('formMessage');
    const submitBtn = document.getElementById('submitBtn');
    const spinner = submitBtn.querySelector('.spinner-border');

    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Валидация формы
        if (!contactForm.checkValidity()) {
            e.stopPropagation();
            contactForm.classList.add('was-validated');
            return;
        }

        // Показываем спиннер загрузки
        submitBtn.disabled = true;
        spinner.classList.remove('d-none');
        formMessage.classList.add('d-none');

        // Собираем данные формы
        const formData = new FormData(contactForm);

        // Отправляем данные на сервер
        fetch('ajax_feedback.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Ошибка сети: ' + response.status);
            }
            return response.text();
        })
        .then(text => {
            console.log('Ответ сервера:', text);
            
            try {
                const data = JSON.parse(text);
                showMessage(data.message, data.success ? 'success' : 'danger');
                
                if (data.success) {
                    contactForm.reset();
                    contactForm.classList.remove('was-validated');
                }
            } catch (e) {
                console.error('Ошибка парсинга JSON:', e, text);
                throw new Error('Сервер вернул некорректный ответ');
            }
        })
        .catch(error => {
            console.error('Ошибка:', error);
            showMessage('Ошибка соединения: ' + error.message, 'danger');
        })
        .finally(() => {
            submitBtn.disabled = false;
            spinner.classList.add('d-none');
        });
    });

    function showMessage(message, type) {
        formMessage.textContent = message;
        formMessage.className = `alert alert-${type}`;
        formMessage.classList.remove('d-none');
        
        setTimeout(() => {
            if (type === 'success') {
                formMessage.classList.add('d-none');
            }
        }, 5000);
    }

    // Реальная валидация email
    const emailInput = document.getElementById('email');
    emailInput.addEventListener('input', function() {
        if (emailInput.validity.typeMismatch) {
            emailInput.setCustomValidity('Пожалуйста, введите корректный email адрес');
        } else {
            emailInput.setCustomValidity('');
        }
    });
});
</script>

<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    border-color: #007bff !important;
}

.hover-card:hover .text-primary {
    color: #0056b3 !important;
}

.invalid-feedback {
    display: none;
}

.was-validated .form-control:invalid ~ .invalid-feedback {
    display: block;
}

.alert {
    transition: all 0.3s ease;
}

.card-img-top {
    transition: transform 0.3s ease;
}

.hover-card:hover .card-img-top {
    transform: scale(1.05);
}
</style>

<?php
require('pages/footer.php');
?>