<?php
require_once '../includes/session.php';
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    
    if (empty($login) || empty($password)) {
        $error = 'Пожалуйста, заполните все поля.';
    } else {
        if (preg_match('/[0-9]/', $login)) {
            $login = cleanPhone($login);
        }
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ?");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();
        
        if ($user && verifyPassword($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];
            redirect('../');
        } else {
            $error = 'Неверный логин или пароль.';
        }
    }
}

include 'header.php';
?>

<section class="auth-section">
    <div class="container">
        <div class="auth-container">
            <h1>Авторизация</h1>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="login">Email или номер телефона</label>
                    <input type="text" id="login" name="login" placeholder="Введите email или телефон" required>
                    <small style="color: #47545A; font-size: 12px;">Телефон можно вводить в любом формате: +7 (977) 303-03-73 или 79773030373</small>
                </div>
                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" placeholder="Введите пароль" required>
                </div>
                <button type="submit" class="btn btn-primary btn-large">Войти</button>
                <p class="auth-link">Нет аккаунта? <a href="<?php echo SITE_URL; ?>pages/register.php">Зарегистрироваться</a></p>
            </form>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>