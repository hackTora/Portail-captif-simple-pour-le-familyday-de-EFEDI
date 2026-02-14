<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['user'];
    $password = $_POST['password'];

    if ($username === 'admin' && $password === 'efedi2026') {
        $_SESSION['user_id'] = 1; // ID fictif pour l'admin
        header('Location: dashboard.php');
        setcookie('logged_in', 'true', time() + 3600, "/"); // Cookie de session de 1 heure
        exit();
    } else {
        header("Location: index.php?error=invalid_credentials");
        exit();
    }

}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include('./head.php'); ?>
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; display: flex; align-items: center; }
        .login-card { border: none; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container">
    <?php if(isset($_GET['error']) && $_GET['error'] == 'invalid_credentials'): ?>
        <div class="alert alert-danger text-center">
            Identifiants invalides. Veuillez réessayer.
        </div>
    <?php endif; ?>
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card p-4">
                <div class="text-center mb-4">
                    <img src="../images/logo-efedi.png" alt="Logo" style="width: 70px;">
                    <h4 class="fw-bold mt-2">Staff Login</h4>
                    <p class="text-muted small">Family Day 2026</p>
                </div>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nom d'utilisateur</label>
                        <div class="input-group">
                            <!-- <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span> -->
                            <input type="text" name="user" class="form-control" placeholder="Nom d'utilisateur" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Mot de passe</label>
                        <div class="input-group">
                            <!-- <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span> -->
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>
                    <button type="submit" style="background-color: #004a99; color: white;" class="btn w-100 py-2 fw-bold">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>