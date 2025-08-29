<?php

$host = 'localhost';
$db = 'cfa98663_bd_clientes';
$user = 'cfa98663';
$pass = 'HSOkYskbkdaKjSYzJrrN';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}
?>