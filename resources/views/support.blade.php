<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bénin Leaders - Support</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans">
    <header class="bg-blue-900 text-white p-4 flex justify-between items-center">
        <div class="flex items-center">
            <img src="/images/logo.png" alt="Bénin Leaders Logo" class="w-12 h-12 mr-2">
            <span class="text-xl font-bold">BÉNIN LEADERS</span>
            <span class="text-sm ml-2">WF/B/R CIGBN</span>
        </div>
        <nav class="space-x-4">
            <a href="/" class="hover:text-yellow-300">Accueil</a>
            <a href="/services" class="hover:text-yellow-300">Nos Services</a>
            <a href="/packs" class="hover:text-yellow-300">Packs Tout-en-un</a>
            <a href="/gallery" class="hover:text-yellow-300">Galerie</a>
        </nav>
        <div class="space-x-2">
            <a href="tel:+229XXXXXXX"><i class="fas fa-phone"></i></a>
            <a href="https://wa.me/229XXXXXXX" target="_blank"><i class="fab fa-whatsapp"></i></a>
            <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
        </div>
    </header>

    <section class="py-10 px-4">
        <h2 class="text-3xl font-bold text-blue-900 text-center mb-8">Service Client / SAV</h2>
        <div class="text-center">
            <p><strong>FAQ</strong>: Consultez nos questions fréquentes.</p>
            <div class="mt-4 space-x-4">
                <a href="https://wa.me/229XXXXXXX" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"><i class="fab fa-whatsapp"></i> WhatsApp direct</a>
                <a href="mailto:contact@beninleaders.com" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"><i class="fas fa-envelope"></i> E-mail</a>
            </div>
            <p class="mt-4">Suivre ma réservation: [Formulaire à implémenter]</p>
        </div>
    </section>

    <footer class="bg-blue-900 text-white p-4 mt-8">
        <div class="flex justify-between flex-col md:flex-row space-y-4 md:space-y-0">
            <div>
                <p>FAQ / Assistance client</p>
                <div class="flex space-x-2 mt-2">
                    <a href="https://wa.me/229XXXXXXX" class="hover:text-yellow-300"><i class="fab fa-whatsapp"></i> WhatsApp direct</a>
                    <a href="mailto:contact@beninleaders.com" class="hover:text-yellow-300"><i class="fas fa-envelope"></i> E-mail</a>
                </div>
            </div>
            <div class="flex space-x-2">
                <img src="/images/mtn.png" alt="MTN Money" class="w-10">
                <img src="/images/moov.png" alt="Moov Money" class="w-10">
                <img src="/images/visa.png" alt="Visa" class="w-10">
                <img src="/images/paypal.png" alt="PayPal" class="w-10">
            </div>
        </div>
    </footer>
</body>
</html>
