<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida


// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// Validar parámetro ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: superadmin_deptos.php");
    exit();
}

$id = (int) $_GET['id'];

// Verificar si el depto existe
$stmt = $pdo->prepare("SELECT * FROM portaledi_depto WHERE id = ?");
$stmt->execute([$id]);
$depto = $stmt->fetch();

if (!$depto) {
    echo "<p style='color:red;'>Departamento no encontrado.</p>";
    echo "<a href='superadmin_deptos.php' class='btn'>Volver</a>";
    require_once '../includes/footer.php';
    exit();
}

// Verificar si hay usuarios asignados al depto
$stmt = $pdo->prepare("SELECT COUNT(*) FROM portaledi_usuarios WHERE depto_nombre = ?");
$stmt->execute([$id]);
$totalUsuarios = $stmt->fetchColumn();

if ($totalUsuarios > 0) {
    echo "<p style='color:red;'>No se puede eliminar este departamento porque tiene usuarios asignados.</p>";
    echo "<a href='superadmin_deptos.php' class='btn'>Volver</a>";
    require_once '../includes/footer.php';
    exit();
}

// Eliminar depto
$stmt = $pdo->prepare("DELETE FROM portaledi_depto WHERE id = ?");
$stmt->execute([$id]);

header("Location: superadmin_deptos.php");

require_once '../includes/header.php';
exit();
?>