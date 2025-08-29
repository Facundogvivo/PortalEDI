<?php
require_once '../includes/db/db.php';
session_start();

// Validar acceso permitido
$rol = $_SESSION['rol'] ?? null;
$email = $_SESSION['email'] ?? null;
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

if (!in_array($rol, ['residente', 'superadmin', 'comite'])) {
    header("Location: ../login.php");
    exit();
}

if (!$email || !$id) {
    die("Error: Datos incompletos. Email: " . ($email ?: 'no definido') . ", ID: " . ($id ?: 'no definido'));
}

// Obtener edificio del usuario
$stmt = $pdo->prepare("SELECT edificio_nombre FROM portaledi_usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();
$edificio_nombre = $usuario['edificio_nombre'] ?? null;

if (!$edificio_nombre) {
    die("Error: Edificio no encontrado.");
}

// Verificar si la visita pertenece al edificio
$stmt = $pdo->prepare("SELECT * FROM portaledi_visitas WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$id, $edificio_nombre]);
$visita = $stmt->fetch();

if (!$visita) {
    die("No autorizado.");
}

// Marcar como "se fue"
$stmt = $pdo->prepare("UPDATE portaledi_visitas SET se_fue = 1 WHERE id = ?");
$stmt->execute([$id]);

header("Location: dashboard.php");
exit();
