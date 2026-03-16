<?php
// config.php
$host = 'localhost';
$db   = 'stadium_questionnaire'; // Remplace par le nom de ta base MySQL
$user = 'root';
$pass = ''; // Par défaut vide sur XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>