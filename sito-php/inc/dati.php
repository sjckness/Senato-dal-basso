<?php
/* =========================================================
   TUTTI I TESTI DEL SITO STANNO QUI.
   Modifica solo questo file per cambiare contenuti.
   ========================================================= */

$sito = [
    'nome'        => 'Senato dal basso',
    'sottotitolo' => 'Sei punti per il futuro che vogliamo',
    'anno'        => '2026',
    'email'       => 'contatti@esempio.it',
];

$manifesto = [
    'etichetta' => 'Manifesto · ' . $sito['anno'],
    'titolo'    => 'Un titolo forte per il manifesto, in una riga o due',
    'lead'      => 'Una frase di apertura che riassume il senso del manifesto: chi siamo, cosa vogliamo e perché adesso.',
    'paragrafi' => [
        'Questo è il primo paragrafo del manifesto. Qui si presenta il contesto: la situazione di partenza, il problema che si vuole affrontare e le persone a cui ci si rivolge. Sostituisci questo testo con il tuo.',
        'Il secondo paragrafo spiega la visione. Che cosa cambierebbe se le idee di questo manifesto venissero applicate? Meglio frasi brevi e concrete, che si leggono bene anche da telefono.',
        'Il terzo paragrafo introduce i sei punti chiave qui sotto. Ognuno ha una pagina di approfondimento dedicata, con argomenti, dati e proposte.',
    ],
    'citazione' => 'Una frase simbolo del manifesto, da mettere in evidenza.',
    'chiusura'  => 'Un paragrafo finale che chiama all’azione: aderire, condividere, partecipare.',
];

/* I 6 punti chiave. Il numero (1–6) è anche l'indirizzo: punto.php?n=1 */
$punti = [
    1 => [
        'titolo'  => 'Accordi con aziende belliche',
        'sintesi' => 'Quali accordi di ricerca, finanziamento e collaborazione legano l’ateneo all’industria bellica, e cosa chiediamo.',
        'testo'   => [
            'Paragrafo di approfondimento. Spiega il problema in dettaglio, con esempi e riferimenti.',
            'Secondo paragrafo: la proposta concreta. Cosa si chiede, a chi, con quali tempi.',
        ],
        'proposte' => ['Prima proposta concreta', 'Seconda proposta concreta', 'Terza proposta concreta'],
    ],
    2 => [
        'titolo'  => 'Trasparenza degli organi',
        'sintesi' => 'Come vengono prese le decisioni negli organi di governo dell’ateneo e cosa serve perché siano davvero pubbliche e controllabili.',
        'testo'   => [
            'Paragrafo di approfondimento. Spiega il problema in dettaglio, con esempi e riferimenti.',
            'Secondo paragrafo: la proposta concreta. Cosa si chiede, a chi, con quali tempi.',
        ],
        'proposte' => ['Prima proposta concreta', 'Seconda proposta concreta'],
    ],
    3 => [
        'titolo'  => 'Ingerenze di aziende belliche nella didattica',
        'sintesi' => 'Corsi, tesi, borse e attività sponsorizzate: quanto pesa l’industria bellica su ciò che si insegna e si studia.',
        'testo'   => [
            'Paragrafo di approfondimento. Spiega il problema in dettaglio, con esempi e riferimenti.',
            'Secondo paragrafo: la proposta concreta. Cosa si chiede, a chi, con quali tempi.',
        ],
        'proposte' => ['Prima proposta concreta', 'Seconda proposta concreta', 'Terza proposta concreta'],
    ],
    4 => [
        'titolo'  => 'Diritto allo studio',
        'sintesi' => 'Borse, alloggi, mense, tasse e servizi: cosa serve perché studiare non dipenda dalle possibilità economiche di partenza.',
        'testo'   => [
            'Paragrafo di approfondimento. Spiega il problema in dettaglio, con esempi e riferimenti.',
            'Secondo paragrafo: la proposta concreta. Cosa si chiede, a chi, con quali tempi.',
        ],
        'proposte' => ['Prima proposta concreta', 'Seconda proposta concreta'],
    ],
    5 => [
        'titolo'  => 'Modello università-azienda e mancanza di spazi di aggregazione',
        'sintesi' => 'Un ateneo gestito come un’azienda lascia sempre meno spazio a luoghi liberi per incontrarsi, organizzarsi e stare insieme.',
        'testo'   => [
            'Paragrafo di approfondimento. Spiega il problema in dettaglio, con esempi e riferimenti.',
            'Secondo paragrafo: la proposta concreta. Cosa si chiede, a chi, con quali tempi.',
        ],
        'proposte' => ['Prima proposta concreta', 'Seconda proposta concreta', 'Terza proposta concreta'],
    ],
    6 => [
        'titolo'  => 'Precarizzazione e ricercatrici',
        'sintesi' => 'Contratti brevi, assegni e borse a termine: la condizione di chi fa ricerca, e il peso che ricade in particolare sulle ricercatrici.',
        'testo'   => [
            'Paragrafo di approfondimento. Spiega il problema in dettaglio, con esempi e riferimenti.',
            'Secondo paragrafo: la proposta concreta. Cosa si chiede, a chi, con quali tempi.',
        ],
        'proposte' => ['Prima proposta concreta', 'Seconda proposta concreta'],
    ],
];

/* Helper: escape HTML */
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function nn($n) { return str_pad($n, 2, '0', STR_PAD_LEFT); }

/* Immagini: metti le foto in assets/img/ con questi nomi (facoltativo).
   hero.jpg = foto grande in home, banda.jpg = foto della fascia "Partecipa",
   punto-1.jpg ... punto-6.jpg = foto dei punti, <slug>.jpg = foto di un comunicato.
   Se una foto manca, al suo posto compare uno sfondo grafico. */
function img($nome) {
    foreach (['jpg', 'jpeg', 'webp', 'png'] as $ext) {
        if (is_file(__DIR__ . "/../assets/img/$nome.$ext")) return "assets/img/$nome.$ext";
    }
    return null;
}
/* Riquadro immagine: foto se c'è, altrimenti segnaposto grafico con etichetta */
function figura($nome, $etichetta = '', $classe = '') {
    $src = img($nome);
    if ($src) return '<span class="fig ' . $classe . '"><img src="' . e($src) . '" alt="" loading="lazy"></span>';
    return '<span class="fig fig--ph ' . $classe . '" aria-hidden="true"><b>' . e($etichetta) . '</b></span>';
}
