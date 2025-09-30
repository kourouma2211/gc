<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - Gestion Courriers</title>

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">

    <style>
        body { background: linear-gradient(135deg, #00416A, #E4E5E6); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-box { margin: 5% auto; }
        .card { border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.2); }
        .btn-warning { font-weight: bold; }
        .footer-text { text-align: center; margin-top: 15px; font-size: 0.9rem; color: #ddd; }
    </style>
</head>
<body class="hold-transition login-page">

<div class="login-box">
    <div class="login-logo">
        <img src="{{ asset('images/logo_courriers.png') }}" alt="Logo">
        <h3 class="text-white"><b>📨 Gestion Courriers</b></h3>
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg text-muted">Réinitialiser votre mot de passe</p>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Votre email" required>
                    <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
                </div>

                <button type="submit" class="btn btn-warning btn-block">Envoyer le lien</button>
            </form>

            <p class="mt-3 mb-0"><a href="{{ route('login') }}">Retour à la connexion</a></p>
        </div>
    </div>
    <div class="footer-text">© {{ date('Y') }} Gestion Courriers - Service Informatique</div>
</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>
