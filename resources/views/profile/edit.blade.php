@extends('layouts.main')

@section('content')
    <h1 class="title">Mon profil</h1>

    @if (session('status') === 'profile-updated')
        <div class="notification is-success">Profil mis à jour !</div>
    @endif

    @if (session('status') === 'password-updated')
        <div class="notification is-success">Mot de passe mis à jour !</div>
    @endif

    <div class="columns is-multiline">

        {{-- Modifier le profil --}}
        <div class="column is-12">
            <div class="box">
                <h2 class="subtitle"><strong>Informations du profil</strong></h2>
                <form method="POST" action="/profile">
                    @csrf
                    @method('PATCH')

                    <div class="field">
                        <label class="label">Nom</label>
                        <div class="control">
                            <input type="text" class="input" name="name" value="{{ auth()->user()->name }}">
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Email</label>
                        <div class="control">
                            <input type="email" class="input" name="email" value="{{ auth()->user()->email }}">
                        </div>
                    </div>

                    <div class="field">
                        <div class="control">
                            <button type="submit" class="button is-primary">Mettre à jour</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modifier le mot de passe --}}
        <div class="column is-12">
            <div class="box">
                <h2 class="subtitle"><strong>Modifier le mot de passe</strong></h2>
                <form method="POST" action="/password">
                    @csrf
                    @method('PUT')

                    @if ($errors->updatePassword->any())
                        <div class="notification is-danger">
                            <ul>
                                @foreach ($errors->updatePassword->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="field">
                        <label class="label">Mot de passe actuel</label>
                        <div class="control">
                            <input type="password" class="input" name="current_password">
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Nouveau mot de passe</label>
                        <div class="control">
                            <input type="password" class="input" name="password">
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Confirmer le mot de passe</label>
                        <div class="control">
                            <input type="password" class="input" name="password_confirmation">
                        </div>
                    </div>

                    <div class="field">
                        <div class="control">
                            <button type="submit" class="button is-warning">Changer le mot de passe</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Supprimer le compte --}}
        <div class="column is-12">
            <div class="box">
                <h2 class="subtitle"><strong>Supprimer le compte</strong></h2>
                <p class="has-text-grey mb-4">Cette action est irréversible.</p>
                <form method="POST" action="/profile">
                    @csrf
                    @method('DELETE')

                    <div class="field">
                        <label class="label">Confirmer avec votre mot de passe</label>
                        <div class="control">
                            <input type="password" class="input" name="password" placeholder="Votre mot de passe">
                        </div>
                    </div>

                    <div class="field">
                        <div class="control">
                            <button type="submit" class="button is-danger">Supprimer mon compte</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection