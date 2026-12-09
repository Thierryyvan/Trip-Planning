@extends('layouts.main')

@section('content')
    <h1>Liste des transports</h1><br>

    @if (session('status'))
        <div class="notification is-success">{{ session('status') }}</div>
    @endif

    <a href="/admin/transports/create" class="button is-primary mb-4">Nouveau transport</a>

    <table class="table is-fullwidth is-striped">
        <thead>
            <tr>
                <th>Type</th>
                <th>Tarification</th>
                <th>Prix</th>
                <th>Voyage</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transports as $transport)
                <tr>
                    <td>{{ $transport->type }}</td>
                    <td>{{ $transport->pricing_type }}</td>
                    <td>{{ $transport->price }} €</td>
                    <td>{{ $transport->trip->title }}</td>
                    <td>
                        <a href="/admin/transports/{{ $transport->id }}/edit" class="button is-small is-warning">Modifier</a>
                        <form method="POST" action="/admin/transports/{{ $transport->id }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button is-small is-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection