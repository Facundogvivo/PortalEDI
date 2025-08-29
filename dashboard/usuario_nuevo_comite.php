<?php
require_once '../includes/db/db.php';
session_start();

// Verificar acceso de comité
if ($_SESSION['rol'] !== 'comite') {
    header("Location: ../login.php");
    exit();
}

// Obtener el edificio del comité desde la sesión
if (empty($_SESSION['edificio_nombre'])) {
    echo "<p style='color:red;'>⚠️ Error: No se ha asignado un edificio al comité.</p>";
    require_once '../includes/footer.php';
    exit();
}
$edificio_nombre = $_SESSION['edificio_nombre'];

// Procesar formulario
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $rut = trim($_POST['rut']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $password = $_POST['password'];
    $depto_nombre = $_POST['depto_nombre'];
    $rol = $_POST['rol'];

    if ($nombre && $email && $password && $depto_nombre) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Insertar el nuevo usuario con el edificio del comite
        $stmt = $pdo->prepare("INSERT INTO portaledi_usuarios (nombre,rut, email, telefonopassword, edificio_nombre, depto_nombre, rol) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $rut, $email, $telefono, $hash, $edificio_nombre, $depto_nombre, $rol]);

        header("Location: comite_usuarios.php");
        exit();
    } else {
        $mensaje = 'Todos los campos son obligatorios.';
    }
}
require_once '../includes/header.php';
?>

<h2>Crear Nuevo Usuario</h2>
<p>Edificio: <strong><?= htmlspecialchars($edificio_nombre) ?></strong></p>

<?php if ($mensaje): ?>
    <p style="color: red;"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Rut:</label>
    <input type="text" name="rut" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Teléfono:</label>
    <input type="text" name="telefono" required>

    <label>Contraseña:</label>
    <input type="password" name="password" required>

    <label>Rol:</label>
    <select name="rol" required>
        <option value="">Seleccionar rol</option>
        <option value="comite">Comité</option>
        <option value="residente">Residente</option>
        <option value="conserje">Conserje</option>
    </select>

    <!-- Edificio fijo (no editable) -->
    <p><strong>Edificio:</strong> <?= htmlspecialchars($edificio_nombre) ?></p>

    <label>Depto:</label>
    <select name="depto_nombre" id="depto-select" required>
        <option value="">Seleccionar depto</option>
        <!-- Se llenará dinámicamente -->
    </select>

    <button type="submit" class="btn">Crear</button>
    <a href="comite_usuarios.php" class="btn secondary">Cancelar</a>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deptoSelect = document.getElementById('depto-select');
        const edificioNombre = <?= json_encode($edificio_nombre) ?>;

        // Cargar departamentos del edificio del comite al cargar la página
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