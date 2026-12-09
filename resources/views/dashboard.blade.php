@extends('layouts.main')

@section('content')
    <h1 class="title">Bonjour, {{ auth()->user()->name }} 👋</h1>
    <p class="subtitle has-text-grey">Bienvenue sur votre tableau de bord</p>

    <hr>

    <div class="columns is-multiline">

        {{-- Mes voyages --}}
        <div class="column is-4">
            <div class="box has-text-centered">
                <p class="heading">Mes voyages</p>
                <p class="title">{{ auth()->user()->trips->count() }}</p>

                @if(auth()->user()->is_admin)
                    <a href="/admin/trips" class="button is-danger is-light is-fullwidth mt-3">
                        Gérer les voyages (admin)
                    </a>
                @else
                    <a href="/my-trips" class="button is-info is-light is-fullwidth mt-3">
                        Voir mes voyages
                    </a>
                @endif
            </div>
        </div>

        {{-- Liens rapides --}}
        <div class="column is-8">
            <div class="box">
                <p class="heading mb-3">Liens rapides</p>
                <div class="buttons">
                    <a href="/trips" class="button is-primary">🗺️ Voyages</a>
                    <a href="/contact" class="button is-light">✉️ Contact</a>
                    @if(auth()->user()->is_admin)
                        <a href="/admin/trips" class="button is-warning">⚙️ Admin voyages</a>
                        <a href="/admin/destinations" class="button is-warning">⚙️ Admin destinations</a>
                        <a href="/admin/activities" class="button is-warning">⚙️ Admin activités</a>
                        <a href="/admin/accommodations" class="button is-warning">⚙️ Admin hébergements</a>
                        <a href="/admin/transports" class="button is-warning">⚙️ Admin transports</a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Derniers voyages --}}
        <div class="column is-12">
            <div class="box">
                <p class="heading mb-3">Mes derniers voyages</p>
                @forelse (auth()->user()->trips()->latest()->take(3)->get() as $trip)
                    <div class="columns is-vcentered mb-2">
                        <div class="column">
                            <strong>{{ $trip->title }}</strong>
                            <span class="has-text-grey ml-2">{{ $trip->starts_at }} → {{ $trip->ends_at }}</span>
                        </div>
                        <div class="column is-narrow">
                            <a href="/trips/{{ $trip->id }}" class="button is-small is-info">Voir</a>
                        </div>
                    </div>
                    <hr class="my-2">
                @empty
                    <p class="has-text-grey">Aucun voyage pour l'instant.</p>
                @endforelse
            </div>
        </div>

    </div>
@endsection