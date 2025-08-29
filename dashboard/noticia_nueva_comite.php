<?php
require_once '../includes/db/db.php';
session_start();

// Verificar acceso
if ($_SESSION['rol'] != 'comite') {
    header("Location: ../login.php");
    exit();
}

// Verificar edificio en sesión
if (empty($_SESSION['edificio_nombre'])) {
    echo "<p>⚠️ No se ha asignado un edificio al comité.</p>";
    require_once '../includes/footer.php';
    exit();
}

$edificio_nombre = $_SESSION['edificio_nombre'];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $contenido = trim($_POST['contenido']);

    if ($titulo && $contenido) {
        // Insertar noticia solo para el edificio asignado en sesión
        $stmt = $pdo->prepare("INSERT INTO portaledi_noticias (titulo, contenido, creado_en, edificio_nombre) VALUES (?, ?, NOW(), ?)");
        $stmt->execute([$titulo, $contenido, $edificio_nombre]);

        header("Location: comite_noticias.php");
        exit();
    } else {
        $error = "Todos los campos son obligatorios.";
    }
}
require_once '../includes/header.php';
?>

<h2>Crear Nueva Noticia<br><br>Edificio: <strong><?= htmlspecialchars($edificio_nombre) ?></strong></h2>

<?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label for="titulo">Título:</label>
    <input type="text" name="titulo" id="titulo" required>

    <label for="contenido">Contenido:</label>
    <textarea name="contenido" id="contenido" rows="6" required></textarea>

    <!-- No se muestra selector de edificio porque el edificio es fijo -->

    <button type="submit" class="btn">Publicar y Enviar</button>
    <a href="comite_noticias.php" class="btn secondary">Cancelar</a>
</form>

<?php require_once '../includes/footer.php'; ?>