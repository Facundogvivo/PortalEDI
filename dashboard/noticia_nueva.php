<?php
require_once '../includes/db/db.php';
session_start();

// Verificar acceso de superadministrador
if ($_SESSION['rol'] != 'superadmin') {
    header("Location: ../login.php");
    exit();
}

$mensaje = '';

// Obtener lista de edificios
$stmt = $pdo->query("SELECT nombre FROM portaledi_edificios ORDER BY nombre ASC");
$edificios = $stmt->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $contenido = trim($_POST['contenido']);
    $edificioNombre = trim($_POST['edificio_nombre']);

    if ($titulo && $contenido && $edificioNombre) {
        // Insertar noticia
        $stmt = $pdo->prepare("INSERT INTO portaledi_noticias (titulo, contenido, edificio_nombre, creado_en) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$titulo, $contenido, $edificioNombre]);

        $stmtUsuarios = $pdo->prepare("
            SELECT u.email 
            FROM portaledi_usuarios u
            JOIN portaledi_depto d 
                ON u.depto_nombre = d.nombre AND u.edificio_nombre = d.edificio_nombre
            WHERE d.edificio_nombre = ?
        ");
        $stmtUsuarios->execute([$edificioNombre]);
        $usuarios = $stmtUsuarios->fetchAll();

        foreach ($usuarios as $u) {
            $email = trim($u['email']);
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $subject = "📰 Nueva noticia del condominio: $titulo";

                $message = '
                    <html>
                    <head><meta charset="UTF-8"><title>Noticia del Condominio</title></head>
                    <body style="font-family:Arial, sans-serif; padding:20px; background-color:#f5f5f5;">
                    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; margin:auto; background:#ffffff; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                        <tr>
                            <td style="background-color:#007BFF; padding:20px; border-top-left-radius:10px; border-top-right-radius:10px;">
                                <h2 style="color:#fff; margin:0;">Nueva Noticia del Condominio</h2>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:30px;">
                                <p style="font-size:16px; color:#333;"><strong>Título:</strong> ' . htmlspecialchars($titulo) . '</p>
                                <p style="font-size:16px; color:#333;"><strong>Contenido:</strong></p>
                                <p style="font-size:15px; color:#555;">' . nl2br(htmlspecialchars($contenido)) . '</p>
                                <p style="font-size:14px; color:#888;">Edificio: <strong>' . htmlspecialchars($edificioNombre) . '</strong></p>
                            </td>
                        </tr>
                    </table>
                    </body>
                    </html>';

                $headers = "MIME-Version: 1.0\r\n";
                $headers .= "Content-type: text/html; charset=UTF-8\r\n";
                $headers .= "From: PortalEDI <contacto@facundogonzalezvivo.cl>\r\n";

                mail($email, $subject, $message, $headers);
            }
        }


        // Importante: asegurarse de no haber enviado salida antes de redirigir
        header("Location: superadmin_noticias.php");
        exit();
    } else {
        $mensaje = "Todos los campos son obligatorios.";
    }
}

require_once '../includes/header.php';
?>

<h2>📰 Crear Nueva Noticia</h2>

<?php if ($mensaje): ?>
    <p style="color:red"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <label for="titulo">Título:</label>
    <input type="text" name="titulo" maxlength="255" required>

    <label for="contenido">Contenido:</label>
    <textarea name="contenido" rows="8" required></textarea>

    <label for="edificio_nombre">Edificio:</label>
    <select name="edificio_nombre" required>
        <option value="">Seleccionar edificio</option>
        <?php foreach ($edificios as $edificio): ?>
            <option value="<?= htmlspecialchars($edificio['nombre']) ?>"><?= htmlspecialchars($edificio['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn">Publicar y Enviar</button>
    <a href="superadmin_noticias.php" class="btn secondary">Cancelar</a>
</form>

<?php require_once '../includes/footer.php'; ?>