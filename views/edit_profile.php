<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier mon profil</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">
    <?php include __DIR__ . '/partials/navbar.php'; ?>

    <h2>Modifier mon profil</h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="container mt-4" style="max-width: 800px;">
            <div class="mb-2">
                <label for="firstname" class="form-label">Prénom</label>
                <input class="form-control" type="text" id="firstname" name="firstname" value="<?= htmlspecialchars($userData['firstname']) ?>" required>
            </div>

            <div class="mb-2">
                <label for="lastname" class="form-label">Nom</label>
                <input class="form-control" type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($userData['lastname']) ?>" required>
            </div>

            <div class="mb-2">
                <label for="email" class="form-label">Email</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= htmlspecialchars($userData['email']) ?>" required>
            </div>
            <div class="mb-2">
                <label for="profile_image" class="form-label">Photo de profil</label>
                <input class="form-control" type="file" id="profile_image" name="profile_image">
            </div>


            <button class="btn btn-success" type="submit">Enregistrer</button>
            <a class="btn btn-secondary" href="index.php?action=profile">Annuler</a>
        </div>

    </form>
</body>

</html>