<?php
$host = "localhost";
$dbname = "nom";
$user = "root";
$password = "";

try {
    $connexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connexion impossible : " . $e->getMessage());
}
?>