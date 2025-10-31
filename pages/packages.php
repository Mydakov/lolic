<?php
// Подключение к базе данных
$host = '127.0.0.1:3306';
$dbname = 'event';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES utf8");
    
    // Получаем все категории для фильтра
    $sqlCategories = "SELECT * FROM category ORDER BY name_category";
    $stmtCategories = $pdo->prepare($sqlCategories);
    $stmtCategories->execute();
    $categories = $stmtCategories->fetchAll(PDO::FETCH_ASSOC);
    
    // Получаем мероприятия с названиями категорий
    $sqlEvents = "
        SELECT e.*, c.name_category 
        FROM events e 
        JOIN category c ON e.id_category = c.id_category 
        ORDER BY e.event_date DESC
    ";
    $stmtEvents = $pdo->prepare($sqlEvents);
    $stmtEvents->execute();
    $events = $stmtEvents->fetchAll(PDO::FETCH_ASSOC);
    
    // Обрабатываем JSON для каждого мероприятия
    foreach ($events as &$event) {
        if (!empty($event['photo_urls'])) {
            $photos = json_decode($event['photo_urls'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($photos)) {
                $event['photos'] = $photos;
            } else {
                $event['photos'] = ['https://via.placeholder.com/400x300'];
            }
        } else {
            $event['photos'] = ['https://via.placeholder.com/400x300'];
        }
    }
    unset($event); // разрываем ссылку
    
} catch(PDOException $e) {
    echo "Ошибка подключения: " . $e->getMessage();
    $categories = [];
    $events = [];
}
?>

<section class="gap">
  <div class="container">
    <!-- Заголовок вынесен из сетки -->
    <div class="row mb-4">
      <div class="col-12">
        <h2 class="text-center section-title">Наши мероприятия</h2>
      </div>
    </div>
    
    <!-- Фильтр по категориям -->
    <div class="row mb-5">
      <div class="col-12">
        <div class="filter-container text-center">
          <button class="btn-filter active" data-category="all">
            <span>Все мероприятия</span>
          </button>
          <?php foreach ($categories as $category): ?>
            <button class="btn-filter" data-category="<?= $category['id_category'] ?>">
              <span><?= htmlspecialchars($category['name_category']) ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    
    <div class="row" id="events-portfolio">
      <?php if (!empty($events)): ?>
        <?php foreach ($events as $event): ?>
          <div class="col-lg-4 col-md-6 mb-4 event-item" data-category="<?= $event['id_category'] ?>">
            <div class="event-card" data-event-id="<?= $event['id_event'] ?>">
              <div class="event-image-container">
                <img alt="<?= htmlspecialchars($event['title']) ?>" 
                     src="<?= htmlspecialchars($event['photos'][0]) ?>"
                     class="event-image">
              </div>
              <div class="event-content">
                <h4 class="event-title"><?= htmlspecialchars($event['title']) ?></h4>
                <p class="event-description">
                  <?= mb_substr($event['description'], 0, 120, 'UTF-8') ?>...
                </p>
                <div class="event-footer">
                  <span class="event-category"><?= htmlspecialchars($event['name_category']) ?></span>
                  <span class="event-date"><?= date('d.m.Y', strtotime($event['event_date'])) ?></span>
                </div>
                <button class="btn btn-primary view-details mt-2" 
                        data-event-id="<?= $event['id_event'] ?>">
                  Подробнее
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="alert alert-info text-center">
            Мероприятия не найдены
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="party-supply" style="background-image: url(https://via.placeholder.com/1920x720);">
  <div class="container">
    <div class="featured-area two text-center">
      <h2>Организация мероприятий под ключ</h2>
      <p class="mb-4">Мы предлагаем полный спектр услуг по организации и оформлению мероприятий любого масштаба.</p>
    </div>
  </div>
</section>

<style>
.section-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #333;
  margin-bottom: 1rem;
  position: relative;
}

