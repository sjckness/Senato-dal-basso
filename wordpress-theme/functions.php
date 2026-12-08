<?php
/**
 * Senato dal basso — funzioni del tema
 */
if (!defined('ABSPATH')) exit;

define('SDB_VER', '1.0.0');

/* ---------- Supporto del tema ---------- */
add_action('after_setup_theme', function () {
    load_theme_textdomain('sdb', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style('assets/editor.css');
    add_theme_support('custom-logo', ['height' => 120, 'width' => 120, 'flex-height' => true, 'flex-width' => true]);
    add_post_type_support('page', 'excerpt');
    register_nav_menus(['primary' => 'Menu principale (facoltativo: se vuoto viene creato in automatico)']);
    add_image_size('sdb-card', 780, 520, true);
    add_image_size('sdb-wide', 1200, 675, true);
    add_image_size('sdb-thumb', 208, 132, true);
});

/* ---------- CSS ---------- */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('sdb', get_stylesheet_uri(), [], SDB_VER);
});
add_action('wp_head', function () {
    $u = get_template_directory_uri() . '/assets/fonts/';
    echo '<link rel="preload" href="' . esc_url($u . 'poppins-latin-600-normal.woff2') . '" as="font" type="font/woff2" crossorigin>' . "\n";
    echo '<link rel="preload" href="' . esc_url($u . 'roboto-latin-400-normal.woff2') . '" as="font" type="font/woff2" crossorigin>' . "\n";
    if (!has_site_icon()) echo '<link rel="icon" href="' . esc_url(get_template_directory_uri() . '/assets/logo.svg') . '" type="image/svg+xml">' . "\n";
}, 1);

/* Leggerezza: niente emoji script, niente embed */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_oembed_add_host_js');

/* ---------- Personalizza (Aspetto → Personalizza → Senato dal basso) ---------- */
add_action('customize_register', function ($c) {
    $c->add_section('sdb', ['title' => 'Senato dal basso', 'priority' => 30]);
    $campi = [
        'sdb_kicker'   => ['Etichetta sopra il titolo in home', 'Manifesto · ' . date('Y'), 'text'],
        'sdb_btn'      => ['Testo del pulsante in home', 'Leggi il manifesto', 'text'],
        'sdb_email'    => ['Email di contatto', get_option('admin_email'), 'email'],
        'sdb_band_t'   => ['Fascia finale: titolo', 'Partecipa', 'text'],
        'sdb_band_p'   => ['Fascia finale: testo', 'Condividi il manifesto, sottoscrivilo o proponi modifiche. Scrivici per organizzare un incontro.', 'textarea'],
        'sdb_ticker'   => ['Mostra l’ultimo comunicato nella barra verde', '1', 'checkbox'],
        'sdb_form'     => ['Mostra il modulo di contatto nella fascia finale della home', '1', 'checkbox'],
    ];
    foreach ($campi as $id => [$label, $def, $type]) {
        $c->add_setting($id, ['default' => $def, 'sanitize_callback' => $type === 'email' ? 'sanitize_email' : ($type === 'checkbox' ? 'absint' : 'sanitize_textarea_field')]);
        $c->add_control($id, ['label' => $label, 'section' => 'sdb', 'type' => $type]);
    }
    foreach (['sdb_hero' => 'Foto grande in home (se manca: sfondo grafico; altrimenti usa l’immagine in evidenza della home)', 'sdb_band' => 'Foto della fascia finale'] as $id => $label) {
        $c->add_setting($id, ['sanitize_callback' => 'esc_url_raw']);
        $c->add_control(new WP_Customize_Image_Control($c, $id, ['label' => $label, 'section' => 'sdb']));
    }
});
function sdb_opt($k, $def = '') { return get_theme_mod($k, $def); }
function sdb_email() { return sdb_opt('sdb_email', get_option('admin_email')); }

/* ---------- Helper ---------- */
function sdb_data($post = null) {
    static $m = ['', 'gennaio','febbraio','marzo','aprile','maggio','giugno','luglio','agosto','settembre','ottobre','novembre','dicembre'];
    $t = get_post_timestamp($post);
    return (int)wp_date('j', $t) . ' ' . $m[(int)wp_date('n', $t)] . ' ' . wp_date('Y', $t);
}
function sdb_nn($n) { return str_pad((string)$n, 2, '0', STR_PAD_LEFT); }
function sdb_cat($post = null) {
    $c = get_the_category($post ? (is_object($post) ? $post->ID : $post) : null);
    return $c ? $c[0]->name : 'Comunicato';
}
/* Immagine in evidenza o segnaposto grafico */
function sdb_figura($post, $label = '', $classe = '', $size = 'sdb-card') {
    if (has_post_thumbnail($post)) {
        return '<span class="fig ' . esc_attr($classe) . '">' . get_the_post_thumbnail($post, $size, ['loading' => 'lazy', 'alt' => '']) . '</span>';
    }
    return '<span class="fig fig--ph ' . esc_attr($classe) . '" aria-hidden="true"><b>' . esc_html($label) . '</b></span>';
}
/* Pagina madre dei sei punti */
function sdb_punti_parent() {
    $id = (int)get_option('sdb_punti_parent');
    if ($id && get_post_status($id) === 'publish') return $id;
    $p = get_page_by_path('i-sei-punti');
    return $p ? $p->ID : 0;
}
function sdb_punti() {
    $pid = sdb_punti_parent();
    if (!$pid) return [];
    return get_pages(['parent' => $pid, 'sort_column' => 'menu_order,post_title', 'post_status' => 'publish']);
}
function sdb_is_punto($post = null) {
    $post = get_post($post);
    return $post && $post->post_type === 'page' && $post->post_parent && $post->post_parent === sdb_punti_parent();
}
function sdb_comunicati_url() {
    $id = (int)get_option('page_for_posts');
    return $id ? get_permalink($id) : home_url('/');
}
function sdb_chev($m = '') { return '<i class="chev' . ($m ? ' chev--' . $m : '') . '"></i>'; }

