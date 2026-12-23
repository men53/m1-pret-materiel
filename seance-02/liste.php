<!doctype html>
<html lang="eng" data-bs-theme="dark">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
  <link href="css/style.css" rel="stylesheet" />

  <title>Équipements | Prêt de matériel</title>
</head>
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
            <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
          </li>

        </ul>
      </div>
    </dialog>
  </div>
</nav>
<main class="container text-center mt-10 w-100 my-9">
  <div>
    <h2>Équipements</h2>
    <table class="table table-bordered table-striped table-hover mt-10">
      <thead>
        <tr>
          <th>Référence</th>
          <th>Désignation</th>
          <th>État</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>VP-001</td>
          <td>Vidéoprojecteur</td>
          <td>Prêté</td>
          <td><a class="btn-outline theme-primary" href="details.php">Voir</a></td>
        </tr>
        <tr>
          <td>PC-001</td>
          <td>PC</td>
          <td>Disponible</td>
          <td><a class="btn-outline theme-primary" href="details.php">Voir</a></td>
        </tr>
        <tr>
          <td>SR-003</td>
          <td>Souris</td>
          <td>Disponible</td>
          <td><a class="btn-outline theme-primary" href="details.php">Voir</a></td>
        </tr>
        <tr>
          <td>CL-004</td>
          <td>Clavier</td>
          <td>En panne</td>
          <td><a class="btn-outline theme-primary" href="details.php">Voir</a></td>
        </tr>
      </tbody>
    </table>
  </div>
</main>

<footer class="text-center fg-4">
  <p>© 2026 ITUniversity</p>
</footer>
<script type="module"
  src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>