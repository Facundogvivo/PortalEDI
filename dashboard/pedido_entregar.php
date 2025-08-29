<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// Verificar que se recibe un ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>ID de pedido no válido.</p>";
    exit();
}

$pedido_id = (int) $_GET['id'];

// Verificar que el pedido existe y no fue entregado aún
$stmt = $pdo->prepare("SELECT * FROM portaledi_pedidos WHERE id = ?");
$stmt->execute([$pedido_id]);
$pedido = $stmt->fetch();

if (!$pedido) {
    echo "<p>Pedido no encontrado.</p>";
    exit();
}

if ($pedido['entregado']) {
    echo "<p>Este pedido ya fue marcado como entregado.</p>";
    exit();
}

// Marcar como entregado
$stmt = $pdo->prepare("
    UPDATE portaledi_pedidos 
    SET entregado = 1 
    WHERE id = ?
");
$stmt->execute([$pedido_id]);

// Redirigir
header("Location: superadmin_pedidos.php");

require_once '../includes/header.php';
exit();
?>