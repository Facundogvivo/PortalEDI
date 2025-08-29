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

// Procesar formulario
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $rut = trim($_POST['rut']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $password = $_POST['password'];
    $depto_nombre = $_POST['depto_nombre'];
    $edificio_nombre = $_POST['edificio_nombre'];
    $rol = $_POST['rol'];

    if ($nombre && $email && $password && $depto_nombre && $edificio_nombre) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO portaledi_usuarios (nombre,rut, email,telefono, password, edificio_nombre,depto_nombre, rol) VALUES (?, ?,?,?, ?, ?, ?,?)");
        $stmt->execute([$nombre,$rut, $email,$telefono, $hash, $edificio_nombre, $depto_nombre, $rol]);
        header("Location: superadmin_usuarios.php");
        exit();
    } else {
        $mensaje = 'Todos los campos son obligatorios.';
    }
}
require_once '../includes/header.php';
?>

    <h2>Crear Nuevo Usuario</h2>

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
            <option value="superadmin">Superadministrador</option>
            <option value="admin">Administrador</option>
            <option value="residente">Residente</option>
            <option value="conserje">Conserje</option>
        </select>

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


        <button type="submit" class="btn">Crear</button>
        <a href="superadmin_usuarios.php" class="btn secondary">Cancelar</a>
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