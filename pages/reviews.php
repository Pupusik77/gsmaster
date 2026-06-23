<?php
require_once '../includes/session.php';
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $rating = (int)$_POST['rating'];
    $text = trim($_POST['text']);
    
    if (empty($text) || $rating < 1 || $rating > 5) {
        $error = 'Пожалуйста, заполните все поля корректно.';
    } else {
        $user = getUserById($_SESSION['user_id']);
        if (addReview($_SESSION['user_id'], $user['name'] . ' ' . $user['surname'], $rating, $text)) {
            $message = 'Ваш отзыв успешно добавлен!';
        } else {
            $error = 'Ошибка при добавлении отзыва.';
        }
    }
}

$reviews = getAllReviews();

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1>Отзывы</h1>
        <p>Что говорят наши клиенты о качестве нашей работы.</p>
    </div>
</section>

<section class="reviews-list">
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="reviews-grid">
            <?php foreach ($reviews as $review): ?>
            <div class="review-card">
                <div class="review-header">
                    <span class="review-name"><?php echo htmlspecialchars($review['name']); ?></span>
                    <div class="review-rating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'active' : ''; ?>"></i>
                        <?php endfor; ?>
                    </div>
                </div>
                <p class="review-text"><?php echo htmlspecialchars($review['text']); ?></p>
                <span class="review-date"><?php echo date('d.m.Y', strtotime($review['created_at'])); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (isLoggedIn()): ?>
        <div class="add-review">
            <h3>Оставить отзыв</h3>
            <form method="POST" class="review-form">
                <div class="form-group">
                    <label>Оценка</label>
                    <div class="star-rating">
                        <input type="radio" name="rating" value="5" id="star5"><label for="star5">★</label>
                        <input type="radio" name="rating" value="4" id="star4"><label for="star4">★</label>
                        <input type="radio" name="rating" value="3" id="star3"><label for="star3">★</label>
                        <input type="radio" name="rating" value="2" id="star2"><label for="star2">★</label>
                        <input type="radio" name="rating" value="1" id="star1" checked><label for="star1">★</label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="review_text">Текст отзыва</label>
                    <textarea id="review_text" name="text" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Добавить отзыв</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>