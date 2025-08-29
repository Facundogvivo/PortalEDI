<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="Shortcut Icon" type="image/x-icon" href="../assets/images/logo.png" />
    <title>PortalEDI | Edificio</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <header class="main-header">
        <h1 style="font-size: 50px; margin-bottom: 10px;">
            <img src="../assets/images/logo.png" alt="Logo" style="width: 40px;">
            <span style="color: #2375d8;">PORTAL</span><span style="color: #333333;">EDI</span>
        </h1>

        <h2 class="subtitle">Gestión de Condominio</h2>

        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="welcome-container">
                <span class="welcome-text">
                    Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?>
                </span>
                <a href="../logout.php" class="btn-logout">Cerrar sesión</a>
            </div>

            <nav class="user-nav">
                <?php if ($_SESSION['rol'] === 'superadmin'): ?>
                    <a href="dashboard_superadmin.php">Superadmin</a>
                    <a href="dashboard.php">Mi depto</a>
                <?php elseif ($_SESSION['rol'] === 'comite'): ?>
                    <a href="dashboard_comite.php">Comité</a>
                    <a href="dashboard.php">Mi depto</a>
                <?php elseif ($_SESSION['rol'] === 'conserje'): ?>
                    <a href="dashboard_conserje.php">Conserje</a>
                <?php else: ?>
                    <a href="dashboard.php">Mi depto</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </header>

    <main class="main-content">