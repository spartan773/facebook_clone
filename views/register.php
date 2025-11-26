<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Inscription</h2>

    <form method="POST">
        <div class="mb-2">
            <label for="firstname" class="form-label">Prénom</label>
            <input class="form-control" type="text" id="firstname" name="firstname" placeholder="Votre prénom" required>
        </div>

        <div class="mb-2">
            <label for="lastname" class="form-label">Nom</label>
            <input class="form-control" type="text" id="lastname" name="lastname" placeholder="Votre nom" required>
        </div>

        <div class="mb-2">
            <label for="email" class="form-label">Email</label>
            <input class="form-control" type="email" id="email" name="email" placeholder="Votre email" required>
        </div>

        <div class="mb-2">
            <label for="password" class="form-label">Mot de passe</label>
            <input class="form-control" type="password" id="password" name="password" placeholder="Votre mot de passe" required>
        </div>

        <button class="btn btn-success" type="submit">S'inscrire</button>
    </form>

    <div class="mt-3">
        <a class="btn btn-secondary" href="index.php?action=login">Déjà inscrit ? Connexion</a>
    </div>
</body>
</html>
