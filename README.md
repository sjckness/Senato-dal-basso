# Senato dal basso

Sito per pubblicare il manifesto: home con il testo, sei pagine di approfondimento sui punti chiave e un blog di comunicati.

## Contenuto del repo

| Cartella | Cos'è |
|---|---|
| `wordpress-theme/` | Tema WordPress. Zippa la cartella e caricala da **Aspetto → Temi → Carica tema**. Alla prima attivazione crea le pagine e i comunicati di esempio. Istruzioni in `wordpress-theme/LEGGIMI.txt`. |
| `sito-php/` | Stesso sito in PHP puro, senza database. I testi stanno in `sito-php/inc/dati.php` e `sito-php/inc/comunicati.php`. |
| `tools/export-static.sh` | Esporta `sito-php/` in HTML statico (cartella `static/`) per un'anteprima senza PHP. |

## I sei punti

1. Accordi con aziende belliche
2. Trasparenza degli organi
3. Ingerenze di aziende belliche nella didattica
4. Diritto allo studio
5. Modello università-azienda e mancanza di spazi di aggregazione
6. Precarizzazione e ricercatrici

## Provare in locale

```bash
# sito PHP
php -S localhost:8000 -t sito-php

# zip del tema WordPress
cd wordpress-theme/.. && zip -r senato-dal-basso.zip wordpress-theme
```

> Per lo zip del tema la cartella dentro lo zip dovrebbe chiamarsi `senato-dal-basso`:
> `cp -r wordpress-theme /tmp/senato-dal-basso && (cd /tmp && zip -r senato-dal-basso.zip senato-dal-basso)`

## Note

- Nessun JavaScript, font Poppins e Roboto ospitati in locale (niente Google Fonts).
- Il logo (`assets/logo.svg`) è un emiciclo originale in rosso `#C8102E`.
