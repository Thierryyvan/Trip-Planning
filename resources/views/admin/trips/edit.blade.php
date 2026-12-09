@extends('layouts/main')

@section('content')
    <h1>Modification de voyage</h1><br>

    @if ($errors->any())
        <div class="notification is-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="/admin/trips/{{ $trip->id }}">
        @method('PUT')
        @csrf
        <div class="field">
            <label class="label">Titre</label>
            <div class="control">
                <input type="text" class="input" name="title" value="{{ $trip->title }}">
            </div>
        </div>
        <div class="field">
            <label class="label">Description</label>
            <div class="control">
                <input type="text" class="input" name="description" value="{{ $trip->description }}">
            </div>
        </div>
        <div class="field">
            <label class="label">Date de debut</label>
            <div class="control">
                <input type="date" class="input" name="starts_at" value="{{ $trip->starts_at }}">
            </div>
        </div>
        <div class="field">
            <label class="label">Date de fin</label>
            <div class="control">
                <input type="date" class="input" name="ends_at" value="{{ $trip->ends_at }}">
            </div>
        </div>
        <div class="field">
            <label class="label">Nombre de personnes</label>
            <div class="control">
                <input type="number" class="input" name="people_count" value="{{ $trip->people_count }}">
            </div>
        </div>
        <div class="button">
            <button type="submit">Modifier le voyage</button>
        </div>
    </form>
@endsection
