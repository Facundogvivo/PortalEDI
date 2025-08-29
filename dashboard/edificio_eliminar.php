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
    header("Location: superadmin_edificios.php");
    exit();
}

$id = (int) $_GET['id'];

// Obtener nombre del edificio
$stmt = $pdo->prepare("SELECT nombre FROM portaledi_edificios WHERE id = ?");
$stmt->execute([$id]);
$edificio = $stmt->fetch();

if (!$edificio) {
    echo "<p style='color:red;'>Edificio no encontrado.</p>";
    echo "<a href='superadmin_edificios.php' class='btn'>Volver</a>";
    require_once '../includes/footer.php';
    exit();
}

$nombreEdificio = $edificio['nombre'];

// Verificar si hay deptos asociados
$stmt = $pdo->prepare("SELECT COUNT(*) FROM portaledi_depto WHERE edificio_nombre = ?");
$stmt->execute([$nombreEdificio]);
$totaldeptos = $stmt->fetchColumn();

if ($totaldeptos > 0) {
    require_once '../includes/header.php';
    echo "<p style='color:red;'>No se puede eliminar este edificio porque tiene departamentos asociados.</p>";
    echo "<a href='superadmin_edificios.php' class='btn'>Volver</a>";
    require_once '../includes/footer.php';
    exit();
}

// Eliminar edificio
$stmt = $pdo->prepare("DELETE FROM portaledi_edificios WHERE id = ?");
$stmt->execute([$id]);

header("Location: superadmin_edificios.php");
require_once '../includes/header.php';
exit();
