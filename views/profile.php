
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-container {
            max-width: 600px;
            margin: 80px auto 40px;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        
        .profile-info {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .profile-field {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .profile-field:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .profile-label {
            font-weight: 600;
            color: #687796;
            display: inline-block;
            width: 100px;
        }
        
        .profile-value {
            color: #2c3e50;
        }
        
        .btn-edit {
            background: linear-gradient(to right, #FF0000, #687796);
            border: none;
            padding: 10px 25px;
            font-weight: 500;
            display: block;
            width: 100%;
            max-width: 200px;
            margin: 0 auto;
            color: white;
            border-radius: 8px;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 0, 0, 0.2);
        }
    </style>
</head>
<body class="container mt-5">
    <?php include __DIR__ . '/partials/navbar.php'; ?>

    <div class="profile-container">
        <h2 class="Profile-header">Mon Profil</h2>

        <div class="profile-info">
        <img src="uploads/<?= htmlspecialchars($userData['profile_image']) ?>" class="img-thumbnail mb-3" style="max-width:150px;">
            <div class="profile-field">
                <p class="profile-label"><strong>Nom :</strong></p>
                 <span class="profile-value"><?= htmlspecialchars($userData['lastname']) ?></span>
            </div>
            <div class="profile-field">
                <p class="profile-label"><strong>Prenom :</strong></p>
                 <span class="profile-value"><?= htmlspecialchars($userData['firstname']) ?></span>
            </div>
            <div class="profile-field">
                <p class="profile-label"><strong>Email :</strong></p>
                 <span class="profile-value"><?= htmlspecialchars($userData['email']) ?></span>
            </div>

            <a class="btn-edit" href="index.php?action=edit_profile">Modifier mon profil</a>
        </div>
    </div>
    <style>
        body {
          padding-top: 60px;
        }
      </style>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
<?php if (!empty($_SESSION['success'])): ?>
<div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

</body>
</html>
