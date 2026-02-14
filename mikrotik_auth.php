<?php
require './config/database.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];

    if ($type == "trial") {
        // Paramètres MikroTik
        $mikrotik_ip = "192.168.88.1"; // L'IP de ta passerelle Hotspot
        $username = "invite";          // Le compte 15min créé sur MikroTik
        $password = "efedi2026";

        // Construction de l'URL d'auto-login MikroTik
        $login_url = "http://$mikrotik_ip/login?username=" . urlencode($username) . "&password=" . urlencode($password);

        // Redirection immédiate : l'utilisateur est connecté et internet s'ouvre
        header("Location: $login_url");
        exit();
    } 
    
    if ($type == "full") {
        $code = $_POST['user_code'];
        
        // Vérification du code en DB
        $stmt = $pdo->prepare("SELECT * FROM wifi_codes WHERE code = ? AND used = 'false'");
        $stmt->execute([$code]);
        $result = $stmt->fetch();

        if ($result) {
            // Le code est bon -> On marque le code comme utilisé
            $update = $pdo->prepare("UPDATE wifi_codes SET used = 'true' WHERE code = ?");
            $update->execute([$code]);

            star_session();

              $_SESSION['user'] = [
            'id' => $result['id'],
            'famille_id' => $result['famille_id']
        ];
            
            // Redirection vers le MikroTik pour ouvrir internet
            // header("Location: http://192.168.88.1/login?username=$code&password=$code");
            header("Location: /portal/");
        } else {
            header("Location: index.php?error=invalid_code");
        }
        exit();
    }
}
?>