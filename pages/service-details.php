<?php
// service-details.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = '127.0.0.1:3306';
$dbname = 'event';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $item_id = $_GET['id'] ?? 0;
    $type = $_GET['type'] ?? ''; // 'service' или 'product'
    
    if ($type === 'service') {
        // Запрос для услуг
        $sql = "
            SELECT s.*, c.name_category, 'service' as type
            FROM services s 
            JOIN category c ON s.id_category = c.id_category 
            WHERE s.id = :id
        ";
    } else {
        // Запрос для товаров
        $sql = "
            SELECT p.*, c.name_category, 'product' as type
            FROM products_for_event p 
            JOIN category c ON p.id_category = c.id_category 
            WHERE p.id_products_for_event = :id
        ";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $item_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    echo "Ошибка подключения: " . $e->getMessage();
    $item = null;
}

if (!$item) {
    header("HTTP/1.0 404 Not Found");
    echo "Элемент не найден";
    exit;
}
?>

<section class="banner pb-0" style="background-color: #f7f7f7 ;">
  <div class="container">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="index.html">Главная</a>
      </li>
      <li class="breadcrumb-item">
        <a href="products.php"><?php echo $item['type'] === 'service' ? 'Услуги' : 'Товары'; ?></a>
      </li>
      <li class="breadcrumb-item active" aria-current="page">
        <?php echo htmlspecialchars($item['type'] === 'service' ? $item['title'] : $item['name_products_for_event']); ?>
      </li>
    </ol>
    <h2><?php echo htmlspecialchars($item['type'] === 'service' ? $item['title'] : $item['name_products_for_event']); ?></h2>
  </div>
</section>

<section class="product-details gap" style="background-color: #f7f7f7 ;">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <div class="product-image">
          <img src="<?php echo htmlspecialchars($item['type'] === 'service' ? $item['image_url'] : $item['photo_products_for_event']); ?>" 
               alt="<?php echo htmlspecialchars($item['type'] === 'service' ? $item['title'] : $item['name_products_for_event']); ?>" 
               class="img-fluid">
        </div>
      </div>
      <div class="col-lg-6">
        <div class="product-info">
          <h3><?php echo htmlspecialchars($item['type'] === 'service' ? $item['title'] : $item['name_products_for_event']); ?></h3>
          <div class="category">
            <strong>Категория:</strong> <?php echo htmlspecialchars($item['name_category']); ?>
          </div>
          <div class="type">
            <strong>Тип:</strong> <?php echo $item['type'] === 'service' ? 'Услуга' : htmlspecialchars($item['class_of_product']); ?>
          </div>
          <div class="price">
            <h2><?php echo number_format($item['price'], 0, '', ' '); ?> руб.</h2>
          </div>
          <div class="description">
            <p><?php echo htmlspecialchars($item['type'] === 'service' ? $item['description'] : $item['description_products_for_event']); ?></p>
          </div>
          <div class="add-to-cart-section">
            <?php if ($item['type'] === 'product'): ?>
              <button class="btn add-to-cart-product-detail" 
                      data-product-id="<?php echo $item['id_products_for_event']; ?>"
                      style="background-color: #ff3394; color: white; padding: 15px 30px; border: none; border-radius: 5px;">
                <span>Добавить в корзину</span>
              </button>
            <?php else: ?>
              <button class="btn add-to-cart-service-detail" 
                      data-service-id="<?php echo $item['id']; ?>"
                      style="background-color: #ff3394; color: white; padding: 15px 30px; border: none; border-radius: 5px;">
                <span>Заказать услугу</span>
              </button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Для товаров
    const addToCartBtn = document.querySelector('.add-to-cart-product-detail');
    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const originalText = this.innerHTML;
            
            this.innerHTML = '<span>Добавлено в корзину!</span>';
            this.style.backgroundColor = '#28a745';
            
            console.log('Добавление товара с ID: ' + productId + ' в корзину');
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.backgroundColor = '#ff3394';
            }, 2000);
        });
    }
    
    // Для услуг
    const addToCartServiceBtn = document.querySelector('.add-to-cart-service-detail');
    if (addToCartServiceBtn) {
        addToCartServiceBtn.addEventListener('click', function() {
            const serviceId = this.getAttribute('data-service-id');
            const originalText = this.innerHTML;
            
            this.innerHTML = '<span>Услуга заказана!</span>';
            this.style.backgroundColor = '#28a745';
            
            console.log('Заказ услуги с ID: ' + serviceId);
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.backgroundColor = '#ff3394';
            }, 2000);
        });
    }
});
</script>