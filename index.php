<?php

    if(session_started() && isset($_SESSION['user_id'])) {
        header("Location: portal/");
        exit();
    }
?>
<doctype html>
<html lang="fr">
<head>
    <?php include './includes/head.php'; ?>
</head>
<body class="index-page">
</body>
    <section class="login-container py-5">
        <?php if(isset($_GET['error']) && $_GET['error'] == 'invalid_code'): ?>
                <div class="container py-2 alert alert-danger text-center">
                    Code invalide ou déjà utilisé. Veuillez réessayer.
                </div>
        <?php endif; ?>
        <?php if(isset($_GET['status']) && $_GET['status'] == 'registered_success'): ?>
                <div class="container py-2 alert alert-success text-center">
                    Enregistrement réussi. Rendez-vous au stand d'accueil pour obtenir votre code unique.
                </div>
        <?php endif; ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body p-5">
                            <h3 class="text-center fw-bold mb-4">Accès Wi-Fi EFEDI</h3>
                            
                            <div class="temp-access mb-4 p-3 bg-light rounded text-center">
                                <p class="small mb-2">Pas encore de code ? Profitez de 15 min gratuites.</p>
                                <form action="mikrotik_auth.php" method="POST">
                                    <input type="hidden" name="type" value="trial">
                                    <a href="portal/" style="background-color: var(--color-secondary); color: white;" class="btn btn-outline btn-sm w-100">Activer l'essai 15 min</a>
                                </form>
                            </div>

                            <hr class="my-4">

                            <form action="mikrotik_auth.php" method="POST">
                                <input type="hidden" name="type" value="full">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Entrez votre code unique</label>
                                    <input type="text" name="user_code" class="form-control form-control-lg text-center" placeholder="EF-XXXX" required>
                                </div>
                                <button type="submit" style="background-color: var(--color-primary); color: white;" class="btn w-100 py-3 fw-bold">Se connecter</button>
                                <a href="register.php" style="background-color: var(--color-primary); color: white;" class="btn w-100 my-3 py-3 fw-bold">S'inscire</a>
                            </form>
                            
                            <p class="text-muted small mt-4 text-center">
                                Besoin d'aide ? Rendez-vous au stand d'accueil.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</html>
