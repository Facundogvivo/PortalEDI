<?php
require_once '../includes/db/db.php';

if (isset($_GET['edificio_nombre'])) {
    $edificio_nombre = $_GET['edificio_nombre'];

    $stmt = $pdo->prepare("SELECT nombre FROM portaledi_depto WHERE edificio_nombre = ? ORDER BY nombre ASC");
    $stmt->execute([$edificio_nombre]);

    $deptos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');
    echo json_encode($deptos);
    exit;
}
