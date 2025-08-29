<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: superadmin_usuarios.php");
    exit();
}

$id = (int) $_GET['id'];

// Obtener datos del usuario
$stmt = $pdo->prepare("SELECT * FROM portaledi_usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    echo "<p>Usuario no encontrado.</p>";
    require_once '../includes/footer.php';
    exit();
}

// Obtener listado de depto
$deptos = $pdo->query("SELECT nombre FROM portaledi_depto ORDER BY nombre ASC")->fetchAll();
// Obtener listado de edificios
$edificios = $pdo->query("SELECT nombre FROM portaledi_edificios")->fetchAll();

// Procesar formulario
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $rut = trim($_POST['rut']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $depto_nombre = $_POST['depto_nombre'];
    $edificio_nombre = $_POST['edificio_nombre'];
    $rol = $_POST['rol'];

    if ($nombre && $email && $depto_nombre && $edificio_nombre) {
        // Actualizar usuario
        $stmt = $pdo->prepare("UPDATE portaledi_usuarios SET nombre = ?, rut = ?, email = ?, telefono = ?, depto_nombre = ?,edificio_nombre = ?, rol = ? WHERE id = ?");
        $stmt->execute([$nombre, $rut, $email, $telefono, $depto_nombre, $edificio_nombre, $rol, $id]);

        // Cambiar contraseña si se ingresó nueva
        if (!empty($_POST['password'])) {
            $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE portaledi_usuarios SET password = ? WHERE id = ?")->execute([$hash, $id]);
        }
        header("Location: superadmin_usuarios.php");
        exit();
    } else {
        $mensaje = "Todos los campos excepto la contraseña son obligatorios.";
    }
}
require_once '../includes/header.php';
?>

<h2>Editar Usuario</h2>

<?php if ($mensaje): ?>
    <p style="color:red"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>

    <label>Rut:</label>
    <input type="text" name="rut" value="<?= htmlspecialchars($usuario['rut']) ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

    <label>Teléfono:</label>
    <input type="text" name="telefono" value="<?= htmlspecialchars($usuario['telefono']) ?>" required>

    <label>Contraseña (dejar en blanco si no se cambia):</label>
    <input type="password" name="password">

    <label>Rol:</label>
    <select name="rol" required>
        <option value="">Seleccionar rol</option>
        <option value="superadmin" <?= $usuario['rol'] == 'superadmin' ? 'selected' : '' ?>>Superadministrador</option>
        <option value="admin" <?= $usuario['rol'] == 'admin' ? 'selected' : '' ?>>Administrador</option>
        <option value="residente" <?= $usuario['rol'] == 'residente' ? 'selected' : '' ?>>Residente</option>
        <option value="conserje" <?= $usuario['rol'] == 'conserje' ? 'selected' : '' ?>>Conserje</option>
    </select>


    <label>Edificio:</label>
    <select name="edificio_nombre" id="edificio-select" required>
        <option value="" selected>Seleccionar edificio</option>
        <?php foreach ($edificios as $edificio): ?>
            <option value="<?= $edificio['nombre'] ?>">
                <?= htmlspecialchars($edificio['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Depto:</label>
    <select name="depto_nombre" id="depto-select" required>
        <option value="">Seleccionar depto</option>
        <!-- Opciones se llenarán dinámicamente -->
    </select>

    <button type="submit" class="btn">Guardar Cambios</button>
    <a href="superadmin_usuarios.php" class="btn secondary">Cancelar</a>
</form>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const edificioSelect = document.getElementById('edificio-select');
        const deptoSelect = document.getElementById('depto-select');

        edificioSelect.addEventListener('change', function () {
            const edificioNombre = this.value;
            deptoSelect.innerHTML = '<option value="">Cargando...</option>';

            fetch('ajax_obtener_deptos.php?edificio_nombre=' + encodeURIComponent(edificioNombre))
                .then(response => response.json())
                .then(data => {
                    deptoSelect.innerHTML = '<option value="">Seleccionar depto</option>';
                    data.forEach(depto => {
                        const option = document.createElement('option');
                        option.value = depto.nombre;
                        option.textContent = depto.nombre;
                        deptoSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error al cargar departamentos:', error);
                    deptoSelect.innerHTML = '<option value="">Error al cargar</option>';
                });
        });
    });
</script>
<?php require_once '../includes/footer.php'; ?>