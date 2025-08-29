<?php
require_once '../includes/db/db.php';
session_start(); // Asegúrate de iniciar sesión antes de cualquier salida

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

$edificios = $pdo->query("SELECT nombre FROM portaledi_edificios ORDER BY nombre ASC")->fetchAll();
// Obtener deptos para el select
$deptos = $pdo->query("SELECT nombre FROM portaledi_depto")->fetchAll();


// Si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $depto_nombre = $_POST['depto_nombre'] ?? null;
    $edificio_nombre = $_POST['edificio_nombre'] ?? null;
    $descripcion = $_POST['descripcion'] ?? null;

    if ($edificio_nombre && $depto_nombre && $descripcion !== '') {

        $stmt = $pdo->prepare("INSERT INTO portaledi_pedidos (edificio_nombre, depto_nombre, descripcion, estado, creado_en, entregado) VALUES (?, ?, ?, 'pendiente', NOW(), 0)");
        $stmt->execute([$edificio_nombre, $depto_nombre, $descripcion]);

        header("Location: superadmin_pedidos.php");
        exit();
    } else {
        echo "<p style='color:red'>Todos los campos son obligatorios.</p>";
    }
}
require_once '../includes/header.php';
?>
    <h2>📦 Registrar nuevo pedido</h2>

    <form method="post" class="form">
        <label>Edificio:</label>
        <select name="edificio_nombre" id="edificio-select" required>
            <option value="">Seleccionar edificio</option>
            <?php foreach ($edificios as $edificio): ?>
                <option value="<?= $edificio['nombre'] ?>" <?= $usuario['edificio_nombre'] == $edificio['nombre'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($edificio['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Depto:</label>
        <select name="depto_nombre" id="depto-select" required>
            <option value="">Seleccionar depto</option>
            <!-- Opciones se llenarán dinámicamente -->
        </select>

        <label for="descripcion">Descripción del pedido:</label>
        <textarea name="descripcion" id="descripcion" rows="3" required></textarea>

        <button type="submit" class="btn">Registrar pedido</button>
        <a href="superadmin_pedidos.php" class="btn secondary">Cancelar</a>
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