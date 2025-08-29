<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

if ($_SESSION['rol'] != 'conserje') {
    header("Location: ../login.php");
    exit();
}

$email = $_SESSION['email'] ?? null;
if (!$email) {
    echo "<p>⚠️ Error: No se encuentra el email en la sesión.</p>";
    exit();
}

$stmt = $pdo->prepare("SELECT edificio_nombre FROM portaledi_usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if (!$usuario || empty($usuario['edificio_nombre'])) {
    echo "<p>⚠️ Error: No se encontró el edificio asignado al usuario.</p>";
    exit();
}

$edificio_nombre = $usuario['edificio_nombre'];

// Obtener visitas del edificio
$stmt = $pdo->prepare("SELECT * FROM portaledi_visitas WHERE edificio_nombre = ? ORDER BY fecha_hora DESC");
$stmt->execute([$edificio_nombre]);
$visitas = $stmt->fetchAll();
?>

<h2>📋 Registro de Visitas - <?= htmlspecialchars($edificio_nombre) ?></h2>

<a href="visita_nueva_conserje.php" class="btn">➕ Registrar nueva visita</a>

<table class="table">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Rut</th>
            <th>Depto</th>
            <th>Fecha y hora</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($visitas as $visita): ?>
            <tr>
                <td data-label="Nombre"><?= htmlspecialchars($visita['nombre_visitante']) ?></td>
                <td data-label="Rut"><?= htmlspecialchars($visita['rut_visitante']) ?></td>
                <td data-label="Depto"><?= htmlspecialchars($visita['depto_nombre']) ?></td>
                <td data-label="Fecha"><?= htmlspecialchars($visita['fecha_hora']) ?></td>
                <td data-label="Estado">
                    <?php if ($visita['se_fue']): ?>
                        <span class="badge success">✅ Se fue</span>
                    <?php else: ?>
                        <a href="visita_salir_conserje.php?id=<?= $visita['id'] ?>" class="btn small warning">Marcar como
                            salida</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<?php require_once '../includes/footer.php'; ?>