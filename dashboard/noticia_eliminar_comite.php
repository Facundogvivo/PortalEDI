<?php
require_once '../includes/db/db.php';
session_start();

if ($_SESSION['rol'] != 'comite') {
    header("Location: ../login.php");
    exit();
}

$edificio_nombre = $_SESSION['edificio_nombre'] ?? '';
$id = $_GET['id'] ?? null;

if (!$id) {
    // ID no especificado, redirigir
    header("Location: comite_noticias.php");
    exit();
}

// Verificar que la noticia pertenece al edificio del comite
$stmt = $pdo->prepare("SELECT * FROM portaledi_noticias WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$id, $edificio_nombre]);
$noticia = $stmt->fetch();

if (!$noticia) {
    echo "<p>⚠️ No tienes permisos para eliminar esta noticia o no existe.</p>";
    require_once '../includes/footer.php';
    exit();
}

// Eliminar la noticia
$stmt = $pdo->prepare("DELETE FROM portaledi_noticias WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$id, $edificio_nombre]);

header("Location: comite_noticias.php");
require_once '../includes/header.php';

exit();
