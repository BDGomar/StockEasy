<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Définir le mot de passe administrateur</title>
</head>
<body>
    <h1>Définir le mot de passe administrateur</h1>
    <form action="{{ route('admin.set_password') }}" method="POST">
        @csrf
        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" required>
        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>
