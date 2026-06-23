<?php
require_once '../includes/session.php';
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $table = $_POST['table'] ?? '';
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    
    $data = [];
    foreach ($_POST as $key => $value) {
        if (!in_array($key, ['table', 'action', 'id'])) {
            $data[$key] = $value;
        }
    }
    
    if (!empty($table) && !empty($action)) {
        if (executeCrud($table, $action, $data, $id)) {
            $message = 'Операция выполнена успешно.';
        } else {
            $error = 'Ошибка при выполнении операции.';
        }
    }
}

$stats = getAdminStats();
$tables = ['users', 'services', 'orders', 'reviews'];
$views = ['view_active_orders', 'view_orders_by_device_type', 'view_masters_by_specialization', 'view_completed_last_week', 'view_repeat_clients'];

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1>Административная панель</h1>
        <p>Управление контентом и данными сервисного центра.</p>
    </div>
</section>

<section class="admin-content">
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message ?? ''); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error ?? ''); ?></div>
        <?php endif; ?>
        
        <div class="admin-stats">
            <div class="stat-item">
                <h3>Пользователи</h3>
                <p><?php echo $stats['users_count'] ?? 0; ?></p>
            </div>
            <div class="stat-item">
                <h3>Заявки</h3>
                <p><?php echo $stats['orders_count'] ?? 0; ?></p>
            </div>
            <div class="stat-item">
                <h3>Отзывы</h3>
                <p><?php echo $stats['reviews_count'] ?? 0; ?></p>
            </div>
        </div>
        
        <div class="admin-tabs" id="adminTabs">
            <?php foreach ($tables as $table): ?>
                <button class="tab-btn" data-tab="table-<?php echo htmlspecialchars($table ?? ''); ?>">
                    <?php echo ucfirst(htmlspecialchars($table ?? '')); ?>
                </button>
            <?php endforeach; ?>
            <button class="tab-btn" data-tab="table-views">Представления</button>
        </div>
        
        <?php foreach ($tables as $table): ?>
            <div class="table-container" id="table-<?php echo htmlspecialchars($table ?? ''); ?>" style="display: none;">
                <h2><?php echo ucfirst(htmlspecialchars($table ?? '')); ?></h2>
                
                <form method="POST" class="add-form">
                    <input type="hidden" name="table" value="<?php echo htmlspecialchars($table ?? ''); ?>">
                    <input type="hidden" name="action" value="insert">
                    
                    <?php
                    try {
                        $stmt = $pdo->query("DESCRIBE $table");
                        $columns = $stmt->fetchAll();
                        foreach ($columns as $col):
                            if ($col['Field'] === 'id' || $col['Field'] === 'created_at') continue;
                    ?>
                        <div class="form-group">
                            <label for="add_<?php echo htmlspecialchars($col['Field'] ?? ''); ?>"><?php echo htmlspecialchars($col['Field'] ?? ''); ?></label>
                            <?php if (strpos($col['Type'], 'enum') === 0): ?>
                                <select name="<?php echo htmlspecialchars($col['Field'] ?? ''); ?>" id="add_<?php echo htmlspecialchars($col['Field'] ?? ''); ?>">
                                    <?php
                                    preg_match("/'([^']+)'/", $col['Type'], $matches);
                                    $options = explode("','", $matches[1] ?? '');
                                    foreach ($options as $option):
                                    ?>
                                        <option value="<?php echo htmlspecialchars($option ?? ''); ?>"><?php echo htmlspecialchars($option ?? ''); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php elseif (strpos($col['Type'], 'int') === 0): ?>
                                <input type="number" name="<?php echo htmlspecialchars($col['Field'] ?? ''); ?>" id="add_<?php echo htmlspecialchars($col['Field'] ?? ''); ?>">
                            <?php elseif (strpos($col['Type'], 'decimal') === 0): ?>
                                <input type="number" step="0.01" name="<?php echo htmlspecialchars($col['Field'] ?? ''); ?>" id="add_<?php echo htmlspecialchars($col['Field'] ?? ''); ?>">
                            <?php elseif (strpos($col['Type'], 'text') === 0): ?>
                                <textarea name="<?php echo htmlspecialchars($col['Field'] ?? ''); ?>" id="add_<?php echo htmlspecialchars($col['Field'] ?? ''); ?>"></textarea>
                            <?php else: ?>
                                <input type="text" name="<?php echo htmlspecialchars($col['Field'] ?? ''); ?>" id="add_<?php echo htmlspecialchars($col['Field'] ?? ''); ?>">
                            <?php endif; ?>
                        </div>
                    <?php 
                        endforeach;
                    } catch (PDOException $e) {
                        echo '<p style="color: #dc3545;">Ошибка: ' . $e->getMessage() . '</p>';
                    }
                    ?>
                    <button type="submit" class="btn btn-primary">Добавить</button>
                </form>
                
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <?php
                                try {
                                    $stmt = $pdo->query("DESCRIBE $table");
                                    $columns = $stmt->fetchAll();
                                    foreach ($columns as $col):
                                ?>
                                    <th><?php echo htmlspecialchars($col['Field'] ?? ''); ?></th>
                                <?php 
                                    endforeach;
                                } catch (PDOException $e) {
                                    echo '<th>Ошибка</th>';
                                }
                                ?>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $data = getTableData($table);
                                if (empty($data)) {
                                    echo '<tr><td colspan="10" style="text-align: center; color: #919EA4;">Нет данных</td></tr>';
                                } else {
                                    foreach ($data as $row):
                            ?>
                            <tr>
                                <?php foreach ($row as $key => $value): ?>
                                    <td><?php echo htmlspecialchars($value ?? ''); ?></td>
                                <?php endforeach; ?>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="table" value="<?php echo htmlspecialchars($table ?? ''); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $row['id'] ?? 0; ?>">
                                        <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('Удалить запись?')">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                            <?php 
                                    endforeach;
                                }
                            } catch (PDOException $e) {
                                echo '<tr><td colspan="10" style="color: #dc3545;">Ошибка загрузки данных: ' . $e->getMessage() . '</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
        
        <div class="table-container" id="table-views" style="display: none;">
            <h2>Представления (только для просмотра)</h2>
            <?php foreach ($views as $view): ?>
                <h3 style="color: #FFFFFF; margin-top: 30px;"><?php echo htmlspecialchars($view ?? ''); ?></h3>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <?php
                                try {
                                    $stmt = $pdo->query("DESCRIBE $view");
                                    $columns = $stmt->fetchAll();
                                    foreach ($columns as $col):
                                ?>
                                    <th><?php echo htmlspecialchars($col['Field'] ?? ''); ?></th>
                                <?php 
                                    endforeach;
                                } catch (PDOException $e) {
                                    echo '<th>Ошибка</th>';
                                }
                                ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $data = getTableData($view);
                                if (empty($data)) {
                                    echo '<tr><td colspan="10" style="text-align: center; color: #919EA4;">Нет данных</td></tr>';
                                } else {
                                    foreach ($data as $row):
                            ?>
                            <tr>
                                <?php foreach ($row as $value): ?>
                                    <td><?php echo htmlspecialchars($value ?? ''); ?></td>
                                <?php endforeach; ?>
                            </tr>
                            <?php 
                                    endforeach;
                                }
                            } catch (PDOException $e) {
                                echo '<tr><td colspan="10" style="color: #dc3545;">Ошибка загрузки данных: ' . $e->getMessage() . '</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tableContainers = document.querySelectorAll('.table-container');
    
    function switchTab(tabId) {
        tableContainers.forEach(function(container) {
            container.style.display = 'none';
        });
        
        const target = document.getElementById(tabId);
        if (target) {
            target.style.display = 'block';
            console.log('Показана вкладка:', tabId);
        } else {
            console.error('Контейнер не найден:', tabId);
        }
        
        tabButtons.forEach(function(btn) {
            btn.classList.remove('active');
            if (btn.dataset.tab === tabId) {
                btn.classList.add('active');
            }
        });
    }
    
    tabButtons.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const tabId = this.dataset.tab;
            console.log('Нажата кнопка:', tabId);
            switchTab(tabId);
        });
    });
    
    if (tabButtons.length > 0) {
        switchTab(tabButtons[0].dataset.tab);
    }
});
</script>

<?php include 'footer.php'; ?>