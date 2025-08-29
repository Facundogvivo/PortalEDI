<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida


// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $direccion = trim($_POST['direccion']);

    if ($nombre) {
        // Verificar duplicados
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM portaledi_edificios WHERE nombre = ?");
        $stmt->execute([$nombre]);
        if ($stmt->fetchColumn() > 0) {
            $mensaje = "Ya existe un edificio con ese nombre.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO portaledi_edificios (nombre, direccion) VALUES (?, ?)");
            $stmt->execute([$nombre, $direccion]);
            header("Location: superadmin_edificios.php");
            exit();
        }
    } else {
        $mensaje = "El nombre es obligatorio.";
    }
}
require_once '../includes/header.php';
?>

<h2>Agregar Nuevo Edificio</h2>

<?php if ($mensaje): ?>
    <p style="color:red"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Dirección:</label>
    <input type="text" name="direccion" required>

    <br><br>
    <button type="submit" class="btn">Crear</button>
    <a href="superadmin_edificios.php" class="btn secondary">Cancelar</a>
</form>

<?php require_once '../includes/footer.php'; ?>