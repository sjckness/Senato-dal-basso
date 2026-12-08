<?php
/**
 * Alla prima attivazione crea i contenuti di esempio (solo se non esistono già):
 * - pagina Home con il manifesto (impostata come home)
 * - pagina "I sei punti" con 6 sottopagine
 * - pagina "Comunicati" (impostata come pagina articoli)
 * - 3 comunicati di esempio con categorie
 * Puoi modificarli o cancellarli liberamente dal pannello.
 */
if (!defined('ABSPATH')) exit;

function sdb_b_p($t)  { return "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->\n\n"; }
function sdb_b_h($t)  { return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->\n\n"; }
function sdb_b_q($t)  { return "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->\n\n"; }
function sdb_b_ol($items) {
    $li = '';
    foreach ($items as $i) $li .= "<!-- wp:list-item -->\n<li>$i</li>\n<!-- /wp:list-item -->\n";
    return "<!-- wp:list {\"ordered\":true} -->\n<ol class=\"wp-block-list\">$li</ol>\n<!-- /wp:list -->\n\n";
}

add_action('after_switch_theme', 'sdb_crea_demo');
function sdb_crea_demo() {
    if (get_option('sdb_demo_done')) return;

    $mk = function ($args) {
        return wp_insert_post(array_merge(['post_status' => 'publish', 'post_type' => 'page', 'comment_status' => 'closed', 'ping_status' => 'closed'], $args));
    };

    // Home / manifesto
    if (!get_page_by_path('manifesto')) {
        $home = $mk([
            'post_title'   => 'Un titolo forte per il manifesto, in una riga o due',
            'post_name'    => 'manifesto',
            'post_excerpt' => 'Una frase di apertura che riassume il senso del manifesto: chi siamo, cosa vogliamo e perché adesso.',
            'post_content' =>
                sdb_b_p('Questo è il primo paragrafo del manifesto. Qui si presenta il contesto: la situazione di partenza, il problema che si vuole affrontare e le persone a cui ci si rivolge. Sostituisci questo testo con il tuo.') .
                sdb_b_p('Il secondo paragrafo spiega la visione. Che cosa cambierebbe se le idee di questo manifesto venissero applicate? Meglio frasi brevi e concrete, che si leggono bene anche da telefono.') .
                sdb_b_p('Il terzo paragrafo introduce i sei punti chiave qui sotto. Ognuno ha una pagina di approfondimento dedicata, con argomenti, dati e proposte.') .
                sdb_b_q('Una frase simbolo del manifesto, da mettere in evidenza.') .
                sdb_b_p('Un paragrafo finale che chiama all’azione: aderire, condividere, partecipare.'),
        ]);
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home);
    }

    // I sei punti
    $parent = get_page_by_path('i-sei-punti');
    $parent = $parent ? $parent->ID : $mk(['post_title' => 'I sei punti', 'post_name' => 'i-sei-punti', 'post_excerpt' => 'Ogni punto ha una pagina dedicata con il problema, le ragioni e le proposte concrete.', 'menu_order' => 1]);
    update_option('sdb_punti_parent', $parent);
    $punti = [
        ['Accordi con aziende belliche', 'Quali accordi di ricerca, finanziamento e collaborazione legano l’ateneo all’industria bellica, e cosa chiediamo.'],
        ['Trasparenza degli organi', 'Come vengono prese le decisioni negli organi di governo dell’ateneo e cosa serve perché siano davvero pubbliche e controllabili.'],
        ['Ingerenze di aziende belliche nella didattica', 'Corsi, tesi, borse e attività sponsorizzate: quanto pesa l’industria bellica su ciò che si insegna e si studia.'],
        ['Diritto allo studio', 'Borse, alloggi, mense, tasse e servizi: cosa serve perché studiare non dipenda dalle possibilità economiche di partenza.'],
        ['Modello università-azienda e mancanza di spazi di aggregazione', 'Un ateneo gestito come un’azienda lascia sempre meno spazio a luoghi liberi per incontrarsi, organizzarsi e stare insieme.'],
        ['Precarizzazione e ricercatrici', 'Contratti brevi, assegni e borse a termine: la condizione di chi fa ricerca, e il peso che ricade in particolare sulle ricercatrici.'],
    ];
    if (!get_pages(['parent' => $parent])) {
        foreach ($punti as $i => [$titolo, $sintesi]) {
            $mk([
                'post_title'   => $titolo,
                'post_parent'  => $parent,
                'menu_order'   => $i + 1,
                'post_excerpt' => $sintesi,
                'post_content' =>
                    sdb_b_p('Paragrafo di approfondimento. Spiega il problema in dettaglio, con esempi e riferimenti.') .
                    sdb_b_p('Secondo paragrafo: la proposta concreta. Cosa si chiede, a chi, con quali tempi.') .
                    sdb_b_h('Le proposte') .
                    sdb_b_ol(['Prima proposta concreta', 'Seconda proposta concreta', 'Terza proposta concreta']),
            ]);
        }
    }

    // Pagina comunicati
    $blog = get_page_by_path('comunicati');
    $blog = $blog ? $blog->ID : $mk(['post_title' => 'Comunicati', 'post_name' => 'comunicati', 'menu_order' => 2]);
    update_option('page_for_posts', $blog);

    // Categorie + comunicati di esempio
    $cat = function ($nome) {
        $t = term_exists($nome, 'category');
        if (!$t) $t = wp_insert_term($nome, 'category');
        return is_wp_error($t) ? 1 : (int)$t['term_id'];
    };
    $esempi = [
        ['Perché abbiamo scelto di scrivere un manifesto', 'Approfondimento', '-23 days', 'Il percorso che ci ha portato fin qui: incontri, discussioni e la decisione di mettere tutto per iscritto.',
            sdb_b_p('Racconto del percorso, delle persone coinvolte e delle ragioni della scelta.') . sdb_b_p('Chiusura con un invito a leggere il testo completo.')],
        ['Primo incontro pubblico: discutiamo il manifesto insieme', 'Evento', '-11 days', 'Un pomeriggio aperto a tutte e tutti per discutere il testo, raccogliere proposte e organizzarsi.',
            sdb_b_p('Annuncio dell’incontro con data, ora e luogo.') . sdb_b_p('Programma, interventi previsti e come iscriversi.')],
        ['Presentiamo il manifesto: sei punti per cominciare', 'Comunicato', 'now', 'Oggi pubblichiamo il testo del manifesto e le sei pagine di approfondimento. Ecco perché e cosa succede adesso.',
            sdb_b_p('Primo paragrafo del comunicato: la notizia, detta subito e in modo chiaro. Chi, cosa, quando, dove, perché.') .
            sdb_b_p('Secondo paragrafo: il contesto e le ragioni. Qui si può citare una dichiarazione o rimandare ai punti del manifesto.') .
            sdb_b_h('Prossimi passi') . sdb_b_p('Terzo paragrafo: cosa succede ora, come partecipare, a chi scrivere.')],
    ];
    foreach ($esempi as [$titolo, $categoria, $quando, $estratto, $testo]) {
        if (get_posts(['title' => $titolo, 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1])) continue;
        $d = wp_date('Y-m-d H:i:s', strtotime($quando));
        wp_insert_post(['post_type' => 'post', 'post_status' => 'publish', 'post_title' => $titolo, 'post_excerpt' => $estratto,
            'post_content' => $testo, 'post_category' => [$cat($categoria)], 'post_date' => $d, 'comment_status' => 'closed']);
    }

    // Nasconde l'articolo "Ciao mondo!" di WordPress, se c'è
    $hello = get_page_by_path('hello-world', OBJECT, 'post') ?: get_page_by_path('ciao-mondo', OBJECT, 'post');
    if ($hello) wp_trash_post($hello->ID);
    $sample = get_page_by_path('sample-page') ?: get_page_by_path('pagina-di-esempio');
    if ($sample) wp_trash_post($sample->ID);

    // Nome, motto e link puliti (solo se ancora quelli di default)
    if (in_array(get_option('blogname'), ['', 'My WordPress Website', 'Il mio blog', 'My Blog'], true)) update_option('blogname', 'Senato dal basso');
    $tag = get_option('blogdescription');
    if ($tag === '' || stripos($tag, 'WordPress') !== false) update_option('blogdescription', 'Sei punti per il futuro che vogliamo');
    if (!get_option('permalink_structure')) {
        update_option('permalink_structure', '/%postname%/');
    }
    update_option('default_comment_status', 'closed');
    flush_rewrite_rules();

    update_option('sdb_demo_done', 1);
}
