<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Message;
use App\Models\Paiement;
use App\Models\Produit;
use App\Models\Temoignage;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'periode' => ['nullable', Rule::in(['semaine', 'mois', 'annee', '12_mois'])],
        ], [
            'periode.in' => 'La période sélectionnée est invalide.',
        ]);
        $periodePaiements = $validated['periode'] ?? 'semaine';
        $libellePeriodePaiements = match ($periodePaiements) {
            'semaine' => '7 derniers jours',
            'mois' => 'Mois en cours',
            'annee' => 'Année en cours',
            '12_mois' => '12 derniers mois',
        };

        $produitsTotal = Produit::query()->count();
        $totalClients = User::query()
            ->where('role', 'client')
            ->count();

        $commandesEnAttente = Commande::query()
            ->where('statut', 'en_attente')
            ->count();

        $commandesTerminees = Commande::query()
            ->where('statut', 'livree')
            ->count();

        $produitsEnRupture = Produit::query()
            ->where('stock', 0)
            ->count();

        $messagesNonLus = Message::query()
            ->where('statut', 'non_lu')
            ->count();

        $temoignagesEnAttente = Temoignage::query()
            ->where('statut', 'en_attente')
            ->count();

        $montantPaye = Paiement::query()
            ->where('statut', 'confirme')
            ->sum('montant_paye');

        $dateFinPaiements = now();
        $dateDebutPaiements = match ($periodePaiements) {
            'semaine' => $dateFinPaiements->copy()->startOfDay()->subDays(6),
            'mois' => $dateFinPaiements->copy()->startOfMonth()->startOfDay(),
            'annee' => $dateFinPaiements->copy()->startOfYear()->startOfDay(),
            '12_mois' => $dateFinPaiements->copy()->startOfMonth()->subMonths(11)->startOfDay(),
        };
        $courbeParMois = in_array($periodePaiements, ['annee', '12_mois'], true);

        $montantsParJour = Paiement::query()
            ->where('statut', 'confirme')
            ->whereBetween('date_paiement', [$dateDebutPaiements, $dateFinPaiements])
            ->selectRaw('DATE(date_paiement) as jour, SUM(montant_paye) as montant_total')
            ->groupByRaw('DATE(date_paiement)')
            ->pluck('montant_total', 'jour');

        $montantsParMois = [];

        if ($courbeParMois) {
            foreach ($montantsParJour as $jour => $montant) {
                $mois = substr((string) $jour, 0, 7);
                $montantsParMois[$mois] = ($montantsParMois[$mois] ?? 0) + (float) $montant;
            }
        }

        $courbePaiements = [];
        $dateDebutCourbe = $courbeParMois
            ? $dateDebutPaiements->copy()->startOfMonth()
            : $dateDebutPaiements->copy()->startOfDay();
        $dateFinCourbe = $courbeParMois
            ? $dateFinPaiements->copy()->startOfMonth()
            : $dateFinPaiements->copy()->startOfDay();
        $pasCourbe = $courbeParMois ? '1 month' : '1 day';

        foreach (CarbonPeriod::create($dateDebutCourbe, $pasCourbe, $dateFinCourbe) as $date) {
            $datePoint = $courbeParMois ? $date->format('Y-m') : $date->toDateString();
            $courbePaiements[] = [
                'date' => $datePoint,
                'label' => $date->format($courbeParMois ? 'm/Y' : 'd/m'),
                'montant' => (float) ($courbeParMois
                    ? ($montantsParMois[$datePoint] ?? 0)
                    : ($montantsParJour[$datePoint] ?? 0)),
            ];
        }

        $totalPaiementsPeriode = array_sum(array_column($courbePaiements, 'montant'));

        $dernieresCommandes = Commande::query()
            ->with('client.user')
            ->latest('date_commande')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'produitsTotal',
            'totalClients',
            'commandesEnAttente',
            'commandesTerminees',
            'produitsEnRupture',
            'messagesNonLus',
            'temoignagesEnAttente',
            'montantPaye',
            'periodePaiements',
            'libellePeriodePaiements',
            'courbePaiements',
            'totalPaiementsPeriode',
            'dernieresCommandes',
        ));
    }
}
