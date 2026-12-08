</main>

<a class="totop" href="#top" aria-label="Torna su"></a>

<footer class="footer">
  <div class="wrap footer__grid">
    <div>
      <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
        <?php
        $logo_id = get_theme_mod('custom_logo');
        echo $logo_id
            ? wp_get_attachment_image($logo_id, 'medium', false, ['class' => 'brand__logo', 'alt' => ''])
            : '<img class="brand__logo" src="' . esc_url(get_template_directory_uri() . '/assets/logo.svg') . '" alt="" width="60" height="60">';
        ?>
        <span class="brand__txt"><strong><?php bloginfo('name'); ?></strong><span><?php bloginfo('description'); ?></span></span>
      </a>
      <?php if (sdb_email()): ?><p class="footer__claim"><a href="mailto:<?php echo esc_attr(sdb_email()); ?>"><?php echo esc_html(sdb_email()); ?></a></p><?php endif; ?>
    </div>
    <?php if ($punti = sdb_punti()): ?>
    <div>
      <h2 class="footer__t">I sei punti</h2>
      <ul>
        <?php foreach ($punti as $p): ?><li><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html(get_the_title($p)); ?></a></li><?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
    <div>
      <h2 class="footer__t">Sito</h2>
      <ul>
        <li><a href="<?php echo esc_url(home_url('/#manifesto')); ?>">Il manifesto</a></li>
        <li><a href="<?php echo esc_url(sdb_comunicati_url()); ?>">Comunicati</a></li>
        <li><a href="<?php echo esc_url(home_url('/#aderisci')); ?>">Aderisci</a></li>
      </ul>
    </div>
  </div>
  <div class="footer__bottom">
    <div class="wrap footer__bottom-in">
      <span>© <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?></span>
      <a href="#top">Torna su</a>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
