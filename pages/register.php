<?php
require_once '../includes/session.php';
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    $cleanPhone = cleanPhone($phone);
    
    if (empty($name) || empty($surname) || empty($phone) || empty($email) || empty($password)) {
        $error = 'Пожалуйста, заполните все поля.';
    } elseif (!validateEmail($email)) {
        $error = 'Введите корректный email адрес.';
    } elseif (!validatePhone($phone)) {
        $error = 'Введите корректный номер телефона в формате +7 (XXX) XXX-XX-XX';
    } elseif (strlen($password) < 5) {
        $error = 'Пароль должен содержать не менее 5 символов.';
    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $password)) {
        $error = 'Пароль должен состоять только из латинских букв и цифр.';
    } elseif ($password !== $password_confirm) {
        $error = 'Пароли не совпадают.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ?");
        $stmt->execute([$email, $cleanPhone]);
        if ($stmt->rowCount() > 0) {
            $error = 'Пользователь с таким email или телефоном уже зарегистрирован.';
        } else {
            $hashed_password = hashPassword($password);
            $stmt = $pdo->prepare("INSERT INTO users (name, surname, phone, email, password) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$name, $surname, $cleanPhone, $email, $hashed_password])) {
                $success = 'Регистрация успешна! Теперь вы можете войти в систему.';
            } else {
                $error = 'Ошибка при регистрации. Попробуйте позже.';
            }
        }
    }
}

include 'header.php';
?>

<section class="auth-section">
    <div class="container">
        <div class="auth-container">
            <h1>Регистрация</h1>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <form method="POST" class="auth-form" id="registerForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Имя *</label>
                        <input type="text" id="name" name="name" placeholder="Иван" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="surname">Фамилия *</label>
                        <input type="text" id="surname" name="surname" placeholder="Петров" value="<?php echo isset($_POST['surname']) ? htmlspecialchars($_POST['surname']) : ''; ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="phone">Номер телефона *</label>
                    <input type="tel" id="phone" name="phone" placeholder="+7 (___) ___-__-__" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                    <small style="color: #47545A; font-size: 12px;">Пример: +7 (977) 303-03-73</small>
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" placeholder="ivan@mail.ru" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Пароль *</label>
                    <input type="password" id="password" name="password" placeholder="Не менее 5 символов (латиница и цифры)" required>
                </div>
                <div class="form-group">
                    <label for="password_confirm">Подтверждение пароля *</label>
                    <input type="password" id="password_confirm" name="password_confirm" placeholder="Повторите пароль" required>
                </div>
                <button type="submit" class="btn btn-primary btn-large">Зарегистрироваться</button>
                <p class="auth-link">Уже есть аккаунт? <a href="<?php echo SITE_URL; ?>pages/login.php">Войти</a></p>
            </form>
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