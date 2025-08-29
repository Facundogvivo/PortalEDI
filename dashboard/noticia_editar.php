<?php
require_once '../includes/db/db.php';
session_start();

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

$mensaje = '';

// Obtener lista de edificios
$stmt = $pdo->query("SELECT nombre FROM portaledi_edificios ORDER BY nombre ASC");
$edificios = $stmt->fetchAll();

// Validar ID de noticia
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: superadmin_noticias.php");
    exit();
}

// Obtener noticia existente
$stmt = $pdo->prepare("SELECT * FROM portaledi_noticias WHERE id = ?");
$stmt->execute([$id]);
$noticia = $stmt->fetch();

if (!$noticia) {
    header("Location: superadmin_noticias.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $contenido = trim($_POST['contenido']);
    $edificioNombre = trim($_POST['edificio_nombre']);

    if ($titulo && $contenido && $edificioNombre) {
        // Actualizar noticia
        $stmt = $pdo->prepare("UPDATE portaledi_noticias SET titulo = ?, contenido = ?, edificio_nombre = ? WHERE id = ?");
        $stmt->execute([$titulo, $contenido, $edificioNombre, $id]);

        header("Location: superadmin_noticias.php");
        exit();
    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
}
require_once '../includes/header.php';
?>

<h2>✏️ Editar Noticia</h2>

<?php if ($mensaje): ?>
    <p style="color:red"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label for="titulo">Título:</label>
    <input type="text" name="titulo" maxlength="255" required value="<?= htmlspecialchars($noticia['titulo']) ?>">

    <label for="contenido">Contenido:</label>
    <textarea name="contenido" rows="8" required><?= htmlspecialchars($noticia['contenido']) ?></textarea>

    <label for="edificio_nombre">Edificio:</label>
    <select name="edificio_nombre" required>
        <option value="">Seleccionar edificio</option>
        <?php foreach ($edificios as $edificio): ?>
            <option value="<?= htmlspecialchars($edificio['nombre']) ?>"
                <?= $noticia['edificio_nombre'] === $edificio['nombre'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($edificio['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn">Guardar Cambios</button>
    <a href="superadmin_noticias.php" class="btn secondary">Cancelar</a>
</form>

<?php require_once '../includes/footer.php'; ?>