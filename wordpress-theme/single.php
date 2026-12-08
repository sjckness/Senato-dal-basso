<?php
/* Singolo comunicato */
get_header();
the_post();
echo sdb_page_hero([
    'kicker' => sdb_cat() . ' · ' . sdb_data(),
    'titolo' => get_the_title(),
    'lead'   => has_excerpt() ? get_the_excerpt() : '',
    'img'    => has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'full') : '',
]);
$url = rawurlencode(get_permalink());
$t   = rawurlencode(get_the_title());
?>

<section class="section section--tight">
  <div class="wrap layout">
    <article class="prose">
      <?php the_content(); ?>

      <div class="share">
        <span>Condividi</span>
        <a href="https://wa.me/?text=<?php echo $t . '%20' . $url; ?>" target="_blank" rel="noopener">WhatsApp</a>
        <a href="https://t.me/share/url?url=<?php echo $url; ?>&amp;text=<?php echo $t; ?>" target="_blank" rel="noopener">Telegram</a>
        <a href="mailto:?subject=<?php echo $t; ?>&amp;body=<?php echo $url; ?>">Email</a>
      </div>

      <div class="pager">
        <?php $prev = get_previous_post(); $next = get_next_post(); ?>
        <?php if ($prev): ?>
          <a class="tile tile--prev" href="<?php echo esc_url(get_permalink($prev)); ?>"><?php echo sdb_chev('l'); ?><span><small>Precedente</small><?php echo esc_html(get_the_title($prev)); ?></span></a>
        <?php else: ?><span></span><?php endif; ?>
        <?php if ($next): ?>
          <a class="tile" href="<?php echo esc_url(get_permalink($next)); ?>"><span><small>Più recente</small><?php echo esc_html(get_the_title($next)); ?></span><?php echo sdb_chev(); ?></a>
        <?php else: ?>
          <a class="tile" href="<?php echo esc_url(sdb_comunicati_url()); ?>"><span><small>Archivio</small>Tutti i comunicati</span><?php echo sdb_chev(); ?></a>
        <?php endif; ?>
      </div>
    </article>

    <aside class="side">
      <?php if ($punti = sdb_punti()): ?>
        <h2 class="side__t"><?php echo esc_html(get_the_title(sdb_punti_parent())); ?></h2>
        <?php foreach ($punti as $p): ?>
          <a class="tile" href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html(get_the_title($p)); ?><?php echo sdb_chev(); ?></a>
        <?php endforeach; ?>
      <?php endif; ?>
      <?php $altri = get_posts(['numberposts' => 4, 'exclude' => [get_the_ID()]]); if ($altri): ?>
        <h2 class="side__t">Ultimi comunicati</h2>
        <ul class="news__list news__list--side">
          <?php foreach ($altri as $q): ?>
            <li><a href="<?php echo esc_url(get_permalink($q)); ?>"><span><span class="kicker"><?php echo esc_html(sdb_cat($q)); ?></span><span class="news__t"><?php echo esc_html(get_the_title($q)); ?></span></span></a></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </aside>
  </div>
</section>

<?php get_footer(); ?>
