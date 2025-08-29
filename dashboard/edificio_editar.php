<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida


// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: superadmin_edificios.php");
    exit();
}

$id = (int) $_GET['id'];

// Obtener edificio actual
$stmt = $pdo->prepare("SELECT * FROM portaledi_edificios WHERE id = ?");
$stmt->execute([$id]);
$edificio = $stmt->fetch();

if (!$edificio) {
    echo "<p style='color:red'>Edificio no encontrado.</p>";
    echo "<p><a href='superadmin_edificios.php' class='btn'>Volver</a></p>";
    require_once '../includes/footer.php';
    exit();
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $direccion = trim($_POST['direccion']);

    if ($nombre) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM portaledi_edificios WHERE nombre = ? AND id != ?");
        $stmt->execute([$nombre, $id]);
        if ($stmt->fetchColumn() > 0) {
            $mensaje = "Ya existe otro edificio con ese nombre.";
        } else {
            $stmt = $pdo->prepare("UPDATE portaledi_edificios SET nombre = ?, direccion = ? WHERE id = ?");
            $stmt->execute([$nombre, $direccion, $id]);
            header("Location: superadmin_edificios.php");
            exit();
        }
    } else {
        $mensaje = "El nombre es obligatorio.";
    }
}
require_once '../includes/header.php';
?>

<h2>Editar Edificio</h2>

<?php if ($mensaje): ?>
    <p style="color:red"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($edificio['nombre']) ?>" required>

    <label>Dirección:</label>
    <input type="text" name="direccion" value="<?= htmlspecialchars($edificio['direccion']) ?>">

    <br><br>
    <button type="submit" class="btn">Guardar Cambios</button>
    <a href="superadmin_edificios.php" class="btn secondary">Cancelar</a>
</form>

<?php require_once '../includes/footer.php'; ?>