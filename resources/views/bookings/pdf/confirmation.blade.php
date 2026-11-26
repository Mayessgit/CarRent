<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Confirmation {{ $booking->reference }}</title>
    <style>
        @page { margin: 32px 36px; }
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            color: #1c2434;
            font-size: 12px;
            line-height: 1.55;
            margin: 0;
        }
        .header {
            background: #0b1220;
            color: #ffffff;
            padding: 22px 24px;
            border-radius: 10px;
        }
        .header table { width: 100%; border-collapse: collapse; }
        .header td { vertical-align: middle; }
        .brand { font-size: 24px; font-weight: bold; letter-spacing: -0.5px; }
        .brand span { color: #ff8a3d; }
        .doc-title { text-align: right; font-size: 13px; color: #cbd5e1; }
        .doc-ref { font-size: 18px; font-weight: bold; color: #ffffff; }
        h2 {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            border-bottom: 1px solid #e5eaf1;
            padding-bottom: 6px;
            margin: 26px 0 12px;
        }
        table.data { width: 100%; border-collapse: collapse; }
        table.data td { padding: 7px 0; vertical-align: top; }
        table.data td.label { color: #64748b; width: 42%; }
        table.data td.value { font-weight: bold; text-align: right; }
        .box {
            background: #f5f7fb;
            border: 1px solid #e5eaf1;
            border-radius: 8px;
            padding: 14px 16px;
        }
        .total {
            margin-top: 16px;
            background: #0b1220;
            color: #ffffff;
            border-radius: 8px;
            padding: 14px 18px;
        }
        .total table { width: 100%; border-collapse: collapse; }
        .total .amount { font-size: 20px; font-weight: bold; color: #ff8a3d; text-align: right; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            background: #fff2e8;
            color: #c94807;
        }
        .footer {
            margin-top: 28px;
            border-top: 1px solid #e5eaf1;
            padding-top: 12px;
            font-size: 10px;
            color: #64748b;
        }
        .conditions { font-size: 10px; color: #64748b; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="brand">Car<span>Rent</span></div>
                    <div style="font-size: 10px; color: #94a3b8">Location de voitures · Tunis, Tunisie</div>
                </td>
                <td class="doc-title">
                    Confirmation de réservation<br>
                    <span class="doc-ref">{{ $booking->reference }}</span>
                </td>
            </tr>
        </table>
    </div>

    <h2>Client</h2>
    <div class="box">
        <table class="data">
            <tr><td class="label">Nom</td><td class="value">{{ $booking->user->name }}</td></tr>
            <tr><td class="label">E-mail</td><td class="value">{{ $booking->user->email }}</td></tr>
            <tr><td class="label">Téléphone</td><td class="value">{{ $booking->user->phone ?: '—' }}</td></tr>
            <tr><td class="label">Statut de la réservation</td><td class="value"><span class="badge">{{ $booking->status->label() }}</span></td></tr>
        </table>
    </div>

    <h2>Véhicule</h2>
    <div class="box">
        <table class="data">
            <tr><td class="label">Modèle</td><td class="value">{{ $booking->car->brand }} {{ $booking->car->model }} ({{ $booking->car->year }})</td></tr>
            <tr><td class="label">Catégorie</td><td class="value">{{ $booking->car->category->name ?? '—' }}</td></tr>
            <tr><td class="label">Immatriculation</td><td class="value">{{ $booking->car->registration_number }}</td></tr>
            <tr><td class="label">Transmission / Carburant</td><td class="value">{{ $booking->car->transmission_label }} / {{ $booking->car->fuel_type_label }}</td></tr>
            <tr><td class="label">Places</td><td class="value">{{ $booking->car->seats }}</td></tr>
        </table>
    </div>

    <h2>Détails de la location</h2>
    <div class="box">
        <table class="data">
            <tr><td class="label">Date de début</td><td class="value">{{ $booking->start_date->format('d/m/Y') }}</td></tr>
            <tr><td class="label">Date de fin</td><td class="value">{{ $booking->end_date->format('d/m/Y') }}</td></tr>
            <tr><td class="label">Nombre de jours</td><td class="value">{{ $booking->number_of_days }}</td></tr>
            <tr><td class="label">Lieu de récupération</td><td class="value">{{ $booking->pickup_location }}</td></tr>
            <tr><td class="label">Lieu de restitution</td><td class="value">{{ $booking->return_location }}</td></tr>
            <tr><td class="label">Tarif journalier</td><td class="value">{{ money($booking->price_per_day) }}</td></tr>
            <tr><td class="label">Options</td><td class="value">{{ money($booking->options_price) }}</td></tr>
        </table>
    </div>

    <div class="total">
        <table>
            <tr>
                <td style="font-size: 11px; color: #cbd5e1">Montant total TTC</td>
                <td class="amount">{{ money($booking->total_price) }}</td>
            </tr>
        </table>
    </div>

    <div class="conditions">
        <strong>Conditions :</strong> annulation gratuite jusqu'à 48 heures avant la prise en charge.
        Présentez votre permis de conduire et une pièce d'identité au retrait du véhicule.
        Une caution de {{ money(config('carrent.deposit')) }} (empreinte bancaire) peut être demandée selon la catégorie.
    </div>

    <div class="footer">
        {{ config('carrent.company.name') }} — {{ config('carrent.company.address') }}, Tunisie · {{ config('carrent.company.phone') }} · {{ config('carrent.company.email') }}
        <br>Document généré le {{ now()->format('d/m/Y à H:i') }}.
    </div>
</body>
</html>
