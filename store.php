<?php
require './config/database.php';
session_start();

if (isset($_POST['register'])) {
    $parent_name = $_POST['parent_name'];
    $metier      = $_POST['metier'];
    $whatsapp    = $_POST['whatsapp'];

    try {
        // Insertion dans la table des familles
        $sql = "INSERT INTO familles (parent_name, metier, whatsapp) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$parent_name, $metier, $whatsapp]);

        // Une fois enregistré, on redirige vers l'accès temporaire de 15 min
        // ou vers une page de confirmation
        header("Location: ../index.php?status=registered_success");
        exit();

    } catch (PDOException $e) {
        die("Erreur lors de l'enregistrement : " . $e->getMessage());
    }
}
?>