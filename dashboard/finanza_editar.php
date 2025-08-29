<?php
require_once '../includes/db/db.php';
session_start();

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// Validar ID del movimiento
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: superadmin_finanzas.php");
    exit();
}

$id = (int) $_GET['id'];

// Obtener el movimiento existente
$stmt = $pdo->prepare("SELECT * FROM portaledi_finanzas WHERE id = ?");
$stmt->execute([$id]);
$movimiento = $stmt->fetch();

if (!$movimiento) {
    echo "<p style='color:red'>Movimiento no encontrado.</p>";
    echo "<a href='superadmin_finanzas.php' class='btn'>Volver</a>";
    require_once '../includes/footer.php';
    exit();
}

// Obtener listado de deptos
$deptos = $pdo->query("SELECT nombre FROM portaledi_depto")->fetchAll();
// Obtener listado de edificios
$edificios = $pdo->query("SELECT nombre FROM portaledi_edificios ORDER BY nombre ASC")->fetchAll();
$mensaje = '';

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'];
    $monto = floatval($_POST['monto']);
    $descripcion = trim($_POST['descripcion']);
    $fecha = $_POST['fecha'];

    if ($tipo && $monto > 0 && $fecha) {
        $stmt = $pdo->prepare("UPDATE portaledi_finanzas SET tipo = ?, monto = ?, descripcion = ?, fecha = ? WHERE id = ?");
        $stmt->execute([$tipo, $monto, $descripcion, $fecha, $id]);

        header("Location: superadmin_finanzas.php");
        exit();
    } else {
        $mensaje = "Todos los campos son obligatorios y el monto debe ser mayor que cero.";
    }
}
require_once '../includes/header.php';
?>

<h2>Editar Movimiento Financiero</h2>

<?php if ($mensaje): ?>
    <p style="color:red"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label for="tipo">Tipo:</label>
    <select name="tipo" id="tipo" required>
        <option value="ingreso" <?= $movimiento['tipo'] === 'ingreso' ? 'selected' : '' ?>>Ingreso</option>
        <option value="gasto" <?= $movimiento['tipo'] === 'gasto' ? 'selected' : '' ?>>Gasto</option>
    </select>


    <label>Edificio:</label>
    <select name="edificio_nombre" id="edificio-select" required>
        <option value="" selected>Seleccionar edificio</option>
        <?php foreach ($edificios as $edificio): ?>
            <option value="<?= $edificio['nombre'] ?>">
                <?= htmlspecialchars($edificio['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Depto:</label>
    <select name="depto_nombre" id="depto-select" required>
        <option value="">Seleccionar depto</option>
        <!-- Opciones se llenarán dinámicamente -->
    </select>

    <label for="monto">Monto ($):</label>
    <input type="number" name="monto" step="0.01" min="0" value="<?= htmlspecialchars($movimiento['monto']) ?>"
        required>

    <label for="descripcion">Descripción:</label>
    <input type="text" name="descripcion" maxlength="255" value="<?= htmlspecialchars($movimiento['descripcion']) ?>"
        required>

    <label for="fecha">Fecha:</label>
    <input type="date" name="fecha" value="<?= htmlspecialchars($movimiento['fecha']) ?>" required>

    <button type="submit" class="btn">Guardar Cambios</button>
    <a href="superadmin_finanzas.php" class="btn secondary">Cancelar</a>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const edificioSelect = document.getElementById('edificio-select');
        const deptoSelect = document.getElementById('depto-select');

        edificioSelect.addEventListener('change', function () {
            const edificioNombre = this.value;
            deptoSelect.innerHTML = '<option value="">Cargando...</option>';

            fetch('ajax_obtener_deptos.php?edificio_nombre=' + encodeURIComponent(edificioNombre))
                .then(response => response.json())
                .then(data => {
                    deptoSelect.innerHTML = '<option value="">Seleccionar depto</option>';
                    data.forEach(depto => {
                        const option = document.createElement('option');
                        option.value = depto.nombre;
                        option.textContent = depto.nombre;
                        deptoSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error al cargar departamentos:', error);
                    deptoSelect.innerHTML = '<option value="">Error al cargar</option>';
                });
        });
    });
</script>
<?php require_once '../includes/footer.php'; ?>