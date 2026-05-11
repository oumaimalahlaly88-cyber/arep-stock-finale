<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AREP Stock - Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --arep-blue: #0A1C3A;
            --arep-gold: #C8A951;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            background: #0A1C3A;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-card {
            background: white;
            border-radius: 16px;
            padding: 25px 30px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            text-align: center;
        }
        
        .register-logo {
            margin-bottom: 12px;
        }
        
        .register-logo img {
            max-width: 60px;
            height: auto;
        }
        
        .register-header {
            margin-bottom: 20px;
        }
        
        .register-header .title {
            font-size: 20px;
            font-weight: 800;
            color: #0A1C3A;
        }
        
        .register-header .subtitle {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 3px;
        }
        
        .form-group {
            margin-bottom: 12px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 4px;
            font-weight: 600;
            font-size: 12px;
            color: #475569;
        }
        
        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.25s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #0A1C3A;
            box-shadow: 0 0 0 3px rgba(10,28,58,0.12);
        }
        
        .btn-register {
            width: 100%;
            padding: 10px;
            background: #0A1C3A;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-top: 8px;
        }
        
        .btn-register:hover {
            background: #0A1C3A;
            transform: translateY(-1px);
        }
        
        .login-link {
            text-align: center;
            margin-top: 15px;
            font-size: 12px;
            color: #64748b;
        }
        
        .login-link a {
            color: #0A1C3A;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .alert-error {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            padding: 8px 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            color: #dc2626;
            font-size: 12px;
            text-align: left;
        }
        
        .alert-success {
            background: #d1fae5;
            border-left: 4px solid #10b981;
            padding: 8px 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            color: #065f46;
            font-size: 12px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="register-logo">
            <img src="{{ asset('images/arep-logo.png') }}" alt="AREP Logo">
        </div>
        
        <div class="register-header">
            <div class="title">Créer un compte</div>
            <div class="subtitle">Rejoignez votre application de gestion de stock</div>
        </div>
        
        @if(session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="name" class="form-control" placeholder="Votre nom complet" value="{{ old('name') }}" required autofocus>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="exemple@arep-dod.ma" value="{{ old('email') }}" required>
            </div>
            
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" placeholder="********" required>
            </div>
            
            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="********" required>
            </div>
            
            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus"></i> Créer un compte
            </button>
        </form>
        
        <div class="login-link">
            Vous avez déjà un compte ?
            <a href="{{ route('login') }}">Se connecter</a>
        </div>
    </div>
</body>
</html>