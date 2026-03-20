
@extends('layout')

@section('title', 'Modifier la commande')

@section('content')
    <h1 class="mb-4">Modifier la commande</h1>

    <form method="POST" action="{{ route('commandes.update', $commande->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="client_id" class="form-label">Sélectionner le client</label>
            <select name="client_id" id="client_id" class="form-select" required>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" 
                        {{ $client->id == $commande->client_id ? 'selected' : '' }}>
                        {{ $client->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-warning">Modifier</button>
    </form>
@endsection