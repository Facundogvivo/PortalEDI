<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar acceso de conserje
if ($_SESSION['rol'] != 'conserje') {
    header("Location: ../login.php");
    exit();
}

// Verificar que el email esté en la sesión
$email = $_SESSION['email'] ?? null;
if (!$email) {
    echo "<p>⚠️ Error: No se encuentra el email en la sesión.</p>";
    exit();
}

// Obtener el nombre del edificio del conserje por su email
$stmt = $pdo->prepare("SELECT edificio_nombre FROM portaledi_usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if (!$usuario || empty($usuario['edificio_nombre'])) {
    echo "<p>⚠️ Error: No se encontró el edificio asignado al usuario.</p>";
    exit();
}

$edificio_nombre = $usuario['edificio_nombre'];
?>

<h2>Panel del Conserje</h2>
<p>Gestión restringida al edificio:<br><br><strong><?= htmlspecialchars($edificio_nombre) ?></strong></p>

<section class="dashboard-section">
    <a href="visitas_conserje.php" class="btn">📰 Registro de visitas</a>
    <a href="pedidos_conserje.php" class="btn">📦 Entregas y Pedidos</a>
</section>

<?php
// Contador de pedidos pendientes solo para su edificio
$stmt = $pdo->prepare("SELECT COUNT(*) AS pendientes FROM portaledi_pedidos WHERE entregado = 0 AND edificio_nombre = ?");
$stmt->execute([$edificio_nombre]);
$resumen = $stmt->fetch();
$pendientes = $resumen['pendientes'] ?? 0;
?>

<div class="card-pedidos">
    <h3>📦 Pedidos Pendientes</h3>
    <p style="font-size: 2rem; font-weight: bold; color: #d35400;">
        <?= $pendientes ?>
    </p>
    <a href="pedidos_conserje.php" class="btn secondary">Ver detalles</a>
</div>

<?php require_once '../includes/footer.php'; ?>