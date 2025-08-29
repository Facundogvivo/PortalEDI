<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar que sea comité
if ($_SESSION['rol'] != 'comite') {
    header("Location: ../login.php");
    exit();
}

// Verificar edificio asignado en sesión
if (empty($_SESSION['edificio_nombre'])) {
    echo "<p>⚠️ Error: No se ha asignado un edificio al comité.</p>";
    require_once '../includes/footer.php';
    exit();
}

$edificio_nombre = $_SESSION['edificio_nombre'];

// Consultar movimientos del edificio
$stmt = $pdo->prepare("SELECT * FROM portaledi_finanzas WHERE edificio_nombre = ? ORDER BY fecha DESC, id DESC");
$stmt->execute([$edificio_nombre]);
$movimientos = $stmt->fetchAll();

// Cálculo de totales
$totalIngresos = 0;
$totalGastos = 0;

foreach ($movimientos as $mov) {
    if ($mov['tipo'] === 'ingreso') {
        $totalIngresos += $mov['monto'];
    } else {
        $totalGastos += $mov['monto'];
    }
}

$balance = $totalIngresos - $totalGastos;
?>

<h2>Finanzas del Edificio<br><br>Edificio: <strong><?= htmlspecialchars($edificio_nombre) ?></strong></h2>

<a href="finanza_nueva_comite.php" class="btn">➕ Agregar Movimiento</a>

<?php if (empty($movimientos)): ?>
    <p>No hay movimientos registrados aún.</p>
<?php else: ?>
    <div class="tabla-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Monto</th>
                    <th>Descripción</th>
                    <th>Departamento</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movimientos as $mov): ?>
                    <tr>
                        <td data-label="Fecha"><?= htmlspecialchars($mov['fecha']) ?></td>
                        <td data-label="Tipo"><?= ucfirst($mov['tipo']) ?></td>
                        <td data-label="Monto" style="color:<?= $mov['tipo'] === 'ingreso' ? 'green' : 'red' ?>">
                            $<?= number_format($mov['monto'], 0, ',', '.') ?>
                        </td>
                        <td data-label="Descripción"><?= htmlspecialchars($mov['descripcion']) ?></td>
                        <td data-label="Departamento"><?= htmlspecialchars($mov['depto_nombre']) ?></td>
                        <td data-label="Acciones">
                            <a href="finanza_editar_comite.php?id=<?= $mov['id'] ?>" class="btn small">✏️ Editar</a>
                            <a href="finanza_eliminar_comite.php?id=<?= $mov['id'] ?>" class="btn small danger"
                                onclick="return confirm('¿Eliminar este movimiento?')">🗑️ Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div class="resumen-finanzas">
    <p><strong>Total Ingresos:</strong> <span
            style="color:green;">$<?= number_format($totalIngresos, 0, ',', '.') ?></span></p>
    <p><strong>Total Gastos:</strong> <span style="color:red;">$<?= number_format($totalGastos, 0, ',', '.') ?></span>
    </p>
    <p><strong>Balance Actual:</strong>
        <span style="color:<?= $balance >= 0 ? 'green' : 'red' ?>;">
            $<?= number_format($balance, 0, ',', '.') ?>
        </span>
    </p>
</div>

<?php require_once '../includes/footer.php'; ?>