<?php
// Подключение к базе данных
$host = '127.0.0.1:3306';
$dbname = 'event';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Получаем услуги с названиями категорий
    $sqlServices = "
        SELECT s.*, c.name_category, 'service' as type
        FROM services s 
        JOIN category c ON s.id_category = c.id_category 
        WHERE s.is_available = 1
        ORDER BY s.id
     ";
    $stmtServices = $pdo->prepare($sqlServices);
    $stmtServices->execute();
    $services = $stmtServices->fetchAll(PDO::FETCH_ASSOC);
    
    // Получаем товары с названиями категорий
    $sqlProducts = "
        SELECT p.*, c.name_category, 'product' as type
        FROM products_for_event p 
        JOIN category c ON p.id_category = c.id_category 
        ORDER BY p.id_products_for_event
    ";
    $stmtProducts = $pdo->prepare($sqlProducts);
    $stmtProducts->execute();
    $products = $stmtProducts->fetchAll(PDO::FETCH_ASSOC);
    
    // Объединяем услуги и товары в один массив
    $allItems = array_merge($services, $products);
    
} catch(PDOException $e) {
    echo "Ошибка подключения: " . $e->getMessage();
    $allItems = [];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Все предыдущие стили остаются */
        .service-photo {
            width: 670px;
            height: 466px;
            object-fit: cover;
            object-position: center;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .product-photo {
            width: 300px;
            height: 300px;
            object-fit: cover;
            object-position: center;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .check-icon {
            width: 40px !important;
            height: 40px !important;
            object-fit: contain !important;
            flex-shrink: 0;
        }

        .occasion {
            display: flex;
            gap: 30px;
            margin-bottom: 50px;
            align-items: flex-start;
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .occasion:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }

        .product-card {
            display: flex;
            gap: 30px;
            margin-bottom: 40px;
            align-items: flex-start;
            border: 1px solid #eaeaea;
            border-radius: 15px;
            padding: 25px;
            background: white;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }

        .theme-text ul {
            margin: 20px 0;
            padding-left: 0;
            list-style: none;
        }

        .theme-text ul li {
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 15px;
            color: #555;
        }

        .btn-details {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff3394 100%) !important;
            color: white !important;
            border: none !important;
            padding: 14px 35px !important;
            border-radius: 50px !important;
            font-weight: 600 !important;
            font-size: 15px !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 4px 15px rgba(255, 51, 148, 0.3) !important;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .btn-details::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-details:hover::before {
            left: 100%;
        }

        .btn-details:hover {
            transform: translateY(-3px) !important;
            box-shadow: 0 8px 25px rgba(255, 51, 148, 0.4) !important;
            background: linear-gradient(135deg, #ff3394 0%, #ff6b9d 100%) !important;
        }

        .item-type-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #ff3394 0%, #ff6b9d 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 3px 10px rgba(255, 51, 148, 0.3);
        }

        /* Стили для секции фильтров */
        .section-filters {
            border-bottom: 1px solid #eaeaea;
        }

        .filters-container {
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .filter-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-select, .form-control {
            border-radius: 10px;
            border: 2px solid #f0f0f0;
            padding: 12px 18px;
            font-size: 14px;
            transition: all 0.3s;
            background: #fafafa;
        }

        .form-select:focus, .form-control:focus {
            border-color: #ff3394;
            box-shadow: 0 0 0 0.2rem rgba(255, 51, 148, 0.15);
            background: white;
        }

        .price-inputs {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .price-inputs .form-control {
            flex: 1;
        }

        .price-separator {
            color: #666;
            font-weight: 500;
        }

        /* Стили для переключателя типа контента */
        .content-type-switcher {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            background: white;
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .content-type-btn {
            padding: 12px 28px;
            border: 2px solid #ff3394;
            background: white;
            color: #ff3394;
            margin: 0 8px;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }

        .content-type-btn.active {
            background: linear-gradient(135deg, #ff3394 0%, #ff6b9d 100%);
            color: white;
            border-color: transparent;
            box-shadow: 0 4px 15px rgba(255, 51, 148, 0.3);
        }

        .content-type-btn:hover {
            background: linear-gradient(135deg, #ff3394 0%, #ff6b9d 100%);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 51, 148, 0.4);
        }

        /* Стили для кнопки сброса фильтров */
        .btn-reset-filters {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
        }

        .btn-reset-filters:hover {
            background: linear-gradient(135deg, #495057 0%, #343a40 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
            color: white;
        }

        .filters-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .filters-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin: 0;
        }

        /* Стили для модального окна */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .modal-header {
            border-bottom: 1px solid #eaeaea;
            padding: 25px 30px;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 20px 20px 0 0;
        }

        .modal-body {
            padding: 30px;
        }

        .modal-footer {
            border-top: 1px solid #eaeaea;
            padding: 20px 30px;
            border-radius: 0 0 20px 20px;
        }

        .btn-close {
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            opacity: 0.7;
            transition: all 0.3s;
            border: none;
        }

        .btn-close:hover {
            opacity: 1;
            background: #ff3394;
            color: white;
        }

        .modal-product-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .modal-price {
            font-size: 2rem;
            font-weight: 700;
            color: #ff3394;
            margin: 20px 0;
        }

        .modal-features {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .modal-features li {
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
        }

        .modal-features li:last-child {
            border-bottom: none;
        }

        .feature-label {
            font-weight: 600;
            color: #333;
        }

        .feature-value {
            color: #666;
        }

        .btn-add-to-cart {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff3394 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 51, 148, 0.3);
            cursor: pointer;
        }

        .btn-add-to-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 51, 148, 0.4);
        }

        /* Адаптивность */
        @media (max-width: 1200px) {
            .occasion, .product-card {
                flex-direction: column;
            }
            
            .service-photo {
                width: 100%;
                max-width: 100%;
                height: 400px;
            }
            
            .product-photo {
                width: 100%;
                max-width: 100%;
                height: 300px;
            }
        }

        @media (max-width: 768px) {
            .service-photo {
                height: 350px;
            }
            
            .product-photo {
                height: 250px;
            }
            
            .btn-details {
                padding: 12px 30px !important;
                font-size: 14px !important;
            }
            
            .price-inputs {
                flex-direction: column;
                gap: 8px;
            }
            
            .price-separator {
                display: none;
            }
            
            .occasion, .product-card {
                padding: 20px;
            }
            
            .modal-product-image {
                height: 250px;
            }
            
            .modal-body {
                padding: 20px;
            }
            
            .content-type-switcher {
                flex-direction: column;
                gap: 10px;
            }
            
            .content-type-btn {
                margin: 0;
            }
            
            .filters-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .btn-reset-filters {
                margin-left: 0;
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .service-photo {
                height: 280px;
            }
            
            .product-photo {
                height: 220px;
            }
            
            .check-icon {
                width: 20px !important;
                height: 20px !important;
            }
            
            .btn-details {
                padding: 10px 25px !important;
                font-size: 14px !important;
                width: 100%;
            }
            
            .product-card {
                padding: 15px;
            }
            
            .theme-text h3 {
                font-size: 20px;
            }
        }

        /* Пагинация */
        .pagination-gap {
            margin-top: 50px;
        }

        #border-pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 0;
            gap: 8px;
        }

        #border-pagination li a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border: 2px solid #eaeaea;
            border-radius: 10px;
            color: #666;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 600;
        }

        #border-pagination li a.active,
        #border-pagination li a:hover {
            background: linear-gradient(135deg, #ff3394 0%, #ff6b9d 100%);
            color: white;
            border-color: transparent;
        }
    </style>
</head>
<body style="background-color: #f7f7f7;">

    <!-- Модальное окно -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailsModalLabel">Детали</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img id="modalImage" src="" alt="" class="modal-product-image">
                        </div>
                        <div class="col-md-6">
                            <h3 id="modalTitle"></h3>
                            <div id="modalCategory" class="mb-2"></div>
                            <div id="modalClass" class="mb-2"></div>
                            <div id="modalDescription" class="mb-3"></div>
                            
                            <div class="modal-features">
                                <li>
                                    <span class="feature-label">Категория:</span>
                                    <span id="modalCategoryValue" class="feature-value"></span>
                                </li>
                                <li>
                                    <span class="feature-label">Тип:</span>
                                    <span id="modalTypeValue" class="feature-value"></span>
                                </li>
                                <li>
                                    <span class="feature-label">Доступность:</span>
                                    <span class="feature-value text-success">В наличии</span>
                                </li>
                            </div>
                            
                            <div class="modal-price" id="modalPrice"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                    <a href="../cart/add_to_cart.php?item_id=<?php echo $product['id_products_for_event']; ?>&item_type=product" 
   class="btn btn-main pill">
    <i class="fas fa-shopping-cart me-2"></i>В корзину
</a>
                </div>
            </div>
        </div>
    </div>



    <!-- Секция фильтров и сортировки -->
    <section class="section-filters">
        <div class="container">
            <div class="filters-container">
                <!-- Заголовок и кнопка сброса -->
               <div class="filters-header">
                <h3 class="filters-title">Фильтры и сортировка</h3>
                <button class="btn-reset-filters" id="resetFilters">
                    <i class="fas fa-redo-alt"></i>
                    Сбросить фильтры
                </button>
            </div>

                <!-- Переключатель типа контента -->
                <div class="content-type-switcher">
                <button class="content-type-btn active" data-type="all">Все</button>
                <button class="content-type-btn" data-type="service">Услуги</button>
                <button class="content-type-btn" data-type="product">Товары</button>
            </div>

                <div class="row align-items-center mt-4">
                <!-- Фильтр по категориям -->
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="filter-group">
                        <label for="category-filter">Категория</label>
                        <select id="category-filter" class="form-select">
                            <option value="">Все категории</option>
                            <?php
                            try {
                                $catSql = "SELECT * FROM category";
                                $catStmt = $pdo->prepare($catSql);
                                $catStmt->execute();
                                $categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
                                
                                foreach ($categories as $category) {
                                    echo '<option value="' . $category['id_category'] . '">' . htmlspecialchars($category['name_category']) . '</option>';
                                }
                            } catch(PDOException $e) {
                                echo "Ошибка получения категорий: " . $e->getMessage();
                            }
                            ?>
                        </select>
                    </div>
                </div>
                    
                    <!-- Фильтр по классу продукта -->
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="filter-group">
                            <label for="class-filter">Класс продукта</label>
                            <select id="class-filter" class="form-select">
                                <option value="">Все классы</option>
                                <option value="Торты">Торты</option>
                                <option value="Основная еда">Основная еда</option>
                                <option value="Украшения">Украшения</option>
                                <option value="Прочее">Прочее</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Фильтр по цене -->
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="filter-group">
                            <label for="price-range">Цена, руб.</label>
                            <div class="price-inputs">
                                <input type="number" id="min-price" class="form-control" placeholder="Мин" min="0">
                                <span class="price-separator">-</span>
                                <input type="number" id="max-price" class="form-control" placeholder="Макс" min="0">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Сортировка -->
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="filter-group">
                            <label for="sort-options">Сортировка</label>
                            <select id="sort-options" class="form-select">
                                <option value="default">По умолчанию</option>
                                <option value="price_asc">Цена по возрастанию</option>
                                <option value="price_desc">Цена по убыванию</option>
                                <option value="name_asc">Название А-Я</option>
                                <option value="name_desc">Название Я-А</option>
                                <option value="popularity">По популярности</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-occasion gap no-top">
        <div class="container">
            <div id="items-container">
                <?php if (!empty($allItems)): ?>
                    <?php foreach ($allItems as $index => $item): ?>
                        <?php if ($item['type'] == 'service'): ?>
                            <!-- Карточка услуги -->
                            <div class="occasion" data-type="service" data-category="<?php echo $item['id_category']; ?>" data-price="<?php echo $item['price']; ?>">
                                <div class="service-image-container">
                                    <img class="service-photo" alt="theme-img" src="<?php echo htmlspecialchars($item['image_url'] ?? 'https://via.placeholder.com/670x466'); ?>">
                                    <span class="item-type-badge">Услуга</span>
                                </div>
                                <div class="theme-text party-balloons">
                                    <h6>Категория: <span><?php echo htmlspecialchars($item['name_category']); ?></span></h6>
                                    <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                                    <ul>
                                        <li><img class="check-icon" alt="chak" src="assets/img/chak.png"><?php echo htmlspecialchars($item['description']); ?></li>
                                        <li><img class="check-icon" alt="chak" src="assets/img/chak.png">Профессиональная организация</li>
                                        <li><img class="check-icon" alt="chak" src="assets/img/chak.png">Все включено в стоимость</li>
                                    </ul>
                                    <div class="d-flex align-items-center justify-content-between mt-4">
                                        <div class="d-flex align-items-center">
                                            <span class="me-2" style="color: #666; font-weight: 600;">Стоимость:</span>
                                            <h3 class="mb-0" style="color: #ff3394;"><?php echo number_format($item['price'], 0, '', ' '); ?> руб.</h3>
                                        </div>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <h6>(12)</h6>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <button class="btn-details show-details" 
                                                data-type="service"
                                                data-id="<?php echo $item['id']; ?>"
                                                data-title="<?php echo htmlspecialchars($item['title']); ?>"
                                                data-category="<?php echo htmlspecialchars($item['name_category']); ?>"
                                                data-description="<?php echo htmlspecialchars($item['description']); ?>"
                                                data-price="<?php echo number_format($item['price'], 0, '', ' '); ?>"
                                                data-image="<?php echo htmlspecialchars($item['image_url'] ?? 'https://via.placeholder.com/670x466'); ?>">
                                            <span>Подробнее</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- Карточка товара -->
                            <div class="product-card" data-type="product" data-category="<?php echo $item['id_category']; ?>" data-class="<?php echo $item['class_of_product']; ?>" data-price="<?php echo $item['price']; ?>">
                                <div class="product-image-container">
                                    <img class="product-photo" alt="product-img" src="<?php echo htmlspecialchars($item['photo_products_for_event'] ?? 'https://via.placeholder.com/300x300'); ?>">
                                    <span class="item-type-badge">Товар</span>
                                </div>
                                <div class="theme-text">
                                    <h6>Категория: <span><?php echo htmlspecialchars($item['name_category']); ?></span></h6>
                                    <h6>Класс: <span><?php echo htmlspecialchars($item['class_of_product']); ?></span></h6>
                                    <h3><?php echo htmlspecialchars($item['name_products_for_event']); ?></h3>
                                    <p style="color: #666; line-height: 1.6;"><?php echo htmlspecialchars($item['description_products_for_event']); ?></p>
                                    <div class="d-flex align-items-center justify-content-between mt-4">
                                        <div class="d-flex align-items-center">
                                            <span class="me-2" style="color: #666; font-weight: 600;">Стоимость:</span>
                                            <h3 class="mb-0" style="color: #ff3394;"><?php echo number_format($item['price'], 0, '', ' '); ?> руб.</h3>
                                        </div>
                                        <div class="star">
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <h6>(8)</h6>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <button class="btn-details show-details" 
                                                data-type="product"
                                                data-id="<?php echo $item['id_products_for_event']; ?>"
                                                data-title="<?php echo htmlspecialchars($item['name_products_for_event']); ?>"
                                                data-category="<?php echo htmlspecialchars($item['name_category']); ?>"
                                                data-class="<?php echo htmlspecialchars($item['class_of_product']); ?>"
                                                data-description="<?php echo htmlspecialchars($item['description_products_for_event']); ?>"
                                                data-price="<?php echo number_format($item['price'], 0, '', ' '); ?>"
                                                data-image="<?php echo htmlspecialchars($item['photo_products_for_event'] ?? 'https://via.placeholder.com/300x300'); ?>">
                                            <span>Подробнее</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Резервные карточки если нет данных из БД -->
                    <div class="occasion">
                        <div class="service-image-container">
                            <img class="service-photo" alt="theme-img" src="https://via.placeholder.com/670x466">
                            <span class="item-type-badge">Услуга</span>
                        </div>
                        <div class="theme-text party-balloons">
                            <h6>Категория: <span>День рождения</span></h6>
                            <h3>Тематическая организация дня рождения</h3>
                            <ul>
                                <li><img class="check-icon" alt="chak" src="assets/img/chak.png">Профессиональная организация праздника</li>
                                <li><img class="check-icon" alt="chak" src="assets/img/chak.png">Оформление и декор</li>
                                <li><img class="check-icon" alt="chak" src="assets/img/chak.png">Развлекательная программа</li>
                            </ul>
                            <div class="d-flex align-items-center justify-content-between mt-4">
                                <div class="d-flex align-items-center">
                                    <span class="me-2" style="color: #666; font-weight: 600;">Стоимость:</span>
                                    <h3 class="mb-0" style="color: #ff3394;">25 000 руб.</h3>
                                </div>
                                <div class="star">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <h6>(12)</h6>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button class="btn-details show-details" 
                                        data-type="service"
                                        data-id="1"
                                        data-title="Тематическая организация дня рождения"
                                        data-category="День рождения"
                                        data-description="Профессиональная организация праздника с оформлением и развлекательной программой"
                                        data-price="25 000"
                                        data-image="https://via.placeholder.com/670x466">
                                    <span>Подробнее</span>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="pagination-gap">
                <ul id="border-pagination">
                    <li class="ps-0"><a href="javascript:void(0)"><i class="fa-solid fa-angle-left"></i></a></li>
                    <li><a href="javascript:void(0)" class="active">01</a></li>
                    <li><a href="javascript:void(0)">02</a></li>
                    <li>....</li>
                    <li><a href="javascript:void(0)">08</a></li>
                    <li><a href="javascript:void(0)"><i class="fa-solid fa-angle-right"></i></a></li>
                </ul>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const detailsModal = new bootstrap.Modal(document.getElementById('detailsModal'));
    const modalAddToCart = document.getElementById('modalAddToCart');
    const resetFiltersBtn = document.getElementById('resetFilters');
    let currentItemId = null;
    let currentItemType = null;

    // Функция для добавления товара/услуги в корзину
    function addToCart(itemId, itemType, itemData) {
        const formData = new FormData();
        formData.append('item_id', itemId);
        formData.append('item_type', itemType);
        formData.append('item_data', JSON.stringify(itemData));

        fetch('cart/add_to_cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                updateCartCounter();
            } else {
                showNotification(data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Произошла ошибка при добавлении в корзину', 'danger');
        });
    }

    // Функция для обновления счетчика корзины

    function updateCartCounter() {
        fetch('cart/get_cart_count.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Обновляем счетчик в навигации, если он есть
                    const cartCounter = document.querySelector('.cart-counter');
                    if (cartCounter) {
                        cartCounter.textContent = data.count;
                        cartCounter.style.display = data.count > 0 ? 'inline' : 'none';
                    }
                    
                    // Создаем или обновляем счетчик в модальном окне
                    updateModalCartCounter(data.count);
                }
            })
            .catch(error => console.error('Error:', error));
    }
function updateModalCartCounter(count) {
        let counterBadge = document.getElementById('modal-cart-counter');
        if (!counterBadge) {
            counterBadge = document.createElement('span');
            counterBadge.id = 'modal-cart-counter';
            counterBadge.className = 'cart-counter-badge';
            counterBadge.style.cssText = `
                position: absolute;
                top: -8px;
                right: -8px;
                background: #ff3394;
                color: white;
                border-radius: 50%;
                width: 20px;
                height: 20px;
                font-size: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
            `;
            modalAddToCart.style.position = 'relative';
            modalAddToCart.appendChild(counterBadge);
        }
        counterBadge.textContent = count;
        counterBadge.style.display = count > 0 ? 'flex' : 'none';
    }
    // Функция для показа уведомлений
    function showNotification(message, type = 'info') {
        // Создаем элемент уведомления
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        `;
        notification.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        // Автоматически скрываем через 3 секунды
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 3000);
    }

    // Функция для обновления фильтра категорий
    function updateCategoryFilter() {
        const categoryFilter = document.getElementById('category-filter');
        const currentType = currentContentType;
        
        // Сохраняем текущее выбранное значение
        const currentValue = categoryFilter.value;
        
        // Получаем все доступные категории из элементов на странице
        const availableCategories = new Set();
        
        // Собираем категории из видимых элементов
        document.querySelectorAll('.occasion, .product-card').forEach(item => {
            if (currentType === 'all' || item.getAttribute('data-type') === currentType) {
                const categoryId = item.getAttribute('data-category');
                const categoryName = item.querySelector('h6 span').textContent;
                availableCategories.add(JSON.stringify({
                    id: categoryId,
                    name: categoryName
                }));
            }
        });
        
        // Сохраняем опцию "Все категории"
        const allCategoriesOption = categoryFilter.querySelector('option[value=""]');
        
        // Очищаем остальные опции
        while (categoryFilter.children.length > 1) {
            categoryFilter.removeChild(categoryFilter.lastChild);
        }
        
        // Добавляем опцию "Все категории" если она была удалена
        if (!categoryFilter.querySelector('option[value=""]')) {
            categoryFilter.prepend(allCategoriesOption);
        }
        
        // Добавляем доступные категории
        availableCategories.forEach(categoryStr => {
            const category = JSON.parse(categoryStr);
            const option = document.createElement('option');
            option.value = category.id;
            option.textContent = category.name;
            categoryFilter.appendChild(option);
        });
        
        // Восстанавливаем выбранное значение, если оно все еще доступно
        if (currentValue && categoryFilter.querySelector(`option[value="${currentValue}"]`)) {
            categoryFilter.value = currentValue;
        } else {
            categoryFilter.value = '';
        }
    }

    // Функция для сброса фильтров
    function resetFilters() {
        // Сбрасываем выпадающие списки
        document.getElementById('category-filter').value = '';
        document.getElementById('class-filter').value = '';
        document.getElementById('sort-options').value = 'default';
        
        // Сбрасываем поля цены
        document.getElementById('min-price').value = '';
        document.getElementById('max-price').value = '';
        
        // Сбрасываем переключатель типа контента
        document.querySelectorAll('.content-type-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector('.content-type-btn[data-type="all"]').classList.add('active');
        currentContentType = 'all';
        
        // Обновляем фильтр категорий
        updateCategoryFilter();
        
        // Применяем сброс фильтров
        applyFiltersAndSort();
        
        // Показываем уведомление
        showNotification('Фильтры сброшены!', 'success');
    }
        

    // Обработчик для кнопки сброса фильтров
    resetFiltersBtn.addEventListener('click', resetFilters);

    // Обработчики для кнопок "Подробнее"
    document.querySelectorAll('.show-details').forEach(button => {
        button.addEventListener('click', function() {
            const type = this.getAttribute('data-type');
            const id = this.getAttribute('data-id');
            const title = this.getAttribute('data-title');
            const category = this.getAttribute('data-category');
            const itemClass = this.getAttribute('data-class');
            const description = this.getAttribute('data-description');
            const price = this.getAttribute('data-price');
            const image = this.getAttribute('data-image');

            currentItemId = id;
            currentItemType = type;

            // Заполняем модальное окно данными
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalImage').src = image;
            document.getElementById('modalImage').alt = title;
            document.getElementById('modalCategoryValue').textContent = category;
            document.getElementById('modalTypeValue').textContent = type === 'service' ? 'Услуга' : (itemClass || 'Товар');
            document.getElementById('modalDescription').textContent = description;
            document.getElementById('modalPrice').textContent = price + ' руб.';

            // Меняем текст кнопки в зависимости от типа
            modalAddToCart.innerHTML = type === 'service' 
                ? '<i class="fas fa-calendar-check me-2"></i>Заказать услугу' 
                : '<i class="fas fa-shopping-cart me-2"></i>Добавить в корзину';

            detailsModal.show();
        });
    });

    // Обработчик для кнопки добавления в корзину/заказа услуги
    modalAddToCart.addEventListener('click', function() {
        if (!currentItemId || !currentItemType) return;

        const itemData = {
            title: document.getElementById('modalTitle').textContent,
            price: parseFloat(document.getElementById('modalPrice').textContent.replace(/\s+/g, '').replace('руб.', '')),
            image: document.getElementById('modalImage').src,
            category: document.getElementById('modalCategoryValue').textContent,
            type: currentItemType === 'service' ? 'Услуга' : 'Товар',
            class: document.getElementById('modalTypeValue').textContent
        };

        addToCart(currentItemId, currentItemType, itemData);

        // Временное изменение вида кнопки
        const originalText = this.innerHTML;
        const originalBackground = this.style.background;
        
        this.innerHTML = currentItemType === 'service' 
            ? '<i class="fas fa-check me-2"></i>Услуга заказана!' 
            : '<i class="fas fa-check me-2"></i>Добавлено в корзину!';
        this.style.background = 'linear-gradient(135deg, #28a745 0%, #20c997 100%)';
        this.disabled = true;

        // Через 2 секунды возвращаем исходный вид и закрываем модальное окно
        setTimeout(() => {
            this.innerHTML = originalText;
            this.style.background = originalBackground;
            this.disabled = false;
            detailsModal.hide();
        }, 2000);
    });

    // Фильтры и сортировка
    const categoryFilter = document.getElementById('category-filter');
    const classFilter = document.getElementById('class-filter');
    const minPriceInput = document.getElementById('min-price');
    const maxPriceInput = document.getElementById('max-price');
    const sortOptions = document.getElementById('sort-options');
    const contentTypeBtns = document.querySelectorAll('.content-type-btn');
    const itemsContainer = document.getElementById('items-container');
    const allItems = document.querySelectorAll('.occasion, .product-card');
    let currentContentType = 'all';

    function applyFiltersAndSort() {
        let visibleItems = Array.from(allItems);
        
        // Фильтрация по типу контента
        if (currentContentType !== 'all') {
            visibleItems = visibleItems.filter(item => 
                item.getAttribute('data-type') === currentContentType
            );
        }
        
        // Фильтрация по категории
        const selectedCategory = categoryFilter.value;
        if (selectedCategory) {
            visibleItems = visibleItems.filter(item => 
                item.getAttribute('data-category') == selectedCategory
            );
        }
        
        // Фильтрация по классу продукта - ИСПРАВЛЕННАЯ ЛОГИКА
        const selectedClass = classFilter.value;
        if (selectedClass) {
            visibleItems = visibleItems.filter(item => {
                const itemType = item.getAttribute('data-type');
                // Если выбран фильтр по классу, показываем только товары этого класса
                // Услуги скрываются, так как у них нет класса продукта
                if (itemType === 'product') {
                    return item.getAttribute('data-class') === selectedClass;
                } else {
                    // Для услуг (при выбранном "Все") - скрываем при фильтрации по классу
                    return false;
                }
            });
        }
        
        // Фильтрация по цене
        const minPrice = parseFloat(minPriceInput.value) || 0;
        const maxPrice = parseFloat(maxPriceInput.value) || Infinity;
        
        visibleItems = visibleItems.filter(item => {
            const price = parseFloat(item.getAttribute('data-price'));
            return price >= minPrice && price <= maxPrice;
        });
        
        // Сортировка
        const sortOption = sortOptions.value;
        visibleItems.sort((a, b) => {
            const priceA = parseFloat(a.getAttribute('data-price'));
            const priceB = parseFloat(b.getAttribute('data-price'));
            const nameA = a.querySelector('h3').textContent.toLowerCase();
            const nameB = b.querySelector('h3').textContent.toLowerCase();
            
            switch(sortOption) {
                case 'price_asc':
                    return priceA - priceB;
                case 'price_desc':
                    return priceB - priceA;
                case 'name_asc':
                    return nameA.localeCompare(nameB);
                case 'name_desc':
                    return nameB.localeCompare(nameA);
                default:
                    return 0;
            }
        });
        
        displayItems(visibleItems);
    }
    
    function displayItems(items) {
        // Восстанавливаем все элементы перед применением фильтров
        allItems.forEach(item => {
            item.style.display = 'flex';
        });
        
        // Если нет элементов после фильтрации
        if (items.length === 0) {
            // Скрываем все элементы
            allItems.forEach(item => {
                item.style.display = 'none';
            });
            
            // Проверяем, не отображается ли уже сообщение
            const existingMessage = itemsContainer.querySelector('.no-results-message');
            if (!existingMessage) {
                // Создаем сообщение "Ничего не найдено"
                const noResultsMessage = document.createElement('div');
                noResultsMessage.className = 'no-results-message text-center py-5';
                noResultsMessage.innerHTML = `
                    <h4 style="color: #666;">По вашему запросу ничего не найдено</h4>
                    <p class="text-muted">Попробуйте изменить параметры фильтрации</p>
                `;
                itemsContainer.appendChild(noResultsMessage);
            }
            return;
        }
        
        // Удаляем сообщение "Ничего не найдено", если оно есть
        const existingMessage = itemsContainer.querySelector('.no-results-message');
        if (existingMessage) {
            existingMessage.remove();
        }
        
        // Скрываем все элементы
        allItems.forEach(item => {
            item.style.display = 'none';
        });
        
        // Показываем только отфильтрованные элементы
        items.forEach(item => {
            item.style.display = 'flex';
        });
    }
    
    contentTypeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            contentTypeBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentContentType = this.getAttribute('data-type');
            
            // Обновляем фильтр категорий при смене типа контента
            updateCategoryFilter();
            
            // Сбрасываем фильтр категории при смене типа контента
            categoryFilter.value = '';
            
            // Сбрасываем фильтр класса при смене типа контента на "Услуги"
            if (currentContentType === 'service') {
                classFilter.value = '';
            }
            
            applyFiltersAndSort();
        });
    });
    
    categoryFilter.addEventListener('change', applyFiltersAndSort);
    classFilter.addEventListener('change', applyFiltersAndSort);
    minPriceInput.addEventListener('input', applyFiltersAndSort);
    maxPriceInput.addEventListener('input', applyFiltersAndSort);
    sortOptions.addEventListener('change', applyFiltersAndSort);

    // Инициализация при загрузке страницы
    updateCategoryFilter();
    updateCartCounter();
});
</script>
</body>
</html>