<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="Shortcut Icon" type="image/x-icon" href="assets/images/logo.png" />
    <title>PortalEDI | Registro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <header class="main-header">
        <h1 style="font-size: 50px;">
            <img src="assets/images/logo.png" alt="Logo" style="width: 40px;">
            <span style="color: #2375d8;">PORTAL</span><span style="color: #333333;">EDI</span>
        </h1>

        <h2>Sistema de Gestión de Edificios</h2>
        <p>Control y transparencia para tu edificio</p>
    </header>

    <main class="main-content">
        <h2>Registro de Usuario</h2> <?php if ($error): ?>
            <p style="color: red;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form action="includes/functions/main_register.php" method="POST" class="auth-form">
            <input type="text" name="nombre" placeholder="Tu nombre completo" required>
            <input type="email" name="email" placeholder="Correo electrónico" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <input type="password" name="confirmar" placeholder="Confirmar contraseña" required>

            <select name="rol" required>
                <option value="">Seleccionar rol</option>
                <option value="superadmin">Superadministrador</option>
                <option value="comite">Comité</option>
                <option value="residente">Residente</option>
                <option value="conserje">Conserje</option>
            </select>

            <button type="submit" class="btn">Registrarse</button>
        </form>

        <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
    </main>
    <footer class="main-footer">
        <p>&copy; <?php echo date('Y'); ?> - Sistema de Gestión de Edificios</p>

        <div class="footer-credit">
            <span>Creado por</span>
            <a href="https://www.facundogonzalezvivo.cl" target="_blank">
                <img src="assets/images/logoFacundo.jpg" alt="Logo Facundo González" class="footer-logo">
            </a>
        </div>
    </footer>

</body>

</html>