.section-title:after {
  content: '';
  display: block;
  width: 80px;
  height: 3px;
  background: linear-gradient(45deg, #007bff, #6f42c1);
  margin: 15px auto 0;
  border-radius: 2px;
}

/* Стили для фильтра в стиле страницы */
.filter-container {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 15px;
  margin-bottom: 40px;
}

.btn-filter {
  padding: 12px 25px;
  border: 2px solid #e9ecef;
  background: white;
  color: #495057;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
  font-weight: 500;
  font-size: 0.95rem;
  position: relative;
  overflow: hidden;
}

.btn-filter:before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(45deg, #007bff, #6f42c1);
  transition: left 0.3s ease;
  z-index: 1;
}

.btn-filter span {
  position: relative;
  z-index: 2;
}

.btn-filter:hover {
  border-color: #007bff;
  color: #007bff;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(0,123,255,0.2);
}

.btn-filter.active {
  background: linear-gradient(45deg, #007bff, #6f42c1);
  border-color: #007bff;
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(0,123,255,0.3);
}

.btn-filter.active:before {
  left: 0;
}

.event-card {
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  height: 100%;
}

.event-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.event-image-container {
  height: 250px;
  overflow: hidden;
  background: #f8f9fa;
}

.event-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.event-card:hover .event-image {
  transform: scale(1.05);
}

.event-content {
  padding: 20px;
}

.event-title {
  font-size: 1.2rem;
  font-weight: 600;
  margin-bottom: 10px;
  color: #333;
  line-height: 1.3;
}

.event-description {
  color: #666;
  font-size: 0.95rem;
  line-height: 1.5;
  margin-bottom: 15px;
  min-height: 60px;
}

.event-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
  font-size: 0.85rem;
}

.event-category {
  background: #e9ecef;
  padding: 4px 8px;
  border-radius: 4px;
  color: #495057;
}

.event-date {
  color: #6c757d;
  font-weight: 500;
}

/* Анимация для фильтрации */
.event-item {
  transition: all 0.4s ease;
}

.event-item.hidden {
  opacity: 0;
  transform: scale(0.8);
  height: 0;
  margin: 0;
  padding: 0;
  overflow: hidden;
}

.event-item.visible {
  opacity: 1;
  transform: scale(1);
}

/* Адаптивность для фильтра */
@media (max-width: 768px) {
  .filter-container {
    gap: 10px;
  }
  
  .btn-filter {
    padding: 10px 15px;
    font-size: 0.9rem;
  }
  
  .section-title {
    font-size: 2rem;
  }
}
</style>

<!-- Модальное окно для просмотра деталей мероприятия -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="eventModalLabel">Детали мероприятия</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="eventCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner" id="carousel-inner">
            <!-- Фотографии будут добавлены динамически -->
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Предыдущее</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Следующее</span>
          </button>
        </div>
        <div class="event-details mt-4">
          <h4 id="event-title" class="mb-3"></h4>
          <p id="event-description" class="mb-3"></p>
          <div class="event-info">
            <p><strong>Категория:</strong> <span id="event-category" class="badge bg-secondary"></span></p>
            <p><strong>Дата проведения:</strong> <span id="event-date"></span></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Преобразуем PHP массив в JavaScript
const eventsData = <?= json_encode($events, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;

// Функция для загрузки данных о мероприятиях
document.addEventListener('DOMContentLoaded', function() {
  // Добавляем обработчики событий для кнопок "Подробнее"
  document.querySelectorAll('.view-details').forEach(button => {
    button.addEventListener('click', function() {
      const eventId = this.getAttribute('data-event-id');
      const event = eventsData.find(e => e.id_event == eventId);
      
      if (event) {
        showEventDetails(event);
      }
    });
  });

  // Добавляем обработчики для фильтрации
  document.querySelectorAll('.btn-filter').forEach(button => {
    button.addEventListener('click', function() {
      // Убираем активный класс у всех кнопок
      document.querySelectorAll('.btn-filter').forEach(btn => {
        btn.classList.remove('active');
      });
      
      // Добавляем активный класс текущей кнопке
      this.classList.add('active');
      
      // Получаем выбранную категорию
      const selectedCategory = this.getAttribute('data-category');
      
      // Фильтруем мероприятия
      filterEvents(selectedCategory);
    });
  });
});

// Функция для фильтрации мероприятий
function filterEvents(category) {
  const eventItems = document.querySelectorAll('.event-item');
  
  eventItems.forEach(item => {
    const itemCategory = item.getAttribute('data-category');
    
    if (category === 'all' || category === itemCategory) {
      item.classList.remove('hidden');
      item.classList.add('visible');
    } else {
      item.classList.add('hidden');
      item.classList.remove('visible');
    }
  });
}

// Функция для форматирования даты
function formatDate(dateString) {
  const options = { day: 'numeric', month: 'long', year: 'numeric' };
  const date = new Date(dateString);
  return date.toLocaleDateString('ru-RU', options);
}

// Функция для отображения деталей мероприятия в модальном окне
function showEventDetails(event) {
  // Заполняем заголовок и описание
  document.getElementById('event-title').textContent = event.title;
  document.getElementById('event-description').textContent = event.description;
  document.getElementById('event-category').textContent = event.name_category;
  document.getElementById('event-date').textContent = formatDate(event.event_date);
  
  // Заполняем карусель фотографиями
  const carouselInner = document.getElementById('carousel-inner');
  carouselInner.innerHTML = '';
  
  if (event.photos && event.photos.length > 0) {
    event.photos.forEach((photo, index) => {
      const carouselItem = document.createElement('div');
      carouselItem.className = `carousel-item ${index === 0 ? 'active' : ''}`;
      carouselItem.innerHTML = `
        <div class="text-center p-3">
          <img src="${photo}" class="img-fluid rounded" alt="${event.title}" style="max-height: 500px;">
        </div>
      `;
      carouselInner.appendChild(carouselItem);
    });
  } else {
    // Если фотографий нет, показываем заглушку
    const carouselItem = document.createElement('div');
    carouselItem.className = 'carousel-item active';
    carouselItem.innerHTML = `
      <div class="text-center p-3">
        <img src="https://via.placeholder.com/800x500" class="img-fluid rounded" alt="${event.title}">
      </div>
    `;
    carouselInner.appendChild(carouselItem);
  }
  
  // Показываем модальное окно
  const eventModal = new bootstrap.Modal(document.getElementById('eventModal'));
  eventModal.show();
}
</script>