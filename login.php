<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$erreur = '';
$comptes = [
  'visiteur' => ['username' => 'Compte Visiteur', 'role' => User::ROLE_VISITEUR],
  'client' => ['username' => 'Compte Client', 'role' => User::ROLE_CLIENT],
  'photographe' => ['username' => 'Compte Photographe', 'role' => User::ROLE_PHOTOGRAPHE],
  'admin' => ['username' => 'Compte Administrateur', 'role' => User::ROLE_ADMIN]
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    $erreur = 'Le formulaire a expiré. Veuillez réessayer.';
  } else {
    $choix = (string) ($_POST['compte_demo'] ?? '');
    if (!isset($comptes[$choix])) {
      $erreur = 'Sélectionnez un compte de démonstration valide.';
    } else {
      session_regenerate_id(true);
      $_SESSION['user'] = $comptes[$choix];
      header('Location: index.php');
      exit;
    }
  }
}

$pageTitle = 'Connexion de démonstration';
require __DIR__ . '/includes/header.php';
?>
<section class="container py-5">
  <div class="row justify-content-center"><div class="col-md-7 col-lg-5">
    <div class="card shadow-sm"><div class="card-body p-4">
      <h1 class="h3">Tester un rôle</h1>
      <p class="text-secondary">Cette page simule les quatre profils de la P1. Ce n'est pas encore une authentification réelle.</p>
      <?php if ($erreur !== ''): ?><div class="alert alert-danger"><?= e($erreur) ?></div><?php endif; ?>
      <form method="post" action="login.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="mb-3">
          <label for="compte_demo" class="form-label">Compte de démonstration</label>
          <select class="form-select" id="compte_demo" name="compte_demo" required>
            <option value="">Choisir un profil...</option>
            <option value="visiteur">Visiteur</option><option value="client">Client</option>
            <option value="photographe">Photographe</option><option value="admin">Administrateur</option>
          </select>
        </div>
        <button class="btn btn-primary w-100" type="submit">Simuler la connexion</button>
      </form>
      <div class="form-text mt-3">Comptes fictifs locaux : aucun mot de passe n'est demandé en P1.</div>
    </div></div>
  </div></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
