<?php
/* =========================================================
   COMUNICATI (blog)
   Per aggiungerne uno: copia un blocco e cambia i campi.
   - slug: indirizzo della pagina (solo minuscole, numeri e trattini)
   - data: formato AAAA-MM-GG
   - categoria: testo libero (es. Comunicato, Evento, Rassegna stampa)
   - testo: un elemento per paragrafo. Righe che iniziano con "## " diventano titoletti.
   - punti: numeri dei punti del manifesto collegati (facoltativo)
   L'ordine non conta: vengono ordinati per data, dal più recente.
   ========================================================= */

$comunicati = [
    [
        'slug'      => 'presentazione-del-manifesto',
        'data'      => '2026-12-08',
        'categoria' => 'Comunicato',
        'titolo'    => 'Presentiamo il manifesto: sei punti per cominciare',
        'sommario'  => 'Oggi pubblichiamo il testo del manifesto e le sei pagine di approfondimento. Ecco perché e cosa succede adesso.',
        'testo'     => [
            'Primo paragrafo del comunicato: la notizia, detta subito e in modo chiaro. Chi, cosa, quando, dove, perché.',
            'Secondo paragrafo: il contesto e le ragioni. Qui si può citare una dichiarazione o rimandare ai punti del manifesto.',
            '## Prossimi passi',
            'Terzo paragrafo: cosa succede ora, come partecipare, a chi scrivere.',
        ],
        'punti'     => [1, 2],
    ],
    [
        'slug'      => 'primo-incontro-pubblico',
        'data'      => '2026-11-27',
        'categoria' => 'Evento',
        'titolo'    => 'Primo incontro pubblico: discutiamo il manifesto insieme',
        'sommario'  => 'Un pomeriggio aperto a tutte e tutti per discutere il testo, raccogliere proposte e organizzarsi.',
        'testo'     => [
            'Annuncio dell’incontro con data, ora e luogo.',
            'Programma, interventi previsti e come iscriversi.',
        ],
        'punti'     => [3],
    ],
    [
        'slug'      => 'perche-un-manifesto',
        'data'      => '2026-11-15',
        'categoria' => 'Approfondimento',
        'titolo'    => 'Perché abbiamo scelto di scrivere un manifesto',
        'sommario'  => 'Il percorso che ci ha portato fin qui: incontri, discussioni e la decisione di mettere tutto per iscritto.',
        'testo'     => [
            'Racconto del percorso, delle persone coinvolte e delle ragioni della scelta.',
            'Chiusura con un invito a leggere il testo completo.',
        ],
        'punti'     => [],
    ],
];

usort($comunicati, fn($a, $b) => strcmp($b['data'], $a['data']));

function data_it($iso) {
    static $mesi = ['', 'gennaio','febbraio','marzo','aprile','maggio','giugno','luglio','agosto','settembre','ottobre','novembre','dicembre'];
    [$y, $m, $d] = array_map('intval', explode('-', $iso));
    return $d . ' ' . $mesi[$m] . ' ' . $y;
}
