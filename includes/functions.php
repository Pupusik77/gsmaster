<?php
require_once 'db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($path) {
    header('Location: ' . SITE_URL . $path);
    exit;
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validatePhone($phone) {
    $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
    
    if (strlen($cleanPhone) === 11 && ($cleanPhone[0] === '7' || $cleanPhone[0] === '8')) {
        return true;
    }
    
    if (strlen($cleanPhone) === 11 && $cleanPhone[0] === '7') {
        return true;
    }
    
    return false;
}

function formatPhone($phone) {
    $clean = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($clean) === 11) {
        $code = substr($clean, 1, 3);
        $first = substr($clean, 4, 3);
        $second = substr($clean, 7, 2);
        $third = substr($clean, 9, 2);
        return "+7 ($code) $first-$second-$third";
    }
    return $phone;
}


function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getUserOrders($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT o.*, s.title AS service_title FROM orders o LEFT JOIN services s ON o.service_id = s.id WHERE o.user_id = ? ORDER BY o.created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function updateOrderStatus($order_id, $status) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $order_id]);
}

function getAllOrders() {
    global $pdo;
    $stmt = $pdo->query("SELECT o.*, u.name, u.surname, s.title AS service_title FROM orders o 
                         LEFT JOIN users u ON o.user_id = u.id 
                         LEFT JOIN services s ON o.service_id = s.id 
                         ORDER BY o.created_at DESC");
    return $stmt->fetchAll();
}

function getAllServices() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM services ORDER BY id");
    return $stmt->fetchAll();
}

function getAllReviews() {
    global $pdo;
    $stmt = $pdo->query("SELECT r.*, u.name AS user_name FROM reviews r LEFT JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC LIMIT 10");
    return $stmt->fetchAll();
}

function addReview($user_id, $name, $rating, $text, $order_id = null) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, order_id, name, rating, text) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$user_id, $order_id, $name, $rating, $text]);
}


function getAdminStats() {
    global $pdo;
    $stats = [];
    
    $stats['users_count'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $stats['orders_count'] = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $stats['reviews_count'] = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
    
    return $stats;
}

function getTableData($tableName) {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM $tableName");
    return $stmt->fetchAll();
}


function executeCrud($table, $action, $data, $id = null) {
    global $pdo;
    
    $views = ['view_active_orders', 'view_completed_last_week', 'view_orders_by_device_type', 'view_repeat_clients', 'view_services_popularity'];
    if (in_array($table, $views)) {
        return false;
    }
    
    switch ($action) {
        case 'insert':
            $columns = implode(', ', array_keys($data));
            $placeholders = ':' . implode(', :', array_keys($data));
            $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute($data);
            
        case 'update':
            $set = [];
            foreach ($data as $key => $value) {
                $set[] = "$key = :$key";
            }
            $set = implode(', ', $set);
            $sql = "UPDATE $table SET $set WHERE id = :id";
            $data['id'] = $id;
            $stmt = $pdo->prepare($sql);
            return $stmt->execute($data);
            
        case 'delete':
            $sql = "DELETE FROM $table WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id]);
            
        default:
            return false;
    }
}

function cleanPhone($phone) {
    return preg_replace('/[^0-9]/', '', $phone);
}
?>