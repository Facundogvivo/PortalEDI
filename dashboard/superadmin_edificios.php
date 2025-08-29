<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// Obtener edificios desde la base de datos
$stmt = $pdo->query("SELECT * FROM portaledi_edificios ORDER BY nombre ASC");
$edificios = $stmt->fetchAll();
?>

<h2>Gestión de Edificios</h2>

<a href="edificio_nuevo.php" class="btn">➕ Agregar Edificio</a>
<div class="tabla-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($edificios as $edificio): ?>
                <tr>
                    <td data-label="Nombre"><?= htmlspecialchars($edificio['nombre']) ?></td>
                    <td data-label="Dirección"><?= htmlspecialchars($edificio['direccion']) ?></td>
                    <td data-label="Acciones">
                        <a href="edificio_editar.php?id=<?= $edificio['id'] ?>" class="btn small">✏️ Editar</a>
                        <a href="edificio_eliminar.php?id=<?= $edificio['id'] ?>" class="btn small danger"
                            onclick="return confirm('¿Eliminar este edificio? Asegúrese de que no tenga departamentos asociados.')">
                            🗑️ Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>