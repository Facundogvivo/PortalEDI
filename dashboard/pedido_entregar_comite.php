<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida

// Verificar acceso del comité
if ($_SESSION['rol'] !== 'comite') {
    header("Location: ../login.php");
    exit();
}

$edificio_nombre = $_SESSION['edificio_nombre'] ?? '';
$id = $_GET['id'] ?? null;

if (!$id || !$edificio_nombre) {
    echo "<p>⚠️ Información inválida.</p>";
    require_once '../includes/footer.php';
    exit();
}

// Verificar que el pedido pertenezca al edificio del comite
$stmt = $pdo->prepare("SELECT * FROM portaledi_pedidos WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$id, $edificio_nombre]);
$pedido = $stmt->fetch();

if (!$pedido) {
    echo "<p>⚠️ No tienes permisos para modificar este pedido.</p>";
    require_once '../includes/footer.php';
    exit();
}

// Marcar como entregado
$stmt = $pdo->prepare("UPDATE portaledi_pedidos SET entregado = 1 WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$id, $edificio_nombre]);

header("Location: comite_pedidos.php");
require_once '../includes/header.php';
exit();
