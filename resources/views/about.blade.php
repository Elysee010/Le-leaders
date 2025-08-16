
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos - Bénin Leaders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        /* Smooth scrolling and global styles */
        html {
            scroll-behavior: smooth;
        }
        body {
            overflow-x: hidden;
            position: relative;
        }

        /* Loading animation */
        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #1e40af;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease-out;
        }
        #loader .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #facc15;
            border-top: 5px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Navbar styles */
        .navbar-custom {
            background: transparent;
            padding: 15px 0;
            position: fixed;
            width: 100%;
            z-index: 1000;
            transition: background-color 0.3s ease, padding 0.3s ease;
        }
        .navbar-custom.scrolled {
            background: #1e40af;
            padding: 10px 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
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
            position: relative;
            transition: color 0.3s ease;
        }
        .nav-link-custom::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: #facc15;
            transition: width 0.3s ease;
        }
        .nav-link-custom:hover::after {
            width: 100%;
        }
        .nav-link-custom:hover {
            color: #facc15 !important;
        }
        .payment-icons {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .payment-icons img {
            height: 30px;
            transition: transform 0.3s ease, opacity 0.3s ease;
            border-radius: 4px;
            padding: 2px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .payment-icons img:hover {
            transform: scale(1.1);
            opacity: 0.9;
        }

        /* About Hero Section */
        .about-hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url("/images/about-hero.jpeg");
            background-size: cover;
            background-position: center;
            min-height: 400px;
            display: flex;
            align-items: center;
            position: relative;
            animation: fadeIn 1.5s ease-in-out;
        }
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Enhanced About Section */
        .about-section {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            padding: 100px 0;
        }
        .about-section .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 50px;
            font-size: 2.5rem;
            color: #1e40af;
        }
        .about-section .section-title:after {
            content: '';
            position: absolute;
            width: 60px;
            height: 4px;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: #facc15;
        }
        .about-img-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        .about-img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .about-img-wrapper:hover .about-img {
            transform: scale(1.05);
        }
        .about-badge {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: #facc15;
            color: #1e40af;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .stats-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .stats-card h3 {
            color: #1e40af;
            font-size: 2rem;
            font-weight: 700;
        }
        .stats-card p {
            color: #4b5563;
            font-size: 1rem;
            margin: 0;
        }
        .about-text .lead {
            font-size: 1.25rem;
            color: #333;
            line-height: 1.6;
        }
        .about-text p {
            color: #4b5563;
            font-size: 1rem;
            line-height: 1.8;
        }
        .btn-about {
            background: #1e40af;
            color: #fff;
            padding: 12px 30px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-about:hover {
            background: #facc15;
            color: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Team Section */
        .team-section {
            background: #ffffff;
            padding: 80px 0;
        }
        .team-section .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 50px;
            font-size: 2.5rem;
            color: #1e40af;
        }
        .team-section .section-title:after {
            content: '';
            position: absolute;
            width: 60px;
            height: 4px;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: #facc15;
        }
        .team-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .team-card:hover {
            transform: translateY(-10px);
        }
        .team-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .team-card:hover .team-img {
            transform: scale(1.05);
        }
        .team-card .card-body {
            padding: 20px;
            text-align: center;
        }
        .team-card h4 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 5px;
        }
        .team-card p {
            font-size: 1rem;
            color: #4b5563;
            margin-bottom: 10px;
        }

        /* Footer */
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
            transition: all 0.3s ease;
        }
        .social-icons a:hover {
            background-color: #facc15;
            color: #1e40af !important;
            transform: translateY(-3px);
        }

        /* Payment methods section */
        .payment-methods img {
            height: 30px;
            margin: 0 10px;
            transition: transform 0.3s ease;
        }
        .payment-methods img:hover {
            transform: scale(1.1);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .about-hero-section {
                min-height: 300px;
            }
            .navbar-custom {
                background: #1e40af;
            }
            .navbar-brand-custom {
                font-size: 1.2rem;
            }
            .about-section, .team-section {
                padding: 60px 0;
            }
            .about-img {
                height: 300px;
            }
            .about-section .section-title, .team-section .section-title {
                font-size: 2rem;
            }
            .stats-card {
                margin-bottom: 20px;
            }
            .team-img {
                height: 200px;
            }
            .team-card h4 {
                font-size: 1.25rem;
            }
            .team-card p {
                font-size: 0.9rem;
            }
            .payment-icons img {
                height: 25px;
            }
        }
    </style>
