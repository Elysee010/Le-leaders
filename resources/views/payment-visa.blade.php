
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Paiement Visa - Bénin Leaders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .payment-form-container {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            padding: 60px 0;
            min-height: 100vh;
        }
        .payment-form {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .payment-form:hover {
            transform: translateY(-5px);
        }
        .payment-form .form-label {
            font-weight: 600;
            color: #1e40af;
        }
        .payment-form .form-control {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding: 10px;
            transition: border-color 0.3s ease;
        }
        .payment-form .form-control:focus {
            border-color: #facc15;
            box-shadow: 0 0 5px rgba(250, 204, 21, 0.3);
        }
        .btn-payment {
            background-color: #facc15;
            color: #1e40af;
            padding: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-payment:hover {
            background-color: #eab308;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .payment-method-selected img {
            height: 40px;
            border-radius: 4px;
            padding: 2px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        @media (max-width: 768px) {
            .payment-form-container {
                padding: 40px 0;
            }
            .payment-form {
                padding: 20px;
            }
            .payment-method-selected img {
                height: 30px;
            }
        }
    </style>
</head>
<body class="bg-light">
    <section class="payment-form-container">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold" style="color: #1e40af;">Paiement via Visa</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="payment-form">
                        <h4 class="fw-bold mb-4">Détails du Paiement Visa</h4>
                        <div class="payment-method-selected mb-4">
                            <p><strong>Moyen de paiement sélectionné :</strong> Visa</p>
                            <img src="/images/visa.jpeg" alt="Visa">
                        </div>
                        <form action="{{ route('payment.process') }}" method="POST" id="paymentForm">
                            @csrf
                            <input type="hidden" name="payment_method" value="visa">
                            <input type="hidden" name="pack_id" value="{{ $packId }}">
                            <div class="mb-3">
                                <label for="cardholder_name" class="form-label">Nom du titulaire</label>
                                <input type="text" class="form-control" id="cardholder_name" name="cardholder_name" placeholder="Nom complet" required>
                            </div>
                            <div class="mb-3">
                                <label for="card_number" class="form-label">Numéro de carte</label>
                                <input type="text" class="form-control" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="expiry_date" class="form-label">Date d'expiration</label>
                                    <input type="text" class="form-control" id="expiry_date" name="expiry_date" placeholder="MM/AA" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cvv" name="cvv" placeholder="123" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="amount" class="form-label">Montant à payer ({{ $currency }})</label>
                                <input type="number" class="form-control" id="amount" name="amount" value="{{ $amount }}" step="0.01" min="1" required>
                            </div>
                            <div class="mb-3">
                                <label for="currency" class="form-label">Devise</label>
                                <input type="text" class="form-control" id="currency" value="{{ $currency }}" readonly>
                            </div>
                            <button type="submit" class="btn btn-payment w-100">Payer avec Visa <i class="fas fa-lock ms-2"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            const amount = parseFloat(document.getElementById('amount').value);
            if (isNaN(amount) || amount < 1) {
                e.preventDefault();
                alert('Le montant minimum est de 1 {{ $currency }}.');
            }
        });
    </script>
</body>
</html>

