<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourisme Bénin - Séjour Organisé</title>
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
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url("{{ asset('images/Capture d’écran 2025-08-08 213358.png') }}");
            background-size: cover;
            background-position: center;
            min-height: 500px;
            display: flex;
            align-items: center;
            position: relative;
        }
        .service-img {
            height: 150px;
            object-fit: cover;
            width: 100%;
            border-radius: 8px 8px 0 0;
        }
        .pack-card {
            border-top: 4px solid #1d4ed8;
        }
        .pack-or {
            border-top-color: #f59e0b;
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
        .btn-secondary-custom {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }
        .btn-secondary-custom:hover {
            background-color: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }

        /* Styles pour le footer */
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

        /* Styles pour la section testimonial */
        .testimonial-section {
            position: relative;
        }
        .testimonial-quote {
            font-size: 1.5rem;
            font-style: italic;
            color: #333;
            position: relative;
            padding: 0 2rem;
        }
        .testimonial-quote:before,
        .testimonial-quote:after {
            content: '"';
            font-size: 3rem;
            color: rgba(0, 0, 0, 0.1);
            position: absolute;
        }
        .testimonial-quote:before {
            top: -1rem;
            left: 0;
        }
        .testimonial-quote:after {
            bottom: -3rem;
            right: 0;
        }
        .testimonial-author {
            font-size: 1.1rem;
            color: #666;
        }
        .testimonial-author:before {
            content: "— ";
        }
        .comment-card {
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* Nouveaux styles pour les sections ajoutées */
        .about-section, .destinations-section, .news-section, .contact-section {
            padding: 60px 0;
        }
        .destination-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s;
        }
        .destination-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        .news-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .news-card:hover {
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        .contact-form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">
    <!-- Barre de navigation modifiée -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand-custom" href="#">
                <img src="/images/logo.png" alt="Logo" width="40">
                <span>BÉNIN LEADERS</span>
                <small style="color: #facc15; margin-left: 10px;">WF/B/R CIGBN</small>
            </a>

            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="home.blade.php">Accueil</a>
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

    <!-- Section Hero avec image de fond -->
    <section class="hero-section text-white">
        <div class="container text-center py-5" style="margin-top: 60px;">
            <h1 class="display-3 fw-bold mb-4">Tourisme. Résidences. Véhicules.</h1>
            <p class="lead mb-5 fs-4">Un seul clic, tout votre séjour organisé.</p>
            <div class="d-flex justify-content-center gap-4">
                <a href="#packs" class="btn btn-custom btn-primary-custom">Voir nos packs</a>
                <a href="#contact" class="btn btn-custom btn-secondary-custom">Réserver maintenant</a>
            </div>
        </div>
    </section>

    <!-- Services Section avec images -->
    <section id="services" class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Nos Services</h2>

            <div class="row g-4">
                <!-- Service 1 -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <img src="/images/tourisme.jpg" class="service-img" alt="Visites Touristiques">
                        <div class="card-body text-center p-4">
                            <h3 class="h4 fw-bold mb-3">Visites Touristiques</h3>
                            <p class="text-muted mb-4">Voice genour pra visites</p>
                            <a href="/services/tourisme" class="btn btn-outline-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <img src="/images/residence.jpg" class="service-img" alt="Résidences Meublées">
                        <div class="card-body text-center p-4">
                            <h3 class="h4 fw-bold mb-3">Residences Meublées</h3>
                            <p class="text-muted mb-4">Locaration services incluses</p>
                            <a href="/services/residence" class="btn btn-outline-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <img src="/images/vehicule.jpg" class="service-img" alt="Location de Véhicules">
                        <div class="card-body text-center p-4">
                            <h3 class="h4 fw-bold mb-3">Location de Vehicules</h3>
                            <p class="text-muted mb-4">Services inclus /fuscestinclus</p>
                            <a href="/services/vehicule" class="btn btn-outline-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Packs Section -->
    <section id="packs" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Nos Packs Tout-en-un</h2>

            <div class="row g-4">
                <!-- Pack 1 -->
                <div class="col-md-3">
                    <div class="card pack-card h-100 shadow-sm">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h3 class="h5 mb-0 fw-bold">Pack Essentiel</h3>
                        </div>
                        <div class="card-body text-center">
                            <p class="h3 fw-bold text-primary mb-3">500,000 FCFA</p>
                            <p class="text-muted mb-3">5 jours</p>
                            <p class="mb-4">Services inclus</p>
                            <a href="#" class="btn btn-primary w-100">Réserver ce pack</a>
                        </div>
                    </div>
                </div>

                <!-- Pack 2 -->
                <div class="col-md-3">
                    <div class="card pack-card h-100 shadow-sm">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h3 class="h5 mb-0 fw-bold">Pack Avancé</h3>
                        </div>
                        <div class="card-body text-center">
                            <p class="h3 fw-bold text-primary mb-3">800,000 FCFA</p>
                            <p class="text-muted mb-3">7 jours</p>
                            <p class="mb-4">Services inclus</p>
                            <a href="#" class="btn btn-primary w-100">Réserver ce pack</a>
                        </div>
                    </div>
                </div>

                <!-- Pack 3 -->
                <div class="col-md-3">
                    <div class="card pack-card h-100 shadow-sm">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h3 class="h5 mb-0 fw-bold">Pack Premium</h3>
                        </div>
                        <div class="card-body text-center">
                            <p class="h3 fw-bold text-primary mb-3">1,200,000 FCFA</p>
                            <p class="text-muted mb-3">10 jours</p>
                            <p class="mb-4">Services inclus</p>
                            <a href="#" class="btn btn-primary w-100">Réserver ce pack</a>
                        </div>
                    </div>
                </div>

                <!-- Pack 4 -->
                <div class="col-md-3">
                    <div class="card pack-card pack-or h-100 shadow-sm">
                        <div class="card-header bg-warning text-dark text-center py-3">
                            <h3 class="h5 mb-0 fw-bold">Pack Or</h3>
                        </div>
                        <div class="card-body text-center">
                            <p class="h3 fw-bold text-warning mb-3">1,500,000 FCFA</p>
                            <p class="text-muted mb-3">12 jours</p>
                            <p class="mb-4">Services inclus</p>
                            <a href="#" class="btn btn-warning w-100">Réserver ce pack</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- À propos de nous -->
    <section class="about-section bg-white">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">À Propos de Nous</h2>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="lead">Bénin Leaders est votre partenaire de confiance pour organiser des séjours mémorables au Bénin. Fondée en 2020, notre mission est de promouvoir le tourisme local tout en offrant des solutions d'hébergement et de mobilité de haute qualité. Nous combinons expertise locale et service client exceptionnel pour garantir votre satisfaction.</p>
                    <p>Avec une équipe passionnée et des partenariats solides, nous vous accompagnons à chaque étape de votre voyage, que ce soit pour une escapade touristique, un séjour prolongé ou une location de véhicule.</p>
                </div>
                <div class="col-md-6">
                    <img src="/images/about.jpg" alt="À propos de nous" class="img-fluid rounded shadow-sm" style="max-height: 300px; object-fit: cover;">
                </div>
            </div>
        </div>
    </section>

    <!-- Destinations populaires -->
    <section class="destinations-section py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Destinations Populaires</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="destination-card">
                        <img src="/images/destination1.jpg" alt="Ganvié" class="img-fluid" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">Ganvié</h4>
                            <p class="text-muted">Le village sur pilotis, un joyau culturel.</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Découvrir</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="destination-card">
                        <img src="/images/destination2.jpg" alt="Ouidah" class="img-fluid" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">Ouidah</h4>
                            <p class="text-muted">Histoire et plages magnifiques.</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Découvrir</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="destination-card">
                        <img src="/images/destination3.jpg" alt="Porto-Novo" class="img-fluid" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h4 class="fw-bold">Porto-Novo</h4>
                            <p class="text-muted">Capitale culturelle vibrante.</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Découvrir</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Actualités -->
    <section class="news-section bg-white">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Actualités</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="news-card">
                        <img src="/images/news1.jpg" alt="Nouvelle 1" class="img-fluid" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h4 class="fw-bold">Nouveau circuit à Ganvié</h4>
                            <p class="text-muted">Découvrez notre dernier circuit lancé ce mois-ci.</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Lire plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="news-card">
                        <img src="/images/news2.jpg" alt="Nouvelle 2" class="img-fluid" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h4 class="fw-bold">Offre spéciale été</h4>
                            <p class="text-muted">Bénéficiez de 20% de réduction sur les packs.</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Lire plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="news-card">
                        <img src="/images/news3.jpg" alt="Nouvelle 3" class="img-fluid" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h4 class="fw-bold">Nouvelles résidences à Cotonou</h4>
                            <p class="text-muted">Explorez nos nouveaux logements modernes.</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Lire plus</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="contact-section py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Contactez-nous</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="contact-form">
                        <form>
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Nom" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" rows="4" placeholder="Votre message" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary-custom w-100">Envoyer</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <h4 class="fw-bold mb-3">Nos coordonnées</h4>
                    <p><i class="fas fa-map-marker-alt me-2 text-primary"></i> 123 Avenue du Tourisme, Cotonou, Bénin</p>
                    <p><i class="fas fa-phone-alt me-2 text-primary"></i> +229 12 34 56 78</p>
                    <p><i class="fas fa-envelope me-2 text-primary"></i> contact@beninleaders.com</p>
                    <p><i class="fas fa-clock me-2 text-primary"></i> Lun-Ven: 8h-18h</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="contact" class="py-5 bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h2 class="text-center mb-4 fw-bold">FAQ / Assistance client</h2>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="chatCheck">
                                <label class="form-check-label" for="chatCheck">Chat en ligne</label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="whatsappCheck" checked>
                                <label class="form-check-label" for="whatsappCheck">WhatsApp direct</label>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-envelope me-2 text-muted"></i>
                                <span>E-mail</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section Modifiée -->
    <section class="py-5 bg-light position-relative">
        <div class="container">
            <!-- Citation principale conforme à l'image -->
            <div class="text-center mb-5">
                <p class="testimonial-quote mb-4">"Excellent s'ajour! Les résidences étaient confortables et les exeursions"</p>
                <p class="testimonial-author">Jean Dupani</p>
            </div>

            <!-- Formulaire d'ajout de commentaire -->
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card comment-card border-0">
                        <div class="card-body p-4">
                            <h3 class="h4 text-center mb-4">Ajouter votre commentaire</h3>
                            <form id="commentForm">
                                <div class="mb-3">
                                    <textarea class="form-control" rows="4" placeholder="Votre expérience avec nous..." required></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <input type="text" class="form-control" placeholder="Votre nom" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="email" class="form-control" placeholder="Votre email">
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-warning px-4">Publier</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des commentaires existants -->
            <div id="commentsList" class="row mt-5 justify-content-center">
                <!-- Les commentaires seront ajoutés ici via JavaScript -->
            </div>
        </div>
    </section>

    <!-- Payment Methods -->
    <section class="py-4 bg-white">
        <div class="container">
            <div class="d-flex justify-content-center gap-4">
                <img src="/images/mtn.png" alt="MTN" height="30">
                <img src="/images/moov.png" alt="Moov" height="30">
                <img src="/images/visa.png" alt="Visa" height="30">
                <img src="/images/paypal.png" alt="PayPal" height="30">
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
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Accueil</a></li>
                        <li class="mb-2"><a href="#services" class="text-white text-decoration-none">Nos Services</a></li>
                        <li class="mb-2"><a href="#packs" class="text-white text-decoration-none">Packs</a></li>
                        <li class="mb-2"><a href="#galerie" class="text-white text-decoration-none">Galerie</a></li>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Gestion des commentaires
        document.getElementById('commentForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const commentText = this.querySelector('textarea').value;
            const userName = this.querySelector('input[type="text"]').value;

            if(commentText && userName) {
                const commentHTML = `
                    <div class="col-md-8 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <p class="testimonial-quote mb-2">"${commentText}"</p>
                                <p class="testimonial-author">${userName}</p>
                            </div>
                        </div>
                    </div>
                `;

                document.getElementById('commentsList').insertAdjacentHTML('afterbegin', commentHTML);
                this.reset();

                // Notification visuelle
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success alert-dismissible fade show text-center';
                alertDiv.style.position = 'fixed';
                alertDiv.style.top = '20px';
                alertDiv.style.left = '50%';
                alertDiv.style.transform = 'translateX(-50%)';
                alertDiv.style.zIndex = '1100';
                alertDiv.innerHTML = `
                    Merci pour votre commentaire !
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `;

                document.body.appendChild(alertDiv);

                // Fermeture automatique après 3 secondes
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alertDiv);
                    bsAlert.close();
                }, 3000);
            }
        });
    </script>
</body>
</html>