/* Menu automatico (se non è assegnato un menu in Aspetto → Menu) */
function sdb_nav_auto() {
    $home = home_url('/');
    $front = is_front_page();
    $out  = '<a href="' . esc_url($home . '#manifesto') . '"' . ($front ? ' class="is-active"' : '') . '>Il manifesto</a>';
    $punti = sdb_punti();
    if ($punti) {
        $act = sdb_is_punto() || (is_page() && get_the_ID() === sdb_punti_parent());
        $out .= '<div class="nav__drop"><a href="' . esc_url(get_permalink(sdb_punti_parent())) . '"' . ($act ? ' class="is-active"' : '') . '>I sei punti</a><div class="nav__menu">';
        foreach ($punti as $p) $out .= '<a href="' . esc_url(get_permalink($p)) . '">' . esc_html(get_the_title($p)) . sdb_chev() . '</a>';
        $out .= '</div></div>';
    }
    $blog = is_home() || is_singular('post') || is_category() || is_archive();
    $out .= '<a href="' . esc_url(sdb_comunicati_url()) . '"' . ($blog ? ' class="is-active"' : '') . '>Comunicati</a>';
    $out .= '<a href="' . esc_url($home . '#aderisci') . '">Aderisci</a>';
    return $out;
}

/* Breadcrumb */
function sdb_crumbs() {
    $s = '›';
    $o = '<div class="wrap"><nav class="crumbs" aria-label="Percorso"><a href="' . esc_url(home_url('/')) . '">Home</a>';
    if (is_singular('post')) {
        $o .= "<span>$s</span><a href=\"" . esc_url(sdb_comunicati_url()) . '">Comunicati</a>' . "<span>$s</span><b>" . esc_html(get_the_title()) . '</b>';
    } elseif (is_home()) {
        $o .= "<span>$s</span><b>Comunicati</b>";
    } elseif (is_category()) {
        $o .= "<span>$s</span><a href=\"" . esc_url(sdb_comunicati_url()) . '">Comunicati</a>' . "<span>$s</span><b>" . esc_html(single_cat_title('', false)) . '</b>';
    } elseif (is_page()) {
        foreach (array_reverse(get_post_ancestors(get_the_ID())) as $a) {
            $o .= "<span>$s</span><a href=\"" . esc_url(get_permalink($a)) . '">' . esc_html(get_the_title($a)) . '</a>';
        }
        $o .= "<span>$s</span><b>" . esc_html(get_the_title()) . '</b>';
    } elseif (is_search()) {
        $o .= "<span>$s</span><b>Ricerca</b>";
    }
    return $o . '</nav></div>';
}

/* Paginazione */
function sdb_pagination() {
    the_posts_pagination(['mid_size' => 1, 'prev_text' => '‹ Precedenti', 'next_text' => 'Successivi ›', 'class' => 'pagination']);
}

/* Estratto più corto */
add_filter('excerpt_length', fn() => 28);
add_filter('excerpt_more', fn() => '…');

/* Testata grande delle pagine interne */
function sdb_page_hero($args) {
    $a = array_merge(['kicker' => '', 'titolo' => '', 'lead' => '', 'img' => ''], $args);
    $img = $a['img'];
    ob_start(); ?>
    <section class="phero<?php echo $img ? '' : ' phero--ph'; ?>"<?php if ($img) echo ' style="background-image:url(' . esc_url($img) . ')"'; ?>>
      <div class="wrap phero__in">
        <?php echo str_replace('class="wrap"', 'class="phero__crumbs"', sdb_crumbs()); ?>
        <?php if ($a['kicker']): ?><span class="hero__kicker"><?php echo esc_html($a['kicker']); ?></span><?php endif; ?>
        <h1 class="phero__title"><?php echo esc_html($a['titolo']); ?></h1>
        <?php if ($a['lead']): ?><p class="phero__lead"><?php echo esc_html($a['lead']); ?></p><?php endif; ?>
      </div>
    </section>
    <?php return ob_get_clean();
}

/* Modulo di contatto */
require get_template_directory() . '/inc/modulo.php';

/* Contenuti di esempio alla prima attivazione */
require get_template_directory() . '/inc/demo.php';
