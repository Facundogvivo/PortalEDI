<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida


// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// Obtener listado de usuarios
$stmt = $pdo->query("SELECT portaledi_usuarios.id, portaledi_usuarios.nombre, portaledi_usuarios.rut,portaledi_usuarios.email,portaledi_usuarios.telefono, portaledi_usuarios.rol, portaledi_usuarios.depto_nombre, portaledi_usuarios.edificio_nombre 
                     FROM portaledi_usuarios
                     ORDER BY portaledi_usuarios.nombre DESC");
$usuarios = $stmt->fetchAll();
require_once '../includes/header.php';
?>

<h2>Gestión de Usuarios</h2>
<a href="usuario_nuevo.php" class="btn">➕ Crear Nuevo Usuario</a>
<div class="tabla-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Rut</th>
                <th>Email</th>
                <th>Telefono</th>
                <th>Rol</th>
                <th>Departamento</th>
                <th>Edificio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td data-label="Nombre"><?= htmlspecialchars($usuario['nombre']) ?></td>
                    <td data-label="Rut"><?= htmlspecialchars($usuario['rut']) ?></td>
                    <td data-label="Email"><?= htmlspecialchars($usuario['email']) ?></td>
                    <td data-label="Telefono"><?= htmlspecialchars($usuario['telefono']) ?></td>
                    <td data-label="Rol"><?= htmlspecialchars($usuario['rol']) ?></td>
                    <td data-label="Departamento"><?= htmlspecialchars($usuario['depto_nombre'] ?? '—') ?></td>
                    <td data-label="Edificio"><?= htmlspecialchars($usuario['edificio_nombre'] ?? '—') ?></td>
                    <td data-label="Acciones">
                        <a href="usuario_editar.php?id=<?= $usuario['id'] ?>" class="btn small">✏️ Editar</a>
                        <a href="usuario_eliminar.php?id=<?= $usuario['id'] ?>" class="btn small danger"
                            onclick="return confirm('¿Eliminar este usuario?')">🗑️ Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>