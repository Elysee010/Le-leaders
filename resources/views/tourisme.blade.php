<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bénin Leaders - Visites Touristiques</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .navbar-custom {
            background: transparent;
            padding: 15px 0;
            position: absolute;
            width: 100%;
            z-index: 1000;
        }
        .navbar-brand-custom {
            display: flex;
            align-items: center;
            color: white;
            font-weight: bold;
            font-size: 1.5rem;
            text-decoration: none;
        }
        .nav-link-custom {
            color: white !important;
            margin: 0 15px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .nav-link-custom:hover {
            color: #facc15 !important;
        }
        .service-detail {
            padding: 60px 0;
            background: #fff;
            min-height: 500px;
            display: flex;
            align-items: center;
            position: relative;
        }
        .service-img-detail {
            height: 300px;
            object-fit: cover;
            width: 100%;
            border-radius: 8px 8px 0 0;
        }
        .btn-custom {
            padding: 12px 30px;
            font-weight: bold;
            border-radius: 5px;
            transition: all 0.3s;
            font-size: 1.1rem;
        }
        .btn-primary-custom {
            background-color: #facc15;
            color: #1e40af;
            border: none;
        }
        .btn-primary-custom:hover {
            background-color: #eab308;
            transform: translateY(-2px);
        }
        footer {
            background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
        }
        footer a:hover {
            color: #facc15 !important;
            text-decoration: underline !important;
        }
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.3s;
        }
        .social-icons a:hover {
            background-color: #facc15;
            color: #1e40af !important;
            transform: translateY(-3px);
        }
    </style>
</head>
<body class="bg-light">
    <!-- Barre de navigation modifiée -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand-custom" href="/">
                <img src="/images/logo.png" alt="Logo" width="40">
                <span>BÉNIN LEADERS</span>
                <small style="color: #facc15; margin-left: 10px;">WF/B/R CIGBN</small>
            </a>

            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/services">Nos Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/packs">Packs Tout-en-un</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/gallery">Galerie</a>
                    </li>
                </ul>
            </div>
            <div class="ms-4 d-flex">
                <a href="tel:+229XXXXXXX" class="nav-link-custom me-3"><i class="fas fa-phone"></i></a>
                <a href="https://wa.me/229XXXXXXX" target="_blank" class="nav-link-custom me-3"><i class="fab fa-whatsapp"></i></a>
                <a href="https://facebook.com" target="_blank" class="nav-link-custom"><i class="fab fa-facebook-f"></i></a>
            </div>
        </div>
    </nav>

    <section class="service-detail">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="/images/tourisme.jpg" alt="Visites Touristiques" class="img-fluid service-img-detail shadow-sm">
                </div>
                <div class="col-md-6">
                    <h2 class="fw-bold mb-4">Visites Touristiques</h2>
                    <p class="lead">Explorez les merveilles du Bénin avec nos visites guidées personnalisées. Découvrez les parcs nationaux, les plages paradisiaques et les sites culturels riches en histoire, accompagnés par des guides experts.</p>
                    <ul class="list-unstyled mb-4">
                        <li><i class="fas fa-check text-success me-2"></i>Circuits sur mesure</li>
                        <li><i class="fas fa-check text-success me-2"></i>Guides multilingues</li>
                        <li><i class="fas fa-check text-success me-2"></i>Transport inclus</li>
                    </ul>
                    <a href="/booking?service=tourisme" class="btn btn-primary-custom">Réserver une visite</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-4">
        <div class="container">
            <div class="row">
                <!-- Colonne 1 - Logo et description -->
                <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
                    <div class="d-flex align-items-center mb-3">
                        <span class="logo-text fs-3 fw-bold">BÉNIN LEADERS</span>
                        <small class="ms-2 text-warning">WF/B/R CIGBN</small>
                    </div>
                    <p class="text-muted">
                        Votre partenaire de confiance pour des séjours organisés au Bénin.
                        Tourisme, résidences et location de véhicules tout-en-un.
                    </p>
                    <div class="social-icons mt-4">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Colonne 2 - Liens rapides -->
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5 class="text-warning mb-4">LIENS RAPIDES</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/" class="text-white text-decoration-none">Accueil</a></li>
                        <li class="mb-2"><a href="/services" class="text-white text-decoration-none">Nos Services</a></li>
                        <li class="mb-2"><a href="/packs" class="text-white text-decoration-none">Packs</a></li>
                        <li class="mb-2"><a href="/gallery" class="text-white text-decoration-none">Galerie</a></li>
                        <li><a href="#contact" class="text-white text-decoration-none">Contact</a></li>
                    </ul>
                </div>

                <!-- Colonne 3 - Services -->
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="text-warning mb-4">NOS SERVICES</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marked-alt text-warning me-2"></i> Visites Touristiques</li>
                        <li class="mb-2"><i class="fas fa-home text-warning me-2"></i> Résidences Meublées</li>
                        <li class="mb-2"><i class="fas fa-car text-warning me-2"></i> Location de Véhicules</li>
                        <li><i class="fas fa-concierge-bell text-warning me-2"></i> Services Premium</li>
                    </ul>
                </div>

                <!-- Colonne 4 - Contact -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-warning mb-4">CONTACTEZ-NOUS</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt text-warning me-2"></i>
                            <span>123 Avenue du Tourisme, Cotonou, Bénin</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone-alt text-warning me-2"></i>
                            <span>+229 12 34 56 78</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-envelope text-warning me-2"></i>
                            <span>contact@beninleaders.com</span>
                        </li>
                        <li>
                            <i class="fas fa-clock text-warning me-2"></i>
                            <span>Lun-Ven: 8h-18h</span>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="my-4 bg-secondary">

            <!-- Copyright et mentions légales -->
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-muted">&copy; 2023 Bénin Leaders. Tous droits réservés.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-muted text-decoration-none me-3">Mentions légales</a>
                    <a href="#" class="text-muted text-decoration-none me-3">Politique de confidentialité</a>
                    <a href="#" class="text-muted text-decoration-none">Conditions générales</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
