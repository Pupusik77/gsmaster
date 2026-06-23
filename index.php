<?php
require_once 'includes/session.php';
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

include 'pages/header.php';
?>

<section class="hero" style="background: linear-gradient(135deg, rgba(12, 37, 67, 0.85) 0%, rgba(26, 58, 92, 0.85) 100%), url('<?php echo SITE_URL; ?>assets/images/GLOBAL.jpg'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="container">
        <div class="hero-content">
            <h1>Профессиональный ремонт электроники</h1>
            <p>Бесплатная диагностика, выезд мастера, гарантия на все виды работ.</p>
            <a href="<?php echo SITE_URL; ?>pages/order.php" class="btn btn-large" style="background: #415881; color: #FFFFFF; border-color: #415881;">
                Оставить заявку
            </a>
        </div>
    </div>
</section>

<section class="advantages">
    <div class="container">
        <h2>Почему выбирают нас?</h2>
        <div class="advantages-grid">
            <div class="advantage-item">
                <i class="fas fa-tools"></i>
                <h3>Опытные мастера</h3>
                <p>Более 5 лет опыта в ремонте мобильной техники.</p>
            </div>
            <div class="advantage-item">
                <i class="fas fa-car"></i>
                <h3>Выезд мастера</h3>
                <p>Бесплатный выезд по Москве в удобное для вас время.</p>
            </div>
            <div class="advantage-item">
                <i class="fas fa-shield-alt"></i>
                <h3>Гарантия</h3>
                <p>Гарантия до 180 дней на все виды ремонтных работ.</p>
            </div>
            <div class="advantage-item">
                <i class="fas fa-clock"></i>
                <h3>Быстрый ремонт</h3>
                <p>Большинство видов ремонта выполняются за 1-2 часа.</p>
            </div>
        </div>
    </div>
</section>

<section class="popular-services">
    <div class="container">
        <h2>Популярные услуги</h2>
        <div class="services-grid">
            <?php
            $services = getAllServices();
            $popular = array_slice($services, 0, 3);
            foreach ($popular as $service):
            ?>
            <div class="service-card">
                <i class="fas fa-mobile-alt"></i>
                <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                <p class="price">От <?php echo number_format($service['price'], 0, ',', ' '); ?> ₽</p>
                <p class="time"><?php echo htmlspecialchars($service['time_estimate']); ?></p>
                <a href="<?php echo SITE_URL; ?>pages/order.php" class="btn btn-secondary">Заказать</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'pages/footer.php'; ?>