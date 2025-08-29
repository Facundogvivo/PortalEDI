<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida

// Verificar acceso de conserje
if ($_SESSION['rol'] !== 'conserje') {
    header("Location: ../login.php");
    exit();
}

// Verificar que el email esté en sesión
$email = $_SESSION['email'] ?? '';
if (!$email) {
    echo "<p>⚠️ No se encuentra el email en la sesión.</p>";
    require_once '../includes/footer.php';
    exit();
}

// Obtener edificio asignado
$stmt = $pdo->prepare("SELECT edificio_nombre FROM portaledi_usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if (!$usuario || empty($usuario['edificio_nombre'])) {
    echo "<p>⚠️ No se encontró el edificio asignado al usuario.</p>";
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
    $depto_nombre = trim($_POST['depto_nombre']);
    $descripcion = trim($_POST['descripcion']);

    if ($depto_nombre && $descripcion) {
        $stmt = $pdo->prepare("INSERT INTO portaledi_pedidos (depto_nombre, descripcion, edificio_nombre, creado_en, entregado) VALUES (?, ?, ?, NOW(), 0)");
        $stmt->execute([$depto_nombre, $descripcion, $edificio_nombre]);
        header("Location: pedidos_conserje.php");
        exit();
    } else {
        $error = "Todos los campos son obligatorios.";
    }
}
require_once '../includes/header.php';
?>

<h2>📦 Registrar Nuevo Pedido<br><br>Edificio: <strong><?= htmlspecialchars($edificio_nombre) ?></strong></h2>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label for="depto_nombre">Departamento:</label>
    <select name="depto_nombre" required>
        <option value="">Seleccionar departamento</option>
        <?php foreach ($departamentos as $depto): ?>
            <option value="<?= htmlspecialchars($depto['nombre']) ?>"><?= htmlspecialchars($depto['nombre']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="descripcion">Descripción del pedido:</label>
    <textarea name="descripcion" rows="5" required></textarea>

    <button type="submit" class="btn">Registrar pedido</button>
    <a href="pedidos_conserje.php" class="btn secondary">Cancelar</a>
</form>

<?php require_once '../includes/footer.php'; ?>