<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar acceso como comité
if ($_SESSION['rol'] !== 'comite') {
    header("Location: ../login.php");
    exit();
}

// Verificar sesión de usuario
$email = $_SESSION['email'] ?? null;
if (!$email) {
    echo "<p>⚠️ Error: No se encuentra el email en la sesión.</p>";
    exit();
}

// Obtener el edificio asignado al comité
$stmtEdificio = $pdo->prepare("SELECT edificio_nombre FROM portaledi_usuarios WHERE email = ?");
$stmtEdificio->execute([$email]);
$usuario = $stmtEdificio->fetch();

if (!$usuario || empty($usuario['edificio_nombre'])) {
    echo "<p>⚠️ Error: No se encontró el edificio asignado al comité.</p>";
    exit();
}

$edificio_nombre = $usuario['edificio_nombre'];

// Obtener visitas del edificio
$stmt = $pdo->prepare("SELECT * FROM portaledi_visitas WHERE edificio_nombre = ? ORDER BY fecha_hora DESC");
$stmt->execute([$edificio_nombre]);
$visitas = $stmt->fetchAll();
?>

<h2>📋 Registro de Visitas - <?= htmlspecialchars($edificio_nombre) ?></h2>

<div class="tabla-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Rut</th>
                <th>Depto</th>
                <th>Fecha y Hora</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($visitas as $visita): ?>
                <tr>
                    <td data-label="Nombre"><?= htmlspecialchars($visita['nombre_visitante']) ?></td>
                    <td data-label="Rut"><?= htmlspecialchars($visita['rut_visitante']) ?></td>
                    <td data-label="Depto"><?= htmlspecialchars($visita['depto_nombre']) ?></td>
                    <td data-label="Fecha y Hora"><?= date('d/m/Y H:i', strtotime($visita['fecha_hora'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>