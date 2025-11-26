<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="container mt-5">
    <h2>Connexion</h2>
    <form method="POST">
        <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-2" type="password" name="password" placeholder="Mot de passe" required>
        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="remember"> Se souvenir de moi
        </div>
        <button class="btn btn-primary" type="submit">Se connecter</button>
    </form>
    <p><a href="index.php?action=register">S'inscrire</a></p>
</body>
</html>