</head>
<body class="bg-light">
    <!-- Loader -->
    <div id="loader">
        <div class="spinner"></div>
    </div>

    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand-custom" href="#">
                <img src="/images/logo.png" alt="Logo" width="40">
                <span>BÉNIN LEADERS</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/home">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/packs">Packs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/gallery">Galerie</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="/about">APropos</a>
                    </li>
                </ul>
                <div class="ms-4 d-flex align-items-center">
                    <div class="payment-icons me-3">
                        <!-- Rempli dynamiquement par JavaScript -->
                    </div>
                    <a href="tel:+22912345678" class="nav-link-custom me-3"><i class="fas fa-phone"></i></a>
                    <a href="https://wa.me/22912345678" target="_blank" class="nav-link-custom me-3"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://facebook.com" target="_blank" class="nav-link-custom"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="about-hero-section text-white">
        <div class="container text-center py-5" style="margin-top: 60px;">
            <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeIn">À Propos de Bénin Leaders</h1>
            <p class="lead mb-5 fs-4 animate__animated animate__fadeIn" style="animation-delay: 0.3s;">Votre partenaire pour découvrir le Bénin autrement</p>
            <a href="#about" class="btn btn-custom btn-primary-custom animate__animated animate__fadeInUp" style="animation-delay: 0.6s;">En savoir plus</a>
        </div>
    </section>

    <!-- À Propos de Nous -->
    <section id="about" class="about-section bg-white">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold section-title animate__animated animate__fadeIn">Notre Histoire</h2>
            <div class="row align-items-center">
                <div class="col-md-6 about-text animate__animated animate__fadeInLeft" style="animation-delay: 0.2s;">
                    <h3 class="fw-bold mb-3" style="color: #1e40af;">Votre Partenaire pour un Bénin Inoubliable</h3>
                    <p class="lead">Fondée en 2020, Bénin Leaders est une agence de tourisme dédiée à offrir des expériences uniques au cœur du Bénin. Notre mission est de promouvoir la richesse culturelle, historique et naturelle du pays à travers des séjours sur mesure, combinant tourisme, hébergement de qualité et solutions de mobilité.</p>
                    <p>Avec une équipe passionnée et des partenariats locaux solides, nous mettons un point d’honneur à offrir un service client exceptionnel, garantissant confort, sécurité et satisfaction à chaque étape de votre voyage.</p>
                    <a href="#contact" class="btn btn-about mt-4">Nous Contacter</a>
                </div>
                <div class="col-md-6 animate__animated animate__fadeInRight" style="animation-delay: 0.4s;">
                    <div class="about-img-wrapper">
                        <img src="/images/about.jpeg" alt="À propos de nous" class="about-img">
                        <div class="about-badge">
                            <h5 class="mb-0">Depuis 2020</h5>
                            <p class="mb-0 small">Au service du tourisme béninois</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-5 g-4">
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.6s;">
                    <div class="stats-card">
                        <h3>500+</h3>
                        <p>Clients Satisfaits</p>
                    </div>
                </div>
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.8s;">
                    <div class="stats-card">
                        <h3>50+</h3>
                        <p>Destinations Uniques</p>
                    </div>
                </div>
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 1s;">
                    <div class="stats-card">
                        <h3>24/7</h3>
                        <p>Support Client</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Équipe -->
    <section class="team-section py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold section-title animate__animated animate__fadeIn">Notre Équipe</h2>
            <div class="row g-4">
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                    <div class="team-card">
                        <img src="/images/team1.jpeg" alt="Membre 1" class="team-img">
                        <div class="card-body">
                            <h4>Marie Akossiwa</h4>
                            <p>Fondatrice & CEO</p>
                            <p class="text-muted">Passionnée par le tourisme, Marie guide l’agence avec une vision de promouvoir le Bénin à l’international.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                    <div class="team-card">
                        <img src="/images/team2.jpeg" alt="Membre 2" class="team-img">
                        <div class="card-body">
                            <h4>Jean Kodjo</h4>
                            <p>Responsable des Opérations</p>
                            <p class="text-muted">Jean veille à ce que chaque séjour soit parfaitement organisé, du transport à l’hébergement.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
                    <div class="team-card">
                        <img src="/images/team3.jpeg" alt="Membre 3" class="team-img">
                        <div class="card-body">
                            <h4>Aïssa Dossou</h4>
                            <p>Guide Touristique</p>
                            <p class="text-muted">Aïssa partage sa connaissance approfondie de la culture béninoise avec nos visiteurs.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Payment Methods -->
    <section class="py-4 bg-white payment-methods">
        <div class="container">
            <div class="d-flex justify-content-center gap-4" id="paymentMethodsFooter">
                <!-- Les moyens de paiement seront remplis dynamiquement via JavaScript -->
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-4">
        <div class="container">
            <div class="row">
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
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5 class="text-warning mb-4">LIENS RAPIDES</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/home" class="text-white text-decoration-none">Accueil</a></li>
                        <li class="mb-2"><a href="/services" class="text-white text-decoration-none">Nos Services</a></li>
                        <li class="mb-2"><a href="/packs" class="text-white text-decoration-none">Packs</a></li>
                        <li class="mb-2"><a href="/gallery" class="text-white text-decoration-none">Galerie</a></li>
                        <li><a href="/about" class="text-white text-decoration-none">À Propos</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="text-warning mb-4">NOS SERVICES</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marked-alt text-warning me-2"></i> Visites Touristiques</li>
                        <li class="mb-2"><i class="fas fa-home text-warning me-2"></i> Résidences Meublées</li>
                        <li class="mb-2"><i class="fas fa-car text-warning me-2"></i> Location de Véhicules</li>
                        <li><i class="fas fa-concierge-bell text-warning me-2"></i> Services Premium</li>
                    </ul>
                </div>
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
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-muted">&copy; 2025 Bénin Leaders. Tous droits réservés.</p>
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
        // Loader
        window.addEventListener('load', () => {
            const loader = document.getElementById('loader');
            if (loader) {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }
        });

        // Sticky navbar
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar-custom');
            if (navbar) {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }
        });

        // Gestion du formulaire de contact
        const contactForm = document.querySelector('.contact-form form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const name = this.querySelector('#name').value;
                const email = this.querySelector('#email').value;
                const message = this.querySelector('#message').value;
                if (name && email && message) {
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-success alert-dismissible fade show text-center';
                    alertDiv.style.position = 'fixed';
                    alertDiv.style.top = '20px';
                    alertDiv.style.left = '50%';
                    alertDiv.style.transform = 'translateX(-50%)';
                    alertDiv.style.zIndex = '1100';
                    alertDiv.innerHTML = `
                        Merci pour votre message, ${name} ! Nous vous répondrons bientôt.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;
                    document.body.appendChild(alertDiv);
                    this.reset();
                    setTimeout(() => {
                        const bsAlert = new bootstrap.Alert(alertDiv);
                        bsAlert.close();
                    }, 3000);
                }
            });
        }

        // Gestion de la géolocalisation et moyens de paiement
        async function fetchUserCountry() {
            try {
                const response = await fetch('https://ipapi.co/json/');
                const data = await response.json();
                return data.country_code;
            } catch (error) {
                console.error('Erreur lors de la récupération du pays:', error);
                return 'BJ'; // Par défaut, Bénin
            }
        }

        // Configuration des devises et moyens de paiement par pays
        const currencyConfig = {
            'FR': { currency: 'EUR', rate: 0.001524, symbol: '€', paymentMethods: ['paypal', 'visa'] },
            'US': { currency: 'USD', rate: 0.001667, symbol: '$', paymentMethods: ['paypal', 'visa'] },
            'NG': { currency: 'NGN', rate: 2.5, symbol: '₦', paymentMethods: ['mtn', 'visa', 'paypal'] },
            'BJ': { currency: 'XOF', rate: 1, symbol: 'FCFA', paymentMethods: ['mtn', 'moov', 'celtis', 'paypal', 'visa'] },
            'TG': { currency: 'XOF', rate: 1, symbol: 'FCFA', paymentMethods: ['mtn', 'moov', 'paypal', 'visa'] },
            'GH': { currency: 'GHS', rate: 0.025, symbol: 'GH₵', paymentMethods: ['mtn', 'visa', 'paypal'] },
            'default': { currency: 'USD', rate: 0.001667, symbol: '$', paymentMethods: ['paypal', 'visa'] }
        };

        // Configuration des moyens de paiement avec leurs images et routes
        const paymentMethodsConfig = {
            'mtn': { name: 'MTN', image: '/images/mtn.jpeg', route: '/payment-form' },
            'moov': { name: 'Moov', image: '/images/moov.png', route: '/payment-form' },
            'celtis': { name: 'Celtis', image: '/images/celtis.png', route: '/payment-form' },
            'paypal': { name: 'PayPal', image: '/images/paypal.jpeg', route: '/payment-paypal' },
            'visa': { name: 'Visa', image: '/images/visa.jpeg', route: '/payment-visa' }
        };

        // Mettre à jour les moyens de paiement
        async function updatePaymentMethods() {
            const countryCode = await fetchUserCountry();
            const config = currencyConfig[countryCode] || currencyConfig['default'];

            // Mettre à jour les moyens de paiement dans le footer
            const paymentMethodsFooter = document.getElementById('paymentMethodsFooter');
            if (paymentMethodsFooter) {
                paymentMethodsFooter.innerHTML = '';
                config.paymentMethods.forEach(method => {
                    const methodConfig = paymentMethodsConfig[method];
                    if (methodConfig) {
                        const a = document.createElement('a');
                        a.href = `${methodConfig.route}?method=${method}&pack_id=essentiel&amount=500000&currency=${config.currency}`;
                        a.className = 'payment-method-link';
                        a.setAttribute('data-method', method);
                        const img = document.createElement('img');
                        img.src = methodConfig.image;
                        img.alt = methodConfig.name;
                        img.height = 30;
                        img.className = 'payment-method';
                        a.appendChild(img);
                        paymentMethodsFooter.appendChild(a);
                    }
                });
            }

            // Mettre à jour les moyens de paiement dans la navbar
            const paymentIcons = document.querySelector('.payment-icons');
            if (paymentIcons) {
                paymentIcons.innerHTML = '';
                config.paymentMethods.forEach(method => {
                    const methodConfig = paymentMethodsConfig[method];
                    if (methodConfig) {
                        const a = document.createElement('a');
                        a.href = `${methodConfig.route}?method=${method}&pack_id=essentiel&amount=500000&currency=${config.currency}`;
                        a.className = 'payment-method-link';
                        a.setAttribute('data-method', method);
                        const img = document.createElement('img');
                        img.src = methodConfig.image;
                        img.alt = methodConfig.name;
                        img.height = 30;
                        a.appendChild(img);
                        paymentIcons.appendChild(a);
                    }
                });
            }
        }

        // Exécuter la mise à jour au chargement de la page
        document.addEventListener('DOMContentLoaded', () => {
            console.log('Page À Propos chargée, exécution de updatePaymentMethods');
            updatePaymentMethods();
        });
    </script>
</body>
</html>
