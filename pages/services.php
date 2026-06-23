<?php
require_once '../includes/session.php';
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1>Услуги и цены</h1>
        <p>Полный перечень ремонтных работ с разделением по типам устройств.</p>
    </div>
</section>

<section class="services-list">
    <div class="container">
        <div class="services-filter">
            <button class="filter-btn active" data-filter="all">Все услуги</button>
            <button class="filter-btn" data-filter="phone">Телефоны</button>
            <button class="filter-btn" data-filter="laptop">Ноутбуки</button>
            <button class="filter-btn" data-filter="tablet">Планшеты</button>
        </div>
        
        <div class="services-grid">
            <?php
            $services = getAllServices();
            foreach ($services as $service):
            ?>
            <div class="service-card" data-type="<?php echo htmlspecialchars($service['device_type'] ?? ''); ?>">
                <?php
                $icon = 'fa-mobile-alt';
                if ($service['device_type'] == 'laptop') $icon = 'fa-laptop';
                if ($service['device_type'] == 'tablet') $icon = 'fa-tablet-alt';
                ?>
                <i class="fas <?php echo $icon; ?>"></i>
                <h3><?php echo htmlspecialchars($service['title'] ?? ''); ?></h3>
                <p class="price"><?php echo number_format($service['price'] ?? 0, 0, ',', ' '); ?> ₽</p>
                <p class="time"><?php echo htmlspecialchars($service['time_estimate'] ?? ''); ?></p>
                <a href="<?php echo SITE_URL; ?>pages/order.php" class="btn btn-secondary">Заказать</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="api-phones-section" style="background: linear-gradient(135deg, #0a1a2e, #0e2240); padding: 60px 0;">
    <div class="container">
        <h2>Популярные модели для ремонта</h2>
        <p style="text-align: center; color: #919EA4; margin-bottom: 40px; font-size: 16px;">
            Данные о популярных телефонах из внешнего API
        </p>
        
        <?php
        
        function getApiDataWithCache($url, $cacheFile, $cacheTime = 3600) {
            if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < $cacheTime)) {
                $data = file_get_contents($cacheFile);
                return json_decode($data, true);
            }
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 3); 
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode == 200 && $response) {
                $data = json_decode($response, true);
                if ($data) {
                    file_put_contents($cacheFile, json_encode($data));
                    return $data;
                }
            }
            
            return null;
        }

        $cacheDir = __DIR__ . '/../cache/';
        if (!file_exists($cacheDir)) {
            mkdir($cacheDir, 0777, true);
        }
        $cacheFile = $cacheDir . 'phones_cache.json';

        $apiData = getApiDataWithCache('https://dummyjson.com/products/category/smartphones?limit=10&select=id,title,description,price,brand,thumbnail', $cacheFile, 3600);
        
        if ($apiData && isset($apiData['products']) && !empty($apiData['products'])) {
            $phones = $apiData['products'];
            $apiWorking = true;
        } else {
            $cacheFile2 = $cacheDir . 'products_cache.json';
            $apiData2 = getApiDataWithCache('https://dummyjson.com/products?limit=20&select=id,title,description,price,brand,thumbnail,category', $cacheFile2, 3600);
            
            if ($apiData2 && isset($apiData2['products']) && !empty($apiData2['products'])) {
                $phones = array_filter($apiData2['products'], function($item) {
                    $category = strtolower($item['category'] ?? '');
                    return strpos($category, 'phone') !== false || 
                           strpos($category, 'smartphone') !== false ||
                           strpos($category, 'mobile') !== false;
                });
                $phones = array_slice($phones, 0, 6);
                $apiWorking = true;
            } else {
                $apiWorking = false;
            }
        }

        if ($apiWorking && !empty($phones)):
        ?>
        <div class="api-phones-grid">
            <?php foreach ($phones as $phone): 
                $brand = $phone['brand'] ?? 'Неизвестный бренд';
                $model = $phone['title'] ?? 'Неизвестная модель';
                $image = $phone['thumbnail'] ?? '';
                $price = $phone['price'] ?? 0;
                $description = $phone['description'] ?? '';
                $description = mb_substr($description, 0, 60) . '...';
            ?>
            <div class="phone-card">
                <?php if ($image): ?>
                    <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($brand . ' ' . $model); ?>" onerror="this.style.display='none'">
                <?php else: ?>
                    <div class="phone-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                <?php endif; ?>
                <div class="phone-brand"><?php echo htmlspecialchars($brand); ?></div>
                <h3><?php echo htmlspecialchars($model); ?></h3>
                <div class="phone-price">от <?php echo number_format($price * 90, 0, ',', ' '); ?> ₽</div>
                <div class="phone-desc"><?php echo htmlspecialchars($description); ?></div>
                <div class="phone-action">
                    <a href="<?php echo SITE_URL; ?>pages/order.php?device=<?php echo urlencode($brand . ' ' . $model); ?>" class="btn btn-secondary btn-small">
                        Заказать ремонт
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: 20px; color: #28a745; font-size: 14px;">
            <i class="fas fa-check-circle"></i> Данные загружены из API (кэш обновляется раз в час)
        </div>

        <?php
        else: 
        ?>
        <div class="api-phones-grid">
            <div class="phone-card">
                <div class="phone-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="phone-brand">Apple</div>
                <h3>iPhone 15 Pro Max</h3>
                <div class="phone-price">от 89 000 ₽</div>
                <div class="phone-desc">Флагманский смартфон с титановым корпусом</div>
                <div class="phone-action">
                    <a href="<?php echo SITE_URL; ?>pages/order.php?device=iPhone%2015%20Pro%20Max" class="btn btn-secondary btn-small">
                        Заказать ремонт
                    </a>
                </div>
            </div>

            <div class="phone-card">
                <div class="phone-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="phone-brand">Samsung</div>
                <h3>Galaxy S24 Ultra</h3>
                <div class="phone-price">от 79 000 ₽</div>
                <div class="phone-desc">Мощный флагман с S Pen и AI-функциями</div>
                <div class="phone-action">
                    <a href="<?php echo SITE_URL; ?>pages/order.php?device=Galaxy%20S24%20Ultra" class="btn btn-secondary btn-small">
                        Заказать ремонт
                    </a>
                </div>
            </div>

            <div class="phone-card">
                <div class="phone-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="phone-brand">Xiaomi</div>
                <h3>Xiaomi 14 Pro</h3>
                <div class="phone-price">от 45 000 ₽</div>
                <div class="phone-desc">Флагман с камерой Leica и быстрой зарядкой</div>
                <div class="phone-action">
                    <a href="<?php echo SITE_URL; ?>pages/order.php?device=Xiaomi%2014%20Pro" class="btn btn-secondary btn-small">
                        Заказать ремонт
                    </a>
                </div>
            </div>

            <div class="phone-card">
                <div class="phone-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="phone-brand">Google</div>
                <h3>Pixel 8 Pro</h3>
                <div class="phone-price">от 59 000 ₽</div>
                <div class="phone-desc">Смартфон с лучшей камерой и AI-чипом Tensor</div>
                <div class="phone-action">
                    <a href="<?php echo SITE_URL; ?>pages/order.php?device=Pixel%208%20Pro" class="btn btn-secondary btn-small">
                        Заказать ремонт
                    </a>
                </div>
            </div>

            <div class="phone-card">
                <div class="phone-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="phone-brand">OnePlus</div>
                <h3>OnePlus 12</h3>
                <div class="phone-price">от 55 000 ₽</div>
                <div class="phone-desc">Мощный флагман с быстрой зарядкой 100W</div>
                <div class="phone-action">
                    <a href="<?php echo SITE_URL; ?>pages/order.php?device=OnePlus%2012" class="btn btn-secondary btn-small">
                        Заказать ремонт
                    </a>
                </div>
            </div>

            <div class="phone-card">
                <div class="phone-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="phone-brand">Honor</div>
                <h3>Honor Magic 6 Pro</h3>
                <div class="phone-price">от 50 000 ₽</div>
                <div class="phone-desc">Флагман с перископной камерой и большим экраном</div>
                <div class="phone-action">
                    <a href="<?php echo SITE_URL; ?>pages/order.php?device=Honor%20Magic%206%20Pro" class="btn btn-secondary btn-small">
                        Заказать ремонт
                    </a>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 20px; color: #919EA4; font-size: 14px;">
            <i class="fas fa-info-circle"></i> Данные для демонстрации
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
.api-phones-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 25px;
    margin-top: 10px;
}

