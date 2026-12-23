<?php
require __DIR__ . '/inc/db.php';

$pdo    = connecter();
$id     = (int) ($_GET['id'] ?? 0);
$sql    = $pdo->prepare('SELECT * FROM equipements WHERE id = :id ORDER BY reference');
$sql->execute(['id' => $id]);
$equipements = $sql->fetch();
?>
<!doctype html>
<html lang="fr" data-bs-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
</head>

<body class="" style="min-height: 100vh">
    <nav class="navbar sm:navbar-expand bg-1 fg-2 ">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="assets/ITU_logo_MAJ_negatif_sans_fond.png" alt="Logo" width="120" height="23"
                    class="d-inline-block align-text-top">
            </a>
            <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" aria-hidden="true"></span>
            </button>
            <dialog class="drawer drawer-end" id="navbarNav" aria-labelledby="navbarNavLabel">
                <div class="drawer-header">
                    <h5 class="drawer-title" id="navbarNavLabel">Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
                </div>
                <div class="drawer-body">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.php?equipement=<?= (int) $id ?>">Nouveau prêt</a>
                        </li>
                    </ul>
                </div>
            </dialog>
        </div>
    </nav>

    <main class="container my-9 flex-grow-1">
        <a href="liste.php" class="text-decoration-none">← Retour à la liste</a>
        <?php if ($equipements): ?>
            <div class="card mt-4 shadow">
                <div class="card-body p-6">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h1 class="fs-2xl m-0"><?= $equipements['designation'] ?></h1>
                        <span class="badge badge-subtle theme-success rounded-pill"><?= $equipements['etat'] ?></span>
                    </div>

                    <p class="fg-3 mt-2 mb-6">Salle B12 · acheté en 2023</p>

                    <a class="btn-solid theme-success btn-lg w-100" href="formulaire.php?equipement=<?= (int) $id ?>">Emprunter</a>

                    <h2 class="fs-lg mt-8 mb-3">Historique des prêts</h2>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Rakoto</span>
                            <span class="fg-3">12/11 → 14/11</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Rasoa</span>
                            <span class="fg-3">03/11 → 05/11</span>
                        </li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer class="text-center fg-4 py-4">
        <p class="m-0">© 2026 ITUniversity</p>
    </footer>

    <script type="module"
        src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>