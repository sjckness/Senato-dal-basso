<?php
require __DIR__ . '/inc/dati.php';
require __DIR__ . '/inc/comunicati.php';

$id = $_GET['id'] ?? '';
$idx = array_search($id, array_column($comunicati, 'slug'), true);

if ($idx === false) {
    http_response_code(404);
    $titoloPagina = 'Comunicato non trovato';
    $paginaAttiva = 'blog';
    require __DIR__ . '/inc/header.php';
    echo '<section class="section"><div class="wrap"><h1 class="title">Comunicato non trovato</h1>'
       . '<p><a class="link" href="comunicati.php">Tutti i comunicati</a></p></div></section>';
    require __DIR__ . '/inc/footer.php';
    exit;
}

$c = $comunicati[$idx];
$piuRecente = $comunicati[$idx - 1] ?? null;
$precedente = $comunicati[$idx + 1] ?? null;

$titoloPagina = $c['titolo'] . ' — ' . $sito['nome'];
$paginaAttiva = 'blog';
require __DIR__ . '/inc/header.php';
$foto = img($c['slug']);
$url = urlencode((isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? ''));
$t = urlencode($c['titolo']);
?>

<div class="wrap">
  <nav class="crumbs" aria-label="Percorso"><a href="index.php">Home</a><span>›</span><a href="comunicati.php">Comunicati</a><span>›</span><b><?= e($c['titolo']) ?></b></nav>
</div>

<section class="section section--page">
  <div class="wrap">
    <span class="kicker kicker--lg"><?= e($c['categoria']) ?> · <time datetime="<?= e($c['data']) ?>"><?= data_it($c['data']) ?></time></span>
    <h1 class="title title--page"><?= e($c['titolo']) ?></h1>
    <p class="lead lead--page"><?= e($c['sommario']) ?></p>
  </div>
</section>

<?php if ($foto): ?><div class="wrap"><img class="page-img" src="<?= e($foto) ?>" alt=""></div><?php endif; ?>

<section class="section section--tight">
  <div class="wrap layout">
    <article class="prose">
      <?php foreach ($c['testo'] as $par):
        if (str_starts_with($par, '## ')): ?>
          <h2 class="title title--sm"><?= e(substr($par, 3)) ?></h2>
        <?php else: ?>
          <p><?= e($par) ?></p>
        <?php endif; endforeach; ?>

      <div class="share">
        <span>Condividi</span>
        <a href="https://wa.me/?text=<?= $t ?>%20<?= $url ?>" target="_blank" rel="noopener">WhatsApp</a>
        <a href="https://t.me/share/url?url=<?= $url ?>&amp;text=<?= $t ?>" target="_blank" rel="noopener">Telegram</a>
        <a href="mailto:?subject=<?= $t ?>&amp;body=<?= $url ?>">Email</a>
      </div>

      <div class="pager">
        <?php if ($precedente): ?>
          <a class="tile tile--prev" href="comunicato.php?id=<?= e($precedente['slug']) ?>"><i class="chev chev--l"></i><span><small>Precedente</small><?= e($precedente['titolo']) ?></span></a>
        <?php else: ?><span></span><?php endif; ?>
        <?php if ($piuRecente): ?>
          <a class="tile" href="comunicato.php?id=<?= e($piuRecente['slug']) ?>"><span><small>Più recente</small><?= e($piuRecente['titolo']) ?></span><i class="chev"></i></a>
        <?php else: ?>
          <a class="tile" href="comunicati.php"><span><small>Archivio</small>Tutti i comunicati</span><i class="chev"></i></a>
        <?php endif; ?>
      </div>
    </article>

    <aside class="side">
      <?php if (!empty($c['punti'])): ?>
        <h2 class="side__t">Punti collegati</h2>
        <?php foreach ($c['punti'] as $k): if (!isset($punti[$k])) continue; ?>
          <a class="tile" href="punto.php?n=<?= $k ?>"><?= e($punti[$k]['titolo']) ?><i class="chev"></i></a>
        <?php endforeach; ?>
      <?php endif; ?>
      <h2 class="side__t">Ultimi comunicati</h2>
      <ul class="news__list news__list--side">
        <?php foreach (array_slice($comunicati, 0, 4) as $q): if ($q['slug'] === $c['slug']) continue; ?>
          <li><a href="comunicato.php?id=<?= e($q['slug']) ?>"><span><span class="kicker"><?= e($q['categoria']) ?></span><span class="news__t"><?= e($q['titolo']) ?></span></span></a></li>
        <?php endforeach; ?>
      </ul>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
