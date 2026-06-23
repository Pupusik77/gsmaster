<?php
require_once '../includes/session.php';
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $device_type = $_POST['device_type'];
    $problem_desc = trim($_POST['problem_desc']);
    $preferred_date = $_POST['preferred_date'] ?: null;
    $preferred_time = $_POST['preferred_time'] ?: null;
    $user_id = isLoggedIn() ? $_SESSION['user_id'] : null;
    
    $cleanPhone = cleanPhone($phone);
    
    if (empty($name) || empty($phone) || empty($problem_desc)) {
        $error = 'Пожалуйста, заполните все обязательные поля.';
    } elseif (!validatePhone($phone)) {
        $error = 'Введите корректный номер телефона. Пример: +7 (977) 303-03-73';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, client_name, client_phone, device_type, problem_desc, preferred_date, preferred_time) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $name, $cleanPhone, $device_type, $problem_desc, $preferred_date, $preferred_time]);
            $message = 'Ваша заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.';
        } catch (PDOException $e) {
            $error = 'Произошла ошибка при отправке заявки. Попробуйте позже.';
        }
    }
}

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1>Онлайн-заявка</h1>
        <p>Заполните форму, и наш мастер свяжется с вами для уточнения деталей.</p>
    </div>
</section>

<section class="order-form-section">
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" class="order-form">
            <div class="form-group">
                <label for="name">Ваше имя *</label>
                <input type="text" id="name" name="name" placeholder="Иван Петров" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Номер телефона *</label>
                <input type="tel" id="phone" name="phone" placeholder="+7 (___) ___-__-__" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                <small style="color: #47545A; font-size: 12px;">Пример: +7 (977) 303-03-73</small>
            </div>
            
            <div class="form-group">
                <label for="device_type">Тип устройства</label>
                <select id="device_type" name="device_type">
                    <option value="phone">Телефон</option>
                    <option value="laptop">Ноутбук</option>
                    <option value="tablet">Планшет</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="problem_desc">Описание проблемы *</label>
                <textarea id="problem_desc" name="problem_desc" rows="4" placeholder="Опишите проблему как можно подробнее..." required><?php echo isset($_POST['problem_desc']) ? htmlspecialchars($_POST['problem_desc']) : ''; ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="preferred_date">Удобная дата</label>
                    <input type="date" id="preferred_date" name="preferred_date" value="<?php echo isset($_POST['preferred_date']) ? htmlspecialchars($_POST['preferred_date']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="preferred_time">Удобное время</label>
                    <input type="time" id="preferred_time" name="preferred_time" value="<?php echo isset($_POST['preferred_time']) ? htmlspecialchars($_POST['preferred_time']) : ''; ?>">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-large">Отправить заявку</button>
        </form>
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