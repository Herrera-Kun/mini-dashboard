<?php
// Configuración de conexión a la base de datos MySQL usando PDO
// Asumimos XAMPP: host=localhost, user=root, pass='', db=mini_dashboard

$host = 'localhost';
$dbname = 'mini_dashboard';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // echo "Conexión exitosa a la DB"; // Descomenta para testing
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
