@extends('layout')

@section('content')
<h1>Liste des commandes</h1>

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($commandes as $commande)
            <tr>
                <td>{{ $commande->id }}</td>
                <td>{{ $commande->client->nom }}</td>
                <td>{{ $commande->date }}</td>
                <td>
                    <a href="{{ route('commandes.show', $commande->id) }}">Voir</a> |
                    <a href="{{ route('commandes.edit', $commande->id) }}">Modifier</a> |
                    <!-- ✅ Ici on met le formulaire de suppression -->
                    <form method="POST" action="{{ route('commandes.destroy', $commande->id) }}" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer cette commande ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Pagination si nécessaire -->
{{ $commandes->links() }}

@endsection