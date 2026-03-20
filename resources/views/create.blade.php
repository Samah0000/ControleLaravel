<!-- resources/views/commandes/create.blade.php -->

@extends('layout')

@section('title', 'Ajouter une commande')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Ajouter une nouvelle commande</h1>

    <!-- Affichage des erreurs de validation -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('commandes.store') }}">
        @csrf

        <div class="mb-3">
            <label for="client_id" class="form-label">ID du client</label>
            <input type="number" name="client_id" id="client_id" class="form-control" placeholder="Entrez l'ID du client" required>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter</button>
        <a href="{{ route('commandes.index') }}" class="btn btn-secondary">Retour</a>
    </form>
</div>
@endsection