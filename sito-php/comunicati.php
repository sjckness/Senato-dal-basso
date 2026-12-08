<?php
require __DIR__ . '/inc/dati.php';
require __DIR__ . '/inc/comunicati.php';

/* Filtro per categoria (facoltativo): comunicati.php?cat=Evento */
$categorie = array_values(array_unique(array_column($comunicati, 'categoria')));
$cat = $_GET['cat'] ?? '';
if (!in_array($cat, $categorie, true)) $cat = '';
$lista = $cat ? array_values(array_filter($comunicati, fn($c) => $c['categoria'] === $cat)) : $comunicati;

$titoloPagina = 'Comunicati — ' . $sito['nome'];
$paginaAttiva = 'blog';
require __DIR__ . '/inc/header.php';
?>

<div class="wrap">
  <nav class="crumbs" aria-label="Percorso"><a href="index.php">Home</a><span>›</span><b>Comunicati</b></nav>
</div>

<section class="section section--page">
  <div class="wrap">
    <h1 class="title title--page">Comunicati</h1>
    <p class="lead lead--page">Prese di posizione, eventi e aggiornamenti sul manifesto.</p>

    <div class="filters" aria-label="Filtra per categoria">
      <a href="comunicati.php" class="<?= $cat === '' ? 'is-active' : '' ?>">Tutti</a>
      <?php foreach ($categorie as $c): ?>
        <a href="comunicati.php?cat=<?= urlencode($c) ?>" class="<?= $cat === $c ? 'is-active' : '' ?>"><?= e($c) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if (!$lista): ?>
      <p>Nessun comunicato in questa categoria.</p>
    <?php else: ?>
      <div class="cards">
        <?php foreach ($lista as $c): ?>
          <a class="card" href="comunicato.php?id=<?= e($c['slug']) ?>">
            <?= figura($c['slug']) ?>
            <span class="kicker"><?= e($c['categoria']) ?> · <?= data_it($c['data']) ?></span>
            <h3><?= e($c['titolo']) ?></h3>
            <p><?= e($c['sommario']) ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
