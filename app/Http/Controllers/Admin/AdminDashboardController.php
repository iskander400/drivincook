<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Franchise;
use App\Models\Camion;
use App\Models\Commande;
use App\Models\Vente;
use App\Models\Stock;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_franchises' => Franchise::where('status', 'approved')->count(),
            'franchises_en_attente' => Franchise::where('status', 'pending')->count(),
            'total_camions' => Camion::count(),
            'camions_disponibles' => Camion::where('statut', 'disponible')->count(),
            'commandes_en_attente' => Commande::where('statut', 'en_attente')->count(),
            'ca_mensuel' => Vente::whereMonth('date_vente', now()->month)->sum('chiffre_affaires') ?: 0,
            'commission_mensuelle' => Vente::whereMonth('date_vente', now()->month)->sum('commission_drivncook') ?: 0,
        ];

        $stocks_alerte = Stock::with(['produit', 'entrepot'])
            ->whereRaw('quantite_disponible <= seuil_alerte')
            ->limit(10)
            ->get();

        $commandes_recentes = Commande::with(['franchise', 'entrepot'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $camions_maintenance = Camion::with('franchise')
            ->where('statut', 'maintenance')
            ->orWhere('date_prochaine_revision', '<=', now()->addDays(7))
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'stocks_alerte',
            'commandes_recentes',
            'camions_maintenance'
        ));
    }
}