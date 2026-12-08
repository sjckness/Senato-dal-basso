#!/usr/bin/env bash
# Esporta il sito PHP in HTML statico (cartella ./static) per un'anteprima senza PHP.
# Uso: ./tools/export-static.sh   (dalla radice del repo)
set -euo pipefail
OUT=static; PORT=8099
rm -rf "$OUT"; mkdir -p "$OUT"; cp -r sito-php/assets "$OUT/"
php -S 127.0.0.1:$PORT -t sito-php >/dev/null 2>&1 & PID=$!; trap 'kill $PID' EXIT; sleep 1
fix='s/punto\.php\?n=([0-9])/punto-\1.html/g; s/comunicato\.php\?id=([a-z0-9-]+)/comunicato-\1.html/g; s/comunicati\.php\?cat=([A-Za-z]+)/comunicati-\L\1.html/g; s/index\.php/index.html/g; s/comunicati\.php/comunicati.html/g'
get(){ curl -s "http://127.0.0.1:$PORT/$1" | sed -E "$fix" > "$OUT/$2"; }
get index.php index.html; get comunicati.php comunicati.html
for n in 1 2 3 4 5 6; do get "punto.php?n=$n" "punto-$n.html"; done
for s in $(php -r 'require "sito-php/inc/dati.php"; require "sito-php/inc/comunicati.php"; foreach($comunicati as $c) echo $c["slug"]," ";'); do get "comunicato.php?id=$s" "comunicato-$s.html"; done
for c in $(php -r 'require "sito-php/inc/dati.php"; require "sito-php/inc/comunicati.php"; echo implode(" ", array_unique(array_column($comunicati,"categoria")));'); do get "comunicati.php?cat=$c" "comunicati-${c,,}.html"; done
echo "Fatto: $OUT/"
