<?php
session_start();
require('../connect.php');
?>

<!-- ======================== Breadcrumb Four Section Start ===================== -->
<section class="breadcrumb breadcrumb-four padding-static-y-60 section-bg position-relative z-index-1 overflow-hidden">
    <img src="assets/images/gradients/breadcrumb-gradient-bg.png" alt="" class="bg--gradient">
    <img src="assets/images/shapes/element-moon3.png" alt="" class="element one">
    <img src="assets/images/shapes/element-moon1.png" alt="" class="element three">

    <div class="container container-two">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="breadcrumb-four-content">
                    <h3 class="breadcrumb-four-content__title text-center mb-3 text-capitalize">Корзина покупок</h3>
                    <ul class="breadcrumb-list flx-align justify-content-center gap-2 mb-2">
                        <li class="breadcrumb-list__item font-14 text-body">
                            <a href="index.php?page=main" class="breadcrumb-list__link text-body hover-text-main">Главная</a>
                        </li>
                        <li class="breadcrumb-list__item font-14 text-body">
                            <span class="breadcrumb-list__icon font-10"><i class="fas fa-chevron-right"></i></span>
                        </li>
                        <li class="breadcrumb-list__item font-14 text-body">
                            <span class="breadcrumb-list__text">Моя корзина</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================= Cart Section Start ======================== -->
