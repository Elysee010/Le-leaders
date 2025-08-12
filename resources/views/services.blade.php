<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bénin Leaders - Nos Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --primary: #1e40af;
            --secondary: #facc15;
            --dark: #1e3a8a;
            --light: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
            background-color: var(--light);
        }

        /* Navigation améliorée */
        .navbar-custom {
            background: linear-gradient(135deg, var(--dark), var(--primary));
            padding: 12px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .navbar-brand-custom {
            display: flex;
            align-items: center;
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            text-decoration: none;
            transition: transform 0.3s;
        }

        .navbar-brand-custom:hover {
            transform: translateX(5px);
        }

        .nav-link-custom {
            color: white !important;
            margin: 0 12px;
            font-weight: 500;
            position: relative;
            padding: 8px 0 !important;
        }

        .nav-link-custom::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--secondary);
            transition: width 0.3s ease;
        }

        .nav-link-custom:hover::after,
        .nav-link-custom.active::after {
            width: 100%;
        }

        .nav-link-custom:hover {
            color: var(--secondary) !important;
        }

        /* Section Services améliorée */
        .service-section {
            padding: 5rem 0;
            background-color: white;
            position: relative;
            overflow: hidden;
        }

        .service-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('/images/pattern.png') repeat;
            opacity: 0.03;
            z-index: 0;
        }

        .section-title {
            position: relative;
            margin-bottom: 3.5rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-title::after {
            content: "";
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }

        .service-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            position: relative;
            z-index: 1;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
        }

        .service-img-container {
            overflow: hidden;
            height: 220px;
            position: relative;
        }

        .service-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .service-card:hover .service-img {
            transform: scale(1.05);
        }

        .service-img-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40%;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        }

        .service-card-body {
            padding: 1.75rem;
            text-align: center;
            background-color: white;
        }

        .service-title {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.25rem;
        }

        .service-text {
            color: #5a5a5a;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .btn-service {
            background-color: var(--secondary);
            color: var(--primary);
            border: none;
            font-weight: 600;
            padding: 0.5rem 1.75rem;
            border-radius: 50px;
            transition: all 0.3s;
            box-shadow: 0 4px 8px rgba(250, 204, 21, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-service:hover {
            background-color: #eab308;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(250, 204, 21, 0.4);
        }

        .btn-service::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }

        .btn-service:hover::before {
            left: 100%;
        }

        /* Footer amélioré */
        footer {
            background: linear-gradient(135deg, var(--dark), var(--primary)) !important;
            padding-top: 4rem !important;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background: var(--secondary);
        }

        .footer-logo {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.7;
        }

        .social-icons {
            display: flex;
            gap: 12px;
            margin-top: 1.5rem;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.3s;
            color: white;
            font-size: 1.1rem;
        }

        .social-icons a:hover {
            background-color: var(--secondary);
            color: var(--primary) !important;
            transform: translateY(-3px);
        }

        .footer-heading {
            color: var(--secondary);
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            position: relative;
            padding-bottom: 0.75rem;
        }

        .footer-heading::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: var(--secondary);
        }

        .footer-list {
            list-style: none;
            padding: 0;
        }

        .footer-list li {
            margin-bottom: 0.75rem;
        }

        .footer-list a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }

        .footer-list a:hover {
            color: var(--secondary) !important;
            transform: translateX(5px);
        }

        .footer-list i {
            margin-right: 8px;
            color: var(--secondary);
            font-size: 0.9rem;
        }

        .payment-methods {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 1rem;
        }

        .payment-methods img {
            height: 30px;
            border-radius: 4px;
            transition: transform 0.3s;
        }

        .payment-methods img:hover {
            transform: scale(1.1);
        }

        .footer-divider {
            border-color: rgba(255, 255, 255, 0.1) !important;
            margin: 2rem 0;
        }

        .copyright {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: color 0.3s;
            margin-left: 1rem;
        }

        .footer-links a:hover {
            color: var(--secondary);
        }

        /* Animations */
        .animate-up {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 992px) {
            .navbar-brand-custom {
                font-size: 1.3rem;
            }

            .section-title {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 768px) {
            .service-section {
                padding: 3rem 0;
            }

            .service-card {
                margin-bottom: 1.5rem;
            }

            .footer-col {
                margin-bottom: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Barre de navigation améliorée -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand-custom" href="/">
                <img src="/images/logo.png" alt="Logo" width="40">
                <span class="ms-2">BÉNIN LEADERS</span>
                <small class="ms-2" style="color: var(--secondary);">WF/B/R CIGBN</small>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="/services">Nos Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/packs">Packs Tout-en-un</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/gallery">Galerie</a>
                    </li>
                </ul>
                <div class="ms-lg-4 d-flex align-items-center">
                    <a href="tel:+229XXXXXXX" class="nav-link-custom me-3"><i class="fas fa-phone"></i></a>
                    <a href="https://wa.me/229XXXXXXX" target="_blank" class="nav-link-custom me-3"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://facebook.com" target="_blank" class="nav-link-custom"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Section Services améliorée -->
    <section class="service-section">
        <div class="container">
            <h2 class="text-center section-title animate__animated animate__fadeIn">Nos Services</h2>

            <div class="row g-4">
                <!-- Service 1 -->
                <div class="col-md-4 animate__animated animate-up" style="animation-delay: 0.1s;">
                    <div class="card service-card" id="tourisme">
                        <div class="service-img-container">
                            <img src="/images/tour.jpeg" class="service-img" alt="Visites Touristiques">
                            <div class="service-img-overlay"></div>
                        </div>
                        <div class="service-card-body">
                            <h3 class="service-title">Visites Touristiques</h3>
                            <p class="service-text">Découvrez des circuits culturels, naturels et historiques avec des guides professionnels. Langues parlées : FR, EN. Personnalisation disponible.</p>
                            <a href="#tourisme" class="btn btn-service">En savoir plus</a>
                        </div>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="col-md-4 animate__animated animate-up" style="animation-delay: 0.3s;">
                    <div class="card service-card" id="residence">
                        <div class="service-img-container">
                            <img src="/images/residence.jpeg" class="service-img" alt="Résidences Meublées">
                            <div class="service-img-overlay"></div>
                        </div>
                        <div class="service-card-body">
                            <h3 class="service-title">Résidences Meublées</h3>
                            <p class="service-text">Localisation dans tout le Bénin, zones à forte demande. Équipements modernes, sécurité et flexibilité.</p>
                            <a href="#residence" class="btn btn-service">En savoir plus</a>
                        </div>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="col-md-4 animate__animated animate-up" style="animation-delay: 0.5s;">
                    <div class="card service-card" id="vehicle">
                        <div class="service-img-container">
                            <img src="/images/vehicle.jpeg" class="service-img" alt="Location de Véhicules">
                            <div class="service-img-overlay"></div>
                        </div>
                        <div class="service-card-body">
                            <h3 class="service-title">Location de Véhicules</h3>
                            <p class="service-text">Gammes : économique, luxe, SUV, minibus. Avec ou sans chauffeur. Tarification transparente.</p>
                            <a href="#vehicle" class="btn btn-service">En savoir plus</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer amélioré -->
    <footer>
        <div class="container">
            <div class="row">
                <!-- Colonne 1 - Logo et description -->
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-logo">
                        <img src="/images/logo.png" alt="Logo" width="40">
                        <span class="ms-2 fs-4 fw-bold text-white">BÉNIN LEADERS</span>
                        <small class="ms-2" style="color: var(--secondary);">WF/B/R CIGBN</small>
                    </div>
                    <p class="footer-description">
                        Votre partenaire de confiance pour des séjours organisés au Bénin.
                        Tourisme, résidences et location de véhicules tout-en-un.
                    </p>
                    <div class="social-icons">
                        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Colonne 2 - Contact -->
                <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
                    <h5 class="footer-heading">CONTACTEZ-NOUS</h5>
                    <ul class="footer-list">
                        <li>
                            <a href="#">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>123 Avenue du Tourisme, Cotonou, Bénin</span>
                            </a>
                        </li>
                        <li>
                            <a href="tel:+22912345678">
                                <i class="fas fa-phone-alt"></i>
                                <span>+229 12 34 56 78</span>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:contact@beninleaders.com">
                                <i class="fas fa-envelope"></i>
                                <span>contact@beninleaders.com</span>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-clock"></i>
                                <span>Lun-Ven: 8h-18h</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Colonne 3 - Paiements -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-heading">MOYENS DE PAIEMENT</h5>
                    <div class="payment-methods">
                        <img src="/images/mtn.jpeg" alt="MTN" title="MTN Mobile Money">
                        <img src="/images/moov.png" alt="Moov" title="Moov Money">
                        <img src="/images/visa.jpeg" alt="Visa" title="Visa">
                        
                        <img src="/images/paypal.jpeg" alt="PayPal" title="PayPal">
                    </div>

                    <h5 class="footer-heading mt-4">ASSISTANCE CLIENT</h5>
                    <ul class="footer-list">
                        <li>
                            <a href="https://wa.me/22912345678" target="_blank">
                                <i class="fab fa-whatsapp"></i>
                                <span>WhatsApp direct</span>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:support@beninleaders.com">
                                <i class="fas fa-envelope"></i>
                                <span>E-mail de support</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="footer-divider">

            <!-- Copyright et mentions légales -->
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="copyright mb-0">&copy; 2023 Bénin Leaders. Tous droits réservés.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="footer-links">
                        <a href="#">Mentions légales</a>
                        <a href="#">Politique de confidentialité</a>
                        <a href="#">Conditions générales</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation au scroll
        document.addEventListener('DOMContentLoaded', function() {
            const animateElements = document.querySelectorAll('.animate-up');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate__fadeInUp');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1
            });

            animateElements.forEach(el => observer.observe(el));

            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar-custom');
                if (window.scrollY > 50) {
                    navbar.style.padding = '8px 0';
                    navbar.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.15)';
                } else {
                    navbar.style.padding = '12px 0';
                    navbar.style.boxShadow = 'none';
                }
            });
        });
    </script>
</body>
</html>
