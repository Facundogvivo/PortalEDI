<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// Obtener deptos desde la base de datos
$deptos = $pdo->query("SELECT * FROM portaledi_depto ORDER BY edificio_nombre ASC, nombre ASC")->fetchAll();
?>
<h2>Gestión de Departamentos</h2>

<a href="depto_nuevo.php" class="btn">➕ Agregar Departamento</a>
<div class="tabla-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Departamento</th>
                <th>Edificio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($deptos as $depto): ?>
                <tr>
                    <td data-label="Departamento"><?= htmlspecialchars($depto['nombre']) ?></td>
                    <td data-label="Edificio"><?= htmlspecialchars($depto['edificio_nombre']) ?></td>
                    <td data-label="Acciones">
                        <a href="depto_editar.php?id=<?= $depto['id'] ?>" class="btn small">✏️ Editar</a>
                        <a href="depto_eliminar.php?id=<?= $depto['id'] ?>" class="btn small danger"
                            onclick="return confirm('¿Eliminar este departamento? Asegúrese de que no tenga usuarios asignados.')">
                            🗑️ Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once '../includes/footer.php'; ?>