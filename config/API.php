<?php
    require('routeros_api.class.php');

    $API = new RouterosAPI();

    if ($API->connect('192.168.88.1', 'admin', 'password')) {

        $API->comm("/ip/hotspot/user/add", array(
            "name" => $username,
            "password" => $password,
            "profile" => "event-access"
        ));

        $API->disconnect();
    } else {
        // Gérer les erreurs de connexion
        error_log("Impossible de se connecter au routeur MikroTik");
    }

