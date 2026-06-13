<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture #FAC-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</title>
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            margin: 0;
            padding: 40px 20px;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            padding: 50px;
            position: relative;
        }

        /* Toolbar / Actions */
        .actions-toolbar {
            max-width: 800px;
            margin: 0 auto 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: color 0.2s;
        }

        .btn-back:hover {
            color: #2563eb;
        }

        .btn-print {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2);
            transition: all 0.2s;
        }

        .btn-print:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Invoice Layout styling */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 30px;
            margin-bottom: 40px;
        }

        .company-logo {
            font-size: 24px;
            font-weight: 900;
            letter-spacing: -0.025em;
            color: #0f172a;
            font-style: italic;
        }

        .company-logo span {
            color: #2563eb;
        }

        .company-info {
            font-size: 12px;
            color: #64748b;
            line-height: 1.6;
            margin-top: 8px;
        }

        .invoice-details {
            text-align: right;
        }

        .invoice-title {
            font-size: 28px;
            font-weight: 900;
            color: #0f172a;
            margin: 0 0 10px 0;
            text-transform: uppercase;
        }

        .invoice-meta-item {
            font-size: 13px;
            color: #475569;
            margin-bottom: 4px;
        }

        .invoice-meta-item strong {
            color: #0f172a;
        }

        /* Parties information */
        .parties {
            display: grid;
            grid-cols: 1;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .party-card {
            background-color: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 16px;
            padding: 20px;
        }

        .party-title {
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #2563eb;
            margin-bottom: 12px;
        }

        .party-name {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .party-details {
            font-size: 13px;
            color: #475569;
            line-height: 1.5;
        }

        /* Items Table */
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        .invoice-table th {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 14px 16px;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #475569;
            text-align: left;
        }

        .invoice-table td {
            padding: 16px;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        .invoice-table td.amount-col {
            text-align: right;
            font-weight: 700;
            color: #0f172a;
        }

        .item-title {
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .item-subtitle {
            font-size: 12px;
            color: #64748b;
        }

        /* Totals section */
        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 50px;
        }

        .totals-table {
            width: 300px;
        }

        .totals-table tr td {
            padding: 10px 0;
            font-size: 14px;
            color: #475569;
        }

        .totals-table tr td.amount-val {
            text-align: right;
            font-weight: 700;
            color: #0f172a;
        }

        .totals-table tr.grand-total td {
            border-top: 2px solid #e2e8f0;
            padding-top: 15px;
            font-size: 18px;
            font-weight: 900;
            color: #0f172a;
        }

        .totals-table tr.grand-total td.amount-val {
            color: #2563eb;
        }

        /* Signature block */
        .footer-signatures {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 40px;
            margin-top: 60px;
            border-top: 1px dashed #e2e8f0;
            padding-top: 40px;
        }

        .signature-box {
            text-align: center;
        }

        .signature-line {
            width: 200px;
            height: 1px;
            background-color: #cbd5e1;
            margin: 50px auto 10px auto;
        }

        .signature-title {
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
        }

        /* Certification label */
        .cert-label {
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            margin-top: 60px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        /* Print styles */
        @media print {
            body {
                background-color: #ffffff;
                padding: 0;
            }

            .invoice-container {
                border: none;
                box-shadow: none;
                padding: 0;
            }

            .actions-toolbar {
                display: none;
            }

            /* Prevent page breaks inside important blocks */
            .party-card, .invoice-table, .totals-section, .footer-signatures {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <div class="actions-toolbar">
        <a href="javascript:history.back()" class="btn-back">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
        <button onclick="window.print()" class="btn-print">
            <i class="fas fa-download"></i> Télécharger (PDF) / <i class="fas fa-print"></i> Imprimer
        </button>
    </div>

    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <div>
                <div class="company-logo">Immo<span>Gestion</span></div>
                <div class="company-info">
                    <strong>ImmoGestion Plus S.A.</strong><br>
                    120 Route de la Corniche, Dakar, Sénégal<br>
                    Tel: +221 77 123 45 67 | Email: contact@immogestion.sn
                </div>
            </div>
            <div class="invoice-details">
                <h1 class="invoice-title">Facture de {{ $transaction->type === 'vente' ? 'Vente' : 'Location' }}</h1>
                <div class="invoice-meta-item">N° : <strong>FAC-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</strong></div>
                <div class="invoice-meta-item">Date : <strong>{{ $transaction->date_transaction->format('d/m/Y') }}</strong></div>
                <div class="invoice-meta-item">Nature du contrat : <strong style="text-transform: uppercase;">{{ $transaction->type === 'vente' ? 'Vente' : 'Location' }}</strong></div>
            </div>
        </div>

        <!-- Parties -->
        <div class="parties">
            <div class="party-card">
                <div class="party-title">Client ({{ $transaction->type === 'vente' ? 'Acheteur' : 'Locataire' }})</div>
                <div class="party-name">{{ optional($transaction->client)->name }}</div>
                <div class="party-details">
                    Email : {{ optional($transaction->client)->email }}<br>
                    
                </div>
            </div>
            <div class="party-card">
                <div class="party-title">Agent Immobilier</div>
                <div class="party-name">{{ optional($transaction->agent)->name }}</div>
                <div class="party-details">
                    Email : {{ optional($transaction->agent)->email }}<br>
                    Agence : ImmoGestion Plus S.A.
                </div>
            </div>
        </div>

        <!-- Table -->
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Description du bien</th>
                    <th>Type</th>
                    <th style="text-align: right;">Montant</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="item-title">{{ optional($transaction->bien)->titre ?? 'Bien archivé' }}</div>
                        <div class="item-subtitle"><i class="fas fa-map-marker-alt" style="margin-right: 4px; color: #2563eb;"></i> {{ optional($transaction->bien)->localisation ?? '-' }}</div>
                    </td>
                    <td style="text-transform: capitalize;">
                        {{ optional($transaction->bien)->type ?? '-' }}
                    </td>
                    <td class="amount-col">
                        {{ number_format($transaction->montant, 0, ',', ' ') }} FCFA
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td>{{ $transaction->type === 'vente' ? 'Prix d\'achat' : 'Loyer mensuel' }}</td>
                    <td class="amount-val">{{ number_format($transaction->montant, 0, ',', ' ') }} FCFA</td>
                </tr>
                <tr>
                    <td>Commission Agence</td>
                    <td class="amount-val">{{ number_format($transaction->commission_agence, 0, ',', ' ') }} FCFA</td>
                </tr>
                <tr class="grand-total">
                    <td>Total Général</td>
                    <td class="amount-val">{{ number_format($transaction->montant + $transaction->commission_agence, 0, ',', ' ') }} FCFA</td>
                </tr>
            </table>
        </div>

        <!-- Signatures -->
        <div class="footer-signatures">
            <div class="signature-box">
                <div class="signature-title">Signature Client</div>
                <div class="signature-line"></div>
            </div>
            <div class="signature-box">
                <div class="signature-title">Signature Agent / Cachet Agence</div>
                <div class="signature-line"></div>
            </div>
        </div>

        <!-- Security / Certification -->
        <div class="cert-label">
            <i class="fas fa-shield-alt" style="color: #10b981;"></i> Facture certifiée conforme et générée électroniquement
        </div>
    </div>

</body>
</html>
