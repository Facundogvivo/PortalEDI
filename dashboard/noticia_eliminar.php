<?php
require_once '../includes/db/db.php';
session_start();

// Verificar acceso de superadministrador
session_start();
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    // Eliminar noticia
    $stmt = $pdo->prepare("DELETE FROM portaledi_noticias WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: superadmin_noticias.php");
require_once '../includes/header.php';

exit();
