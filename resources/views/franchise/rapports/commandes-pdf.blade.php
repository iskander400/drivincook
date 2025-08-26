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
        .info-section { margin-bottom: 20px; }
        .info-row { margin-bottom: 5px; }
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
        .badge-success { background: #d4edda; color: #155724; padding: 2px 6px; border-radius: 4px; }
        .badge-warning { background: #fff3cd; color: #856404; padding: 2px 6px; border-radius: 4px; }
        .badge-danger { background: #f8d7da; color: #721c24; padding: 2px 6px; border-radius: 4px; }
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
                <div class="stat-title">Total des Commandes</div>
                <div class="stat-value">{{ $stats['total_commandes'] ?? 0 }}</div>
            </div>
            <div class="stat-card" style="padding-left: 10px;">
                <div class="stat-title">Montant Total</div>
                <div class="stat-value">{{ number_format($stats['montant_total'] ?? 0, 2) }}€</div>
            </div>
        </div>
        <br>
        <div class="stats-row">
            <div class="stat-card" style="padding-right: 10px;">
                <div class="stat-title">Achats DrivnCook</div>
                <div class="stat-value">{{ number_format($stats['montant_drivncook'] ?? 0, 2) }}€</div>
            </div>
            <div class="stat-card" style="padding-left: 10px;">
                <div class="stat-title">Achats Libres</div>
                <div class="stat-value">{{ number_format($stats['montant_libre'] ?? 0, 2) }}€</div>
            </div>
        </div>
        <br>
        <div class="stats-row">
            <div class="stat-card" style="padding-right: 10px;">
                <div class="stat-title">Commandes Livrées</div>
                <div class="stat-value">{{ $stats['commandes_livrees'] ?? 0 }}</div>
            </div>
            <div class="stat-card" style="padding-left: 10px;">
                <div class="stat-title">Commandes en Attente</div>
                <div class="stat-value">{{ $stats['commandes_attente'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <h3>Détail des Commandes</h3>
    <table>
        <thead>
            <tr>
                <th>N° Commande</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Montant Total</th>
                <th>DrivnCook</th>
                <th>Libre</th>
                <th>Mode Livraison</th>
            </tr>
        </thead>
        <tbody>
            @foreach($commandes as $commande)
            <tr>
                <td>{{ $commande->numero_commande }}</td>
                <td>{{ $commande->date_commande->format('d/m/Y') }}</td>
                <td>
                    @switch($commande->statut)
                        @case('livree')
                            <span class="badge-success">Livrée</span>
                            @break
                        @case('en_cours')
                            <span class="badge-warning">En cours</span>
                            @break
                        @default
                            <span class="badge-danger">{{ ucfirst($commande->statut) }}</span>
                    @endswitch
                </td>
                <td class="text-right">{{ number_format($commande->montant_total ?? 0, 2) }}€</td>
                <td class="text-right">{{ number_format($commande->montant_drivncook ?? 0, 2) }}€</td>
                <td class="text-right">{{ number_format($commande->montant_libre ?? 0, 2) }}€</td>
                <td>{{ $commande->mode_livraison === 'retrait_entrepot' ? 'Retrait entrepôt' : 'Livraison' }}</td>
            </tr>
            @endforeach
            @if($commandes->count() == 0)
            <tr>
                <td colspan="5" class="text-center">Aucune commande pour cette période</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <p>Rapport généré le {{ now()->format('d/m/Y à H:i') }} - DrivnCook System</p>
    </div>
</body>
</html>