<?php
session_start();
require 'db.php';

// Manejo de Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->execute([$user, $pass]);
    $userData = $stmt->fetch();

    if ($userData) {
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['role'] = $userData['role'];
        $_SESSION['username'] = $userData['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Credenciales incorrectas.";
    }
}

// Manejo de Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Tareas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if (!isset($_SESSION['user_id'])): ?>
    <!-- Formulario de Login -->
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Usuario (ej. admin o usuario1)" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit" name="login">Ingresar</button>
        </form>
    </div>
<?php else: ?>
    <!-- Interfaz de Tareas -->
    <div class="app-container">
        <header>
            <h2>Gestión de Tareas</h2>
            <div class="user-info">
                <span>Usuario: <strong><?= $_SESSION['username'] ?></strong> (<?= strtoupper($_SESSION['role']) ?>)</span>
                <a href="?logout=1" class="btn-logout">Salir</a>
            </div>
        </header>

        <div class="add-task">
            <input type="text" id="taskInput" placeholder="Nueva tarea...">
            <button onclick="addTask()">Agregar</button>
        </div>

        <ul id="taskList"></ul>
        
        <!-- Guardamos el rol en JS para condicionales en el frontend -->
        <script>const userRole = '<?= $_SESSION['role'] ?>';</script>
        <script src="app.js"></script>
    </div>
<?php endif; ?>

</body>
</html>