
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include('./includes/head.php'); ?>
    <style>
        .register-box { max-width: 500px; margin: 50px auto; }
        .form-control { border-radius: 8px; padding: 12px; }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <div class="register-box card shadow-sm border-0 p-4">
            <div class="text-center mb-4">
                <img src="images/logo-efedi.png" alt="EFEDI" style="width: 80px;">
                <h3 class="fw-bold mt-3">Enregistrement Famille</h3>
                <p class="text-muted">Inscrivez-vous pour accéder au Wi-Fi</p>
            </div>

            <form action="store.php" method="POST">

                <div class="mb-3">
                    <label class="form-label fw-bold small">Nom du Parent (Responsable)</label>
                    <input type="text" name="parent_name" class="form-control" placeholder="Nom et Prénom" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Métier / Profession</label>
                        <input type="text" name="metier" class="form-control" placeholder="Votre profession">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">Numéro WhatsApp</label>
                        <input type="tel" name="whatsapp" class="form-control" placeholder="6xx xx xx xx" required>
                    </div>
                </div>

                <button type="submit" name="register" style="background-color: var(--color-primary); color: white;" class="btn w-100 py-3 fw-bold shadow-sm">
                    S'enregistrer & Se connecter
                </button>
                
                <p class="text-center mt-3 small">
                    Déjà enregistré ? <a href="index.php">Connectez-vous ici</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>