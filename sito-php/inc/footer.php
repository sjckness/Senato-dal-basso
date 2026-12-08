</main>

<a class="totop" href="#top" aria-label="Torna su"></a>

<footer class="footer">
  <div class="wrap footer__grid">
    <div>
      <a class="brand" href="index.php">
        <img class="brand__logo" src="assets/logo.svg" alt="" width="60" height="60">
        <span class="brand__txt"><strong><?= e($sito['nome']) ?></strong><span><?= e($sito['sottotitolo']) ?></span></span>
      </a>
      <p class="footer__claim"><a href="mailto:<?= e($sito['email']) ?>"><?= e($sito['email']) ?></a></p>
    </div>
    <div>
      <h2 class="footer__t">I sei punti</h2>
      <ul>
        <?php foreach ($punti as $k => $q): ?>
          <li><a href="punto.php?n=<?= $k ?>"><?= e($q['titolo']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h2 class="footer__t">Sito</h2>
      <ul>
        <li><a href="index.php#manifesto">Il manifesto</a></li>
        <li><a href="comunicati.php">Comunicati</a></li>
        <li><a href="index.php#aderisci">Aderisci</a></li>
      </ul>
    </div>
  </div>
  <div class="footer__bottom">
    <div class="wrap footer__bottom-in">
      <span>© <?= e($sito['anno']) ?> <?= e($sito['nome']) ?></span>
      <a href="#top">Torna su</a>
    </div>
  </div>
</footer>
</body>
</html>
