<?php
session_start();
require_once '../db/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM portaledi_usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rut'] = $usuario['rut'];
        $_SESSION['email'] = $usuario['email'];
        $_SESSION['telefono'] = $usuario['telefono'];
        $_SESSION['rol'] = $usuario['rol'];
        $_SESSION['depto_nombre'] = $usuario['depto_nombre'];
        $_SESSION['edificio_nombre'] = $usuario['edificio_nombre'];

        // 🔍 Obtener nombre del edificio si no está directamente en usuarios
        if (!empty($usuario['edificio_id'])) {
            $stmt2 = $pdo->prepare("SELECT nombre FROM portaledi_edificios WHERE id = ?");
            $stmt2->execute([$usuario['edificio_nombre']]);
            $edificio = $stmt2->fetch();
            $_SESSION['edificio_nombre'] = $edificio['nombre'] ?? null;
        } else {
            $_SESSION['edificio_nombre'] = $usuario['edificio_nombre'] ?? null; // Por si está directamente en la tabla
        }

        // Redirección según rol
        switch ($usuario['rol']) {
            case 'superadmin':
                header("Location: ../../dashboard/dashboard_superadmin.php");
                break;
            case 'comite':
                header("Location: ../../dashboard/dashboard_comite.php");
                break;
            case 'conserje':
                header("Location: ../../dashboard/dashboard_conserje.php");
                break;
            case 'residente':
            default:
                header("Location: ../../dashboard/dashboard.php");
                break;
        }
        exit();
    } else {
        $error = "Correo o contraseña incorrectos.";
    }
}
?>