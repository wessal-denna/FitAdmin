<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "fitlife";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conn_status = "Connecté au serveur de données";
} catch (PDOException $e) {
    $pdo = null;
    $conn_error = "Impossible de se connecter à la base de données.";
}
?>
