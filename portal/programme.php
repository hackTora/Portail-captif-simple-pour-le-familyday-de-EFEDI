<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include '../includes/head.php'; ?>
    <style>
        .agenda-container {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
        }

        .agenda-title {
        font-weight: 700;
        margin-bottom: 30px;
        text-transform: uppercase;
        letter-spacing: 1px;
        }

        .agenda-item {
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
        }

        .agenda-item:last-child {
        border-bottom: none;
        }

        .agenda-item .time {
        color: var(--color-primary);
        font-size: 1.1rem;
        }

        .list-group-item {
            border: none;
            border-bottom: 1px solid #eee;
            padding: 20px;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        .list-group {
            border-radius: 12px;
            overflow: hidden;
        }

    </style>
</head>
<body class="index-page">
  <?php include '../includes/header.php'; ?>


    <main class="main">
        <div class="page-title light-background" data-aos="fade">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Programme de la Journée</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.php">Accueil</a></li>
                        <li class="current">Programme</li>
                    </ol>
                </nav>
            </div>
        </div>

        <section class="py-5">
            <div class="container">

                <div class="mb-5" data-aos="fade-up">
                    <h4 class="fw-bold mb-4" style="color: var(--color-primary); border-left: 5px solid var(--color-primary); padding-left: 15px;">
                        Matinée
                    </h4>

                    <div class="list-group shadow-sm">
                        <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <h6 class="fw-bold mb-1">Accueil & Check-in des familles</h6>
                                <small class="text-muted">Retrait des badges et kit de bienvenue au Campus d'Oloa</small>
                            </div>
                            <span class="fw-bold fs-5" style="color: var(--color-primary);">08:30</span>
                        </div>

                        <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <h6 class="fw-bold mb-1">Cérémonie d’ouverture officielle</h6>
                                <small class="text-muted">Mot de bienvenue et présentation du projet éducatif Tiama</small>
                            </div>
                            <span class="fw-bold fs-5" style="color: var(--color-primary);">10:00</span>
                        </div>

                        <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <h6 class="fw-bold mb-1">Démonstrations Trilingues</h6>
                                <small class="text-muted">Ateliers interactifs : Français, English & Español</small>
                            </div>
                            <span class="fw-bold fs-5" style="color: var(--color-primary);">11:30</span>
                        </div>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="100">
                    <h4 class="fw-bold mb-4" style="color: var(--color-primary); border-left: 5px solid var(--color-primary); padding-left: 15px;">
                        Après-midi
                    </h4>

                    <div class="list-group shadow-sm">
                        <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <h6 class="fw-bold mb-1">Buffet Convivial des Familles</h6>
                                <small class="text-muted">Échanges entre parents, enseignants et partenaires</small>
                            </div>
                            <span class="fw-bold fs-5" style="color: var(--color-primary);">13:00</span>
                        </div>

                        <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <h6 class="fw-bold mb-1">Visite Guidée du Campus</h6>
                                <small class="text-muted">Découverte des infrastructures sportives et du collège</small>
                            </div>
                            <span class="fw-bold fs-5" style="color: var(--color-primary);">14:30</span>
                        </div>

                        <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <h6 class="fw-bold mb-1">Clôture & Remerciements</h6>
                                <small class="text-muted">Annonces pour la rentrée 2026-2027 et mot de fin</small>
                            </div>
                            <span class="fw-bold fs-5" style="color: var(--color-primary);">15:30</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>

  <?php include '../includes/footer.php'; ?>
</body>
</html>