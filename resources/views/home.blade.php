<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourisme Bénin - Séjour Organisé</title>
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

        /* Hero section */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url("{{ asset('images/Indian1.jpeg') }}");
            background-size: cover;
            background-position: center;
            min-height: 600px;
            display: flex;
            align-items: center;
            position: relative;
            animation: fadeIn 1.5s ease-in-out;
        }
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Service cards */
        .service-img {
            height: 150px;
            object-fit: cover;
            width: 100%;
            border-radius: 8px 8px 0 0;
            transition: transform 0.3s ease;
        }
        .card:hover .service-img {
            transform: scale(1.05);
        }

        /* Pack cards enhanced */
        .packs-section {
            background: #f8f9fa;
        }
        .pack-card {
            background: #fff;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            position: relative;
        }
        .pack-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }
        .pack-card .card-header {
            padding: 20px;
            text-align: center;
            position: relative;
        }
        .pack-card .card-header h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
        }
        .pack-card .card-body {
            padding: 20px;
            text-align: center;
        }
        .pack-card .price {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .pack-card .duration {
            font-size: 1rem;
            color: #6b7280;
            margin-bottom: 15px;
        }
        .pack-card .features {
            list-style: none;
            padding: 0;
            margin-bottom: 20px;
        }
        .pack-card .features li {
            font-size: 0.95rem;
            color: #4b5563;
            margin-bottom: 8px;
            position: relative;
            padding-left: 20px;
        }
        .pack-card .features li::before {
            content: '\f058';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: #1e40af;
        }
        .pack-card .btn {
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .pack-card .btn:hover {
            transform: translateY(-2px);
        }
        .pack-or .card-header {
            background-color: #f59e0b !important;
            color: #fff !important;
        }
        .pack-or .price {
            color: #f59e0b;
        }
        .pack-or .btn {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #fff;
        }
        .pack-or .btn:hover {
            background-color: #d97706;
            border-color: #d97706;
        }
        .pack-or::before {
            content: 'Recommandé';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: #facc15;
            color: #1e40af;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* Buttons */
        .btn-custom {
            padding: 12px 30px;
            font-weight: bold;
            border-radius: 5px;
            transition: all 0.3s ease;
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
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .btn-secondary-custom {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }
        .btn-secondary-custom:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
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

        /* Testimonial section */
        .testimonial-section {
            position: relative;
        }
        .testimonial-quote {
            font-size: 1.5rem;
            font-style: italic;
            color: #333;
            position: relative;
            padding: 0 2rem;
            animation: fadeIn 1s ease-in-out;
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
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            animation: slideUp 0.5s ease-in-out;
        }
        @keyframes slideUp {
            0% { opacity: 0; transform: translateY(30px); }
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

        /* Enhanced Destinations Section */
        .destinations-section {
            background: #ffffff;
            padding: 100px 0;
        }
        .destinations-section .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 50px;
            font-size: 2.5rem;
            color: #1e40af;
        }
        .destinations-section .section-title:after {
            content: '';
            position: absolute;
            width: 60px;
            height: 4px;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: #facc15;
        }
        .destination-card {
            background: #fff;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .destination-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }
        .destination-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .destination-card:hover .destination-img {
            transform: scale(1.05);
        }
        .destination-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #facc15;
            color: #1e40af;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        .destination-card .card-body {
            padding: 20px;
            text-align: center;
        }
        .destination-card h4 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 10px;
        }
        .destination-card p {
            font-size: 1rem;
            color: #4b5563;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        .btn-destination {
            background: #1e40af;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-destination:hover {
            background: #facc15;
            color: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .highlight-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .highlight-card:hover {
            transform: translateY(-5px);
        }
        .highlight-card h3 {
            color: #1e40af;
            font-size: 2rem;
            font-weight: 700;
        }
        .highlight-card p {
            color: #4b5563;
            font-size: 1rem;
            margin: 0;
        }

        /* Enhanced Contact Section */
        .contact-section {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            padding: 100px 0;
        }
        .contact-section .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 50px;
            font-size: 2.5rem;
            color: #1e40af;
        }
        .contact-section .section-title:after {
            content: '';
            position: absolute;
            width: 60px;
            height: 4px;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: #facc15;
        }
        .contact-form {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .contact-form:hover {
            transform: translateY(-5px);
        }
        .contact-form .form-label {
            font-weight: 600;
            color: #1e40af;
        }
        .contact-form .form-control {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding: 10px;
            transition: border-color 0.3s ease;
        }
        .contact-form .form-control:focus {
            border-color: #facc15;
            box-shadow: 0 0 5px rgba(250, 204, 21, 0.3);
        }
        .contact-form .btn-primary-custom {
            padding: 12px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        .contact-details h5 {
            font-size: 1.1rem;
            color: #1e40af;
        }
        .contact-details p {
            color: #4b5563;
            font-size: 1rem;
            line-height: 1.6;
        }
        .contact-details i {
            font-size: 1.2rem;
            color: #facc15;
        }
        .social-icons a {
            font-size: 1.2rem;
            background: #1e40af;
            color: #fff;
            transition: all 0.3s ease;
        }
        .social-icons a:hover {
            background: #facc15;
            color: #1e40af;
            transform: translateY(-3px);
        }

        /* Enhanced FAQ Section */
        .faq-section {
            background: #ffffff;
            padding: 80px 0;
        }
        .faq-section .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 50px;
            font-size: 2.5rem;
            color: #1e40af;
        }
        .faq-section .section-title:after {
            content: '';
            position: absolute;
            width: 60px;
            height: 4px;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: #facc15;
        }
        .faq-section .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .faq-section .card:hover {
            transform: translateY(-5px);
        }
        .accordion-item {
            border-radius: 8px;
            margin-bottom: 15px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        .accordion-button {
            font-weight: 600;
            color: #1e40af;
            background: #fff;
            border-radius: 8px;
            padding: 15px 20px;
            transition: background-color 0.3s ease;
        }
        .accordion-button:not(.collapsed) {
            background: #facc15;
            color: #1e40af;
        }
        .accordion-button:focus {
            box-shadow: none;
            border: none;
        }
        .accordion-button::after {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%231e40af'%3E%3Cpath d='M8 0a8 8 0 110 16A8 8 0 018 0zm0 2a6 6 0 100 12A6 6 0 008 2zm0 3a1 1 0 011 1v3h3a1 1 0 110 2H9v3a1 1 0 11-2 0V11H4a1 1 0 110-2h3V6a1 1 0 011-1z'/%3E%3C/svg%3E");
        }
        .accordion-button:not(.collapsed)::after {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%231e40af'%3E%3Cpath d='M8 0a8 8 0 110 16A8 8 0 018 0zm0 2a6 6 0 100 12A6 6 0 008 2zm0 3a1 1 0 011 1v3h3a1 1 0 110 2H9v3a1 1 0 11-2 0V11H4a1 1 0 110-2h3V6a1 1 0 011-1z'/%3E%3C/svg%3E");
            transform: rotate(45deg);
        }
        .accordion-body {
            padding: 20px;
            font-size: 1rem;
            color: #4b5563;
            line-height: 1.6;
        }
        .form-check-input:checked {
            background-color: #facc15;
            border-color: #facc15;
        }
        .form-check-label {
            color: #1e40af;
            font-weight: 500;
        }
        .faq-section .d-flex i {
            font-size: 1.2rem;
            color: #facc15;
        }
        .faq-section .d-flex span {
            font-size: 1rem;
            color: #4b5563;
        }

        /* Other sections */
        .news-section {
            background: #f8f9fa;
            padding: 80px 0;
            animation: fadeIn 1s ease-in-out;
        }
        .news-card {
            background: #fff;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }
        .news-card img {
            height: 200px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .news-card:hover img {
            transform: scale(1.05);
        }
        .news-card .card-body {
            padding: 20px;
        }
        .news-card h4 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 10px;
        }
        .news-card p {
            font-size: 0.95rem;
            color: #4b5563;
            margin-bottom: 15px;
        }
        .news-card .btn {
            background-color: #facc15;
            color: #1e40af;
            border: none;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .news-card .btn:hover {
            background-color: #eab308;
            transform: translateY(-2px);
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
            .hero-section {
                min-height: 500px;
            }
            .navbar-custom {
                background: #1e40af;
            }
            .navbar-brand-custom {
                font-size: 1.2rem;
            }
            .btn-custom {
                padding: 10px 20px;
                font-size: 1rem;
            }
            .news-card h4 {
                font-size: 1.1rem;
            }
            .news-card p {
                font-size: 0.9rem;
            }
            .pack-card .price {
                font-size: 1.75rem;
            }
            .pack-card .features li {
                font-size: 0.9rem;
            }
            .about-section, .destinations-section, .contact-section, .faq-section {
                padding: 60px 0;
            }
            .about-img, .destination-img {
                height: 300px;
            }
            .about-section .section-title, .destinations-section .section-title, .contact-section .section-title, .faq-section .section-title {
                font-size: 2rem;
            }
            .stats-card, .highlight-card {
                margin-bottom: 20px;
            }
            .destination-card h4 {
                font-size: 1.25rem;
            }
            .destination-card p {
                font-size: 0.9rem;
            }
            .contact-form {
                padding: 20px;
            }
            .contact-details {
                padding-top: 20px;
            }
            .faq-section .card {
                padding: 15px;
            }
            .accordion-button {
                font-size: 0.95rem;
            }
            .accordion-body {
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

    <!-- Barre de navigation avec moyens de paiement -->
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
                        <a class="nav-link nav-link-custom active" href="/home">Accueil</a>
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
                        <a class="nav-link nav-link-custom" href="/about">Apropos</a>
                    </li>
                </ul>
                <div class="ms-4 d-flex align-items-center">
                    <div class="payment-icons me-3">
                        <a href="/payment-form"><img src="/images/mtn.jpeg" alt="MTN"></a>
                        <a href="/payment-form"><img src="/images/moov.png" alt="Moov"></a>
                        <a href="/payment-form"><img src="/images/celtis.png" alt="Celtis"></a>
                        <a href="/payment-paypal"><img src="/images/paypal.jpeg" alt="PayPal"></a>
                        <a href="/payment-visa"><img src="/images/visa.jpeg" alt="Visa"></a>
                    </div>
                    <a href="tel:+229XXXXXXX" class="nav-link-custom me-3"><i class="fas fa-phone"></i></a>
                    <a href="https://wa.me/229XXXXXXX" target="_blank" class="nav-link-custom me-3"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://facebook.com" target="_blank" class="nav-link-custom"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Section Hero avec image de fond -->
    <section class="hero-section text-white">
        <div class="container text-center py-5" style="margin-top: 60px;">
            <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeIn">Tourisme. Résidences. Véhicules.</h1>
            <p class="lead mb-5 fs-4 animate__animated animate__fadeIn" style="animation-delay: 0.3s;">Un seul clic, tout votre séjour organisé.</p>
            <div class="d-flex justify-content-center gap-4">
                <a href="#packs" class="btn btn-custom btn-primary-custom animate__animated animate__fadeInUp" style="animation-delay: 0.6s;">Voir nos packs</a>
                <a href="#packs" class="btn btn-custom btn-secondary-custom animate__animated animate__fadeInUp" style="animation-delay: 0.8s;">Réserver maintenant</a>
            </div>
        </div>
    </section>

    <!-- Services Section avec images -->
    <section id="services" class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold animate__animated animate__fadeIn">Nos Services</h2>
            <div class="row g-4">
                <!-- Service 1 -->
                <div class="col-md-4 animate__animated animate__fadeIn" style="animation-delay: 0.1s;">
                    <div class="card h-100 border-0 shadow-sm">
                        <img src="/images/tourisme.jpeg" class="service-img" alt="Visites Touristiques">
                        <div class="card-body text-center p-4">
                            <h3 class="h4 fw-bold mb-3">Visites Touristiques</h3>
                            <p class="text-muted mb-4">Découvrez les trésors culturels du Bénin avec nos guides experts.</p>
                            <a href="/services/tourisme" class="btn btn-outline-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>
                <!-- Service 2 -->
                <div class="col-md-4 animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
                    <div class="card h-100 border-0 shadow-sm">
                        <img src="/images/APPARTEMENT.jpeg" class="service-img" alt="Résidences Meublées">
                        <div class="card-body text-center p-4">
                            <h3 class="h4 fw-bold mb-3">Résidences Meublées</h3>
                            <p class="text-muted mb-4">Profitez de logements confortables avec services inclus.</p>
                            <a href="/services/residence" class="btn btn-outline-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>
                <!-- Service 3 -->
                <div class="col-md-4 animate__animated animate__fadeIn" style="animation-delay: 0.5s;">
                    <div class="card h-100 border-0 shadow-sm">
                        <img src="/images/Audi.jpeg" class="service-img" alt="Location de Véhicules">
                        <div class="card-body text-center p-4">
                            <h3 class="h4 fw-bold mb-3">Location de Véhicules</h3>
                            <p class="text-muted mb-4">Déplacez-vous en toute liberté avec nos véhicules modernes.</p>
                            <a href="/services/vehicule" class="btn btn-outline-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Packs Section enhanced -->
    <section id="packs" class="py-5 packs-section">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold animate__animated animate__fadeIn">Nos Packs Tout-en-un</h2>
            <div class="row g-4">
                <!-- Pack 1 -->
                <div class="col-md-3 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                    <div class="card pack-card h-100">
                        <div class="card-header bg-primary text-white">
                            <h3>Pack Essentiel</h3>
                        </div>
                        <div class="card-body">
                            <p class="price text-primary" data-price-fcfa="500000">500,000 FCFA</p>
                            <p class="duration">5 jours</p>
                            <ul class="features">
                                <li>Visites touristiques basiques</li>
                                <li>Résidence standard</li>
                                <li>Véhicule économique</li>
                                <li>Assistance 24/7</li>
                            </ul>
                            <a href="#" class="btn btn-primary w-100">Réserver ce pack</a>
                        </div>
                    </div>
                </div>
                <!-- Pack 2 -->
                <div class="col-md-3 animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                    <div class="card pack-card h-100">
                        <div class="card-header bg-primary text-white">
                            <h3>Pack Avancé</h3>
                        </div>
                        <div class="card-body">
                            <p class="price text-primary" data-price-fcfa="800000">800,000 FCFA</p>
                            <p class="duration">7 jours</p>
                            <ul class="features">
                                <li>Visites touristiques étendues</li>
                                <li>Résidence confort</li>
                                <li>Véhicule standard</li>
                                <li>Assistance 24/7 + guide</li>
                            </ul>
                            <a href="#" class="btn btn-primary w-100">Réserver ce pack</a>
                        </div>
                    </div>
                </div>
                <!-- Pack 3 -->
                <div class="col-md-3 animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
                    <div class="card pack-card h-100">
                        <div class="card-header bg-primary text-white">
                            <h3>Pack Premium</h3>
                        </div>
                        <div class="card-body">
                            <p class="price text-primary" data-price-fcfa="1200000">1,200,000 FCFA</p>
                            <p class="duration">10 jours</p>
                            <ul class="features">
                                <li>Visites touristiques premium</li>
                                <li>Résidence luxe</li>
                                <li>Véhicule premium</li>
                                <li>Assistance VIP + extras</li>
                            </ul>
                            <a href="#" class="btn btn-primary w-100">Réserver ce pack</a>
                        </div>
                    </div>
                </div>
                <!-- Pack 4 -->
                <div class="col-md-3 animate__animated animate__fadeInUp" style="animation-delay: 0.7s;">
                    <div class="card pack-card pack-or h-100">
                        <div class="card-header bg-warning text-dark">
                            <h3>Pack Or</h3>
                        </div>
                        <div class="card-body">
                            <p class="price text-warning" data-price-fcfa="1500000">1,500,000 FCFA</p>
                            <p class="duration">12 jours</p>
                            <ul class="features">
                                <li>Toutes visites exclusives</li>
                                <li>Résidence haut de gamme</li>
                                <li>Véhicule luxe</li>
                                <li>Assistance personnalisée + cadeaux</li>
                            </ul>
                            <a href="#" class="btn btn-warning w-100">Réserver ce pack</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Destinations populaires -->
    <section class="destinations-section py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold section-title animate__animated animate__fadeIn">Destinations Populaires</h2>
            <div class="row g-4">
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                    <div class="destination-card">
                        <div class="position-relative">
                            <img src="/images/ganvié.jpeg" alt="Ganvié" class="destination-img">
                            <div class="destination-badge">Village Lacustre</div>
                        </div>
                        <div class="card-body">
                            <h4>Ganvié</h4>
                            <p>Découvrez le "Venise de l’Afrique", un village unique construit sur pilotis au cœur du lac Nokoué, offrant une expérience culturelle inoubliable.</p>
                            <a href="/destinations/ganvie" class="btn btn-destination">Découvrir</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                    <div class="destination-card">
                        <div class="position-relative">
                            <img src="/images/Ouidah.jpeg" alt="Ouidah" class="destination-img">
                            <div class="destination-badge">Capitale Spirituelle</div>
                        </div>
                        <div class="card-body">
                            <h4>Ouidah</h4>
                            <p>Plongez dans l’histoire du Bénin avec ses sites historiques, ses plages magnifiques et son riche patrimoine vaudou.</p>
                            <a href="/destinations/ouidah" class="btn btn-destination">Découvrir</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
                    <div class="destination-card">
                        <div class="position-relative">
                            <img src="/images/Porto.jpeg" alt="Porto-Novo" class="destination-img">
                            <div class="destination-badge">Capitale Culturelle</div>
                        </div>
                        <div class="card-body">
                            <h4>Porto-Novo</h4>
                            <p>Explorez la capitale vibrante du Bénin, avec ses musées, ses marchés colorés et son architecture coloniale.</p>
                            <a href="/destinations/porto-novo" class="btn btn-destination">Découvrir</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-5 g-4">
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.7s;">
                    <div class="highlight-card">
                        <h3>100K+</h3>
                        <p>Visiteurs Annuels</p>
                    </div>
                </div>
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.9s;">
                    <div class="highlight-card">
                        <h3>3+</h3>
                        <p>Sites UNESCO</p>
                    </div>
                </div>
                <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 1.1s;">
                    <div class="highlight-card">
                        <h3>10K+</h3>
                        <p>Expériences Uniques</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Actualités -->
    <section class="news-section py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold animate__animated animate__fadeIn">Actualités</h2>
            <div class="row g-4">
                <div class="col-md-4 animate__animated animate__fadeIn" style="animation-delay: 0.1s;">
                    <div class="news-card">
                        <img src="/images/news1.jpeg" alt="Nouvelle 1" class="img-fluid">
                        <div class="card-body">
                            <h4 class="fw-bold">Nouveau circuit à Ganvié</h4>
                            <p class="text-muted">Découvrez notre dernier circuit lancé ce mois-ci, une immersion unique dans le village lacustre.</p>
                            <a href="#" class="btn btn-sm">Lire plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
                    <div class="news-card">
                        <img src="/images/Offre.jpeg" alt="Nouvelle 2" class="img-fluid">
                        <div class="card-body">
                            <h4 class="fw-bold">Offre spéciale été</h4>
                            <p class="text-muted">Bénéficiez de 20% de réduction sur nos packs pour un séjour inoubliable.</p>
                            <a href="#" class="btn btn-sm">Lire plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 animate__animated animate__fadeIn" style="animation-delay: 0.5s;">
                    <div class="news-card">
                        <img src="/images/news3.jpeg" alt="Nouvelle 3" class="img-fluid">
                        <div class="card-body">
                            <h4 class="fw-bold">Nouvelles résidences à Cotonou</h4>
                            <p class="text-muted">Explorez nos nouveaux logements modernes, conçus pour votre confort.</p>
                            <a href="#" class="btn btn-sm">Lire plus</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="contact-section py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold section-title animate__animated animate__fadeIn">Contactez-nous</h2>
            <div class="row">
                <div class="col-md-6 animate__animated animate__fadeInLeft" style="animation-delay: 0.2s;">
                    <div class="contact-form h-100">
                        <h4 class="fw-bold mb-4">Envoyez-nous un message</h4>
                        <div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom complet</label>
                                <input type="text" class="form-control" id="name" placeholder="Votre nom" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Adresse email</label>
                                <input type="email" class="form-control" id="email" placeholder="Votre email" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" rows="4" placeholder="Votre message" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary-custom w-100">Envoyer <i class="fas fa-paper-plane ms-2"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 animate__animated animate__fadeInRight" style="animation-delay: 0.4s;">
                    <div class="contact-details h-100 d-flex flex-column justify-content-center ps-md-5">
                        <h4 class="fw-bold mb-4">Nos coordonnées</h4>
                        <div class="mb-4">
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-map-marker-alt text-primary mt-1 me-3"></i>
                                <div>
                                    <h5 class="fw-bold mb-1">Adresse</h5>
                                    <p class="mb-0">123 Avenue du Tourisme, Cotonou, Bénin</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-phone-alt text-primary mt-1 me-3"></i>
                                <div>
                                    <h5 class="fw-bold mb-1">Téléphone</h5>
                                    <p class="mb-0">+229 12 34 56 78</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-envelope text-primary mt-1 me-3"></i>
                                <div>
                                    <h5 class="fw-bold mb-1">Email</h5>
                                    <p class="mb-0">contact@beninleaders.com</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <i class="fas fa-clock text-primary mt-1 me-3"></i>
                                <div>
                                    <h5 class="fw-bold mb-1">Heures d'ouverture</h5>
                                    <p class="mb-0">Lun-Ven: 8h-18h</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-3">Suivez-nous</h5>
                            <div class="social-icons">
                                <a href="https://facebook.com" target="_blank" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://twitter.com" target="_blank" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                                <a href="https://instagram.com" target="_blank" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                                <a href="https://linkedin.com" target="_blank" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="faq-section py-5 bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                    <h2 class="text-center mb-5 fw-bold section-title">FAQ / Assistance client</h2>
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item border-0 mb-3">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                            Comment réserver un pack ?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Vous pouvez réserver directement en ligne en sélectionnant le pack de votre choix et en suivant les étapes de paiement, ou nous contacter par téléphone/WhatsApp pour une assistance personnalisée.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0 mb-3">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            Quels sont les modes de paiement acceptés ?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Nous acceptons les paiements par Mobile Money (MTN, Moov, Celtis), cartes bancaires (Visa, Mastercard) et PayPal selon votre localisation.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                            Proposez-vous des services pour les groupes ?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Oui, nous organisons des séjours sur mesure pour les groupes avec des tarifs préférentiels. Contactez-nous pour discuter de vos besoins spécifiques.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 border-top">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="chatCheck" checked>
                                    <label class="form-check-label" for="chatCheck">Chat en ligne disponible</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="whatsappCheck" checked>
                                    <label class="form-check-label" for="whatsappCheck">Assistance WhatsApp 24/7</label>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-envelope me-2 text-primary"></i>
                                    <span>contact@beninleaders.com</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="py-5 bg-light position-relative testimonial-section">
        <div class="container">
            <div class="text-center mb-5">
                <p class="testimonial-quote mb-4">"Excellent séjour ! Les résidences étaient confortables et les excursions inoubliables."</p>
                <p class="testimonial-author">Jean Dupani</p>
            </div>

            <!-- Formulaire d'ajout de commentaire -->
            <div class="row justify-content-center animate__animated animate__fadeInUp">
                <div class="col-lg-8">
                    <div class="card comment-card border-0">
                        <div class="card-body p-4">
                            <h3 class="h4 text-center mb-4">Ajouter votre commentaire</h3>
                            <form id="commentForm">
                                <div class="mb-3">
                                    <label for="commentText" class="form-label">Votre expérience</label>
                                    <textarea class="form-control" id="commentText" rows="4" placeholder="Dites-nous ce que vous avez pensé de nos services..." required></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="userName" class="form-label">Votre nom</label>
                                        <input type="text" class="form-control" id="userName" placeholder="Votre nom" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="userEmail" class="form-label">Votre email (optionnel)</label>
                                        <input type="email" class="form-control" id="userEmail" placeholder="Votre email">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Note</label>
                                    <div class="d-flex">
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="rating" id="rating5" value="5">
                                            <label class="form-check-label" for="rating5">
                                                <i class="fas fa-star text-warning"></i> 5
                                            </label>
                                        </div>
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="rating" id="rating4" value="4">
                                            <label class="form-check-label" for="rating4">
                                                <i class="fas fa-star text-warning"></i> 4
                                            </label>
                                        </div>
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="rating" id="rating3" value="3">
                                            <label class="form-check-label" for="rating3">
                                                <i class="fas fa-star text-warning"></i> 3
                                            </label>
                                        </div>
                                        <div class="form-check me-3">
                                            <input class="form-check-input" type="radio" name="rating" id="rating2" value="2">
                                            <label class="form-check-label" for="rating2">
                                                <i class="fas fa-star text-warning"></i> 2
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="rating" id="rating1" value="1">
                                            <label class="form-check-label" for="rating1">
                                                <i class="fas fa-star text-warning"></i> 1
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-warning px-4">Publier <i class="fas fa-share-square ms-2"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div id="commentsList" class="row mt-5 justify-content-center"></div>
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
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Accueil</a></li>
                        <li class="mb-2"><a href="#services" class="text-white text-decoration-none">Nos Services</a></li>
                        <li class="mb-2"><a href="#packs" class="text-white text-decoration-none">Packs</a></li>
                        <li class="mb-2"><a href="#galerie" class="text-white text-decoration-none">Galerie</a></li>
                        <li><a href="#contact" class="text-white text-decoration-none">Contact</a></li>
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

// Gestion des commentaires
const commentForm = document.getElementById('commentForm');
if (commentForm) {
    commentForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const commentText = document.getElementById('commentText').value;
        const userName = document.getElementById('userName').value;
        const userEmail = document.getElementById('userEmail').value;
        const rating = document.querySelector('input[name="rating"]:checked')?.value || 'Non noté';

        if (commentText && userName) {
            const commentHTML = `
                <div class="col-md-8 mb-4 animate__animated animate__fadeIn">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <h5 class="mb-0">${userName}</h5>
                                <div class="text-warning">
                                    ${rating !== 'Non noté' ?
                                        Array.from({length: rating}, (_, i) => `<i class="fas fa-star"></i>`).join('') :
                                        'Non noté'}
                                </div>
                            </div>
                            <p class="testimonial-quote mb-2">"${commentText}"</p>
                            ${userEmail ? `<small class="text-muted">${userEmail}</small>` : ''}
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('commentsList').insertAdjacentHTML('afterbegin', commentHTML);
            this.reset();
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
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alertDiv);
                bsAlert.close();
            }, 3000);
        }
    });
}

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

// Gestion de la géolocalisation et conversion des prix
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

// Fonction pour formater les prix
function formatPrice(price, currency, symbol) {
    return `${(price * currencyConfig[currency].rate).toFixed(2)} ${symbol}`;
}

// Mettre à jour les prix et moyens de paiement en fonction du pays
async function updateContentBasedOnCountry() {
    const countryCode = await fetchUserCountry();
    const config = currencyConfig[countryCode] || currencyConfig['default'];

    // Mettre à jour les prix des packs
    const priceElements = document.querySelectorAll('.pack-card .price');
    if (priceElements.length > 0) {
        priceElements.forEach(priceElement => {
            const priceInFCFA = parseFloat(priceElement.getAttribute('data-price-fcfa'));
            if (!isNaN(priceInFCFA)) {
                priceElement.textContent = formatPrice(priceInFCFA, countryCode, config.symbol);
            }
        });
    }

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

    // Mettre à jour les boutons de réservation des packs
    const packButtons = document.querySelectorAll('.pack-card .btn');
    if (packButtons.length > 0) {
        packButtons.forEach(button => {
            const packCard = button.closest('.pack-card');
            const priceElement = packCard.querySelector('.price');
            const packHeader = packCard.querySelector('.card-header h3');
            const packId = packHeader ? packHeader.textContent.toLowerCase().replace('pack ', '') : 'essentiel';
            const amount = priceElement ? parseFloat(priceElement.getAttribute('data-price-fcfa')) : 500000;

            button.addEventListener('click', (e) => {
                e.preventDefault();
                const method = 'mtn'; // Par défaut, peut être modifié pour permettre un choix
                const methodConfig = paymentMethodsConfig[method];
                const url = `${methodConfig.route}?method=${method}&pack_id=${packId}&amount=${amount}&currency=${config.currency}`;
                console.log('Redirection vers:', url);
                window.location.href = url;
            });
        });
    }
}

// Exécuter la mise à jour du contenu au chargement de la page
document.addEventListener('DOMContentLoaded', () => {
    console.log('Page chargée, exécution de updateContentBasedOnCountry');
    updateContentBasedOnCountry();
});
</script>


</body>
</html>
