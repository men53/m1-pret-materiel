<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();
$id = (int) ($_GET['equipement'] ?? 0);


$insert = $pdo->prepare("INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques) 
                        VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :date_retour_effective, :remarques)");
if ($_SERVER['REQUEST_METHOD'] === "POST") {
  $insert->execute([
    'equipement_id'       => $_POST['equipement_id'],
    'emprunteur'          => $_POST['emprunteur'],
    'email'               => $_POST['email'],
    'date_sortie'         => $_POST['date_sortie'],
    'date_retour_prevue'  => $_POST['date_retour_prevue'],
    'remarques'           => $_POST['remarques'],

  ]);
}
?>

<!doctype html>
<html lang="eng" data-bs-theme="dark">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Équipements | Prêt de matériel</title>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
  integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">

<body>
  <nav class="navbar sm:navbar-expand bg-1 fg-2">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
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
              <a class="nav-link " aria-current="page" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="formulaire.php">Nouveau prêt</a>
            </li>

          </ul>
        </div>
      </dialog>
    </div>
  </nav>

  <main class="container text-center mt-10 w-100 my-9">
    <div class="card mt-4">
      <div class="card-body p-6">
        <h2>Nouveau prêt</h2>
        <form action="#" method="post">
          <div class="d-flex flex-column gap-5">
            <div class="form-field">
              <label for="emprunteur">Nom de l'emprunteur</label>
              <input class="form-control" type="text" id="emprunteur" name="emprunteur" required />
            </div>

            <div class="form-field">
              <label for="email">E-mail</label>
              <input class="form-control" type="email" id="email" name="email" required />
            </div>
            <div class="form-field">
              <label for="equipement">Équipement</label>
              <select class="form-control" id="equipement" name="equipement_id">
                <?php foreach ($equipements as $req): ?>
                  <option <?= (int) $req['id'] === (int) $id ? 'selected' : '' ?> value="<?= (int) $req['id'] ?>">
                    <?= htmlspecialchars($req['designation']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="row g-5">
              <div class="md:col form-field">
                <label for="date_sortie">Date de sortie</label>
                <input class="form-control" type="date" id="date_sortie" name="date_sortie" required />
              </div>

              <div class="md:col form-field">
                <label for="date_retour">Retour prévu</label>
                <input class="form-control" type="date" id="date_retour" name="date_retour_prevue" required />
              </div>
            </div>
            <div class="form-field">
              <label for="remarques">Remarques</label>
              <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
            </div>
            <button class="btn-solid theme-success" type="submit">Enregistrer le prêt</button>
          </div>
        </form>
      </div>
    </div>

  </main>

  <footer class="text-center fg-4">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script type="module"
    src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>