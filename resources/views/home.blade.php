@extends('layouts/main')

@section('content')
    <h1 class="has-text-centered">Bienvenue sur le Trip Planner</h1>
    <p class="has-text-centered">Planifiez vos voyages facilement!</p><br>

    
        {{-- <h2><a href="/trips/{{ $trip->id }}">{{ $trip->title }}</a></h2>
        <p>{{ $trip->starts_at }} / {{ $trip->ends_at }} — {{ $trip->people_count }} personnes</p>
        <p>{{ $trip->description }}</p> --}}
    <div class="columns is-multiline">
        @foreach ($trips as $trip)
            <div class="column is-4 mb-5">
                                {{-- Div image --}}
                <div style="width:100%; height:200px; overflow:hidden; border-radius:8px; margin-bottom:10px">
                    <img
                        src="{{ $trip->image_url }}"
                        alt="{{ $trip->title }}"
                        style="width:100%; height:100%; object-fit:cover">
                </div>
                <span><small class="has-text-grey-dark">{{ $trip->starts_at }} — {{ $trip->ends_at }}</small></span>
                <h2 class="mt-2 mb-2 is-size-3 is-size-4-mobile has-text-weight-bold"><a href="/trips/{{ $trip->id }}">{{ $trip->title }}</a></h2>
                <p class="subtitle has-text-grey">{{ $trip->people_count }} personnes</p>
                <p class="subtitle has-text-grey">{{ $trip->description }}</p>
            </div>
        @endforeach
    </div>
    

@endsection