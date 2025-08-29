<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// Obtener todas las noticias con el nombre del edificio
$stmt = $pdo->query("SELECT * FROM portaledi_noticias ORDER BY creado_en DESC");
$noticias = $stmt->fetchAll();
?>

<h2>📰 Noticias del Condominio (Todos los edificios)</h2>

<a href="noticia_nueva.php" class="btn">📝 Crear Nueva Noticia</a>

<?php if (count($noticias) === 0): ?>
    <p>No hay noticias publicadas.</p>
<?php else: ?>
    <div class="tabla-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Contenido</th>
                    <th>Edificio</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($noticias as $n): ?>
                    <tr>
                        <td data-label="Título"><?= htmlspecialchars($n['titulo']) ?></td>
                        <td data-label="Contenido"><?= nl2br(htmlspecialchars($n['contenido'])) ?></td>
                        <td data-label="Edificio"><?= htmlspecialchars($n['edificio_nombre']) ?></td>
                        <td data-label="Fecha"><?= date('d/m/Y H:i', strtotime($n['creado_en'])) ?></td>
                        <td data-label="Acciones">
                            <a href="noticia_editar.php?id=<?= $n['id'] ?>" class="btn small">✏️ Editar</a>
                            <a href="noticia_eliminar.php?id=<?= $n['id'] ?>" class="btn small danger"
                                onclick="return confirm('¿Eliminar esta noticia?')">🗑️ Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>