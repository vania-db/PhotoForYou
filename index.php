<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Accueil';
require __DIR__ . '/includes/header.php';
?>
<section class="hero py-5 text-center">
  <div class="container">
    <div class="brand-mark mx-auto mb-3" aria-hidden="true">P<span>F</span>Y</div>
    <h1 class="display-5 fw-semibold">PhotoForYou</h1>
    <p class="lead">Des pros au service des professionnels de la communication.</p>
  </div>
</section>
<section class="container mb-5">
  <div id="homeCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active" aria-label="Image 1"></button>
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1" aria-label="Image 2"></button>
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="2" aria-label="Image 3"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active"><div class="carousel-visual visual-landscape"><div class="carousel-caption"><h2>Des images pour vos idées</h2><p>Découvrez notre catalogue de photographies.</p></div></div></div>
      <div class="carousel-item"><div class="carousel-visual visual-portrait"><div class="carousel-caption"><h2>Le regard des photographes</h2><p>Des créations originales et professionnelles.</p></div></div></div>
      <div class="carousel-item"><div class="carousel-visual visual-event"><div class="carousel-caption"><h2>Chaque instant compte</h2><p>Une collection pour tous vos projets.</p></div></div></div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Précédent</span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Suivant</span></button>
  </div>
  <div class="cta-panel text-center p-4 p-md-5">
    <h2 class="h4">Moins de temps à chercher. Plus de résultats.</h2>
    <p class="mb-4">Découvrez les images qui vous aideront à vous démarquer.</p>
    <a class="btn btn-primary btn-lg" href="<?= currentUser()->isVisitor() ? 'login.php' : '#catalogue' ?>">Découvrez PhotoForYou</a>
  </div>
</section>
<section class="container mb-5" id="catalogue">
  <div class="row g-4">
    <div class="col-md-4" id="populaires"><article class="category-card category-landscape"><h2 class="h4">Paysages</h2><p>Explorez les grands espaces.</p></article></div>
    <div class="col-md-4" id="nouveautes"><article class="category-card category-portrait"><h2 class="h4">Portraits</h2><p>Découvrez des regards uniques.</p></article></div>
    <div class="col-md-4"><article class="category-card category-events"><h2 class="h4">Événements</h2><p>Retrouvez les instants importants.</p></article></div>
  </div>
</section>
<section class="container py-4 text-center" id="tarifs"><h2>Nos tarifs</h2><p class="text-secondary">La tarification sera développée dans une prochaine étape du projet.</p></section>
<section class="container py-4" id="inscription"><div class="alert alert-light border text-center"><h2 class="h4">Rejoignez PhotoForYou</h2><p class="mb-0">Les formulaires d'inscription seront développés en partie 2.</p></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
