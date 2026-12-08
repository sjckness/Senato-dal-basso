<?php get_header(); ?>
<section class="section">
  <div class="wrap">
    <h1 class="title title--page">Pagina non trovata</h1>
    <p class="lead lead--page">La pagina che cerchi non esiste o è stata spostata.</p>
    <p style="margin-top:24px"><a class="hero__btn" href="<?php echo esc_url(home_url('/')); ?>">Torna alla home<?php echo sdb_chev('w'); ?></a></p>
  </div>
</section>
<?php get_footer(); ?>
