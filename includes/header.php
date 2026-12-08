<?php
declare(strict_types=1);
$user = currentUser();
$menu = $user->getMenuItems();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' - ' : '' ?>PhotoForYou</title>
    <meta name="description" content="Des photographies d'auteur au service des professionnels de la communication.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">PhotoForYou</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Ouvrir le menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav me-auto">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Photos</a>
          <ul class="dropdown-menu">
            <?php foreach ($menu['photos'] as $item): ?>
              <li><a class="dropdown-item" href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </li>
        <?php if (isset($menu['tarifs'])): ?>
          <li class="nav-item"><a class="nav-link" href="<?= e($menu['tarifs']['url']) ?>">Tarifs</a></li>
        <?php endif; ?>
        <?php foreach (['panier', 'achats', 'compte', 'profil'] as $key): ?>
          <?php if (isset($menu[$key])): ?>
            <li class="nav-item"><a class="nav-link" href="<?= e($menu[$key]['url']) ?>"><?= e($menu[$key]['label']) ?></a></li>
          <?php endif; ?>
        <?php endforeach; ?>
        <?php if (isset($menu['administration'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Administration</a>
            <ul class="dropdown-menu">
              <?php foreach ($menu['administration'] as $item): ?>
                <li><a class="dropdown-item" href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="navbar-text small"><?= e($user->getUsername()) ?> · <?= e($user->getRole()) ?></span>
        <?php if ($user->isVisitor()): ?>
          <a class="btn btn-outline-light btn-sm" href="index.php#inscription">S'inscrire</a>
          <a class="btn btn-primary btn-sm" href="login.php">S'identifier</a>
        <?php else: ?>
          <form action="logout.php" method="post" class="m-0">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <button class="btn btn-outline-light btn-sm" type="submit">Déconnexion</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main>
