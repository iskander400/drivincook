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
        .compliance-box { padding: 20px; margin: 20px 0; border: 2px solid; text-align: center; }
        .compliant { border-color: #27ae60; background: #d5f4e6; color: #27ae60; }
        .non-compliant { border-color: #e74c3c; background: #f8d7da; color: #e74c3c; }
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
        .badge-danger { background: #f8d7da; color: #721c24; padding: 2px 6px; border-radius: 4px; }
        .footer { margin-top: 40px; text-align: center; font-size: 10px; color: #666; border-top: 1px solid #ddd; padding-top: 10px; }
        .ratio-bar { height: 20px; background: #e9ecef; border-radius: 10px; overflow: hidden; margin: 10px 0; }
        .ratio-fill { height: 100%; background: #007bff; }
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

    <div class="compliance-box {{ ($ratioData['conforme'] ?? false) ? 'compliant' : 'non-compliant' }}">
        <h2 style="margin: 0 0 10px 0;">
            @if($ratioData['conforme'] ?? false)
                ✓ CONFORME AU RATIO 80/20
            @else
                ✗ NON CONFORME AU RATIO 80/20
            @endif
        </h2>
        <p style="margin: 0; font-size: 16px;">
            Ratio actuel: {{ number_format($ratioData['ratio_global'] ?? 0, 2) }}% d'achats DrivnCook
        </p>
    </div>

    <div class="stats-grid">
        <div class="stats-row">
            <div class="stat-card" style="padding-right: 10px;">
                <div class="stat-title">Total des Achats</div>
                <div class="stat-value">{{ number_format($ratioData['total_achats'] ?? 0, 2) }}€</div>
            </div>
            <div class="stat-card" style="padding-left: 10px;">
                <div class="stat-title">Achats DrivnCook</div>
                <div class="stat-value">{{ number_format($ratioData['achats_drivncook'] ?? 0, 2) }}€</div>
            </div>
        </div>
        <br>
        <div class="stats-row">
            <div class="stat-card" style="padding-right: 10px;">
                <div class="stat-title">Achats Libres</div>
                <div class="stat-value">{{ number_format($ratioData['achats_libres'] ?? 0, 2) }}€</div>
            </div>
            <div class="stat-card" style="padding-left: 10px;">
                <div class="stat-title">Ratio DrivnCook</div>
                <div class="stat-value">{{ number_format($ratioData['ratio_global'] ?? 0, 2) }}%</div>
            </div>
        </div>
    </div>

    <div style="margin: 30px 0;">
        <h3>Répartition des Achats</h3>
        <div style="margin: 10px 0;">
            <span style="display: inline-block; width: 200px;">DrivnCook ({{ number_format($ratioData['ratio_global'] ?? 0, 1) }}%):</span>
            <div class="ratio-bar" style="display: inline-block; width: 300px; vertical-align: middle; margin-left: 10px;">
                <div class="ratio-fill" style="width: {{ min($ratioData['ratio_global'] ?? 0, 100) }}%;"></div>
            </div>
        </div>
        <div style="margin: 10px 0;">
            <span style="display: inline-block; width: 200px;">Libre ({{ number_format(100 - ($ratioData['ratio_global'] ?? 0), 1) }}%):</span>
            <div class="ratio-bar" style="display: inline-block; width: 300px; vertical-align: middle; margin-left: 10px;">
                <div class="ratio-fill" style="width: {{ min(100 - ($ratioData['ratio_global'] ?? 0), 100) }}%; background: #dc3545;"></div>
            </div>
        </div>
    </div>

    @if(isset($ratioData['commandes_par_mois']) && count($ratioData['commandes_par_mois']) > 0)
    <h3>Détail par Mois</h3>
    <table>
        <thead>
            <tr>
                <th>Mois</th>
                <th class="text-right">Total Achats</th>
                <th class="text-right">Achats DrivnCook</th>
                <th class="text-right">Achats Libres</th>
                <th class="text-center">Ratio (%)</th>
                <th class="text-center">Conformité</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ratioData['commandes_par_mois'] as $mois => $data)
            <tr>
                <td>{{ $mois }}</td>
                <td class="text-right">{{ number_format($data['total'], 2) }}€</td>
                <td class="text-right">{{ number_format($data['drivncook'], 2) }}€</td>
                <td class="text-right">{{ number_format($data['libre'], 2) }}€</td>
                <td class="text-center">{{ number_format($data['ratio'], 1) }}%</td>
                <td class="text-center">
                    @if($data['conforme'])
                        <span class="badge-success">OUI</span>
                    @else
                        <span class="badge-danger">NON</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-left: 4px solid #007bff;">
        <h4 style="margin-top: 0;">À propos du Ratio 80/20</h4>
        <p style="margin-bottom: 5px;"><strong>Objectif:</strong> Au moins 80% des achats doivent être effectués auprès de DrivnCook.</p>
        <p style="margin-bottom: 5px;"><strong>Tolérance:</strong> Maximum 20% d'achats libres autorisés.</p>
        <p style="margin-bottom: 0;"><strong>Évaluation:</strong> {{ ($ratioData['conforme'] ?? false) ? 'Votre franchise respecte le ratio contractuel.' : 'Votre franchise ne respecte pas le ratio contractuel. Veuillez augmenter vos achats DrivnCook.' }}</p>
    </div>

    <div class="footer">
        <p>Rapport généré le {{ now()->format('d/m/Y à H:i') }} - DrivnCook System</p>
    </div>
</body>
</html>