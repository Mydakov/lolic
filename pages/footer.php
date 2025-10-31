<footer class="bg-dark text-light py-5">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 col-md-2 mb-4">
        <div class="logo-footer">
          <a href="index.html" class="d-block mb-3">
            <img alt="logo" src="assets/img/fun-facts-3.png" class="img-fluid" style="max-height: 50px;">
          </a>
          <p class="text-muted">Тысячи довольных клиентов. Более 10 лет на рынке организации мероприятий.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-2 mb-4">
        <div class="account">
          <h5 class="text-white mb-3">Профиль</h5>
          <ul class="list-unstyled">
            <li class="mb-2">
              <a href="#" class="text-muted text-decoration-none">Мой аккаунт</a>
            </li>
            <li class="mb-2">
              <a href="shop-cart.html" class="text-muted text-decoration-none">Корзина</a>
            </li>
            <li class="mb-2">
              <a href="#" class="text-muted text-decoration-none">Мои заказы</a>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-lg-4 col-md-2 mb-4">
        <div class="account">
          <h5 class="text-white mb-3">Услуги</h5>
          <ul class="list-unstyled">
            <li class="mb-2">
              
              <a href="product-list.html" class="text-muted text-decoration-none">Свадьбы</a>
            </li>
            <li class="mb-2">
              <a href="product-list.html" class="text-muted text-decoration-none">Корпоративы</a>
            </li>
            <li class="mb-2">
              <a href="product-list.html" class="text-muted text-decoration-none">Дни рождения</a>
            </li>
            <li class="mb-2">
              <a href="product-list.html" class="text-muted text-decoration-none">Детский день рождения</a>
            </li>
             <li class="mb-2">
              <a href="product-list.html" class="text-muted text-decoration-none">Новый год</a>
            </li>
          </ul>
        </div>
      </div>
      
    </div>
    
    <div class="footer-contact-info border-top border-secondary pt-4 mt-4">
      <div class="row">
        <div class="col-md-4 mb-3">
          <p class="text-white mb-1">Мы всегда готовы помочь!</p>
          <a href="mailto:info@eventcompany.ru" class="text-muted">info@eventcompany.ru</a>
        </div>
        <div class="col-md-4 mb-3">
          <div class="d-flex align-items-center">
            <i class="bi bi-telephone text-primary me-3 fs-5"></i>
            <div>
              <p class="text-white mb-1">Телефон</p>
              <a href="tel:+78001234567" class="text-muted">8 (800) 123-45-67</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div class="d-flex align-items-center">
            <i class="bi bi-geo-alt text-primary me-3 fs-5"></i>
            <div>
              <p class="text-white mb-1">Адрес</p>
              <span class="text-muted">г. Нижний Новгород, ул. Горького, д. 252</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="footer-bottom border-top border-secondary pt-4 mt-4">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="d-flex flex-column flex-md-row align-items-center">
            <p class="mb-2 mb-md-0 me-3 text-muted">
              <span>© 2025 Wеселей</span> | Организация мероприятий
            </p>
            <a href="privacy-policy.html" class="text-muted text-decoration-none me-3">Политика конфиденциальности</a>
          </div>
        </div>
        <div class="col-md-6 text-md-end">
          <div class="social-media mt-3 mt-md-0">
            <a href="#" class="text-light me-3 fs-5"><i class="fa-brands fa-telegram"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- progress -->
<div id="progress">
  <span id="progress-value"><i class="fa-solid fa-arrow-up"></i></span>
</div>

<!-- jQuery -->
<script src="assets/js/jquery-3.6.0.min.js"></script>
<!-- Bootstrap Js -->
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<!-- fancybox -->
<script src="assets/js/jquery.fancybox.min.js"></script>
<script src="assets/js/custom.js"></script>
<script>
// Умная навигация по якорным ссылкам
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.navbar-links a[href^="#"]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Если мы не на главной странице
            if (window.location.pathname !== '/' && !window.location.pathname.endsWith('index.html')) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href').substring(1);
                const mainPageUrl = 'index.html'; // или ваша главная страница
                
                // Переходим на главную страницу с якорем
                window.location.href = mainPageUrl + '#' + targetId;
            } else {
                // Если на главной - плавная прокрутка
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // Обработка якоря при загрузке страницы (если перешли с другой страницы)
    if (window.location.hash) {
        const targetId = window.location.hash.substring(1);
        const targetElement = document.getElementById(targetId);
        
        if (targetElement) {
            setTimeout(() => {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 100);
        }
    }
});
</script>
</body>