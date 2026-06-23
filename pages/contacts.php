<?php
require_once '../includes/session.php';
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1>Контакты</h1>
        <p>Свяжитесь с нами любым удобным способом.</p>
    </div>
</section>

<section class="contacts-content">
    <div class="container">
        <div class="contacts-grid">
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h3>Адрес</h3>
                        <p>г. Москва, ул. Арбатская, д. 1</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h3>Телефон</h3>
                        <p><a href="tel:+74951234567" style="color: #415881; text-decoration: none;">+7 (495) 123-45-67</a></p>
                        <p><a href="tel:+78001234567" style="color: #415881; text-decoration: none;">+7 (800) 123-45-67</a> (бесплатный звонок)</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h3>Email</h3>
                        <p><a href="mailto:info@gsmaster.ru" style="color: #415881; text-decoration: none;">info@gsmaster.ru</a></p>
                        <p><a href="mailto:support@gsmaster.ru" style="color: #415881; text-decoration: none;">support@gsmaster.ru</a></p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h3>Режим работы</h3>
                        <p>Пн-Пт: 10:00 - 21:00</p>
                        <p>Сб-Вс: 11:00 - 19:00</p>
                    </div>
                </div>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                    <a href="#" class="social-link"><i class="fab fa-telegram"></i> Telegram</a>
                    <a href="#" class="social-link"><i class="fab fa-vk"></i> VKontakte</a>
                </div>
            </div>
            
            <div class="contact-map">
                <h3 style="color: #FFFFFF; margin-bottom: 15px;">Схема проезда</h3>
                <div class="map-container">
                    <div id="map" style="width: 100%; height: 400px; border-radius: 15px; overflow: hidden;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://api-maps.yandex.ru/2.1/?apikey=346e76a8-1084-4c23-873d-50cc64818973&lang=ru_RU" type="text/javascript"></script>

<script type="text/javascript">
    ymaps.ready(init);

    function init() {
        var myMap = new ymaps.Map("map", {
            center: [55.7522, 37.5990],
            zoom: 16,
            controls: ['zoomControl', 'fullscreenControl']
        });

        var myPlacemark = new ymaps.Placemark(
            [55.7522, 37.5990],
            {
                hintContent: 'GSMaster - Ремонт техники',
                balloonContent: `
                    <div style="padding: 10px;">
                        <strong>GSMaster</strong><br>
                        г. Москва, ул. Арбатская, д. 1<br>
                        +7 (495) 123-45-67
                    </div>
                `
            },
            {
                preset: 'islands#redDotIcon',
                iconColor: '#0C2543'
            }
        );

        myMap.geoObjects.add(myPlacemark);
        
        myPlacemark.events.add('click', function() {
            myPlacemark.balloon.open();
        });
    }
</script>

<style>
.contact-map {
    background: linear-gradient(145deg, #0C2543, #1a3a5c);
    border-radius: 15px;
    padding: 25px;
    border: 1px solid rgba(65, 88, 129, 0.3);
}

.map-container {
    border-radius: 10px;
    overflow: hidden;
}

#map:empty::after {
    content: 'Загрузка карты...';
    display: flex;
    align-items: center;
    justify-content: center;
    height: 400px;
    background: #0a1a2e;
    color: #919EA4;
}

.contact-item a {
    transition: color 0.3s;
}

.contact-item a:hover {
    color: #FFFFFF !important;
}

@media (max-width: 992px) {
    .contacts-grid {
        grid-template-columns: 1fr;
    }
    
    #map {
        height: 300px !important;
    }
}

@media (max-width: 480px) {
    #map {
        height: 250px !important;
    }
}
</style>

<?php include 'footer.php'; ?>