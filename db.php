<?php
$hostname = "localhost";
$dbname = "gestion_des_taches";
$username = "root";
$pass = "";

try {
    $connexion = new PDO(
        "mysql:host=$hostname;dbname=$dbname;charset=utf8",
        $username,
        $pass
    );
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur connexion : " . $e->getMessage());
}
