<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture {{ $subscription->invoice_number }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            font-size: 14px;
            line-height: 1.5;
        }
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            max-width: 200px;
            margin-bottom: 10px;
        }
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 5px;
        }
        .invoice-number {
            font-size: 16px;
            color: #6b7280;
        }
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .info-box {
            width: 48%;
        }
        .info-box h3 {
            font-size: 16px;
            color: #4f46e5;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .info-item {
            margin-bottom: 5px;
        }
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th {
            background-color: #f3f4f6;
            text-align: left;
            padding: 10px;
            font-weight: bold;
            border-bottom: 2px solid #e5e7eb;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        .amount-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 30px;
        }
        .amount-box {
            width: 300px;
        }
        .amount-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
        }
        .amount-label {
            font-weight: bold;
        }
        .total-row {
            font-size: 18px;
            font-weight: bold;
            color: #4f46e5;
            border-top: 2px solid #e5e7eb;
            padding-top: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            color: #6b7280;
            font-size: 12px;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }
        .payment-info {
            margin-bottom: 30px;
        }
        .payment-info h3 {
            font-size: 16px;
            color: #4f46e5;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .notes {
            margin-bottom: 30px;
            padding: 15px;
            background-color: #f9fafb;
            border-radius: 5px;
        }
        .notes h3 {
            margin-top: 0;
            font-size: 16px;
            color: #4f46e5;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="invoice-title">FACTURE</div>
            <div class="invoice-number">{{ $subscription->invoice_number }}</div>
            <div>Date d'émission: {{ $subscription->created_at->format('d/m/Y') }}</div>
        </div>
        
        <div class="info-section">
            <div class="info-box">
                <h3>Émetteur</h3>
                <div class="info-item">
                    <strong>SMS School SaaS</strong>
                </div>
                <div class="info-item">123 Rue de l'Innovation</div>
                <div class="info-item">75000 Paris, France</div>
                <div class="info-item">Email: contact@sms-school.com</div>
                <div class="info-item">Tél: +33 1 23 45 67 89</div>
                <div class="info-item">SIRET: 123 456 789 00012</div>
            </div>
            
            <div class="info-box">
                <h3>Client</h3>
                <div class="info-item">
                    <strong>{{ $subscription->school->name }}</strong>
                </div>
                @if($subscription->school->address)
                    <div class="info-item">{{ $subscription->school->address }}</div>
                @endif
                @if($subscription->school->city || $subscription->school->postal_code)
                    <div class="info-item">
                        {{ $subscription->school->postal_code }} {{ $subscription->school->city }}
                    </div>
                @endif
                @if($subscription->school->country)
                    <div class="info-item">{{ $subscription->school->country }}</div>
                @endif
                @if($subscription->school->phone)
                    <div class="info-item">Tél: {{ $subscription->school->phone }}</div>
                @endif
                <div class="info-item">Email: {{ $subscription->school->owner->email }}</div>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Période</th>
                    <th>Plan</th>
                    <th>Montant</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Abonnement SMS School</td>
                    <td>
                        {{ $subscription->start_date->format('d/m/Y') }} - 
                        {{ $subscription->end_date ? $subscription->end_date->format('d/m/Y') : 'Illimité' }}
                    </td>
                    <td>{{ ucfirst($subscription->plan) }}</td>
                    <td>{{ number_format($subscription->amount, 2, ',', ' ') }} MAD</td>
                </tr>
            </tbody>
        </table>
        
        <div class="amount-section">
            <div class="amount-box">
                <div class="amount-row">
                    <div class="amount-label">Sous-total:</div>
                    <div>{{ number_format($subscription->amount, 2, ',', ' ') }} MAD</div>
                </div>
                <div class="amount-row">
                    <div class="amount-label">TVA (20%):</div>
                    <div>{{ number_format($subscription->amount * 0.2, 2, ',', ' ') }} MAD</div>
                </div>
                <div class="amount-row total-row">
                    <div class="amount-label">Total:</div>
                    <div>{{ number_format($subscription->amount * 1.2, 2, ',', ' ') }} MAD</div>
                </div>
            </div>
        </div>
        
        <div class="payment-info">
            <h3>Informations de paiement</h3>
            <div class="info-item">
                <span class="info-label">Méthode:</span> {{ ucfirst($subscription->payment_method) }}
            </div>
            @if($subscription->transaction_id)
                <div class="info-item">
                    <span class="info-label">ID Transaction:</span> {{ $subscription->transaction_id }}
                </div>
            @endif
            <div class="info-item">
                <span class="info-label">Date:</span> {{ $subscription->created_at->format('d/m/Y') }}
            </div>
            <div class="info-item">
                <span class="info-label">Statut:</span> 
                <strong style="color: {{ $subscription->status === 'active' ? '#10b981' : '#ef4444' }}">
                    {{ $subscription->status === 'active' ? 'Payé' : 'Annulé' }}
                </strong>
            </div>
        </div>
        
        @if($subscription->notes)
            <div class="notes">
                <h3>Notes</h3>
                <p>{{ $subscription->notes }}</p>
            </div>
        @endif
        
        <div class="footer">
            <p>Merci pour votre confiance. Pour toute question concernant cette facture, veuillez nous contacter à support@sms-school.com</p>
            <p>SMS School SaaS - SIRET: 123 456 789 00012 - TVA: FR12345678900</p>
        </div>
    </div>
</body>
</html>
