<?php
require_once '../db/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmar = $_POST['confirmar'];
    $rol = $_POST['rol'];

    // Validaciones
    if (empty($nombre) || empty($email) || empty($password) || empty($confirmar) || empty($rol)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Correo inválido.";
    } elseif ($password !== $confirmar) {
        $error = "Las contraseñas no coinciden.";
    } else {
        // Verificar que el email no esté registrado
        $stmt = $pdo->prepare("SELECT id FROM portaledi_usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Este correo ya está registrado.";
        } else {
            // Registrar usuario
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO portaledi_usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombre, $email, $hash, $rol]);

            // Iniciar sesión automáticamente
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['nombre'] = $nombre;

            header("Location: ../../login.php");
            exit();
        }
    }
}