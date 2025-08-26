<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #2c3e50; }
        .subtitle { color: #666; margin-top: 5px; }
        .stats-grid { width: 100%; margin-bottom: 30px; }
        .stats-row { display: table; width: 100%; }
        .stat-card { display: table-cell; width: 50%; vertical-align: top; }
        .stat-card { border: 1px solid #ddd; padding: 15px; background: #f8f9fa; }
        .stat-title { font-weight: bold; color: #2c3e50; margin-bottom: 5px; }
        .stat-value { font-size: 18px; color: #27ae60; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge-info { background: #d1ecf1; color: #0c5460; padding: 2px 6px; border-radius: 4px; }
        .badge-success { background: #d4edda; color: #155724; padding: 2px 6px; border-radius: 4px; }
        .badge-warning { background: #fff3cd; color: #856404; padding: 2px 6px; border-radius: 4px; }
        .footer { margin-top: 40px; text-align: center; font-size: 10px; color: #666; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">DrivnCook</div>
        <div class="subtitle">{{ $title }}</div>
        <div style="margin-top: 10px; font-size: 14px;">
            <strong>{{ $franchise->nom_entreprise }}</strong> ({{ $franchise->numero_franchise }})<br>
            Période: {{ $dateDebut->format('d/m/Y') }} - {{ $dateFin->format('d/m/Y') }}
        </div>
    </div>

    <div class="stats-grid">
        <div class="stats-row">
            <div class="stat-card" style="padding-right: 10px;">
                <div class="stat-title">Total des Ventes</div>
                <div class="stat-value">{{ $stats['total_ventes'] ?? 0 }}</div>
            </div>
            <div class="stat-card" style="padding-left: 10px;">
                <div class="stat-title">Chiffre d'Affaires</div>
                <div class="stat-value">{{ number_format($stats['ca_total'] ?? 0, 2) }}€</div>
            </div>
        </div>
        <br>
        <div class="stats-row">
            <div class="stat-card" style="padding-right: 10px;">
                <div class="stat-title">Panier Moyen</div>
                <div class="stat-value">{{ number_format($stats['panier_moyen'] ?? 0, 2) }}€</div>
            </div>
            <div class="stat-card" style="padding-left: 10px;">
                <div class="stat-title">Commission Due</div>
                <div class="stat-value">{{ number_format(($stats['ca_total'] ?? 0) * 0.04, 2) }}€</div>
            </div>
        </div>
    </div>

    <h3>Détail des Ventes</h3>
    <table>
        <thead>
            <tr>
                <th>N° Vente</th>
                <th>Date</th>
                <th>Client</th>
                <th>Montant</th>
                <th>Mode Paiement</th>
                <th>Commission</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ventes as $vente)
            <tr>
                <td>{{ $vente->numero_vente }}</td>
                <td>{{ $vente->date_vente->format('d/m/Y') }}</td>
                <td>{{ $vente->client_nom ?: 'Client anonyme' }}</td>
                <td class="text-right">{{ number_format($vente->montant_total, 2) }}€</td>
                <td>
                    @switch($vente->mode_paiement)
                        @case('carte')
                            <span class="badge-info">Carte</span>
                            @break
                        @case('especes')
                            <span class="badge-success">Espèces</span>
                            @break
                        @case('cheque')
                            <span class="badge-warning">Chèque</span>
                            @break
                        @default
                            <span class="badge-info">{{ ucfirst($vente->mode_paiement) }}</span>
                    @endswitch
                </td>
                <td class="text-right">{{ number_format($vente->montant_total * 0.04, 2) }}€</td>
            </tr>
            @endforeach
            @if($ventes->count() == 0)
            <tr>
                <td colspan="6" class="text-center">Aucune vente pour cette période</td>
            </tr>
            @endif
        </tbody>
    </table>

    @if($ventes->count() > 0)
    <div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border: 1px solid #dee2e6;">
        <h4 style="margin-top: 0;">Résumé</h4>
        <div style="display: flex; justify-content: space-between;">
            <div>
                <strong>Total des ventes:</strong> {{ $ventes->count() }} transactions<br>
                <strong>Chiffre d'affaires:</strong> {{ number_format($ventes->sum('montant_total'), 2) }}€<br>
                <strong>Commission totale due:</strong> {{ number_format($ventes->sum('montant_total') * 0.04, 2) }}€
            </div>
            <div>
                <strong>Panier moyen:</strong> {{ number_format($ventes->avg('montant_total'), 2) }}€<br>
                <strong>Vente minimum:</strong> {{ number_format($ventes->min('montant_total'), 2) }}€<br>
                <strong>Vente maximum:</strong> {{ number_format($ventes->max('montant_total'), 2) }}€
            </div>
        </div>
    </div>
    @endif

    <div class="footer">
        <p>Rapport généré le {{ now()->format('d/m/Y à H:i') }} - DrivnCook System</p>
    </div>
</body>
</html>