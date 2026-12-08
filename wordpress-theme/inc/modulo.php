<?php
/**
 * Modulo di contatto / adesione
 * - Shortcode [sdb_modulo] utilizzabile in qualsiasi pagina
 * - Compare anche nella fascia "Partecipa" in home (disattivabile da Personalizza)
 * - Invia una email all'indirizzo impostato in Personalizza → Senato dal basso,
 *   con "Rispondi a" = chi ha scritto, così si risponde direttamente dalla posta.
 * - Ogni messaggio viene anche salvato nel pannello (menu "Messaggi"), così non si perde
 *   nulla se l'email non parte.
 * - Anti-spam: campo nascosto + tempo minimo di compilazione + limite per IP.
 */
if (!defined('ABSPATH')) exit;

/* Archivio messaggi nel pannello (privato) */
add_action('init', function () {
    register_post_type('sdb_messaggio', [
        'labels' => ['name' => 'Messaggi', 'singular_name' => 'Messaggio', 'menu_name' => 'Messaggi', 'all_items' => 'Tutti i messaggi', 'edit_item' => 'Messaggio'],
        'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'menu_icon' => 'dashicons-email-alt', 'menu_position' => 25,
        'supports' => ['title', 'editor', 'custom-fields'], 'capability_type' => 'post',
        'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true,
    ]);
});
add_filter('manage_sdb_messaggio_posts_columns', fn($c) => ['cb' => $c['cb'], 'title' => 'Da', 'sdb_email' => 'Email', 'sdb_tipo' => 'Tipo', 'date' => 'Data']);
add_action('manage_sdb_messaggio_posts_custom_column', function ($col, $id) {
    if ($col === 'sdb_email') { $m = get_post_meta($id, 'email', true); echo '<a href="mailto:' . esc_attr($m) . '">' . esc_html($m) . '</a>'; }
    if ($col === 'sdb_tipo') echo get_post_meta($id, 'adesione', true) ? '<strong>Adesione</strong>' : 'Messaggio';
}, 10, 2);

/* HTML del modulo */
function sdb_modulo_html($variante = '') {
    $stato = isset($_GET['modulo']) ? sanitize_key($_GET['modulo']) : '';
    $id = 'modulo';
    ob_start(); ?>
    <form class="form<?php echo $variante ? ' form--' . esc_attr($variante) : ''; ?>" id="<?php echo $id; ?>" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <?php if ($stato === 'ok'): ?>
        <p class="form__msg form__msg--ok" role="status"><strong>Grazie!</strong> Il messaggio è arrivato, ti risponderemo il prima possibile.</p>
      <?php elseif ($stato): ?>
        <p class="form__msg form__msg--err" role="alert"><?php echo esc_html([
            'campi' => 'Controlla di aver inserito nome, un’email valida e il messaggio.',
            'tempo' => 'Hai inviato troppo in fretta: riprova tra qualche secondo.',
            'limite' => 'Hai già inviato diversi messaggi: riprova più tardi.',
            'privacy' => 'Per inviare serve il consenso al trattamento dei dati.',
        ][$stato] ?? 'Qualcosa è andato storto, riprova.'); ?></p>
      <?php endif; ?>
      <input type="hidden" name="action" value="sdb_contatto">
      <input type="hidden" name="t" value="<?php echo esc_attr(time()); ?>">
      <input type="hidden" name="ritorno" value="<?php echo esc_url(remove_query_arg('modulo', (is_ssl() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/'))); ?>">
      <?php wp_nonce_field('sdb_contatto', 'sdb_n'); ?>
      <div class="form__hp" aria-hidden="true"><label>Lascia vuoto <input type="text" name="sito_web" tabindex="-1" autocomplete="off"></label></div>

      <div class="form__row">
        <label class="form__f"><span>Nome *</span><input type="text" name="nome" required maxlength="100" autocomplete="name"></label>
        <label class="form__f"><span>Email *</span><input type="email" name="email" required maxlength="150" autocomplete="email"></label>
      </div>
      <label class="form__f"><span>Corso, dipartimento o ruolo <em>(facoltativo)</em></span><input type="text" name="ruolo" maxlength="150"></label>
      <label class="form__f"><span>Messaggio *</span><textarea name="messaggio" required rows="5" maxlength="5000"></textarea></label>
      <label class="form__check"><input type="checkbox" name="adesione" value="1"> <span>Aderisco al manifesto</span></label>
      <label class="form__check"><input type="checkbox" name="privacy" value="1" required> <span>Acconsento all’uso dei miei dati solo per ricevere una risposta *</span></label>
      <button class="form__btn" type="submit">Invia<?php echo sdb_chev('w'); ?></button>
    </form>
    <?php return ob_get_clean();
}
add_shortcode('sdb_modulo', fn() => sdb_modulo_html());

