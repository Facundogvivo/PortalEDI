<?php
require_once '../includes/db/db.php';
session_start();

// Verificar acceso del conserje
if ($_SESSION['rol'] !== 'conserje') {
    header("Location: ../login.php");
    exit();
}

$email = $_SESSION['email'] ?? null;
if (!$email) {
    echo "<p>⚠️ Error: No se encuentra el email en la sesión.</p>";
    require_once '../includes/footer.php';
    exit();
}

// Obtener edificio asignado al conserje
$stmt = $pdo->prepare("SELECT edificio_nombre FROM portaledi_usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if (!$usuario || empty($usuario['edificio_nombre'])) {
    echo "<p>⚠️ Error: No se encontró el edificio asignado al usuario.</p>";
    require_once '../includes/footer.php';
    exit();
}

$edificio_nombre = $usuario['edificio_nombre'];

// Obtener departamentos del edificio
$stmt = $pdo->prepare("SELECT nombre FROM portaledi_depto WHERE edificio_nombre = ?");
$stmt->execute([$edificio_nombre]);
$departamentos = $stmt->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_visitante = trim($_POST['nombre_visitante']);
    $rut_visitante = trim($_POST['rut_visitante']);
    $depto_nombre = trim($_POST['depto_nombre']);

    if ($nombre_visitante && $depto_nombre) {
        $stmt = $pdo->prepare("INSERT INTO portaledi_visitas (nombre_visitante,rut_visitante, depto_nombre, edificio_nombre, fecha_hora) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$nombre_visitante, $rut_visitante, $depto_nombre, $edificio_nombre]);
        header("Location: visitas_conserje.php");
        exit();
    } else {
        $error = "Todos los campos son obligatorios.";
    }
}
require_once '../includes/header.php';
?>

<h2>➕ Registrar Nueva Visita</h2>
<p><strong>Edificio:</strong> <?= htmlspecialchars($edificio_nombre) ?></p>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label for="nombre_visitante">Nombre del Visitante:</label>
    <input type="text" name="nombre_visitante" required>

    <label for="rut_visitante">Rut:</label>
    <input type="text" name="rut_visitante" required>

    <label for="depto_nombre">Departamento destino:</label>
    <select name="depto_nombre" required>
        <option value="">Seleccionar departamento</option>
        <?php foreach ($departamentos as $depto): ?>
            <option value="<?= htmlspecialchars($depto['nombre']) ?>"><?= htmlspecialchars($depto['nombre']) ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn">Registrar visita</button>
    <a href="visitas_conserje.php" class="btn secondary">Cancelar</a>
</form>

<?php require_once '../includes/footer.php'; ?>