<?php
require_once '../includes/db/db.php';
session_start();

// Validar rol comité
if ($_SESSION['rol'] !== 'comite') {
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

// Validar que se recibió el id del usuario a editar
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>⚠️ Error: Usuario inválido.</p>";
    require_once '../includes/footer.php';
    exit();
}

$usuario_id = (int) $_GET['id'];

// Obtener datos del usuario para editar, asegurándonos que pertenece al edificio del comite
$stmt = $pdo->prepare("SELECT * FROM portaledi_usuarios WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$usuario_id, $edificio_nombre]);
$usuario = $stmt->fetch();

if (!$usuario) {
    echo "<p>⚠️ Error: Usuario no encontrado o fuera de tu edificio.</p>";
    require_once '../includes/footer.php';
    exit();
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $rut = trim($_POST['rut']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $rol = $_POST['rol'];
    $depto_nombre = $_POST['depto_nombre'];

    // Validar campos básicos
    if (!$nombre || !$email || !$rol || !$depto_nombre) {
        $mensaje = 'Todos los campos son obligatorios.';
    } else {
        // Actualizar usuario
        $sql = "UPDATE portaledi_usuarios SET nombre = ?, rut = ?, email = ?, telefono = ?, rol = ?, depto_nombre = ? WHERE id = ? AND edificio_nombre = ?";
        $stmtUpdate = $pdo->prepare($sql);
        $stmtUpdate->execute([$nombre, $rut, $email, $telefono, $rol, $depto_nombre, $usuario_id, $edificio_nombre]);

        // Actualizar password si se envió y no está vacío
        if (!empty($_POST['password'])) {
            $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmtPwd = $pdo->prepare("UPDATE portaledi_usuarios SET password = ? WHERE id = ? AND edificio_nombre = ?");
            $stmtPwd->execute([$passwordHash, $usuario_id, $edificio_nombre]);
        }

        header("Location: comite_usuarios.php");
        exit();
    }
}

// Obtener departamentos para el edificio del comite
$stmtDeptos = $pdo->prepare("SELECT nombre FROM portaledi_depto WHERE edificio_nombre = ? ORDER BY nombre ASC");
$stmtDeptos->execute([$edificio_nombre]);
$deptos = $stmtDeptos->fetchAll();

require_once '../includes/header.php';
?>

<h2>Editar Usuario - Edificio: <strong><?= htmlspecialchars($edificio_nombre) ?></strong></h2>

<?php if ($mensaje): ?>
    <p style="color: red;"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label>Nombre:</label>
    <input type="text" name="nombre" required value="<?= htmlspecialchars($usuario['nombre']) ?>">

    <label>Rut:</label>
    <input type="text" name="rut" required value="<?= htmlspecialchars($usuario['rut']) ?>">

    <label>Email:</label>
    <input type="email" name="email" required value="<?= htmlspecialchars($usuario['email']) ?>">

    <label>Teléfono:</label>
    <input type="text" name="telefono" required value="<?= htmlspecialchars($usuario['telefono']) ?>">

    <label>Contraseña: <small>(Dejar vacío para no cambiar)</small></label>
    <input type="password" name="password">

    <label>Rol:</label>
    <select name="rol" required>
        <option value="comite" <?= $usuario['rol'] === 'comite' ? 'selected' : '' ?>>Comité</option>
        <option value="residente" <?= $usuario['rol'] === 'residente' ? 'selected' : '' ?>>Residente</option>
        <option value="conserje" <?= $usuario['rol'] === 'conserje' ? 'selected' : '' ?>>Conserje</option>
    </select>

    <label>Departamento:</label>
    <select name="depto_nombre" required>
        <option value="">Seleccionar departamento</option>
        <?php foreach ($deptos as $depto): ?>
            <option value="<?= htmlspecialchars($depto['nombre']) ?>" <?= $usuario['depto_nombre'] === $depto['nombre'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($depto['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn">Guardar Cambios</button>
    <a href="comite_usuarios.php" class="btn secondary">Cancelar</a>
</form>

<?php require_once '../includes/footer.php'; ?>