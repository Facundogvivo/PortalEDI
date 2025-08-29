<?php
require_once '../includes/db/db.php';
session_start();

if ($_SESSION['rol'] != 'comite') {
    header("Location: ../login.php");
    exit();
}

$edificio_nombre = $_SESSION['edificio_nombre'];
$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM portaledi_finanzas WHERE id = ? AND edificio_nombre = ?");
$stmt->execute([$id, $edificio_nombre]);
$mov = $stmt->fetch();

if (!$mov) {
    echo "<p>❌ Movimiento no encontrado o no pertenece a tu edificio.</p>";
    require_once '../includes/footer.php';
    exit();
}

$deptos = $pdo->query("SELECT nombre FROM portaledi_depto")->fetchAll();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'];
    $monto = floatval($_POST['monto']);
    $descripcion = trim($_POST['descripcion']);
    $depto_nombre = trim($_POST['depto_nombre']);

    if (!in_array($tipo, ['ingreso', 'gasto'])) {
        $errores[] = "Tipo inválido.";
    }
    if ($monto <= 0) {
        $errores[] = "Monto debe ser mayor a cero.";
    }

    if (empty($errores)) {
        $stmt = $pdo->prepare("UPDATE portaledi_finanzas SET tipo=?, monto=?, descripcion=?, depto_nombre=? WHERE id=? AND edificio_nombre=?");
        $stmt->execute([$tipo, $monto, $descripcion, $depto_nombre, $id, $edificio_nombre]);
        header("Location: comite_finanzas.php");
        exit();
    }
}
require_once '../includes/header.php';
?>

<h2>✏️ Editar Movimiento</h2>

<?php if (!empty($errores)): ?>
    <div class="errores">
        <ul><?php foreach ($errores as $e)
            echo "<li>$e</li>"; ?></ul>
    </div>
<?php endif; ?>

<form method="post" class="form">
    <label>Tipo:</label>
    <select name="tipo" required>
        <option value="ingreso" <?= $mov['tipo'] == 'ingreso' ? 'selected' : '' ?>>Ingreso</option>
        <option value="gasto" <?= $mov['tipo'] == 'gasto' ? 'selected' : '' ?>>Gasto</option>
    </select>


    <label>Monto:</label>
    <input type="number" name="monto" value="<?= htmlspecialchars($mov['monto']) ?>" required>


    <label>Descripción:</label>
    <input type="text" name="descripcion" value="<?= htmlspecialchars($mov['descripcion']) ?>" required>

    <!-- Edificio fijo (no editable) -->
    <p><strong>Edificio:</strong> <?= htmlspecialchars($edificio_nombre) ?></p>

    <label>Depto:</label>
    <select name="depto_nombre" id="depto-select" required>
        <option value="">Seleccionar depto</option>
        <!-- Se llenará dinámicamente -->
    </select>
    <button type="submit" class="btn">Guardar Cambios</button>
    <a href="comite_finanzas.php" class="btn danger">Cancelar</a>
</form>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deptoSelect = document.getElementById('depto-select');
        const edificioNombre = <?= json_encode($edificio_nombre) ?>;

        // Cargar departamentos del edificio del admin al cargar la página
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
</script>
<?php require_once '../includes/footer.php'; ?>