@extends('layouts.app')

@section('title', 'Créer un compte')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-6">
        <div class="card shadow-lg border-primary rounded-lg">
            <div class="card-header bg-primary text-white text-center">
                <h3><i class="fas fa-user-plus"></i> Inscription</h3>
            </div>
            <div class="card-body">

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nom -->
                    <div class="form-group">
                        <label for="name">Nom complet</label>
                        <input id="name" type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               name="name" value="{{ old('name') }}" required autofocus
                               placeholder="Entrez votre nom complet">

                        @error('name')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Adresse Email</label>
                        <input id="email" type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}" required
                               placeholder="exemple@domaine.com">

                        @error('email')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input id="password" type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               name="password" required placeholder="********">

                        @error('password')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Confirmation mot de passe -->
                    <div class="form-group">
                        <label for="password-confirm">Confirmer le mot de passe</label>
                        <input id="password-confirm" type="password" class="form-control"
                               name="password_confirmation" required placeholder="********">
                    </div>

                    <!-- Bouton -->
                    <div class="form-group text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-check-circle"></i> Créer mon compte
                        </button>
                    </div>

                    <!-- Lien vers login -->
                    <div class="text-center mt-2">
                        <a href="{{ route('login') }}">Déjà un compte ? Connectez-vous</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
