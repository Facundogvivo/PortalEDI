<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// Obtener pedidos
$stmt = $pdo->query("
    SELECT p.*, c.nombre AS depto_nombre 
    FROM portaledi_pedidos p
    JOIN portaledi_depto c ON p.depto_nombre = c.nombre
    ORDER BY p.creado_en DESC
");
$pedidos = $stmt->fetchAll();
?>

<h2>📦 Gestión de Pedidos</h2>

<a href="pedido_nuevo.php" class="btn">➕ Registrar nuevo pedido</a>

<div class="tabla-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Edificio</th>
                <th>Departamento</th>
                <th>Descripción</th>
                <th>Fecha de llegada</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pedidos as $p): ?>
                <tr>
                    <td data-label="Edificio"><?= htmlspecialchars($p['edificio_nombre']) ?></td>
                    <td data-label="Departamento"><?= htmlspecialchars($p['depto_nombre']) ?></td>
                    <td data-label="Descripción"><?= htmlspecialchars($p['descripcion']) ?></td>
                    <td data-label="Fecha"><?= date('d/m/Y H:i', strtotime($p['creado_en'])) ?></td>
                    <td data-label="Estado">
                        <?= $p['entregado'] ? '✅ Entregado' : '🕒 Pendiente' ?>
                    </td>
                    <td data-label="Acciones">
                        <?php if (!$p['entregado']): ?>
                            <a href="pedido_entregar.php?id=<?= $p['id'] ?>" class="btn secondary">Marcar como entregado</a>
                        <?php else: ?>
                            <small></small>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>