/* Gestione invio */
add_action('admin_post_nopriv_sdb_contatto', 'sdb_gestisci_contatto');
add_action('admin_post_sdb_contatto', 'sdb_gestisci_contatto');
function sdb_gestisci_contatto() {
    $ritorno = wp_validate_redirect(esc_url_raw(wp_unslash($_POST['ritorno'] ?? '')), home_url('/'));
    $vai = function ($stato) use ($ritorno) {
        wp_safe_redirect(add_query_arg('modulo', $stato, $ritorno) . '#modulo');
        exit;
    };

    // Bot: campo nascosto compilato → fingiamo successo
    if (!empty($_POST['sito_web'])) $vai('ok');
    if (!isset($_POST['sdb_n']) || !wp_verify_nonce($_POST['sdb_n'], 'sdb_contatto')) $vai('errore');
    if (time() - (int)($_POST['t'] ?? 0) < 3) $vai('tempo');

    $ip = preg_replace('/[^0-9a-f:.]/i', '', $_SERVER['REMOTE_ADDR'] ?? '');
    $chiave = 'sdb_rl_' . md5($ip);
    $n = (int)get_transient($chiave);
    if ($n >= 5) $vai('limite');

    $nome  = sanitize_text_field(wp_unslash($_POST['nome'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $ruolo = sanitize_text_field(wp_unslash($_POST['ruolo'] ?? ''));
    $msg   = sanitize_textarea_field(wp_unslash($_POST['messaggio'] ?? ''));
    $ader  = !empty($_POST['adesione']);
    if (empty($_POST['privacy'])) $vai('privacy');
    if (!$nome || !is_email($email) || !$msg) $vai('campi');

    set_transient($chiave, $n + 1, HOUR_IN_SECONDS);

    // Salva nel pannello
    $pid = wp_insert_post([
        'post_type' => 'sdb_messaggio', 'post_status' => 'private',
        'post_title' => $nome . ($ader ? ' — adesione' : ''),
        'post_content' => $msg,
    ]);
    if ($pid && !is_wp_error($pid)) {
        update_post_meta($pid, 'email', $email);
        update_post_meta($pid, 'ruolo', $ruolo);
        update_post_meta($pid, 'adesione', $ader ? 1 : 0);
    }

    // Email
    $a = sdb_email();
    $sito = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
    $oggetto = '[' . $sito . '] ' . ($ader ? 'Nuova adesione' : 'Nuovo messaggio') . ' da ' . $nome;
    $corpo = "Nome: $nome\nEmail: $email\n" . ($ruolo ? "Ruolo: $ruolo\n" : '') . 'Aderisce al manifesto: ' . ($ader ? 'sì' : 'no') . "\n\n$msg\n\n—\nRispondi a questa email per scrivere direttamente a $nome.";
    $nome_h = str_replace(["\r", "\n", '"'], '', $nome);
    $headers = ['Reply-To: "' . $nome_h . '" <' . $email . '>'];
    if ($a) wp_mail($a, $oggetto, $corpo, $headers);

    $vai('ok');
}
