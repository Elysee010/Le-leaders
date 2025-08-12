<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez la galerie de Bénin Leaders - Expériences clients et séjours mémorables au Bénin">
    <title>Bénin Leaders - Galerie d'expériences clients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #1e3a8a;
            --primary: #1e40af;
            --accent: #facc15;
            --light: #f8f9fa;
            --dark: #212529;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand-custom {
            display: flex;
            align-items: center;
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            text-decoration: none;
            letter-spacing: 0.5px;
        }

        .nav-link-custom {
            color: white !important;
            margin: 0 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            padding: 5px 0;
        }

        .nav-link-custom:hover {
            color: var(--accent) !important;
        }

        .nav-link-custom.active:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--accent);
        }

        /* Gallery Section */
        .gallery-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .section-title {
            position: relative;
            margin-bottom: 3rem;
            font-weight: 700;
            color: var(--primary);
        }

        .section-title:after {
            content: "";
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }

        .gallery-container {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: all 0.4s ease;
        }

        .gallery-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .gallery-container:hover .gallery-img {
            transform: scale(1.05);
        }

        .gallery-overlay {
            position: absolute;
            bottom: -100%;
            left: 0;
            width: 100%;
            padding: 20px;
            background: linear-gradient(transparent, rgba(30, 58, 138, 0.9));
            color: white;
            transition: bottom 0.3s ease;
        }

        .gallery-container:hover .gallery-overlay {
            bottom: 0;
        }

        /* Testimonial */
        .testimonial-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-top: 50px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
            border-top: 4px solid var(--accent);
        }

        .testimonial-quote {
            font-size: 1.25rem;
            font-style: italic;
            color: #555;
            position: relative;
            padding: 0 2rem;
            line-height: 1.8;
        }

        .testimonial-quote:before,
        .testimonial-quote:after {
            content: '"';
            font-size: 3rem;
            color: rgba(30, 58, 138, 0.1);
            position: absolute;
            font-family: serif;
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
            font-size: 1rem;
            font-weight: 600;
            color: var(--primary);
            margin-top: 1.5rem;
            display: inline-block;
        }

        .testimonial-author:before {
            content: "— ";
        }

        /* Footer amélioré */
        footer {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary)) !important;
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

        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            z-index: 99;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            background: var(--accent);
            color: var(--primary);
            transform: translateY(-3px);
        }

        /* Responsive adjustments */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: var(--primary-dark);
                padding: 20px;
                margin-top: 15px;
                border-radius: 8px;
            }

            .nav-link-custom {
                margin: 10px 0;
            }

            .section-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body class="bg-light">
    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand-custom" href="/">
                <img src="/images/logo.png" alt="Logo" width="40">
                <span class="ms-2">BÉNIN LEADERS</span>
                <small class="ms-2" style="color: #facc15;">WF/B/R CIGBN</small>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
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
                <div class="ms-lg-4 d-flex align-items-center">
                    <a href="tel:+229XXXXXXX" class="nav-link-custom me-3"><i class="fas fa-phone"></i></a>
                    <a href="https://wa.me/229XXXXXXX" target="_blank" class="nav-link-custom me-3"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://facebook.com" target="_blank" class="nav-link-custom"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Section Galerie -->
    <section class="gallery-section">
        <div class="container">
            <h2 class="text-center fw-bold mb-5 section-title">Galerie d'Expériences Clients</h2>

            <div class="row g-4">
                <!-- Image 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-container">
                        <img src="/images/Ouidah.jpeg" alt="Expérience client Bénin Leaders" class="gallery-img">
                        <div class="gallery-overlay">
                            <h5 class="fw-bold">Séjour Royal</h5>
                            <p class="mb-0">Résidence premium à Ouidah</p>
                        </div>
                    </div>
                </div>
                <!-- Image 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-container">
                        <img src="/images/ganvié.jpeg" alt="Excursion organisée Bénin Leaders" class="gallery-img">
                        <div class="gallery-overlay">
                            <h5 class="fw-bold">Excursion Culturelle</h5>
                            <p class="mb-0">Découverte de Ganvié</p>
                        </div>
                    </div>
                </div>
                <!-- Image 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-container">
                        <img src="/images/Lexus.jpeg" alt="Location véhicule Bénin Leaders" class="gallery-img">
                        <div class="gallery-overlay">
                            <h5 class="fw-bold">Mobilité Premium</h5>
                            <p class="mb-0">Véhicule haut de gamme</p>
                        </div>
                    </div>
                </div>
                <!-- Image 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-container">
                        <img src="/images/ap.jpeg" alt="Résidence touristique Bénin" class="gallery-img">
                        <div class="gallery-overlay">
                            <h5 class="fw-bold">Confort Moderne</h5>
                            <p class="mb-0">Appartement à Cotonou</p>
                        </div>
                    </div>
                </div>
                <!-- Image 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-container">
                        <img src="/images/Pen.jpeg" alt="Voyage organisé Bénin" class="gallery-img">
                        <div class="gallery-overlay">
                            <h5 class="fw-bold">Aventure Nature</h5>
                            <p class="mb-0">Parc national de la Pendjari</p>
                        </div>
                    </div>
                </div>
                <!-- Image 6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="gallery-container">
                        <img src="/images/popo.jpeg" alt="Séjour touristique Bénin" class="gallery-img">
                        <div class="gallery-overlay">
                            <h5 class="fw-bold">Détente Absolue</h5>
                            <p class="mb-0">Plage privée à Grand-Popo</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Témoignage -->
            <div class="testimonial-card">
                <p class="testimonial-quote">"Notre séjour organisé par Bénin Leaders a dépassé toutes nos attentes. Les résidences sélectionnées étaient d'un confort exceptionnel, et les excursions nous ont permis de découvrir la richesse culturelle du Bénin. Le service personnalisé et l'attention aux détails ont fait de ce voyage une expérience inoubliable."</p>
                <p class="testimonial-author">Jean Dupan, Client VIP</p>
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

    <!-- Back to top button -->
    <a href="#" class="back-to-top" aria-label="Retour en haut"><i class="fas fa-arrow-up"></i></a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Back to top button
        const backToTopButton = document.querySelector('.back-to-top');

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('active');
            } else {
                backToTopButton.classList.remove('active');
            }
        });

        backToTopButton.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Animation on scroll
        const galleryItems = document.querySelectorAll('.gallery-container');

        const animateOnScroll = () => {
            galleryItems.forEach(item => {
                const itemPosition = item.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;

                if (itemPosition < screenPosition) {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }
            });
        };

        // Set initial state
        galleryItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = `all 0.5s ease ${index * 0.1}s`;
        });

        window.addEventListener('load', animateOnScroll);
        window.addEventListener('scroll', animateOnScroll);
    </script>
</body>
</html>
