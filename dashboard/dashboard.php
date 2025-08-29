<?php
require_once '../includes/db/db.php';
require_once '../includes/header.php';

// Verificar acceso como residente
if ($_SESSION['rol'] !== 'residente' && $_SESSION['rol'] !== 'superadmin' && $_SESSION['rol'] !== 'comite') {
    header("Location: ../login.php");
    exit();
}

// Verificar email en sesión
$email = $_SESSION['email'] ?? null;
if (!$email) {
    echo "<p>⚠️ Error: No se encuentra el email en la sesión.</p>";
    exit();
}

// Obtener datos del usuario: edificio y nombre del depto
$stmt = $pdo->prepare("SELECT edificio_nombre, depto_nombre FROM portaledi_usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if (!$usuario) {
    echo "<p>⚠️ Error: No se encontraron los datos del usuario.</p>";
    exit();
}

$edificio_nombre = $usuario['edificio_nombre'];
$depto_nombre = $usuario['depto_nombre'];
?>

<h2>🏠 Panel del Residente</h2>
<p>
    <strong>Edificio:</strong> <?= htmlspecialchars($edificio_nombre) ?><br>
    <strong>Departamento:</strong> <?= htmlspecialchars($depto_nombre) ?>
</p>

<?php
// Noticias del edificio
$stmtNoticias = $pdo->prepare("
    SELECT * FROM portaledi_noticias 
    WHERE edificio_nombre = ? 
    ORDER BY creado_en DESC 
    LIMIT 5
");
$stmtNoticias->execute([$edificio_nombre]);
$noticias = $stmtNoticias->fetchAll();
?>


<h3>📰 Últimas Noticias</h3>
<div class="scroll-container">
    <?php if (empty($noticias)): ?>
        <p>No hay noticias publicadas para este edificio.</p>
    <?php else: ?>
        <div class="tabla-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Fecha</th>
                        <th>Contenido</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($noticias as $n): ?>
                        <tr>
                            <td data-label="Título"><?= htmlspecialchars($n['titulo']) ?></td>
                            <td data-label="Fecha"><?= date('d/m/Y H:i', strtotime($n['creado_en'])) ?></td>
                            <td data-label="Contenido"><?= nl2br(htmlspecialchars($n['contenido'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>


<?php
// Finanzas del departamento
$stmtFinanzas = $pdo->prepare("
    SELECT * FROM portaledi_finanzas 
    WHERE depto_nombre = ? 
    ORDER BY fecha DESC 
    LIMIT 5
");
$stmtFinanzas->execute([$depto_nombre]);
$finanzas = $stmtFinanzas->fetchAll();
?>

<h3>💰 Movimientos Financieros</h3>
<div class="scroll-container">
    <?php if (!$finanzas): ?>
        <p>No hay movimientos financieros registrados.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th>Monto</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($finanzas as $f): ?>
                    <tr>
                        <td data-label="Fecha"><?= date('d/m/Y', strtotime($f['fecha'])) ?></td>
                        <td data-label="Tipo"><?= $f['tipo'] === 'ingreso' ? 'Gasto' : 'Ingreso' ?></td>
                        <td data-label="Descripción"><?= htmlspecialchars($f['descripcion']) ?></td>
                        <td data-label="Monto" style="color: <?= $f['tipo'] === 'ingreso' ? 'red' : 'green' ?>;">
                            <?= ($f['tipo'] === 'gasto' ? '+' : '-') . number_format($f['monto'], 0, ',', '.') ?> CLP
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
// Pedidos del departamento
$stmtPedidos = $pdo->prepare("
    SELECT * FROM portaledi_pedidos 
    WHERE depto_nombre = ? 
    ORDER BY creado_en DESC 
    LIMIT 5
");
$stmtPedidos->execute([$depto_nombre]);
$pedidos = $stmtPedidos->fetchAll();
?>

<h3>📦 Últimos Pedidos</h3>
<div class="scroll-container">
    <?php if (!$pedidos): ?>
        <p>No hay pedidos registrados.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $p): ?>
                    <tr>
                        <td data-label="Fecha"><?= date('d/m/Y H:i', strtotime($p['creado_en'])) ?></td>
                        <td data-label="Descripción"><?= htmlspecialchars($p['descripcion']) ?></td>
                        <td data-label="Estado">
                            <?php if ($p['entregado']): ?>
                                ✅ Recibido
                            <?php else: ?>
                                <a href="pedido_recibido_residente.php?id=<?= $p['id'] ?>" class="btn small success">Marcar
                                    recibido</a>
                            <?php endif; ?>

                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php
// Visitas al departamento
$stmtVisitas = $pdo->prepare("
    SELECT * FROM portaledi_visitas
    WHERE depto_nombre = ?
    ORDER BY fecha_hora DESC
    LIMIT 5
");
$stmtVisitas->execute([$depto_nombre]);
$visitas = $stmtVisitas->fetchAll();
?>

<h3>🚪 Últimas Visitas</h3>
<div class="scroll-container">
    <?php if (empty($visitas)): ?>
        <p>No hay visitas registradas.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Nombre</th>
                    <th>Rut</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($visitas as $v): ?>
                    <tr>
                        <td data-label="Fecha"><?= date('d/m/Y H:i', strtotime($v['fecha_hora'])) ?></td>
                        <td data-label="Nombre"><?= htmlspecialchars($v['nombre_visitante']) ?></td>
                        <td data-label="Rut"><?= htmlspecialchars($v['rut_visitante']) ?></td>
                        <td data-label="Estado">
                            <?php if ($v['se_fue']): ?>
                                <span class="badge success">✅ Se fue</span>
                            <?php else: ?>
                                <a href="visita_salir_residente.php?id=<?= $v['id'] ?>" class="btn small warning">Marcar como
                                    salida</a>

                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
    <?php endif; ?>
</div>


<?php require_once '../includes/footer.php'; ?>