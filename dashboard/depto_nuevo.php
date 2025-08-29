<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida

// Verificar acceso de superadministrador
if ($_SESSION['rol'] !== 'superadmin') {
    header("Location: ../login.php");
    exit();
}

$mensaje = '';

// Obtener lista de edificios (nombres)
$edificios = $pdo->query("SELECT nombre FROM portaledi_edificios ORDER BY nombre ASC")->fetchAll(PDO::FETCH_COLUMN);

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $edificio_nombre = trim($_POST['edificio_nombre']);

    if ($nombre && $edificio_nombre) {
        // Verificar si ya existe
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM portaledi_depto WHERE nombre = ? AND edificio_nombre = ?");
        $stmt->execute([$nombre, $edificio_nombre]);
        if ($stmt->fetchColumn() > 0) {
            $mensaje = "Ya existe un departamento con ese nombre en ese edificio.";
        } else {
            // Insertar nuevo departamento
            $stmt = $pdo->prepare("INSERT INTO portaledi_depto (nombre, edificio_nombre) VALUES (?, ?)");
            $stmt->execute([$nombre, $edificio_nombre]);
            header("Location: superadmin_deptos.php");
            exit();
        }
    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
}

require_once '../includes/header.php';
?>

<h2>Agregar Nuevo Departamento</h2>

<?php if ($mensaje): ?>
    <p style="color:red"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label>Departamento:</label>
    <input type="text" name="nombre" required>

    <label>Edificio:</label>
    <select name="edificio_nombre" required>
        <option value="">Seleccionar edificio</option>
        <?php foreach ($edificios as $nombreEdificio): ?>
            <option value="<?= htmlspecialchars($nombreEdificio) ?>">
                <?= htmlspecialchars($nombreEdificio) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>
    <button type="submit" class="btn">Crear</button>
    <a href="superadmin_deptos.php" class="btn secondary">Cancelar</a>
</form>

<?php require_once '../includes/footer.php'; ?>