<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$action = $_POST['action'] ?? '';
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($action === 'load') {
    if ($role === 'admin') {
        $stmt = $pdo->query("SELECT t.*, u.username FROM tasks t JOIN users u ON t.user_id = u.id ORDER BY t.id DESC");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$user_id]);
    }
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} elseif ($action === 'add') {
    $desc = $_POST['description'];
    $stmt = $pdo->prepare("INSERT INTO tasks (user_id, description) VALUES (?, ?)");
    $stmt->execute([$user_id, $desc]);
    echo json_encode(['success' => true]);

} elseif ($action === 'toggle') {
    $task_id = $_POST['id'];
    $status = $_POST['status'];
    // Validar propiedad si es usuario normal
    if ($role === 'user') {
        $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$status, $task_id, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $stmt->execute([$status, $task_id]);
    }
    echo json_encode(['success' => true]);

} elseif ($action === 'delete') {
    if ($role === 'admin') {
        $task_id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$task_id]);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Permiso denegado']);
    }
}
?>