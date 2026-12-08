<?php
/* Home: il manifesto. Titolo = titolo della pagina, frase d'apertura = riassunto, testo = contenuto. */
get_header();

if (!is_page()) { // la home non è impostata su una pagina: mostra i comunicati
    get_template_part('home');
    return;
}
the_post();

$hero = sdb_opt('sdb_hero') ?: (has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'full') : '');
$ultimo = sdb_opt('sdb_ticker', '1') ? get_posts(['numberposts' => 1]) : [];
?>

<section class="hero<?php echo $hero ? '' : ' hero--ph'; ?>"<?php if ($hero) echo ' style="background-image:url(' . esc_url($hero) . ')"'; ?>>
  <?php if ($ultimo): $u = $ultimo[0]; ?>
    <div class="ticker">
      <div class="wrap ticker__in">
        <span class="ticker__tag"><?php echo esc_html(sdb_cat($u)); ?></span>
        <a href="<?php echo esc_url(get_permalink($u)); ?>"><?php echo esc_html(get_the_title($u)); ?></a>
      </div>
    </div>
  <?php endif; ?>
  <div class="wrap hero__content">
    <?php if (sdb_opt('sdb_kicker', 'Manifesto · ' . date('Y'))): ?><span class="hero__kicker"><?php echo esc_html(sdb_opt('sdb_kicker', 'Manifesto · ' . date('Y'))); ?></span><?php endif; ?>
    <h1 class="hero__title"><?php the_title(); ?></h1>
    <?php if (has_excerpt()): ?><p class="hero__lead"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
    <a class="hero__btn" href="#manifesto"><?php echo esc_html(sdb_opt('sdb_btn', 'Leggi il manifesto')); ?><?php echo sdb_chev('w'); ?></a>
  </div>
</section>

<section class="section" id="manifesto">
  <div class="wrap">
    <h2 class="title">Il manifesto</h2>
    <div class="manifesto prose"><?php the_content(); ?></div>
  </div>
</section>

<?php if ($punti = sdb_punti()): ?>
<section class="section section--tight" id="punti">
  <div class="wrap">
    <h2 class="title"><?php echo esc_html(get_the_title(sdb_punti_parent())); ?></h2>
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
<?php endif; ?>

<?php $news = get_posts(['numberposts' => 5]); if ($news): $big = array_shift($news); ?>
<section class="section section--tight" id="comunicati">
  <div class="wrap">
    <h2 class="title">Comunicati</h2>
    <div class="news">
      <a class="news__big" href="<?php echo esc_url(get_permalink($big)); ?>">
        <?php echo sdb_figura($big, '', 'fig--wide', 'sdb-wide'); ?>
        <span class="news__box">
          <span class="kicker"><?php echo esc_html(sdb_cat($big)); ?> · <?php echo esc_html(sdb_data($big)); ?></span>
          <span class="news__t"><?php echo esc_html(get_the_title($big)); ?></span>
        </span>
      </a>
      <ul class="news__list">
        <?php foreach ($news as $c): ?>
          <li><a href="<?php echo esc_url(get_permalink($c)); ?>">
            <?php echo sdb_figura($c, '', 'fig--thumb', 'sdb-thumb'); ?>
            <span><span class="kicker"><?php echo esc_html(sdb_cat($c)); ?></span><span class="news__t"><?php echo esc_html(get_the_title($c)); ?></span></span>
          </a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <a class="bar-link" href="<?php echo esc_url(sdb_comunicati_url()); ?>">Vedi tutti<?php echo sdb_chev('w'); ?></a>
  </div>
</section>
<?php endif; ?>

<?php if ($punti): ?>
<section class="section section--tight">
  <div class="wrap">
    <h2 class="title">Approfondisci</h2>
    <div class="tiles">
      <?php foreach ($punti as $p): ?>
        <a class="tile" href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html(get_the_title($p)); ?><?php echo sdb_chev(); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php $band = sdb_opt('sdb_band'); $mail = sdb_email(); ?>
<section class="band<?php echo $band ? '' : ' band--ph'; ?>" id="aderisci"<?php if ($band) echo ' style="background-image:url(' . esc_url($band) . ')"'; ?>>
  <div class="wrap band__in<?php echo sdb_opt('sdb_form', '1') ? ' band__in--form' : ''; ?>">
    <div>
      <h2 class="title title--w"><?php echo esc_html(sdb_opt('sdb_band_t', 'Partecipa')); ?></h2>
      <p><?php echo esc_html(sdb_opt('sdb_band_p', 'Condividi il manifesto, sottoscrivilo o proponi modifiche. Scrivici per organizzare un incontro.')); ?></p>
    </div>
    <?php if (sdb_opt('sdb_form', '1')): ?>
      <?php echo sdb_modulo_html('band'); ?>
    <?php else: ?>
    <div class="band__btns">
      <?php if ($mail): ?><a href="mailto:<?php echo esc_attr($mail); ?>?subject=Adesione%20al%20manifesto">Aderisci<?php echo sdb_chev('n'); ?></a><?php endif; ?>
      <a href="#manifesto">Leggi il manifesto<?php echo sdb_chev('n'); ?></a>
      <a href="<?php echo esc_url(sdb_comunicati_url()); ?>">Comunicati<?php echo sdb_chev('n'); ?></a>
      <?php if ($mail): ?><a href="mailto:<?php echo esc_attr($mail); ?>">Contatti<?php echo sdb_chev('n'); ?></a><?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
