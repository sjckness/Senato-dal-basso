<?php
/* Pagine: se è uno dei sei punti → layout approfondimento; se è la pagina "I sei punti" → elenco; altrimenti pagina semplice. */
get_header();
the_post();

$pid    = sdb_punti_parent();
$punti  = sdb_punti();
$ids    = wp_list_pluck($punti, 'ID');
$isPunto = sdb_is_punto();
$idx    = $isPunto ? array_search(get_the_ID(), $ids, true) : false;

echo sdb_page_hero([
    'kicker' => $isPunto ? 'Punto ' . ($idx + 1) . ' di ' . count($punti) : '',
    'titolo' => get_the_title(),
    'lead'   => has_excerpt() ? get_the_excerpt() : '',
    'img'    => has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'full') : '',
]);
?>

<?php if (get_the_ID() === $pid): /* pagina "I sei punti" */ ?>
  <section class="section section--tight">
    <div class="wrap">
      <?php if (trim(get_the_content())): ?><div class="prose" style="margin-bottom:40px"><?php the_content(); ?></div><?php endif; ?>
      <div class="cards">
        <?php foreach ($punti as $i => $p): ?>
          <a class="card" href="<?php echo esc_url(get_permalink($p)); ?>">
            <?php echo sdb_figura($p, sdb_nn($i + 1)); ?>
            <span class="kicker">Punto <?php echo $i + 1; ?></span>
            <h3><?php echo esc_html(get_the_title($p)); ?></h3>
            <p><?php echo esc_html(get_the_excerpt($p)); ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php else: ?>
  <section class="section section--tight">
    <div class="wrap<?php echo $isPunto ? ' layout' : ''; ?>">
      <article class="prose">
        <?php the_content(); ?>

        <?php if ($isPunto):
          $prev = $punti[$idx - 1] ?? null;
          $next = $punti[$idx + 1] ?? null; ?>
          <div class="pager">
            <?php if ($prev): ?>
              <a class="tile tile--prev" href="<?php echo esc_url(get_permalink($prev)); ?>"><?php echo sdb_chev('l'); ?><span><small>Precedente</small><?php echo esc_html(get_the_title($prev)); ?></span></a>
            <?php else: ?><span></span><?php endif; ?>
            <?php if ($next): ?>
              <a class="tile" href="<?php echo esc_url(get_permalink($next)); ?>"><span><small>Successivo</small><?php echo esc_html(get_the_title($next)); ?></span><?php echo sdb_chev(); ?></a>
            <?php else: ?>
              <a class="tile" href="<?php echo esc_url(home_url('/#aderisci')); ?>"><span><small>Hai letto tutto</small>Aderisci al manifesto</span><?php echo sdb_chev(); ?></a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </article>

      <?php if ($isPunto): ?>
        <aside class="side">
          <h2 class="side__t"><?php echo esc_html(get_the_title($pid)); ?></h2>
          <?php foreach ($punti as $p): ?>
            <a class="tile<?php echo $p->ID === get_the_ID() ? ' is-active' : ''; ?>" href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html(get_the_title($p)); ?><?php echo sdb_chev(); ?></a>
          <?php endforeach; ?>
        </aside>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>

<?php get_footer(); ?>
