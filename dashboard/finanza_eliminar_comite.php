<?php
require_once '../includes/db/db.php';
session_start();

if ($_SESSION['rol'] != 'comite' || empty($_SESSION['edificio_nombre'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'] ?? null;
$edificio = $_SESSION['edificio_nombre'];

// Verificar que el movimiento pertenece a su edificio
$stmt = $pdo->prepare("SELECT * FROM portaledi_finanzas WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$id, $edificio]);
$mov = $stmt->fetch();

if (!$mov) {
    echo "<p>❌ Movimiento no encontrado o no autorizado.</p>";
    require_once '../includes/footer.php';
    exit();
}

// Eliminar
$stmt = $pdo->prepare("DELETE FROM portaledi_finanzas WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$id, $edificio]);

header("Location: comite_finanzas.php");
require_once '../includes/header.php';
exit();
?>