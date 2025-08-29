<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida


// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// Validar ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: superadmin_deptos.php");
    exit();
}

$id = (int) $_GET['id'];

// Obtener datos actuales de la depto
$stmt = $pdo->prepare("SELECT * FROM portaledi_depto WHERE id = ?");
$stmt->execute([$id]);
$depto = $stmt->fetch();

if (!$depto) {
    echo "<p style='color:red'>Departamento no encontrada.</p>";
    echo "<p><a href='superadmin_deptos.php' class='btn'>Volver</a></p>";
    require_once '../includes/footer.php';
    exit();
}

$edificios = $pdo->query("SELECT nombre FROM portaledi_edificios ORDER BY nombre ASC")->fetchAll();
$mensaje = '';

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $edificio_nombre = trim($_POST['edificio_nombre']);

    if ($nombre && $edificio_nombre) {
        // Verificar duplicados (excepto si es el mismo)
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM portaledi_depto WHERE nombre = ? AND edificio_nombre = ?");
        $stmt->execute([$nombre, $edificio_nombre]);
        if ($stmt->fetchColumn() > 0) {
            $mensaje = "Ya existe otro departamento con ese nombre en este edificio.";
        } else {
            // Actualizar
            $stmt = $pdo->prepare("UPDATE portaledi_depto SET nombre = ? WHERE id = ?");
            $stmt->execute([$nombre, $id]);
            header("Location: superadmin_deptos.php");
            exit();

        }
    } else {
        $mensaje = "El nombre no puede estar vacío.";
    }
}
require_once '../includes/header.php';
?>
    <h2>Editar Departamento</h2>

    <?php if ($mensaje): ?>
        <p style="color:red"><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <form method="post" class="form">
        <label>Nuevo nombre:</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($depto['nombre']) ?>" required>

        <label>Edificio:</label>
        <select name="edificio_nombre" required>
            <option value="">Seleccionar edificio</option>
            <?php foreach ($edificios as $edificio): ?>
                <option value="<?= $edificio['nombre'] ?>" <?= $usuario['depto_nombre'] == $edificio['nombre'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($edificio['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Guardar Cambios</button>
        <a href="superadmin_deptos.php" class="btn secondary">Cancelar</a>
    </form>

    <?php require_once '../includes/footer.php'; ?>