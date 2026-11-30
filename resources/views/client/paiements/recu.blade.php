<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Reçu de paiement {{ $paiement->reference_paiement }}</title>
    <style>
        @page { margin: 36px 42px; }
        body { color: #26312d; font-family: DejaVu Sans, sans-serif; font-size: 11px; line-height: 1.55; }
        .header { width: 100%; border-bottom: 2px solid #b58b55; padding-bottom: 18px; }
        .header td { vertical-align: middle; }
        .logo { width: 72px; height: 72px; object-fit: contain; }
        .brand { padding-left: 16px; }
        .brand-name { margin: 0; color: #254638; font-size: 23px; font-weight: bold; }
        .brand-caption { margin: 4px 0 0; color: #77817c; font-size: 10px; }
        .receipt-title { margin: 26px 0 3px; color: #254638; font-size: 22px; }
        .subtitle { margin: 0; color: #69756f; }
        .meta { width: 100%; margin: 22px 0; border-collapse: separate; border-spacing: 0; }
        .meta td { width: 50%; padding: 7px 10px; border-bottom: 1px solid #e7ebe8; }
        .label { color: #718078; }
        .items { width: 100%; margin-top: 20px; border-collapse: collapse; }
        .items th { padding: 10px 8px; background: #254638; color: #fff; font-size: 10px; text-align: left; }
        .items td { padding: 10px 8px; border-bottom: 1px solid #e7ebe8; }
        .items tbody tr:nth-child(even) { background: #f7f9f7; }
        .number { text-align: right !important; white-space: nowrap; }
        .total-wrap { width: 100%; margin-top: 18px; }
        .total-label { color: #52635a; text-align: right; }
        .total { padding: 12px 14px; background: #f3f6f3; color: #254638; font-size: 16px; font-weight: bold; text-align: right; }
        .paid { margin-top: 24px; padding: 10px; border: 1px solid #d6e5da; color: #34704d; font-weight: bold; text-align: center; }
        .footer { margin-top: 38px; padding-top: 12px; border-top: 1px solid #e7ebe8; color: #849089; font-size: 9px; text-align: center; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td style="width: 76px">
                <img class="logo" src="{{ public_path('front-end/images/zahira-nour-logo.jpeg') }}" alt="Logo Zahira Nour">
            </td>
            <td class="brand">
                <p class="brand-name">Zahira Nour</p>
                <p class="brand-caption">Boutique de cadeaux et d’accessoires</p>
            </td>
        </tr>
    </table>

    <h1 class="receipt-title">Reçu de paiement</h1>
    <p class="subtitle">Merci pour votre confiance. Ce reçu confirme le paiement de votre commande.</p>

    <table class="meta">
        <tr>
            <td><span class="label">Référence :</span> <strong>{{ $paiement->reference_paiement }}</strong></td>
            <td><span class="label">Commande :</span> <strong>{{ $commande->numero_commande }}</strong></td>
        </tr>
        <tr>
            <td><span class="label">Client :</span> {{ $clientName }}</td>
            <td><span class="label">Date :</span> {{ $paiement->date_paiement->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td colspan="2"><span class="label">Mode de paiement :</span> {{ $modePaiement }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Article</th>
                <th class="number">Quantité</th>
                <th class="number">Prix unitaire</th>
                <th class="number">Sous-total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($commande->lignesCommande as $ligne)
                <tr>
                    <td>{{ $ligne->produit->nom }}</td>
                    <td class="number">{{ $ligne->quantite }}</td>
                    <td class="number">{{ number_format((float) $ligne->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                    <td class="number">{{ number_format((float) $ligne->sous_total, 0, ',', ' ') }} FCFA</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="total-wrap">
        <tr><td class="total-label">Total payé</td></tr>
        <tr><td class="total">{{ number_format((float) $paiement->montant_paye, 0, ',', ' ') }} FCFA</td></tr>
    </table>

    <p class="paid">PAIEMENT CONFIRMÉ</p>
    <p class="footer">Zahira Nour vous remercie et vous souhaite une belle journée.</p>
</body>
</html>
