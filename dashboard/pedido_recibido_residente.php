<?php
require_once '../includes/db/db.php';
session_start();

$rol = $_SESSION['rol'] ?? null;

// Verificar acceso como residente, superadmin o comite
if (!in_array($rol, ['residente', 'superadmin', 'comite'])) {
    header("Location: ../login.php");
    exit();
}

$email = $_SESSION['email'] ?? null;
$id = $_GET['id'] ?? null;

if (!$email || !$id) {
    echo "<p>⚠️ Datos incompletos.</p>";
    exit();
}

// Obtener el departamento del residente
$stmt = $pdo->prepare("SELECT depto_nombre FROM portaledi_usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

$depto_nombre = $usuario['depto_nombre'] ?? null;

if (!$depto_nombre) {
    echo "<p>⚠️ No se pudo obtener tu departamento.</p>";
    exit();
}

// Verificar que el pedido corresponda al departamento del residente
$stmt = $pdo->prepare("SELECT * FROM portaledi_pedidos WHERE id = ? AND depto_nombre = ?");
$stmt->execute([$id, $depto_nombre]);
$pedido = $stmt->fetch();

if (!$pedido) {
    echo "<p>⚠️ No autorizado: el pedido no corresponde a tu departamento.</p>";
    exit();
}

// Marcar como entregado
$stmt = $pdo->prepare("UPDATE portaledi_pedidos SET entregado = 1 WHERE id = ?");
$stmt->execute([$id]);

header("Location: dashboard.php");
exit();
