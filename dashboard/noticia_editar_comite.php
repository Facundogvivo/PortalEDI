<?php
require_once '../includes/db/db.php';
session_start();

if ($_SESSION['rol'] != 'comite') {
    header("Location: ../login.php");
    exit();
}

$edificio_nombre = $_SESSION['edificio_nombre'] ?? '';
$id = $_GET['id'] ?? null;

if (!$id) {
    // Si no se pasa ID, redirigir
    header("Location: comite_noticias.php");
    exit();
}

// Obtener la noticia y validar que pertenece al edificio del admin
$stmt = $pdo->prepare("SELECT * FROM portaledi_noticias WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$id, $edificio_nombre]);
$noticia = $stmt->fetch();

if (!$noticia) {
    echo "<p>⚠️ Noticia no encontrada o no pertenece a tu edificio.</p>";
    require_once '../includes/footer.php';
    exit();
}

// Procesar actualización al enviar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $contenido = trim($_POST['contenido']);

    if ($titulo && $contenido) {
        $stmt = $pdo->prepare("UPDATE portaledi_noticias SET titulo = ?, contenido = ? WHERE id = ? AND edificio_nombre = ?");
        $stmt->execute([$titulo, $contenido, $id, $edificio_nombre]);
        header("Location: comite_noticias.php");
        exit();
    } else {
        $error = "Todos los campos son obligatorios.";
    }
}
require_once '../includes/header.php';
?>

<h2>Editar Noticia<br><br>Edificio: <strong><?= htmlspecialchars($edificio_nombre) ?></strong></h2>

<?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label for="titulo">Título:</label>
    <input type="text" name="titulo" id="titulo" value="<?= htmlspecialchars($noticia['titulo']) ?>" required>

    <label for="contenido">Contenido:</label>
    <textarea name="contenido" id="contenido" rows="6"
        required><?= htmlspecialchars($noticia['contenido']) ?></textarea>

    <button type="submit" class="btn">Guardar Cambios</button>
    <a href="comite_noticias.php" class="btn secondary">Cancelar</a>
</form>

<?php require_once '../includes/footer.php'; ?>