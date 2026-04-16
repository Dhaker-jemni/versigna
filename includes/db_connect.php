<?php
/**
 * IDENTIGUARD — Database Connection
 * Connexion à la base de données MySQL (PDO)
 */

$db_host = 'localhost';
$db_name = 'identiguard_db';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // En production, on ne montre jamais le message d'erreur à l'utilisateur
    error_log("Erreur DB : " . $e->getMessage());
    $pdo = null; // Allow the application to work without DB
}
