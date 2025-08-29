<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida


// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// Validar que se haya pasado un ID numérico
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: superadmin_usuarios.php");
    exit();
}

$id = (int) $_GET['id'];

// Impedir que el administrador se elimine a sí mismo
if ($id === (int) $_SESSION['user_id']) {
    echo "<p style='color:red;'>No puedes eliminar tu propio usuario.</p>";
    echo "<p><a href='superadmin_usuarios.php' class='btn'>Volver</a></p>";
    require_once '../includes/footer.php';
    exit();
}

// Impedir eliminación del admin principal (ID 1, por ejemplo)
if ($id === 1) {
    echo "<p style='color:red;'>No se puede eliminar al administrador principal del sistema.</p>";
    echo "<p><a href='superadmin_usuarios.php' class='btn'>Volver</a></p>";
    require_once '../includes/footer.php';
    exit();
}

// Verificar que el usuario exista
$stmt = $pdo->prepare("SELECT id FROM portaledi_usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    echo "<p style='color:red;'>Usuario no encontrado.</p>";
    echo "<p><a href='superadmin_usuarios.php' class='btn'>Volver</a></p>";
    require_once '../includes/footer.php';
    exit();
}

// Eliminar usuario
$stmt = $pdo->prepare("DELETE FROM portaledi_usuarios WHERE id = ?");
$stmt->execute([$id]);

header("Location: superadmin_usuarios.php");

require_once '../includes/header.php';
exit();