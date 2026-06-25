<?php
// config/database.php
$host = 'localhost:8000';
$dbname = 'hospital_bd';
$username = 'root@localhost';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Conectado com sucesso!"; // descomente para testar
} catch(PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>