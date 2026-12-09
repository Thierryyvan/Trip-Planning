@extends('layouts.main')

@section('content')
    <h1>Informations sur les voyages</h1><br>

    <form method="GET" action="/trips" class="mb-5">
        <div class="field has-addons">
            <div class="control is-expanded">
                <input type="search" class="input" name="q" placeholder="Rechercher un voyage..." value="{{ $query ?? '' }}">
            </div>
            <div class="control">
                <button type="submit" class="button is-primary">
                    <span class="icon"><i class="fa-solid fa-magnifying-glass"></i></span>
                </button>
            </div>
        </div>
    </form>

    @if(isset($query) && $query)
        <p class="mb-4 has-text-grey">Résultats pour : <strong>{{ $query }}</strong></p>
    @endif

    <div class="columns is-multiline">
        @forelse($trips as $trip)
            <div class="column is-4 mb-5">
                {{-- Div image --}}
            <div style="width:100%; height:200px; overflow:hidden; border-radius:8px; margin-bottom:10px">
                <img
                    src="{{ $trip->image_url }}"
                    alt="{{ $trip->title }}"
                    style="width:100%; height:100%; object-fit:cover">
            </div>
                <span><small class="has-text-grey-dark">{{ $trip->starts_at }} — {{ $trip->ends_at }}</small></span>
                <h2 class="mt-2 mb-2 is-size-3 is-size-4-mobile has-text-weight-bold">{{ $trip->title }}</h2>
                <p class="subtitle has-text-grey">{{ $trip->people_count }} personnes</p>
                <p class="subtitle has-text-grey">{{ $trip->description }}</p>
                <a href="/trips/{{ $trip->id }}" class="button is-small is-info">Voir le détail</a>
            </div>
        @empty
            <div class="column">
                <p class="has-text-grey">Aucun voyage trouvé.</p>
            </div>
        @endforelse
    </div>
@endsection