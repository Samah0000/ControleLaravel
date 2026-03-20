
@extends('layouts.app')

@section('title', 'Détails de la commande')

@section('content')
    <h1 class="mb-4">Détails de la commande</h1>

    <div class="card mb-3">
        <div class="card-body">
            <h2 class="h5 mb-3">Client : {{ $commande->client->nom }}</h2>
            <p><strong>Date de la commande :</strong> {{ $commande->date }}</p>

            <h3 class="h6 mt-4">Produits :</h3>
            @foreach($commande->details as $detail)
                <div class="border rounded p-2 mb-2">
                    {{ $detail->produit->nom }} — Quantité : {{ $detail->quantite }}
                </div>
            @endforeach
        </div>
    </div>

    <a href="{{ route('commandes.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
@endsection