.phone-card {
    background: linear-gradient(145deg, #0C2543, #1a3a5c);
    border-radius: 16px;
    padding: 25px 20px 20px;
    border: 1px solid rgba(65, 88, 129, 0.25);
    transition: all 0.4s ease;
    text-align: center;
}

.phone-card:hover {
    transform: translateY(-10px);
    border-color: #415881;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.5);
}

.phone-card img {
    max-width: 120px;
    height: auto;
    margin: 0 auto 10px;
    display: block;
}

.phone-icon {
    width: 70px;
    height: 70px;
    margin: 0 auto 15px;
    background: rgba(65, 88, 129, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.4s ease;
}

.phone-card:hover .phone-icon {
    background: rgba(65, 88, 129, 0.3);
    transform: scale(1.05);
}

.phone-icon i {
    font-size: 32px;
    color: #415881;
    transition: color 0.4s ease;
}

.phone-card:hover .phone-icon i {
    color: #FFFFFF;
}

.phone-brand {
    color: #919EA4;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 4px;
}

.phone-card h3 {
    color: #FFFFFF;
    font-size: 17px;
    font-weight: 600;
    margin: 0 0 5px 0;
    min-height: 28px;
}

.phone-price {
    color: #415881;
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 8px;
}

.phone-desc {
    color: #47545A;
    font-size: 13px;
    line-height: 1.4;
    min-height: 36px;
    margin-bottom: 15px;
}

.phone-action {
    margin-top: 5px;
}

.phone-card .btn-small {
    padding: 8px 20px;
    font-size: 13px;
    border-radius: 6px;
}

.phone-card {
    animation: fadeInUp 0.5s ease forwards;
    opacity: 0;
}

.phone-card:nth-child(1) { animation-delay: 0.05s; }
.phone-card:nth-child(2) { animation-delay: 0.10s; }
.phone-card:nth-child(3) { animation-delay: 0.15s; }
.phone-card:nth-child(4) { animation-delay: 0.20s; }
.phone-card:nth-child(5) { animation-delay: 0.25s; }
.phone-card:nth-child(6) { animation-delay: 0.30s; }

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 992px) {
    .api-phones-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }
}

@media (max-width: 768px) {
    .api-phones-grid {
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: 15px;
    }
    
    .phone-card {
        padding: 18px 15px 15px;
    }
    
    .phone-icon {
        width: 55px;
        height: 55px;
    }
    
    .phone-icon i {
        font-size: 26px;
    }
    
    .phone-card h3 {
        font-size: 15px;
    }
    
    .phone-desc {
        font-size: 12px;
        min-height: 30px;
    }
    
    .phone-card img {
        max-width: 80px;
    }
}

@media (max-width: 480px) {
    .api-phones-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 12px;
    }
    
    .phone-card {
        padding: 15px 12px 12px;
    }
    
    .phone-icon {
        width: 45px;
        height: 45px;
        margin-bottom: 10px;
    }
    
    .phone-icon i {
        font-size: 22px;
    }
    
    .phone-card h3 {
        font-size: 14px;
        min-height: 20px;
    }
    
    .phone-desc {
        display: none;
    }
    
    .phone-price {
        font-size: 13px;
    }
    
    .phone-card .btn-small {
        padding: 6px 14px;
        font-size: 11px;
    }
    
    .phone-card img {
        max-width: 60px;
    }
}
</style>

<?php include 'footer.php'; ?>