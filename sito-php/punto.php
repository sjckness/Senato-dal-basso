<?php
require __DIR__ . '/inc/dati.php';

$n = filter_input(INPUT_GET, 'n', FILTER_VALIDATE_INT);
if (!$n || !isset($punti[$n])) {
    http_response_code(404);
    $titoloPagina = 'Pagina non trovata';
    require __DIR__ . '/inc/header.php';
    echo '<section class="section"><div class="wrap"><h1 class="title">Pagina non trovata</h1>'
       . '<p><a class="link" href="index.php">Torna alla home</a></p></div></section>';
    require __DIR__ . '/inc/footer.php';
    exit;
}

$p = $punti[$n];
$tot = count($punti);
$prev = $n > 1 ? $n - 1 : null;
$next = $n < $tot ? $n + 1 : null;

$titoloPagina = $p['titolo'] . ' — ' . $sito['nome'];
$paginaAttiva = $n;
require __DIR__ . '/inc/header.php';
$foto = img('punto-' . $n);
?>

<div class="wrap">
  <nav class="crumbs" aria-label="Percorso">
    <a href="index.php">Home</a><span>›</span><a href="index.php#punti">I sei punti</a><span>›</span><b><?= e($p['titolo']) ?></b>
  </nav>
</div>

<section class="section section--page">
  <div class="wrap">
    <span class="kicker kicker--lg">Punto <?= $n ?> di <?= $tot ?></span>
    <h1 class="title title--page"><?= e($p['titolo']) ?></h1>
    <p class="lead lead--page"><?= e($p['sintesi']) ?></p>
  </div>
</section>

<?php if ($foto): ?><div class="wrap"><img class="page-img" src="<?= e($foto) ?>" alt=""></div><?php endif; ?>

<section class="section section--tight">
  <div class="wrap layout">
    <article class="prose">
      <?php foreach ($p['testo'] as $par): ?><p><?= e($par) ?></p><?php endforeach; ?>

      <?php if (!empty($p['proposte'])): ?>
        <h2 class="title title--sm">Le proposte</h2>
        <ol class="props">
          <?php foreach ($p['proposte'] as $pr): ?><li><?= e($pr) ?></li><?php endforeach; ?>
        </ol>
      <?php endif; ?>

      <div class="pager">
        <?php if ($prev): ?>
          <a class="tile tile--prev" href="punto.php?n=<?= $prev ?>"><i class="chev chev--l"></i><span><small>Precedente</small><?= e($punti[$prev]['titolo']) ?></span></a>
        <?php else: ?><span></span><?php endif; ?>
        <?php if ($next): ?>
          <a class="tile" href="punto.php?n=<?= $next ?>"><span><small>Successivo</small><?= e($punti[$next]['titolo']) ?></span><i class="chev"></i></a>
        <?php else: ?>
          <a class="tile" href="index.php#aderisci"><span><small>Hai letto tutto</small>Aderisci al manifesto</span><i class="chev"></i></a>
        <?php endif; ?>
      </div>
    </article>

    <aside class="side">
      <h2 class="side__t">I sei punti</h2>
      <?php foreach ($punti as $k => $q): ?>
        <a class="tile<?= $k === $n ? ' is-active' : '' ?>" href="punto.php?n=<?= $k ?>"><?= e($q['titolo']) ?><i class="chev"></i></a>
      <?php endforeach; ?>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
