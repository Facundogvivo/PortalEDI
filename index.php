<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="Shortcut Icon" type="image/x-icon" href="assets/images/logo.png" />
    <title>PortalEDI | Gestión de Edificios</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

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
        <section id="beneficios">
            <h2>¿Por qué elegir PortalEDI?</h2>
            <div class="cards-container">
                <div class="card">
                    <h4>📊 Transparencia Financiera</h4>
                    <p>Consulta ingresos y gastos del edificio en tiempo real desde cualquier lugar.</p>
                </div>
                <div class="card">
                    <h4>🔒 Seguridad y Control</h4>
                    <p>Registro de visitas y entregas con trazabilidad y respaldo digital.</p>
                </div>
                <div class="card">
                    <h4>💬 Comunicación Eficiente</h4>
                    <p>Notificaciones, noticias y avisos instantáneos para todos los usuarios del sistema.</p>
                </div>
                <div class="card">
                    <h4>📱 Acceso Multidispositivo</h4>
                    <p>Disponible desde PC, tablet o celular, las 24 horas del día, los 7 días de la semana.</p>
                </div>
            </div>
        </section>


        <section class="intro">
            <h2>¿Qué puedes hacer aquí?</h2>
            <div class="cards-container">
                <div class="card card-residentes">
                    <h4>👤 Residentes</h4>
                    <ul>
                        <li>📰 Revisar noticias y comunicados.</li>
                        <li>📦 Consultar pedidos pendientes y recibidos.</li>
                        <li>🛎️ Llevar un control de las visitas.</li>
                        <li>💰 Consultar estado financiero del departamento.</li>
                    </ul>
                </div>
                <div class="card card-admins">
                    <h4>🧑‍💼 Comité de administración</h4>
                    <ul>
                        <li>📝 Agregar, modificar o eliminar noticias.</li>
                        <li>📦 Registrar o eliminar pedidos.</li>
                        <li>💼 Gestionar gastos e ingresos.</li>
                        <li>👥 Gestionar usuarios.</li>
                    </ul>
                </div>
                <div class="card card-conserjes">
                    <h4>🧑‍🦳 Conserjes</h4>
                    <ul>
                        <li>📥 Registrar pedidos pendientes y entregas.</li>
                        <li>🛎️ Registrar visitas.</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="auth-links">
            <a href="login.php" class="btn">Iniciar Sesión</a>
            <!-- <a href="register.php" class="btn secondary">Registrarse</a> -->
        </section>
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