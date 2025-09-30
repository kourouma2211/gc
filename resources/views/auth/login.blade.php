<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Courriers</title>
 <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #00416A, #E4E5E6);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-box {
            margin: 5% auto;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.2);
        }
        .login-logo img {
            width: 80px;
            margin-bottom: 10px;
        }
        .btn-primary {
            background-color: #00416A;
            border: none;
            font-weight: bold;
        }
        .btn-primary:hover {
            background-color: #006699;
        }
        .footer-text {
            text-align: center;
            margin-top: 15px;
            font-size: 0.9rem;
            color: #ddd;
        }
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
            <p class="login-box-msg text-muted">Connectez-vous pour accéder à votre espace</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Adresse email" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-8">
                        <div class="icheck-primary">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Se souvenir</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Connexion</button>
                    </div>
                </div>
            </form>

            <p class="mb-1"><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></p>
            <p class="mb-0"><a href="{{ route('register') }}" class="text-center">Créer un compte</a></p>
        </div>
    </div>
    <div class="footer-text">© {{ date('Y') }} Gestion Courriers - Service Informatique</div>
</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>
