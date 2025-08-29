<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

if ($_SESSION['rol'] != 'conserje') {
    header("Location: ../login.php");
    exit();
}

$email = $_SESSION['email'] ?? null;
if (!$email) {
    echo "<p>⚠️ Error: No se encuentra el email en la sesión.</p>";
    exit();
}

$stmt = $pdo->prepare("SELECT edificio_nombre FROM portaledi_usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if (!$usuario || empty($usuario['edificio_nombre'])) {
    echo "<p>⚠️ Error: No se encontró el edificio asignado al usuario.</p>";
    exit();
}

$edificio_nombre = $usuario['edificio_nombre'];

// Obtener pedidos pendientes y entregados
$stmt = $pdo->prepare("SELECT * FROM portaledi_pedidos WHERE edificio_nombre = ? ORDER BY creado_en DESC");
$stmt->execute([$edificio_nombre]);
$pedidos = $stmt->fetchAll();
?>

<h2>📦 Pedidos del Edificio <strong><?= htmlspecialchars($edificio_nombre) ?></strong></h2>

<a href="pedido_nuevo_conserje.php" class="btn">➕ Registrar nuevo pedido</a>
<div class="tabla-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Departamento</th>
                <th>Descripción</th>
                <th>Fecha de llegada</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($pedidos) > 0): ?>
                <?php foreach ($pedidos as $p): ?>
                    <tr>
                        <td data-label="Departamento"><?= htmlspecialchars($p['depto_nombre']) ?></td>
                        <td data-label="Descripción"><?= htmlspecialchars($p['descripcion']) ?></td>
                        <td data-label="Fecha"><?= date('d/m/Y H:i', strtotime($p['creado_en'])) ?></td>
                        <td data-label="Estado">
                            <?php if (!$p['entregado']): ?>
                                <a href="pedido_entregar_conserje.php?id=<?= $p['id'] ?>" class="btn secondary">Marcar como
                                    entregado</a>
                            <?php else: ?>
                                <small><?= $p['entregado'] ? '✅ Entregado' : '🕒 Pendiente' ?></small>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No hay pedidos registrados para este edificio.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>