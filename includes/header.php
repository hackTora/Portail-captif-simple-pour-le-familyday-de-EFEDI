<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

        <a href="/portal" class="logo d-flex align-items-center me-auto me-xl-0">
            <img src="images/logo-efedi.png" alt="EFEDI">
            <div class="logo-divider mx-2 d-none d-sm-block" style="width: 1px; height: 30px; background: #dee2e6;"></div>
            <img src="images/logo-tiama.png" alt="Tiama" class="d-none d-sm-block">
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="/portal" class="active">Accueil</a></li>
                <li><a href="/portal/programme.php">Programme</a></li>
                <li><a href="/portal/infos.php">Infos Pratiques</a></li>
                <li><a href="/portal/index.php#contact">Contact</a></li>

                <li class="dropdown">
                    <a href="javascript:void(0);">
                        <i class="bi bi-translate"></i>
                        <span>Langue</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                    </a>
                    <ul>
                        <li><a href="#" onclick="changeLanguage('fr')">Français</a></li>
                        <li><a href="#" onclick="changeLanguage('en')">English</a></li>
                    </ul>
                </li>
                
                <!-- <li class="d-xl-none"><a href="/checkin/">Check-in Staff</a></li> -->
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted d-none d-xl-block" href="/checkin/" style="background-color: var(--color-primary); color: white;">
            <i class="bi bi-person-badge me-1"></i> Check-in Staff
        </a>

    </div>
</header>


    <style>
        /* Supprimer la barre Google Translate */
        .goog-te-banner-frame.skiptranslate {
        display: none !important;
        }

        body {
        top: 0px !important;
        }

        .goog-te-gadget {
        display: none !important;
        }

        .goog-te-balloon-frame {
        display: none !important;
        }

    </style>

    <style>
    /* Masquer la barre supérieure de Google Translate */
    .goog-te-banner-frame.skiptranslate, .goog-te-banner-frame {
        display: none !important;
    }

    body {
        top: 0px !important;
    }

    /* Masquer l'infobulle qui apparaît au survol des textes traduits */
    .goog-te-balloon-frame {
        display: none !important;
    }
    
    /* Masquer le texte "Original text" au survol */
    #goog-gt-tt, .goog-te-balloon-frame{display: none !important;}
    .goog-text-highlight { background: none !important; box-shadow: none !important;}
</style>