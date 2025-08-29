<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

$email = $_SESSION['email'] ?? null;
if (!$email) {
    echo "<p>⚠️ Error: No se encuentra el email en la sesión.</p>";
    exit();
}

// Obtener todas las visitas sin filtrar por edificio
$stmt = $pdo->prepare("SELECT * FROM portaledi_visitas ORDER BY fecha_hora DESC");
$stmt->execute();
$visitas = $stmt->fetchAll();
?>

<h2>📋 Registro General de Visitas</h2>

<div class="tabla-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Rut</th>
                <th>Edificio</th>
                <th>Depto</th>
                <th>Fecha y Hora</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($visitas as $visita): ?>
                <tr>
                    <td data-label="Nombre"><?= htmlspecialchars($visita['nombre_visitante']) ?></td>
                    <td data-label="Rut"><?= htmlspecialchars($visita['rut_visitante']) ?></td>
                    <td data-label="Edificio"><?= htmlspecialchars($visita['edificio_nombre']) ?></td>
                    <td data-label="Depto"><?= htmlspecialchars($visita['depto_nombre']) ?></td>
                    <td data-label="Fecha y Hora"><?= date('d/m/Y H:i', strtotime($visita['fecha_hora'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>