@extends('layouts.main')

@section('content')
    <div class="box">
        <h1 class="title">{{ $trip->title }}</h1>
        <p class="subtitle has-text-grey">Voyage créé par {{ $trip->user->name }}</p>

        <hr>

        <p><strong>Destination :</strong> {{ $trip->title }}</p>
        <p><strong>Du :</strong> {{ $trip->starts_at }}</p>
        <p><strong>Au :</strong> {{ $trip->ends_at }}</p>
        <p><strong>Nombre de personnes :</strong> {{ $trip->people_count }}</p>

        <hr>

        <p>{{ $trip->description }}</p>

        <hr>

        <h2 class="subtitle"><strong>Destinations</strong></h2>

        @foreach ($trip->destinations as $destination)
            <div class="box">
                <p><strong>{{ $destination->name }}</strong></p>
                <p>Du {{ $destination->starts_at }} au {{ $destination->ends_at }}</p>
            </div>
        @endforeach

        <hr>

        <p class="box"><strong>Coût total :</strong> {{ $trip->totalCost() }} €</p>

        <hr>

        <a href="/trips" class="button is-light">← Retour aux voyages</a>
    </div>
@endsection