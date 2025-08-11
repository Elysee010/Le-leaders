<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bénin Leaders - Galerie</title>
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
        .gallery-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .gallery-img:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .testimonial-quote {
            font-size: 1.25rem;
            font-style: italic;
            color: #333;
            position: relative;
            padding: 0 2rem;
        }
        .testimonial-quote:before,
        .testimonial-quote:after {
            content: '"';
            font-size: 2.5rem;
            color: rgba(0, 0, 0, 0.1);
            position: absolute;
        }
        .testimonial-quote:before {
            top: -1rem;
            left: 0;
        }
        .testimonial-quote:after {
            bottom: -2rem;
            right: 0;
        }
        .testimonial-author {
            font-size: 1rem;
            color: #666;
        }
        .testimonial-author:before {
            content: "— ";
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
                        <a class="nav-link nav-link-custom" href="/packs">Packs Tout-en-un</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="/gallery">Galerie</a>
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

    <!-- Section Galerie -->
    <section class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center fw-bold mb-5 section-title">Galerie / Expériences Clients</h2>

            <div class="row g-4">
                <!-- Image 1 -->
                <div class="col-lg-4 col-md-6">
                    <img src="/images/gallery1.jpg" alt="Galerie 1" class="gallery-img">
                </div>
                <!-- Image 2 -->
                <div class="col-lg-4 col-md-6">
                    <img src="/images/gallery2.jpg" alt="Galerie 2" class="gallery-img">
                </div>
                <!-- Image 3 -->
                <div class="col-lg-4 col-md-6">
                    <img src="/images/gallery3.jpg" alt="Galerie 3" class="gallery-img">
                </div>
                <!-- Image 4 -->
                <div class="col-lg-4 col-md-6">
                    <img src="/images/gallery4.jpg" alt="Galerie 4" class="gallery-img">
                </div>
                <!-- Image 5 -->
                <div class="col-lg-4 col-md-6">
                    <img src="/images/gallery5.jpg" alt="Galerie 5" class="gallery-img">
                </div>
                <!-- Image 6 -->
                <div class="col-lg-4 col-md-6">
                    <img src="/images/gallery6.jpg" alt="Galerie 6" class="gallery-img">
                </div>
            </div>

            <!-- Témoignage -->
            <div class="text-center mt-5">
                <p class="testimonial-quote">"Excellent séjour ! Les résidences étaient confortables et les excursions superbes."</p>
                <p class="testimonial-author">Jean Dupan</p>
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
