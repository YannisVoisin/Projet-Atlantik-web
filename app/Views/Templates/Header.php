<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/js/bootstrap.bundle.min.js"></script>
    <title>Atlantik</title>
</head>
<body>
<div class="p-2 bg-primary text-white text-center">
  <h1>Atlantik</h1>
</div>

<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <div class="container-fluid d-flex align-items-center">
    <a class="navbar-brand" href="<?php echo site_url('accueil') ?>">Atlantik</a>
    <ul class="navbar-nav me-auto">
     <li class="nav-item">
        <a class="nav-link" href="<?php echo site_url('liaisonparsecteur') ?>">Les liaisons par secteurs</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="<?php echo site_url('visualiserhorairestraversees') ?>">Visualiser les horaires de traversees</a>
      </li>
    </ul>
    <ul class="navbar-nav ms-auto">
        <?php
        $session = session();
        if(!is_null($session->get('NOM'))) : 
        ?>
        <div class="dropdown">
          <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
            <?php echo '<span class="navbar-text">Utilisateur connecté : ' . $session->get('PRENOM') . ' ' . $session->get('NOM') . '</span>'; ?>
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= site_url('sedeconnecter') ?>">Se déconnecter</a></li>
            <li><a class="dropdown-item" href="<?= site_url('modifiercompte') ?>">Modifier les informations du compte</a></li>
            <li><a class="dropdown-item" href="<?= site_url('historiquereservation/1') ?>">Historique de réservations</a></li>
          </ul>
        </div>
    <?php else : ?>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo site_url('creeruncompte') ?>">Créer un compte</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo site_url('seconnecter') ?>">Se Connecter</a>
        </li>
    <?php endif; ?>
    </ul>
  </div>
</nav>