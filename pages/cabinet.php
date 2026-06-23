<?php
require_once '../includes/session.php';
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('pages/login.php');
}

$user = getUserById($_SESSION['user_id']);
$orders = getUserOrders($_SESSION['user_id']);

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = trim($_POST['name']);
        $surname = trim($_POST['surname']);
        $phone = trim($_POST['phone']);
        $email = trim($_POST['email']);
        
        $cleanPhone = cleanPhone($phone);
        
        if (empty($name) || empty($surname) || empty($phone) || empty($email)) {
            $error = 'Все поля обязательны для заполнения.';
        } elseif (!validateEmail($email)) {
            $error = 'Введите корректный email.';
        } elseif (!validatePhone($phone)) {
            $error = 'Введите корректный номер телефона. Пример: +7 (977) 303-03-73';
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, surname = ?, phone = ?, email = ? WHERE id = ?");
            if ($stmt->execute([$name, $surname, $cleanPhone, $email, $_SESSION['user_id']])) {
                $message = 'Данные успешно обновлены.';
                $user = getUserById($_SESSION['user_id']);
            } else {
                $error = 'Ошибка при обновлении данных.';
            }
        }
    } elseif (isset($_POST['update_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = 'Все поля обязательны для заполнения.';
        } elseif (!verifyPassword($current_password, $user['password'])) {
            $error = 'Неверный текущий пароль.';
        } elseif (strlen($new_password) < 5) {
            $error = 'Новый пароль должен содержать не менее 5 символов.';
        } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $new_password)) {
            $error = 'Пароль должен состоять только из латинских букв и цифр.';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Пароли не совпадают.';
        } else {
            $hashed = hashPassword($new_password);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$hashed, $_SESSION['user_id']])) {
                $message = 'Пароль успешно изменен.';
            } else {
                $error = 'Ошибка при изменении пароля.';
            }
        }
    } elseif (isset($_POST['cancel_order'])) {
        $order_id = (int)$_POST['order_id'];
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->execute([$order_id, $_SESSION['user_id']]);
        $order = $stmt->fetch();
        
        if ($order && ($order['status'] === 'принята' || $order['status'] === 'диагностика')) {
            $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
            if ($stmt->execute([$order_id])) {
                $message = 'Заявка отменена.';
            } else {
                $error = 'Ошибка при отмене заявки.';
            }
        } else {
            $error = 'Нельзя отменить заявку в текущем статусе.';
        }
    }
}

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1>Личный кабинет</h1>
        <p>Здравствуйте, <?php echo htmlspecialchars($user['name']); ?>!</p>
    </div>
</section>

<section class="cabinet-content">
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="cabinet-grid">
            <div class="cabinet-sidebar">
                <div class="user-info">
                    <h3><?php echo htmlspecialchars($user['name'] . ' ' . $user['surname']); ?></h3>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                    <p><?php echo htmlspecialchars(formatPhone($user['phone'])); ?></p>
                </div>
                <nav class="cabinet-nav">
                    <a href="#profile" class="active">Мой профиль</a>
                    <a href="#orders">Мои заявки</a>
                </nav>
            </div>
            
            <div class="cabinet-main">
                <div id="profile" class="cabinet-section">
                    <h2>Редактировать профиль</h2>
                    <form method="POST" class="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Имя</label>
                                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="surname">Фамилия</label>
                                <input type="text" id="surname" name="surname" value="<?php echo htmlspecialchars($user['surname']); ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone">Телефон</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars(formatPhone($user['phone'])); ?>" required>
                            <small style="color: #47545A; font-size: 12px;">Пример: +7 (977) 303-03-73</small>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary">Обновить данные</button>
                    </form>
                    
                    <hr>
                    
                    <h2>Изменить пароль</h2>
                    <form method="POST" class="password-form">
                        <div class="form-group">
                            <label for="current_password">Текущий пароль</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                        <div class="form-group">
                            <label for="new_password">Новый пароль</label>
                            <input type="password" id="new_password" name="new_password" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Подтверждение пароля</label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                        </div>
                        <button type="submit" name="update_password" class="btn btn-secondary">Изменить пароль</button>
                    </form>
                </div>
                
                <div id="orders" class="cabinet-section" style="display: none;">
                    <h2>Мои заявки</h2>
                    <?php if (empty($orders)): ?>
                        <p>У вас пока нет заявок.</p>
                    <?php else: ?>
                        <div class="orders-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Услуга</th>
                                        <th>Устройство</th>
                                        <th>Статус</th>
                                        <th>Дата</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['service_title'] ?? 'Не указана'); ?></td>
                                        <td><?php echo htmlspecialchars($order['device_type']); ?></td>
                                        <td>
                                            <span class="status status-<?php echo str_replace(' ', '-', $order['status']); ?>">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d.m.Y', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <?php if ($order['status'] === 'принята' || $order['status'] === 'диагностика'): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                    <button type="submit" name="cancel_order" class="btn btn-small btn-danger">Отменить</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value[0] === '8') {
                    value = '7' + value.substring(1);
                }
                if (value[0] !== '7') {
                    value = '7' + value;
                }
                if (value.length > 11) {
                    value = value.slice(0, 11);
                }
                
                let formatted = '+7';
                if (value.length > 1) {
                    formatted += ' (' + value.slice(1, 4);
                }
                if (value.length > 4) {
                    formatted += ') ' + value.slice(4, 7);
                }
                if (value.length > 7) {
                    formatted += '-' + value.slice(7, 9);
                }
                if (value.length > 9) {
                    formatted += '-' + value.slice(9, 11);
                }
                e.target.value = formatted;
            } else {
                e.target.value = '';
            }
        });
    }
});
</script>

<?php include 'footer.php'; ?>