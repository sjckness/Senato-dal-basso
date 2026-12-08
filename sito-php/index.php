<?php
require __DIR__ . '/inc/dati.php';
require __DIR__ . '/inc/comunicati.php';
$titoloPagina = $sito['nome'] . ' — ' . $sito['sottotitolo'];
$paginaAttiva = 'home';
require __DIR__ . '/inc/header.php';
$ultimo = $comunicati[0] ?? null;
$hero = img('hero');
?>

<section class="hero<?= $hero ? '' : ' hero--ph' ?>"<?= $hero ? ' style="background-image:url(' . e($hero) . ')"' : '' ?>>
  <?php if ($ultimo): ?>
    <div class="ticker">
      <div class="wrap ticker__in">
        <span class="ticker__tag"><?= e($ultimo['categoria']) ?></span>
        <a href="comunicato.php?id=<?= e($ultimo['slug']) ?>"><?= e($ultimo['titolo']) ?></a>
      </div>
    </div>
  <?php endif; ?>
  <div class="wrap hero__content">
    <span class="hero__kicker"><?= e($manifesto['etichetta']) ?></span>
    <h1 class="hero__title"><?= e($manifesto['titolo']) ?></h1>
    <p class="hero__lead"><?= e($manifesto['lead']) ?></p>
    <a class="hero__btn" href="#manifesto">Leggi il manifesto<i class="chev chev--w"></i></a>
  </div>
</section>

<section class="section" id="manifesto">
  <div class="wrap">
    <h2 class="title">Il manifesto</h2>
    <div class="manifesto">
      <div class="manifesto__cols">
        <?php foreach ($manifesto['paragrafi'] as $par): ?><p><?= e($par) ?></p><?php endforeach; ?>
      </div>
      <blockquote class="quote"><?= e($manifesto['citazione']) ?></blockquote>
      <p><?= e($manifesto['chiusura']) ?></p>
    </div>
  </div>
</section>

<section class="section section--tight" id="punti">
  <div class="wrap">
    <h2 class="title">I sei punti</h2>
    <div class="cards">
      <?php foreach ($punti as $k => $q): ?>
        <a class="card" href="punto.php?n=<?= $k ?>">
          <?= figura('punto-' . $k, nn($k)) ?>
          <span class="kicker">Punto <?= $k ?></span>
          <h3><?= e($q['titolo']) ?></h3>
          <p><?= e($q['sintesi']) ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($comunicati): $big = $comunicati[0]; $altri = array_slice($comunicati, 1, 4); ?>
<section class="section section--tight" id="comunicati">
  <div class="wrap">
    <h2 class="title">Comunicati</h2>
    <div class="news">
      <a class="news__big" href="comunicato.php?id=<?= e($big['slug']) ?>">
        <?= figura($big['slug'], '', 'fig--wide') ?>
        <span class="news__box">
          <span class="kicker"><?= e($big['categoria']) ?> · <?= data_it($big['data']) ?></span>
          <span class="news__t"><?= e($big['titolo']) ?></span>
        </span>
      </a>
      <ul class="news__list">
        <?php foreach ($altri as $c): ?>
          <li><a href="comunicato.php?id=<?= e($c['slug']) ?>">
            <?= figura($c['slug'], '', 'fig--thumb') ?>
            <span><span class="kicker"><?= e($c['categoria']) ?></span><span class="news__t"><?= e($c['titolo']) ?></span></span>
          </a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <a class="bar-link" href="comunicati.php">Vedi tutti<i class="chev chev--w"></i></a>
  </div>
</section>
<?php endif; ?>

<section class="section section--tight">
  <div class="wrap">
    <h2 class="title">Approfondisci</h2>
    <div class="tiles">
      <?php foreach ($punti as $k => $q): ?>
        <a class="tile" href="punto.php?n=<?= $k ?>"><?= e($q['titolo']) ?><i class="chev"></i></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php $banda = img('banda'); ?>
<section class="band<?= $banda ? '' : ' band--ph' ?>" id="aderisci"<?= $banda ? ' style="background-image:url(' . e($banda) . ')"' : '' ?>>
  <div class="wrap band__in">
    <div>
      <h2 class="title title--w">Partecipa</h2>
      <p>Condividi il manifesto, sottoscrivilo o proponi modifiche. Scrivici per organizzare un incontro.</p>
    </div>
    <div class="band__btns">
      <a href="mailto:<?= e($sito['email']) ?>?subject=Adesione%20al%20manifesto">Aderisci<i class="chev chev--n"></i></a>
      <a href="#manifesto">Leggi il manifesto<i class="chev chev--n"></i></a>
      <a href="comunicati.php">Comunicati<i class="chev chev--n"></i></a>
      <a href="mailto:<?= e($sito['email']) ?>">Contatti<i class="chev chev--n"></i></a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
