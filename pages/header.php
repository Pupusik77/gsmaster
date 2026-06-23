<?php
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GSMaster - Ремонт техники</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Britannic+Bold&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo">
                <a href="<?php echo SITE_URL; ?>">
                    <img src="<?php echo SITE_URL; ?>assets/images/logo.png" alt="GSMaster" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                    <span style="display: none; color: #fff; font-size: 28px; font-weight: 700; letter-spacing: 2px;">GSMaster</span>
                </a>
            </div>
            <nav>
                <ul class="nav-menu">
                    <li><a href="<?php echo SITE_URL; ?>" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>Главная</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/services.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'services') !== false ? 'class="active"' : ''; ?>>Услуги и цены</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/order.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'order') !== false ? 'class="active"' : ''; ?>>Онлайн-заявка</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/reviews.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'reviews') !== false ? 'class="active"' : ''; ?>>Отзывы</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/warranty.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'warranty') !== false ? 'class="active"' : ''; ?>>Гарантия</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/contacts.php" <?php echo strpos($_SERVER['REQUEST_URI'], 'contacts') !== false ? 'class="active"' : ''; ?>>Контакты</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <?php if (isLoggedIn()): ?>
                    <div class="user-menu">
                        <a href="<?php echo SITE_URL; ?>pages/cabinet.php"><i class="fas fa-user"></i> Личный кабинет</a>
                        <?php if (isAdmin()): ?>
                            <a href="<?php echo SITE_URL; ?>pages/admin.php"><i class="fas fa-cog"></i> Админ-панель</a>
                        <?php endif; ?>
                        <a href="<?php echo SITE_URL; ?>pages/logout.php"><i class="fas fa-sign-out-alt"></i> Выйти</a>
                    </div>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>pages/login.php" class="btn btn-outline"><i class="fas fa-sign-in-alt"></i> Авторизация</a>
                    <a href="<?php echo SITE_URL; ?>pages/register.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Регистрация</a>
                <?php endif; ?>
            </div>
            <div class="burger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>
    <main>