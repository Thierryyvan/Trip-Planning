@extends('layouts.main')

@section('content')
    <h1 class="title">Mes voyages</h1>

    @if (session('status'))
        <div class="notification is-success">{{ session('status') }}</div>
    @endif

    <a href="/my-trips/create" class="button is-primary mb-4">+ Nouveau voyage</a>

    <div class="columns is-multiline">
        @forelse ($trips as $trip)
            <div class="column is-4 mb-5">
                <div class="box">
                    <span><small class="has-text-grey-dark">{{ $trip->starts_at }} — {{ $trip->ends_at }}</small></span>
                    <h2 class="mt-2 mb-2 is-size-4 has-text-weight-bold">{{ $trip->title }}</h2>
                    <p class="has-text-grey">{{ $trip->people_count }} personnes</p>
                    <p class="has-text-grey">{{ $trip->description }}</p>
                    <div class="buttons mt-3">
                        <a href="/my-trips/{{ $trip->id }}" class="button is-small is-info">Voir</a>
                        <a href="/my-trips/{{ $trip->id }}/edit" class="button is-small is-warning">Modifier</a>
                        <form method="POST" action="/my-trips/{{ $trip->id }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button is-small is-danger">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="column">
                <p class="has-text-grey">Vous n'avez pas encore de voyage. <a href="/my-trips/create">Créez-en un !</a></p>
            </div>
        @endforelse
    </div>
@endsection