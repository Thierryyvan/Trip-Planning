@extends('layouts.main')

@section('content')
    <div class="box">
        <h1 class="title">{{ $trip->title }}</h1>
        <p class="subtitle has-text-grey">{{ $trip->starts_at }} → {{ $trip->ends_at }}</p>

        <div class="tags">
            <span class="tag is-info">{{ $trip->people_count }} personnes</span>
            <span class="tag is-warning">{{ $trip->duration }} jours</span>
            <span class="tag is-success">{{ $trip->totalCost() }} € total</span>
        </div>

        <hr>
        <p>{{ $trip->description }}</p>
    </div>

    {{-- Destinations --}}
    <h2 class="title is-4 mt-5">🗺️ Destinations</h2>
    @forelse ($trip->destinations as $destination)
        <div class="box mb-4">
            <div class="level">
                <div class="level-left">
                    <h3 class="subtitle mb-2"><strong>{{ $destination->name }}</strong></h3>
                </div>
                <div class="level-right">
                    <form method="POST" action="/my-trips/{{ $trip->id }}/destinations/{{ $destination->id }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button is-small is-danger is-light">🗑️</button>
                    </form>
                </div>
            </div>
            <p class="has-text-grey">Du {{ $destination->starts_at }} au {{ $destination->ends_at }}</p>

            {{-- Activités --}}
            @if($destination->activities->count() > 0)
                <h4 class="mt-4 mb-2"><strong>🎯 Activités</strong></h4>
                <table class="table is-fullwidth is-striped is-narrow">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Jour</th>
                            <th>Durée</th>
                            <th>Prix/personne</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($destination->activities as $activity)
                            <tr>
                                <td>{{ $activity->title }}</td>
                                <td>{{ $activity->day ?? '-' }}</td>
                                <td>{{ $activity->duration_minutes ? $activity->duration_minutes . ' min' : '-' }}</td>
                                <td>{{ $activity->price_per_person }} €</td>
                                <td>{{ $activity->price_per_person * $trip->people_count }} €</td>
                                <td>
                                    <form method="POST" action="/my-trips/{{ $trip->id }}/destinations/{{ $destination->id }}/activities/{{ $activity->id }}" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button is-small is-danger is-light">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            {{-- Hébergements --}}
            @if($destination->accommodations->count() > 0)
                <h4 class="mt-4 mb-2"><strong>🏨 Hébergements</strong></h4>
                <table class="table is-fullwidth is-striped is-narrow">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Nuits</th>
                            <th>Prix/nuit</th>
                            <th>Capacité</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($destination->accommodations as $accommodation)
                            <tr>
                                <td>{{ $accommodation->title }}</td>
                                <td>{{ $accommodation->nights }}</td>
                                <td>{{ $accommodation->price_per_night }} €</td>
                                <td>{{ $accommodation->capacity }} pers.</td>
                                <td>{{ $accommodation->price_per_night * $accommodation->nights }} €</td>
                                <td>
                                    <form method="POST" action="/my-trips/{{ $trip->id }}/destinations/{{ $destination->id }}/accommodations/{{ $accommodation->id }}" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button is-small is-danger is-light">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            {{-- Boutons destination --}}
            <div class="buttons mt-3">
                <a href="/my-trips/{{ $trip->id }}/destinations/{{ $destination->id }}/activities/create" class="button is-small is-info is-light">🎯 Ajouter activité</a>
                <a href="/my-trips/{{ $trip->id }}/destinations/{{ $destination->id }}/accommodations/create" class="button is-small is-warning is-light">🏨 Ajouter hébergement</a>
            </div>
        </div>
    @empty
        <p class="has-text-grey mb-3">Aucune destination pour l'instant.</p>
    @endforelse

    <a href="/my-trips/{{ $trip->id }}/destinations/create" class="button is-info is-light mb-5">➕ Ajouter une destination</a>

    {{-- Transports --}}
    <h2 class="title is-4 mt-5">🚗 Transports</h2>
    @if($trip->transports->count() > 0)
        <div class="box">
            <table class="table is-fullwidth is-striped">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Tarification</th>
                        <th>Prix</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($trip->transports as $transport)
                        <tr>
                            <td>{{ $transport->type }}</td>
                            <td>{{ $transport->pricing_type == 'per_person' ? 'Par personne' : 'Forfait' }}</td>
                            <td>{{ $transport->price }} €</td>
                            <td>
                                @if($transport->pricing_type == 'per_person')
                                    {{ $transport->price * $trip->people_count }} €
                                @else
                                    {{ $transport->price }} €
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="/my-trips/{{ $trip->id }}/transports/{{ $transport->id }}" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button is-small is-danger is-light">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="has-text-grey mb-3">Aucun transport pour l'instant.</p>
    @endif

    <a href="/my-trips/{{ $trip->id }}/transports/create" class="button is-info is-light mb-5">➕ Ajouter un transport</a>

    {{-- Coût total --}}
    <div class="box mt-5" style="border-left: 4px solid #48c774">
        <h2 class="title is-4">💰 Coût total : {{ $trip->totalCost() }} €</h2>
    </div>

    <div class="buttons mt-4">
        <a href="/my-trips/{{ $trip->id }}/edit" class="button is-warning">Modifier</a>
        <a href="/my-trips" class="button is-light">← Retour</a>
    </div>
@endsection