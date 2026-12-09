@extends('layouts.main')

@section('content')
    <h1>Modification de destination</h1><br>

    @if ($errors->any())
        <div class="notification is-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/admin/destinations/{{ $destination->id }}">
        @method('PUT')
        @csrf

        <div class="field">
            <label class="label">Voyage</label>
            <div class="control">
                <div class="select">
                    <select name="trip_id">
                        @foreach ($trips as $trip)
                            <option value="{{ $trip->id }}" {{ $destination->trip_id == $trip->id ? 'selected' : '' }}>
                                {{ $trip->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="field">
            <label class="label">Nom</label>
            <div class="control">
                <input type="text" class="input" name="name" value="{{ $destination->name }}">
            </div>
        </div>

        <div class="field">
            <label class="label">Date de début</label>
            <div class="control">
                <input type="date" class="input" name="starts_at" value="{{ $destination->starts_at }}">
            </div>
        </div>

        <div class="field">
            <label class="label">Date de fin</label>
            <div class="control">
                <input type="date" class="input" name="ends_at" value="{{ $destination->ends_at }}">
            </div>
        </div>

        <div class="field">
            <div class="control">
                <button type="submit" class="button is-primary">Modifier la destination</button>
            </div>
        </div>
    </form>
@endsection