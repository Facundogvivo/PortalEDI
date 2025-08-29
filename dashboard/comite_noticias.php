<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar acceso de comité
if ($_SESSION['rol'] != 'comite') {
    header("Location: ../login.php");
    exit();
}

// Verificar que el comité tenga un edificio asignado
if (empty($_SESSION['edificio_nombre'])) {
    echo "<p>⚠️ Error: No se ha asignado un edificio al comité.</p>";
    require_once '../includes/footer.php';
    exit();
}

$edificio_nombre = $_SESSION['edificio_nombre'];

// Obtener noticias del edificio correspondiente
$stmt = $pdo->prepare("SELECT * FROM portaledi_noticias WHERE edificio_nombre = ? ORDER BY creado_en DESC");
$stmt->execute([$edificio_nombre]);
$noticias = $stmt->fetchAll();
?>

<h2>Noticias del Condominio<br><br>Edificio: <strong><?= htmlspecialchars($edificio_nombre) ?></strong></h2>

<a href="noticia_nueva_comite.php" class="btn">📝 Crear Nueva Noticia</a>

<?php if (empty($noticias)): ?>
    <p>No hay noticias publicadas para este edificio.</p>
<?php else: ?>
    <div class="tabla-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Contenido</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($noticias as $n): ?>
                    <tr>
                        <td data-label="Título"><?= htmlspecialchars($n['titulo']) ?></td>
                        <td data-label="Contenido"><?= nl2br(htmlspecialchars($n['contenido'])) ?></td>
                        <td data-label="Fecha"><?= date('d/m/Y H:i', strtotime($n['creado_en'])) ?></td>
                        <td data-label="Acciones">
                            <a href="noticia_editar_comite.php?id=<?= $n['id'] ?>" class="btn small">✏️ Editar</a>
                            <a href="noticia_eliminar_comite.php?id=<?= $n['id'] ?>" class="btn small danger"
                                onclick="return confirm('¿Eliminar esta noticia?')">🗑️ Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>