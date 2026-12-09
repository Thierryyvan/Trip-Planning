@extends('layouts.main')

@section('content')
    <h1>Modification de transport</h1><br>

    @if ($errors->any())
        <div class="notification is-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/admin/transports/{{ $transport->id }}">
        @method('PUT')
        @csrf

        <div class="field">
            <label class="label">Voyage</label>
            <div class="control">
                <div class="select">
                    <select name="trip_id">
                        @foreach ($trips as $trip)
                            <option value="{{ $trip->id }}" {{ $transport->trip_id == $trip->id ? 'selected' : '' }}>
                                {{ $trip->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="field">
            <label class="label">Type</label>
            <div class="control">
                <div class="select">
                    <select name="type">
                        <option value="avion" {{ $transport->type == 'avion' ? 'selected' : '' }}>Avion</option>
                        <option value="train" {{ $transport->type == 'train' ? 'selected' : '' }}>Train</option>
                        <option value="voiture" {{ $transport->type == 'voiture' ? 'selected' : '' }}>Voiture</option>
                        <option value="bus" {{ $transport->type == 'bus' ? 'selected' : '' }}>Bus</option>
                        <option value="bateau" {{ $transport->type == 'bateau' ? 'selected' : '' }}>Bateau</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="field">
            <label class="label">Tarification</label>
            <div class="control">
                <div class="select">
                    <select name="pricing_type">
                        <option value="per_person" {{ $transport->pricing_type == 'per_person' ? 'selected' : '' }}>Par personne</option>
                        <option value="fixed" {{ $transport->pricing_type == 'fixed' ? 'selected' : '' }}>Forfait</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="field">
            <label class="label">Prix</label>
            <div class="control">
                <input type="number" step="0.01" class="input" name="price" value="{{ $transport->price }}">
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Modifier le transport</button>
            </div>
        </div>
    </form>
@endsection