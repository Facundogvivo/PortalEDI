<?php

require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar que sea comité
if ($_SESSION['rol'] !== 'comite') {
    header("Location: ../login.php");
    exit();
}

// Verificar que el comité tenga edificio asignado en sesión
if (empty($_SESSION['edificio_nombre'])) {
    echo "<p>⚠️ Error: No se ha asignado un edificio al comité.</p>";
    require_once '../includes/footer.php';
    exit();
}

$edificio_nombre = $_SESSION['edificio_nombre'];

// Obtener usuarios que pertenezcan al mismo edificio y mostrar el nombre del departamento (depto_nombre)
$stmt = $pdo->prepare("
    SELECT 
        u.id, 
        u.nombre, 
        u.email, 
        u.rol, 
        d.nombre AS depto_nombre,
        u.edificio_nombre
    FROM portaledi_usuarios u
    LEFT JOIN portaledi_depto d 
        ON u.depto_nombre = d.nombre AND u.edificio_nombre = d.edificio_nombre
    WHERE u.edificio_nombre = ?
    ORDER BY u.id DESC
");

$stmt->execute([$edificio_nombre]);
$usuarios = $stmt->fetchAll();
?>

<h2>Gestión de Usuarios<br><br>Edificio: <strong><?= htmlspecialchars($edificio_nombre) ?></strong></h2>
<a href="usuario_nuevo_comite.php" class="btn">➕ Crear Nuevo Usuario</a>

<div class="tabla-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Rut</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Departamento</th>
                <th>Edificio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($usuarios)): ?>
                <tr>
                    <td colspan="5">No hay usuarios registrados en este edificio.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td data-label="Nombre"><?= htmlspecialchars($usuario['nombre']) ?></td>
                        <td data-label="Rut"><?= htmlspecialchars($usuario['rut']) ?></td>
                        <td data-label="Email"><?= htmlspecialchars($usuario['email']) ?></td>
                        <td data-label="Telefono"><?= htmlspecialchars($usuario['telefono']) ?></td>
                        <td data-label="Departamento"><?= htmlspecialchars($usuario['depto_nombre'] ?? '—') ?></td>
                        <td data-label="Edificio"><?= htmlspecialchars($usuario['edificio_nombre']) ?></td>
                        <td data-label="Acciones">
                            <a href="usuario_editar_comite.php?id=<?= $usuario['id'] ?>" class="btn small">✏️ Editar</a>
                            <a href="usuario_eliminar_comite.php?id=<?= $usuario['id'] ?>" class="btn small danger"
                                onclick="return confirm('¿Eliminar este usuario?')">🗑️ Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>