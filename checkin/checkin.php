<?php
require '../config/database.php';
require './head.php';

if(isset($_GET['id'])) {

    $id = $_GET['id'];

    // Génération code unique
    $code = strtoupper(bin2hex(random_bytes(3)));

    // Update famille
    $stmt = $pdo->prepare("UPDATE familles SET status='present', unique_code=? WHERE id=?");
    $stmt->execute([$code, $id]);

    // Enregistrement code
    $stmt = $pdo->prepare("INSERT INTO wifi_codes (famille_id, code)
                           VALUES (?, ?)");
    $stmt->execute([$id, $code]);

    echo "
    <div style='text-align:center; margin-top:100px;'>
        <h2>Code Wi-Fi</h2>
        <h1 style='font-size:60px; color:#004a99;'>$code</h1>
        <p>Donnez ce code au parent</p>
        <a class='btn btn-primary' href='dashboard.php'>Retour</a>
    </div>
    ";
}
?>
