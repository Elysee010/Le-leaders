<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bénin Leaders - Packs Tout-en-un</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .navbar-custom {
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
            padding: 15px 0;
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
        .pack-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s;
            height: 100%;
            border-top: 4px solid #1d4ed8;
        }
        .pack-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .pack-or {
            border-top-color: #f59e0b !important;
        }
        .btn-pack {
            font-weight: bold;
            padding: 8px 20px;
            border: none;
            transition: all 0.3s;
        }
        .btn-pack:hover {
            transform: translateY(-2px);
        }
        .btn-primary-pack {
            background-color: #1d4ed8;
            color: white;
        }
        .btn-primary-pack:hover {
            background-color: #1e40af;
        }
        .btn-or-pack {
            background-color: #f59e0b;
            color: black;
        }
        .btn-or-pack:hover {
            background-color: #eab308;
        }
        footer {
            background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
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
        }
        .section-title {
            position: relative;
            margin-bottom: 3rem;
        }
        .section-title:after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #facc15;
        }
        .pack-price {
            font-size: 1.75rem;
            font-weight: bold;
            margin: 1rem 0;
        }
        .pack-duration {
            color: #6c757d;
            font-size: 1.1rem;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand-custom" href="/">
                <img src="/images/logo.png" alt="Logo" width="40">
                <span class="ms-2">BÉNIN LEADERS</span>
                <small class="ms-2" style="color: #facc15;">WF/B/R CIGBN</small>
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
                        <a class="nav-link nav-link-custom active" href="/packs">Packs Tout-en-un</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/gallery">Galerie</a>
                    </li>
                </ul>
                <div class="ms-4 d-flex">
                    <a href="tel:+229XXXXXXX" class="nav-link-custom me-3"><i class="fas fa-phone"></i></a>
                    <a href="https://wa.me/229XXXXXXX" target="_blank" class="nav-link-custom me-3"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://facebook.com" target="_blank" class="nav-link-custom"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Section Packs -->
    <section class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center fw-bold mb-5 section-title">Nos Packs Tout-en-un</h2>

            <div class="row g-4">
                <!-- Pack 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="card pack-card shadow-sm h-100">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h3 class="h5 mb-0 fw-bold">Pack Essentiel</h3>
                        </div>
                        <div class="card-body text-center">
                            <p class="pack-price text-primary">500,000 FCFA</p>
                            <p class="pack-duration mb-3">5 jours</p>
                            <ul class="list-unstyled text-start mb-4 px-3">
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Visites touristiques</li>
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Résidence standard</li>
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Véhicule économique</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Assistance 24/7</li>
                            </ul>
                            <a href="https://wa.me/229XXXXXXX" class="btn btn-primary-pack btn-pack w-100">Réserver ce pack</a>
                        </div>
                    </div>
                </div>

                <!-- Pack 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="card pack-card shadow-sm h-100">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h3 class="h5 mb-0 fw-bold">Pack Avancé</h3>
                        </div>
                        <div class="card-body text-center">
                            <p class="pack-price text-primary">800,000 FCFA</p>
                            <p class="pack-duration mb-3">7 jours</p>
                            <ul class="list-unstyled text-start mb-4 px-3">
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Visites premium</li>
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Résidence confort</li>
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Véhicule intermédiaire</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Guide touristique</li>
                            </ul>
                            <a href="https://wa.me/229XXXXXXX" class="btn btn-primary-pack btn-pack w-100">Réserver ce pack</a>
                        </div>
                    </div>
                </div>

                <!-- Pack 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="card pack-card shadow-sm h-100">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h3 class="h5 mb-0 fw-bold">Pack Premium</h3>
                        </div>
                        <div class="card-body text-center">
                            <p class="pack-price text-primary">1,200,000 FCFA</p>
                            <p class="pack-duration mb-3">10 jours</p>
                            <ul class="list-unstyled text-start mb-4 px-3">
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Visites VIP</li>
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Résidence luxe</li>
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Véhicule haut de gamme</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Chauffeur privé</li>
                            </ul>
                            <a href="https://wa.me/229XXXXXXX" class="btn btn-primary-pack btn-pack w-100">Réserver ce pack</a>
                        </div>
                    </div>
                </div>

                <!-- Pack 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="card pack-card shadow-sm h-100 pack-or">
                        <div class="card-header bg-warning text-dark text-center py-3">
                            <h3 class="h5 mb-0 fw-bold">Pack Or</h3>
                        </div>
                        <div class="card-body text-center">
                            <p class="pack-price text-warning">1,500,000 FCFA</p>
                            <p class="pack-duration mb-3">12 jours</p>
                            <ul class="list-unstyled text-start mb-4 px-3">
                                <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> Expérience exclusive</li>
                                <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> Suite VIP</li>
                                <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> Véhicule premium</li>
                                <li><i class="fas fa-check text-warning me-2"></i> Service personnalisé 24/7</li>
                            </ul>
                            <a href="https://wa.me/229XXXXXXX" class="btn btn-or-pack btn-pack w-100">Réserver ce pack</a>
                        </div>
                    </div>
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
                        <img src="/images/logo.png" alt="Logo" width="40">
                        <span class="ms-2 fs-3 fw-bold">BÉNIN LEADERS</span>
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

                <!-- Colonne 2 - Contact -->
                <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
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

                <!-- Colonne 3 - Paiements -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-warning mb-4">MOYENS DE PAIEMENT</h5>
                    <div class="d-flex flex-wrap gap-3">
                        <img src="/images/mtn.png" alt="MTN" height="40">
                        <img src="/images/moov.png" alt="Moov" height="40">
                        <img src="/images/visa.png" alt="Visa" height="40">
                        <img src="/images/paypal.png" alt="PayPal" height="40">
                    </div>
                    <div class="mt-4">
                        <h5 class="text-warning mb-3">ASSISTANCE CLIENT</h5>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fab fa-whatsapp text-warning me-2"></i>
                            <span>WhatsApp direct</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-envelope text-warning me-2"></i>
                            <span>E-mail</span>
                        </div>
                    </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
