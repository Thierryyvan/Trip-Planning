@extends('layouts.main')

@section('content')
    <div class="columns is-centered">
        <div class="column is-4">
            <div class="box">
                <h1 class="title">Connexion</h1>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                @if ($errors->any())
                    <div class="notification is-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="field">
                        <label class="label">Email</label>
                        <div class="control">
                            <input type="email" class="input" name="email" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Mot de passe</label>
                        <div class="control has-icons-right">
                            <input type="password" class="input" name="password" id="password" required>
                            <span class="icon is-right" style="cursor:pointer; pointer-events:all;" onclick="togglePassword()">
                                <i class="fa-solid fa-eye" id="eye-icon"></i>
                            </span>
                        </div>
                    </div>

                    <div class="field">
                        <label class="checkbox">
                            <input type="checkbox" name="remember">
                            Se souvenir de moi
                        </label>
                    </div>

                    <div class="field">
                        <div class="control">
                            <button type="submit" class="button is-primary is-fullwidth">Se connecter</button>
                        </div>
                    </div>

                    @if (Route::has('password.request'))
                        <p class="has-text-centered mt-3">
                            <a href="{{ route('password.code.request') }}">Mot de passe oublié ?</a>
                        </p>
                    @endif

                    <p class="has-text-centered mt-3">
                        Pas encore de compte ? <a href="{{ route('register') }}">S'inscrire</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

@endsection