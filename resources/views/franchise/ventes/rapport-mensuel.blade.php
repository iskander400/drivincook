<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Mensuel des Ventes - {{ $franchise->nom_entreprise }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #007bff;
            font-size: 24px;
            margin: 0;
        }
        
        .header h2 {
            color: #666;
            font-size: 18px;
            margin: 5px 0;
        }
        
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .info-left, .info-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        
        .stat-item {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
        }
        
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
        }
        
        .stat-label {
            color: #666;
            font-size: 11px;
            text-transform: uppercase;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #495057;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #007bff;
            margin: 30px 0 15px 0;
            border-bottom: 1px solid #007bff;
            padding-bottom: 5px;
        }
        
        .commission-alert {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        
        .footer {
            margin-top: 50px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <!-- En-tête -->
    <div class="header">
        <h1>DrivnCook - Rapport Mensuel des Ventes</h1>
        <h2>{{ $franchise->nom_entreprise }}</h2>
        <p>Période: {{ ucfirst($periode['libelle']) }}</p>
        <p>Généré le {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    <!-- Informations de la franchise -->
    <div class="info-section">
        <div class="info-left">
            <strong>Franchise:</strong><br>
            {{ $franchise->nom_entreprise }}<br>
            {{ $franchise->adresse }}<br>
            {{ $franchise->code_postal }} {{ $franchise->ville }}<br>
            @if($franchise->telephone)
                Tél: {{ $franchise->telephone }}<br>
            @endif
        </div>
        <div class="info-right">
            <strong>Période d'analyse:</strong><br>
            Du {{ $periode['debut']->format('d/m/Y') }}<br>
            Au {{ $periode['fin']->format('d/m/Y') }}<br><br>
            <strong>Status:</strong> {{ $franchise->actif ? 'Actif' : 'Inactif' }}
        </div>
    </div>

    <!-- Statistiques principales -->
    <div class="stats-grid">
        <div class="stat-item">
            <div class="stat-value">{{ $stats['total_ventes'] }}</div>
            <div class="stat-label">Total Ventes</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ number_format($stats['chiffre_affaires'], 2) }}€</div>
            <div class="stat-label">Chiffre d'Affaires</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ number_format($stats['panier_moyen'], 2) }}€</div>
            <div class="stat-label">Panier Moyen</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ number_format($stats['commission_due'], 2) }}€</div>
            <div class="stat-label">Commission DrivnCook (4%)</div>
        </div>
    </div>

    <!-- Commission à payer -->
    @if($stats['commission_due'] > 0)
    <div class="commission-alert">
        <strong>⚠️ Commission DrivnCook à régler:</strong><br>
        Montant dû: <strong>{{ number_format($stats['commission_due'], 2) }}€</strong> (4% du CA)<br>
        Cette commission doit être réglée avant le {{ now()->endOfMonth()->addDays(15)->format('d/m/Y') }}
    </div>
    @endif

    <!-- Détail des ventes -->
    <div class="section-title">Historique des Ventes</div>
    
    @if($ventes->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Articles</th>
                    <th>Mode Paiement</th>
                    <th class="text-right">Montant TTC</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ventes as $vente)
                    <tr>
                        <td>{{ $vente->date_vente->format('d/m/Y') }}</td>
                        <td>{{ $vente->date_vente->format('H:i') }}</td>
                        <td>
                            @foreach($vente->details as $detail)
                                {{ $detail->quantite }}x {{ $detail->produit->nom }}
                                @if(!$loop->last)<br>@endif
                            @endforeach
                        </td>
                        <td>{{ ucfirst($vente->mode_paiement ?? 'Non défini') }}</td>
                        <td class="text-right">{{ number_format($vente->montant_total, 2) }}€</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background-color: #e9ecef; font-weight: bold;">
                    <td colspan="4">TOTAL</td>
                    <td class="text-right">{{ number_format($stats['chiffre_affaires'], 2) }}€</td>
                </tr>
            </tfoot>
        </table>
    @else
        <p style="text-align: center; color: #666; padding: 30px;">
            Aucune vente enregistrée pour cette période.
        </p>
    @endif

    <!-- Top des produits -->
    @if($topProduits->count() > 0)
        <div class="section-title">Top des Produits Vendus</div>
        <table>
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Produit</th>
                    <th class="text-center">Quantité Vendue</th>
                    <th class="text-right">CA Généré</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topProduits as $index => $produit)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $produit->nom }}</td>
                        <td class="text-center">{{ $produit->total_quantite }}</td>
                        <td class="text-right">{{ number_format($produit->total_ca, 2) }}€</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Ventes par jour -->
    @if($ventesParJour->count() > 0)
        <div class="section-title">Évolution des Ventes par Jour</div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th class="text-center">Nombre de Ventes</th>
                    <th class="text-right">Chiffre d'Affaires</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ventesParJour as $jour)
                    <tr>
                        <td>{{ Carbon\Carbon::parse($jour->date)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ $jour->nombre_ventes }}</td>
                        <td class="text-right">{{ number_format($jour->chiffre_affaires, 2) }}€</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Répartition des paiements -->
    @if($repartitionPaiements->count() > 0)
        <div class="section-title">Répartition par Mode de Paiement</div>
        <table>
            <thead>
                <tr>
                    <th>Mode de Paiement</th>
                    <th class="text-center">Nombre</th>
                    <th class="text-right">Montant</th>
                    <th class="text-right">%</th>
                </tr>
            </thead>
            <tbody>
                @foreach($repartitionPaiements as $paiement)
                    <tr>
                        <td>{{ ucfirst($paiement->mode_paiement ?? 'Non défini') }}</td>
                        <td class="text-center">{{ $paiement->nombre }}</td>
                        <td class="text-right">{{ number_format($paiement->montant, 2) }}€</td>
                        <td class="text-right">{{ $stats['chiffre_affaires'] > 0 ? number_format(($paiement->montant / $stats['chiffre_affaires']) * 100, 1) : 0 }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Pied de page -->
    <div class="footer">
        <p>Ce rapport a été généré automatiquement par le système DrivnCook</p>
        <p>Pour toute question, contactez votre responsable de franchise</p>
        <p>© {{ now()->year }} DrivnCook - Tous droits réservés</p>
    </div>
</body>
</html>