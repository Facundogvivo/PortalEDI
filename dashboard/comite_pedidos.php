<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar acceso del comité
if ($_SESSION['rol'] !== 'comite') {
    header("Location: ../login.php");
    exit();
}

// Obtener nombre del edificio del admin
$edificio_nombre = $_SESSION['edificio_nombre'] ?? '';

if (!$edificio_nombre) {
    echo "<p>⚠️ No se ha asignado un edificio al comité.</p>";
    require_once '../includes/footer.php';
    exit();
}

// Obtener pedidos del edificio correspondiente
$stmt = $pdo->prepare("
    SELECT p.*, c.nombre AS depto_nombre 
    FROM portaledi_pedidos p
    JOIN portaledi_depto c 
        ON p.depto_nombre = c.nombre AND p.edificio_nombre = c.edificio_nombre
    WHERE p.edificio_nombre = ?
    ORDER BY p.creado_en DESC
");
$stmt->execute([$edificio_nombre]);
$pedidos = $stmt->fetchAll();

?>

<h2>📦 Pedidos del Edificio <strong><?= htmlspecialchars($edificio_nombre) ?></strong></h2>

<a href="pedido_nuevo_comite.php" class="btn">➕ Registrar nuevo pedido</a>

<div class="tabla-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Departamento</th>
                <th>Descripción</th>
                <th>Fecha de llegada</th>
                <th>Estado</th>
                <th>Acciones</th>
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
                            <?= $p['entregado'] ? '✅ Entregado' : '🕒 Pendiente' ?>
                        </td>
                        <td data-label="Acciones">
                            <?php if (!$p['entregado']): ?>
                                <a href="pedido_entregar_comite.php?id=<?= $p['id'] ?>" class="btn secondary">Marcar como
                                    entregado</a>
                            <?php else: ?>
                                <small></small>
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