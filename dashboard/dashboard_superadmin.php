<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}
?>

<h2>Panel del Superadministrador</h2>
<p>Acceso completo al sistema de gestión del condominio.</p>

<section class="dashboard-section">
    <a href="superadmin_usuarios.php" class="btn">👥 Gestión de Usuarios</a>
    <a href="superadmin_deptos.php" class="btn">🏘️ Gestión de Departamentos</a>
    <a href="superadmin_edificios.php" class="btn">🏢 Gestión de Edificios</a>
    <a href="superadmin_noticias.php" class="btn">📰 Publicar Noticias</a>
    <a href="superadmin_finanzas.php" class="btn">💼 Gastos e Ingresos</a>
    <a href="superadmin_pedidos.php" class="btn">📦 Entregas y Pedidos</a>
    <a href="superadmin_visitas.php" class="btn">📰 Registro de visitas</a>
</section>
<?php
// Contador de pedidos pendientes
$stmt = $pdo->query("SELECT COUNT(*) AS pendientes FROM portaledi_pedidos WHERE entregado = 0");
$resumen = $stmt->fetch();
$pendientes = $resumen['pendientes'];
?>

<div class="card-pedidos">
    <h3>📦 Pedidos Pendientes</h3>
    <p style="font-size: 2rem; font-weight: bold; color: #d35400;">
        <?= $pendientes ?>
    </p>
    <a href="superadmin_pedidos.php" class="btn secondary">Ver detalles</a>
</div>

<?php require_once '../includes/footer.php'; ?>