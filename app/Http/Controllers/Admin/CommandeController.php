<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommandeController extends Controller
{
    public function index(Request $request): View
    {
        $statuts = ['en_attente', 'confirmee', 'en_preparation', 'expediee', 'livree', 'annulee'];
        $validated = $request->validate([
            'statut' => ['nullable', Rule::in($statuts)],
        ]);
        $statut = $validated['statut'] ?? null;

        $commandes = Commande::query()
            ->with('client.user')
            ->when($statut, fn ($query) => $query->where('statut', $statut))
            ->latest('date_commande')
            ->paginate(15)
            ->withQueryString();

        return view('admin.commandes.index', compact('commandes', 'statut', 'statuts'));
    }

    public function show(Commande $commande): View
    {
        $commande->load(['client.user', 'lignesCommande.produit', 'paiements']);

        return view('admin.commandes.show', compact('commande'));
    }

    public function update(Request $request, Commande $commande): RedirectResponse
    {
        $validated = $request->validate([
            'statut' => [
                'required',
                Rule::in([
                    'en_attente',
                    'confirmee',
                    'en_preparation',
                    'expediee',
                    'livree',
                    'annulee',
                ]),
            ],
        ]);

        $commande->update(['statut' => $validated['statut']]);

        return to_route('admin.commandes.show', $commande)
            ->with('success', 'Statut de la commande mis à jour.');
    }
}
