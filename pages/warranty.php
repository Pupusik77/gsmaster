<?php
require_once '../includes/session.php';
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1>Гарантия</h1>
        <p>Условия гарантийных обязательств сервисного центра GSMaster.</p>
    </div>
</section>

<section class="warranty-content">
    <div class="container">
        <div class="warranty-block">
            <h2>Гарантийные обязательства</h2>
            <p style="text-align: center; color: #919EA4; margin-bottom: 30px;">
                Мы гарантируем качество всех выполненных ремонтных работ и установленных запчастей.
            </p>
            
            <div class="warranty-terms">
                <div class="term-card">
                    <h3>90 дней</h3>
                    <p>Гарантия на выполненные ремонтные работы</p>
                </div>
                <div class="term-card">
                    <h3>180 дней</h3>
                    <p>Гарантия на установленные запчасти</p>
                </div>
            </div>
            <div class="warranty-gallery">
                <div class="warranty-image">
                    <img src="<?php echo SITE_URL; ?>assets/images/GARANTIE1.jpg" alt="Гарантия качества" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <span style="display: none; color: #919EA4; text-align: center; padding: 20px;">Фото 1</span>
                    <p class="image-caption">Гарантия на все виды работ</p>
                </div>
                <div class="warranty-image">
                    <img src="<?php echo SITE_URL; ?>assets/images/GARANTIE2.jpg" alt="Сертификаты" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <span style="display: none; color: #919EA4; text-align: center; padding: 20px;">Фото 2</span>
                    <p class="image-caption">Сертификаты качества</p>
                </div>
                <div class="warranty-image">
                    <img src="<?php echo SITE_URL; ?>assets/images/GARANTIE3.jpg" alt="Надежность" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <span style="display: none; color: #919EA4; text-align: center; padding: 20px;">Фото 3</span>
                    <p class="image-caption">Профессиональный подход</p>
                </div>
            </div>
            
            <h3 style="margin-top: 40px;">Гарантия не действует в следующих случаях:</h3>
            <ul class="warranty-exceptions">
                <li>Механические повреждения устройства после ремонта</li>
                <li>Попадание жидкости в устройство после ремонта</li>
                <li>Самостоятельное вскрытие или ремонт устройства</li>
                <li>Использование неоригинальных аксессуаров, повредивших устройство</li>
            </ul>
            
            <h3 style="margin-top: 30px;">Порядок действий в гарантийный период</h3>
            <ol class="warranty-steps">
                <li>Свяжитесь с нами по телефону или через форму обратной связи</li>
                <li>Опишите проблему и предоставьте номер заявки</li>
                <li>Привезите устройство в сервисный центр или вызовите мастера</li>
                <li>Мы проведем диагностику и выполним ремонт по гарантии</li>
            </ol>
        </div>
    </div>
</section>

<style>
.warranty-gallery {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    margin: 30px 0;
}

.warranty-image {
    background: linear-gradient(145deg, #0C2543, #1a3a5c);
    border-radius: 15px;
    padding: 15px;
    border: 1px solid rgba(65, 88, 129, 0.3);
    text-align: center;
    transition: all 0.4s;
    overflow: hidden;
}

.warranty-image:hover {
    transform: translateY(-10px);
    border-color: #415881;
    box-shadow: 0 10px 40px rgba(0,0,0,0.4);
}

.warranty-image img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 10px;
    transition: transform 0.4s;
}

.warranty-image:hover img {
    transform: scale(1.05);
}

.warranty-image .image-caption {
    color: #FFFFFF;
    font-weight: 600;
    margin-top: 12px;
    font-size: 15px;
}

.warranty-terms {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin: 25px 0;
}

.term-card {
    background: linear-gradient(145deg, #0C2543, #1a3a5c);
    border-radius: 15px;
    padding: 30px 20px;
    text-align: center;
    border: 1px solid rgba(65, 88, 129, 0.3);
    transition: all 0.3s;
}

.term-card:hover {
    transform: translateY(-5px);
    border-color: #415881;
}

.term-card h3 {
    color: #FFFFFF;
    font-size: 32px;
    margin-bottom: 10px;
}

.term-card p {
    color: #919EA4;
}

.warranty-exceptions {
    list-style: none;
    padding: 0;
    margin: 20px 0;
}

.warranty-exceptions li {
    padding: 12px 20px;
    background: rgba(220, 53, 69, 0.1);
    border-left: 3px solid #dc3545;
    margin-bottom: 10px;
    color: #919EA4;
    border-radius: 0 8px 8px 0;
}

.warranty-steps {
    list-style: none;
    padding: 0;
    counter-reset: step;
}

.warranty-steps li {
    padding: 15px 20px 15px 60px;
    background: rgba(40, 167, 69, 0.05);
    border-left: 3px solid #28a745;
    margin-bottom: 10px;
    color: #919EA4;
    border-radius: 0 8px 8px 0;
    position: relative;
    counter-increment: step;
}

.warranty-steps li::before {
    content: counter(step);
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: #28a745;
    color: #FFFFFF;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
}

@media (max-width: 992px) {
    .warranty-gallery {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 768px) {
    .warranty-gallery {
        grid-template-columns: 1fr;
    }
    
    .warranty-terms {
        grid-template-columns: 1fr;
    }
    
    .warranty-image img {
        height: 200px;
    }
}
</style>

<?php include 'footer.php'; ?>