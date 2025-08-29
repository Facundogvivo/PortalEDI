<?php
require_once '../includes/db/db.php';
session_start();

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// Validar ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: superadmin_finanzas.php");
    exit();
}

$id = (int) $_GET['id'];

// Verificar que el movimiento exista
$stmt = $pdo->prepare("SELECT * FROM portaledi_finanzas WHERE id = ?");
$stmt->execute([$id]);
$movimiento = $stmt->fetch();

if (!$movimiento) {
    echo "<p style='color:red'>Movimiento no encontrado.</p>";
    echo "<a href='superadmin_finanzas.php' class='btn'>Volver</a>";
    require_once '../includes/footer.php';
    exit();
}

// Eliminar el movimiento
$stmt = $pdo->prepare("DELETE FROM portaledi_finanzas WHERE id = ?");
$stmt->execute([$id]);
// Redirigir
header("Location: superadmin_finanzas.php");
require_once '../includes/header.php';
exit();
?>