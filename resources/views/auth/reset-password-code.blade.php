@extends('layouts.main')

@section('content')
    <div class="columns is-centered">
        <div class="column is-4">
            <div class="box">
                <h1 class="title is-4">Nouveau mot de passe</h1>

                @if ($errors->any())
                    <div class="notification is-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.code.update') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ session('email') }}">
                    <input type="hidden" name="code" value="{{ session('code') }}">

                    <div class="field">
                        <label class="label">Nouveau mot de passe</label>
                        <div class="control">
                            <input type="password" class="input" name="password" required>
                        </div>
                    </div>
                    <div class="field">
                        <label class="label">Confirmer le mot de passe</label>
                        <div class="control">
                            <input type="password" class="input" name="password_confirmation" required>
                        </div>
                    </div>
                    <div class="field">
                        <div class="control">
                            <button type="submit" class="button is-primary is-fullwidth">Réinitialiser</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection