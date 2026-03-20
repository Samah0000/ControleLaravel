<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Client;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    // 🔹 Afficher la liste des commandes
    public function index()
    {
        $commandes = Commande::with(['client', 'details.produit'])->paginate(10);

        return view('index', compact('commandes'));
    }

    // 🔹 Afficher formulaire ajout
    public function create()
    {
        $clients = Client::all();

        return view('create', compact('clients'));
    }

    // 🔹 Enregistrer une commande
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
        ]);

        Commande::create([
            'client_id' => $request->client_id,
            'date' => now(),
        ]);

        return redirect()->route('index')
                         ->with('success', 'Commande ajoutée avec succès');
    }

    // 🔹 Afficher formulaire modification
    public function edit($id)
    {
        $commande = Commande::findOrFail($id);
        $clients = Client::all();

        return view('edit', compact('commande', 'clients'));
    }

    // 🔹 Mettre à jour une commande
 public function update(Request $request, $id)
{
    $request->validate([
        'client_id' => 'required|exists:clients,id',
    ]);

    $commande = Commande::findOrFail($id);

    $commande->update([
        'client_id' => $request->client_id,
    ]);

    // 🔹 Déclencher l'événement après update
    event(new \App\Events\CommandeUpdated($commande));

    // 🔹 Redirection unique après update
    return redirect()->route('commandes.index')
                     ->with('success', 'Commande modifiée');
}
    

    // 🔹 Supprimer une commande
    public function destroy($id)
    {
        $commande = Commande::findOrFail($id);
        $commande->delete();

        return redirect()->route('index')
                         ->with('success', 'Commande supprimée');
    }

    // 🔹 Afficher détails commande
    public function show($id)
    {
        $commande = Commande::with('details.produit')->findOrFail($id);

        return view('show', compact('commande'));
    }
    public function stats()
{
    // Nombre de commandes par client
    $commandesParClient = \DB::table('commandes')
        ->select('client_id', \DB::raw('count(*) as total'))
        ->groupBy('client_id')
        ->join('clients', 'clients.id', '=', 'commandes.client_id')
        ->select('clients.nom', \DB::raw('count(commandes.id) as total_commandes'))
        ->get();

        // Chiffre d'affaires par produit
    $chiffreParProduit = \DB::table('detail_commandes')
        ->join('produits', 'produits.id', '=', 'detail_commandes.produit_id')
        ->select('produits.nom', \DB::raw('SUM(produits.prix * detail_commandes.quantite) as total'))
        ->groupBy('produits.nom')
        ->get();

    return view('stats', compact('commandesParClient', 'chiffreParProduit'));
}

}
 
