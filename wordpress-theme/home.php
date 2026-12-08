<?php
/* Archivio comunicati (pagina articoli) — usato anche per le categorie */
if (!did_action('get_header')) get_header();
echo sdb_crumbs();

$titolo = is_category() ? single_cat_title('', false) : (is_search() ? 'Risultati per “' . get_search_query() . '”' : 'Comunicati');
$desc   = is_category() ? category_description() : 'Prese di posizione, eventi e aggiornamenti sul manifesto.';
$cats   = get_categories(['hide_empty' => true]);
$curCat = is_category() ? get_queried_object_id() : 0;
?>

<section class="section section--page">
  <div class="wrap">
    <h1 class="title title--page"><?php echo esc_html($titolo); ?></h1>
    <?php if ($desc): ?><p class="lead lead--page"><?php echo wp_kses_post(wp_strip_all_tags($desc)); ?></p><?php endif; ?>

    <?php if (count($cats) > 1): ?>
      <div class="filters" aria-label="Filtra per categoria">
        <a href="<?php echo esc_url(sdb_comunicati_url()); ?>" class="<?php echo $curCat ? '' : 'is-active'; ?>">Tutti</a>
        <?php foreach ($cats as $c): ?>
          <a href="<?php echo esc_url(get_category_link($c)); ?>" class="<?php echo $curCat === $c->term_id ? 'is-active' : ''; ?>"><?php echo esc_html($c->name); ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (have_posts()): ?>
      <div class="cards">
        <?php while (have_posts()): the_post(); ?>
          <a class="card" href="<?php the_permalink(); ?>">
            <?php echo sdb_figura(get_post()); ?>
            <span class="kicker"><?php echo esc_html(sdb_cat()); ?> · <?php echo esc_html(sdb_data()); ?></span>
            <h3><?php the_title(); ?></h3>
            <p><?php echo esc_html(get_the_excerpt()); ?></p>
          </a>
        <?php endwhile; ?>
      </div>
      <?php sdb_pagination(); ?>
    <?php else: ?>
      <p>Nessun comunicato.</p>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
