<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php include __DIR__ . '/partials/navbar.php'; ?>

</head>

<body class="container mt-5">
    <h2>Accueil</h2>
    <form method="POST" class="mb-3">
        <textarea class="form-control mb-2" name="content" placeholder="Exprimez-vous..." required></textarea>
        <button class="btn btn-primary" type="submit">Publier</button>
    </form>
    <?php foreach ($posts as $post): ?>
        <div class="card mb-2">
            <div class="card-body">
                <h5><?= htmlspecialchars($post['firstname'] . ' ' . $post['lastname']) ?></h5>
                <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                <small><?= $post['created_at'] ?></small>

                <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="delete_post_id" value="<?= $post['id'] ?>">
                        <button class="btn btn-sm btn-danger">🗑 Supprimer</button>
                    </form>
                <?php endif; ?>

                <hr>

                <h6>Commentaires</h6>

                <?php foreach ($post['comments'] as $comment): ?>
                    <?php var_dump($comment['user_id'], $_SESSION['user_id']); ?>
                    <div class="border rounded p-1 mb-1 d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= htmlspecialchars($comment['firstname'] . ' ' . $comment['lastname']) ?>:</strong>
                            <?= nl2br(htmlspecialchars($comment['comment'])) ?>
                        </div>

                    </div>  
                <?php endforeach; ?>

                <form method="POST" class="mt-2 d-inline">
                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                    <input class="form-control mb-1" type="text" name="comment" placeholder="Votre commentaire..." required>
                    <button class="btn btn-sm btn-outline-primary" type="submit">Commenter</button>
                    <input type="hidden" name="like_post_id" value="<?= $post['id'] ?>">
                    <button class="btn btn-sm btn-outline-primary" type="submit">
                        ❤️ <?= htmlspecialchars($post['like_count']) ?>
                    </button>
                </form>

            </div>
        </div>

        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="index.php?action=home&page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>

    <?php endforeach; ?>

</body>

</html>