<div class="cart padding-y-120">
    <div class="container">
        <div class="cart-content">
            <?php 
            // Проверяем корзину в сессии
            $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : ['products' => [], 'services' => []];
            $total_items = 0;
            $total_amount = 0;
            
            // Подсчитываем общее количество и сумму
            foreach ($cart['products'] as $product) {
                $total_items += $product['quantity'];
                $total_amount += $product['price'] * $product['quantity'];
            }
            foreach ($cart['services'] as $service) {
                $total_items += $service['quantity'];
                $total_amount += $service['price'] * $service['quantity'];
            }
            
            if ($total_items == 0): ?>
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Ваша корзина пуста</h4>
                    <p class="text-body mb-4">Добавьте товары или услуги из каталога</p>
                    <a href="index.php?page=catalog" class="btn btn-main pill">Перейти в каталог</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table style-two cart-table">
                        <thead>
                            <tr>
                                <th>Товары и услуги</th>
                                <th>Цена</th>
                                <th>Количество</th>
                                <th>Стоимость</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart['products'] as $product): ?>
                                <tr class="product-item" data-item-id="<?php echo $product['id']; ?>" data-item-type="product">
                                    <td>
                                        <div class="cart-item">
                                            <div class="d-flex align-items-center gap-3">
                                                <?php if (!empty($product['image'])): ?>
                                                <div class="cart-item__thumb">
                                                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['title']; ?>" 
                                                         class="cover-img" style="width: 80px; height: 80px; object-fit: cover;">
                                                </div>
                                                <?php endif; ?>
                                                <div class="cart-item__content">
                                                    <h6 class="cart-item__title font-heading fw-700 text-capitalize font-18 mb-2">
                                                        <?php echo $product['title']; ?>
                                                    </h6>
                                                    <span class="badge bg-info mb-2">Товар</span>
                                                    <p class="text-body font-14 mb-1">
                                                        Категория: <?php echo $product['category']; ?>
                                                    </p>
                                                    <p class="text-body font-14 mb-1">
                                                        Класс: <?php echo $product['class']; ?>
                                                    </p>
                                                    <?php if (!empty($product['description'])): ?>
                                                    <p class="text-body font-12 mt-2">
                                                        <?php echo mb_substr($product['description'], 0, 100) . '...'; ?>
                                                    </p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="cart-item__price text-body font-18 fw-500">
                                            ₽<?php echo number_format($product['price'], 0, '', ' '); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <a href="../cart/update_cart.php?action=decrease&id=<?php echo $product['id']; ?>&type=product" 
                                               class="btn btn-outline-secondary btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" 
                                               style="width: 32px; height: 32px;">
                                                <i class="fas fa-minus" style="font-size: 12px;"></i>
                                            </a>
                                            <span class="mx-3 fw-500" style="min-width: 20px; text-align: center;">
                                                <?php echo $product['quantity']; ?>
                                            </span>
                                            <a href="../cart/update_cart.php?action=increase&id=<?php echo $product['id']; ?>&type=product" 
                                               class="btn btn-outline-secondary btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" 
                                               style="width: 32px; height: 32px;">
                                                <i class="fas fa-plus" style="font-size: 12px;"></i>
                                            </a>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="cart-item__totalPrice text-body font-18 fw-500">
                                            ₽<?php echo number_format($product['price'] * $product['quantity'], 0, '', ' '); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="../cart/remove_from_cart.php?item_id=<?php echo $product['id']; ?>&item_type=product" 
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Удалить этот товар из корзины?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php foreach ($cart['services'] as $service): ?>
                                <tr class="service-item" data-item-id="<?php echo $service['id']; ?>" data-item-type="service">
                                    <td>
                                        <div class="cart-item">
                                            <div class="d-flex align-items-center gap-3">
                                                <?php if (!empty($service['image'])): ?>
                                                <div class="cart-item__thumb">
                                                    <img src="<?php echo $service['image']; ?>" alt="<?php echo $service['title']; ?>" 
                                                         class="cover-img" style="width: 80px; height: 80px; object-fit: cover;">
                                                </div>
                                                <?php endif; ?>
                                                <div class="cart-item__content">
                                                    <h6 class="cart-item__title font-heading fw-700 text-capitalize font-18 mb-2">
                                                        <?php echo $service['title']; ?>
                                                    </h6>
                                                    <span class="badge bg-primary mb-2">Услуга</span>
                                                    <p class="text-body font-14 mb-1">
                                                        Категория: <?php echo $service['category']; ?>
                                                    </p>
                                                    <?php if (!empty($service['description'])): ?>
                                                    <p class="text-body font-12 mt-2">
                                                        <?php echo mb_substr($service['description'], 0, 100) . '...'; ?>
                                                    </p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="cart-item__price text-body font-18 fw-500">
                                            ₽<?php echo number_format($service['price'], 0, '', ' '); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <a href="../cart/update_cart.php?action=decrease&id=<?php echo $service['id']; ?>&type=service" 
                                               class="btn btn-outline-secondary btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" 
                                               style="width: 32px; height: 32px;">
                                                <i class="fas fa-minus" style="font-size: 12px;"></i>
                                            </a>
                                            <span class="mx-3 fw-500" style="min-width: 20px; text-align: center;">
                                                <?php echo $service['quantity']; ?>
                                            </span>
                                            <a href="../cart/update_cart.php?action=increase&id=<?php echo $service['id']; ?>&type=service" 
                                               class="btn btn-outline-secondary btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" 
                                               style="width: 32px; height: 32px;">
                                                <i class="fas fa-plus" style="font-size: 12px;"></i>
                                            </a>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="cart-item__totalPrice text-body font-18 fw-500">
                                            ₽<?php echo number_format($service['price'] * $service['quantity'], 0, '', ' '); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="../cart/remove_from_cart.php?item_id=<?php echo $service['id']; ?>&item_type=service" 
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Удалить эту услугу из корзины?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Блок с общей суммой -->
                <div class="row justify-content-end mt-4">
                    <div class="col-md-5">
                        <div class="cart-total bg-light p-4 rounded">
                            <h5 class="mb-3">Итого:</h5>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Товаров:</span>
                                <span><?php echo count($cart['products']); ?> позиций</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Услуг:</span>
                                <span><?php echo count($cart['services']); ?> позиций</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Общее количество:</span>
                                <span><?php echo $total_items; ?> ед.</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 pt-2 border-top">
                                <strong>Общая сумма:</strong>
                                <strong class="text-main">₽<?php echo number_format($total_amount, 0, '', ' '); ?></strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cart-content__bottom flx-between gap-2 mt-4">
                    <a href="index.php?page=catalog" class="btn btn-outline-light flx-align gap-2 pill btn-lg">
                        <span class="icon line-height-1 font-20"><i class="las la-arrow-left"></i></span>
                        Продолжить покупки
                    </a>

                    <a href="../cart/clear_cart.php" class="btn btn-warning flx-align gap-2 pill btn-lg"
                       onclick="return confirm('Вы уверены, что хотите очистить всю корзину?')">
                        Очистить корзину
                    </a>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="index.php?page=cart-checkout" class="btn btn-main flx-align gap-2 pill btn-lg">
                            Оформить заказ
                            <span class="icon line-height-1 font-20"><i class="las la-arrow-right"></i></span>
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=login" class="btn btn-main flx-align gap-2 pill btn-lg">
                            Войти для оформления
                            <span class="icon line-height-1 font-20"><i class="las la-arrow-right"></i></span>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- ======================= Cart Section End ======================== -->