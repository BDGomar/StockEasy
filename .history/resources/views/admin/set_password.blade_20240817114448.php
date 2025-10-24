@extends('layouts.app')
<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Changer le mot de passe administrateur</title>
    <!-- Inclure Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 50px;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .form-control {
            border-radius: 4px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            border-radius: 4px;
            padding: 10px 20px;
            font-size: 16px;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .alert-success, .alert-danger {
            margin-top: 20px;
        }
        .password-toggle {
            position: relative;
        }
        .password-toggle .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
</head>
@section('content')
<body>
    <div class="container">
        <h1 class="text-center mb-4">Changer le Mot de Passe Administrateur</h1>

        <!-- Afficher le message de succès s'il y en a -->
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <!-- Afficher les erreurs de validation -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.set_password') }}" method="POST">
            @csrf
            <div class="form-group password-toggle">
                <label for="current_password">Ancien mot de passe :</label>
                <input type="password" class="form-control" name="current_password" id="current_password" required><br>
                <span class="toggle-password" onclick="togglePasswordVisibility('current_password')">
                    👁️
                </span>
            </div>
            <div class="form-group password-toggle">
                <label for="password">Nouveau mot de passe :</label>
                <input type="password" class="form-control" name="password" id="password" required><br>
                <span class="toggle-password" onclick="togglePasswordVisibility('password')">
                    👁️
                </span>
            </div>
            <div class="form-group password-toggle">
                <label for="password_confirmation">Confirmer le nouveau mot de passe :</label>
                <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" required><br>
                <span class="toggle-password" onclick="togglePasswordVisibility('password_confirmation')">
                    👁️
                </span>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Retour au Dashboard</a>
            </div>
        </form>
    </div>
    @endsection

    <!-- Inclure Bootstrap JS et ses dépendances -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function togglePasswordVisibility(fieldId) {
            const field = document.getElementById(fieldId);
            const type = field.type === "password" ? "text" : "password";
            field.type = type;
        }
    </script>
</body>
</html>
