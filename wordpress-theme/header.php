<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> id="top">
<?php wp_body_open(); ?>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="header">
  <div class="wrap header__in">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> — home">
      <?php
      $logo_id = get_theme_mod('custom_logo');
      if ($logo_id) {
          echo wp_get_attachment_image($logo_id, 'medium', false, ['class' => 'brand__logo', 'alt' => '']);
      } else {
          echo '<img class="brand__logo" src="' . esc_url(get_template_directory_uri() . '/assets/logo.svg') . '" alt="" width="60" height="60">';
      }
      ?>
      <span class="brand__txt">
        <strong><?php bloginfo('name'); ?></strong>
        <?php if (get_bloginfo('description')): ?><span><?php bloginfo('description'); ?></span><?php endif; ?>
      </span>
    </a>

    <input type="checkbox" id="menu" class="menu-toggle" aria-label="Apri menu">
    <label for="menu" class="burger" title="Menu"><span></span></label>

    <nav class="nav" aria-label="Navigazione principale">
      <?php
      if (has_nav_menu('primary')) {
          wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav__wp', 'depth' => 2]);
      } else {
          echo sdb_nav_auto();
      }
      ?>
    </nav>
  </div>
</header>

<main id="contenuto">
