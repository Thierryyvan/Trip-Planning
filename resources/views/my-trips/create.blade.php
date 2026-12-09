@extends('layouts.main')

@section('content')
    <h1 class="title">Créer un voyage</h1>

    {{-- Section IA --}}
    <div class="box mb-5" style="border-left: 4px solid #7c3aed">
        <h2 class="subtitle"><strong>✨ Générer avec l'IA</strong></h2>
        <form method="POST" action="/my-trips/generate">
            @csrf
            <div class="field">
                <label class="label">Décrivez votre voyage</label>
                <div class="control">
                    <textarea class="textarea" name="prompt" placeholder="Ex: Je veux un voyage de 10 jours au Japon pour 2 personnes..."></textarea>
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <button type="submit" class="button is-link">✨ Générer</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Formulaire principal --}}
    @if ($errors->any())
        <div class="notification is-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="box">
        <form method="POST" action="/my-trips">
            @csrf
            <div class="field">
                <label class="label">Titre</label>
                <div class="control">
                    <input type="text" class="input" name="title" value="{{ session('ai_trip.title') ?? old('title') }}">
                </div>
            </div>
            <div class="field">
                <label class="label">Description</label>
                <div class="control">
                    <textarea class="textarea" name="description">{{ session('ai_trip.description') ?? old('description') }}</textarea>
                </div>
            </div>
            <div class="field">
                <label class="label">Date de début</label>
                <div class="control">
                    <input type="date" class="input" name="starts_at" value="{{ session('ai_trip.starts_at') ?? old('starts_at') }}">
                </div>
            </div>
            <div class="field">
                <label class="label">Date de fin</label>
                <div class="control">
                    <input type="date" class="input" name="ends_at" value="{{ session('ai_trip.ends_at') ?? old('ends_at') }}">
                </div>
            </div>
            <div class="field">
                <label class="label">Nombre de personnes</label>
                <div class="control">
                    <input type="number" class="input" name="people_count" value="{{ session('ai_trip.people_count') ?? old('people_count') }}">
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <button type="submit" class="button is-primary">Créer le voyage</button>
                </div>
            </div>
        </form>
    </div>
@endsection