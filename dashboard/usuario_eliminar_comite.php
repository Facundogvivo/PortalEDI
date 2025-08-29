<?php
require_once '../includes/db/db.php';
session_start();

// Validar rol comite
if ($_SESSION['rol'] !== 'comite') {
    header("Location: ../login.php");
    exit();
}

if (empty($_SESSION['edificio_nombre'])) {
    echo "<p>⚠️ Error: No se ha asignado un edificio al comité.</p>";
    exit();
}

$edificio_nombre = $_SESSION['edificio_nombre'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>⚠️ Error: Usuario inválido.</p>";
    exit();
}

$usuario_id = (int) $_GET['id'];

// Verificar que el usuario a eliminar pertenezca al edificio del comite
$stmt = $pdo->prepare("SELECT id FROM portaledi_usuarios WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$usuario_id, $edificio_nombre]);
$usuario = $stmt->fetch();

if (!$usuario) {
    echo "<p>⚠️ Error: Usuario no encontrado o fuera de tu edificio.</p>";
    exit();
}

// Eliminar usuario
$stmtDel = $pdo->prepare("DELETE FROM portaledi_usuarios WHERE id = ? AND edificio_nombre = ?");
$stmtDel->execute([$usuario_id, $edificio_nombre]);

header("Location: comite_usuarios.php");
require_once '../includes/header.php';
exit();
