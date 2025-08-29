<?php
require_once '../includes/db/db.php';
session_start();


if ($_SESSION['rol'] != 'conserje') {
    header("Location: ../login.php");
    exit();
}

$email = $_SESSION['email'] ?? null;
$id = $_GET['id'] ?? null;

if (!$email || !$id) {
    die("Error: Datos incompletos.");
}

// Obtener el edificio del conserje
$stmt = $pdo->prepare("SELECT edificio_nombre FROM portaledi_usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();
$edificio_nombre = $usuario['edificio_nombre'] ?? null;

if (!$edificio_nombre) {
    die("Error: Edificio no encontrado.");
}

// Verificar que la visita pertenece al edificio del conserje
$stmt = $pdo->prepare("SELECT * FROM portaledi_visitas WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$id, $edificio_nombre]);
$visita = $stmt->fetch();

if (!$visita) {
    die("No autorizado.");
}

// Marcar como "se fue"
$stmt = $pdo->prepare("UPDATE portaledi_visitas SET se_fue = 1 WHERE id = ?");
$stmt->execute([$id]);

header("Location: visitas_conserje.php");
require_once '../includes/header.php';
exit();
