<?php
/* Variabili attese: $titoloPagina, $paginaAttiva ('home' | 'blog' | numero punto) */
$titoloPagina = $titoloPagina ?? $sito['nome'];
$paginaAttiva = $paginaAttiva ?? 'home';
?><!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titoloPagina) ?></title>
<meta name="description" content="<?= e($sito['sottotitolo']) ?>">
<link rel="preload" href="assets/fonts/poppins-latin-600-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/roboto-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/style.css">
<link rel="icon" href="assets/logo.svg" type="image/svg+xml">
</head>
<body id="top">
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="header">
  <div class="wrap header__in">
    <a class="brand" href="index.php" aria-label="<?= e($sito['nome']) ?> — home">
      <img class="brand__logo" src="assets/logo.svg" alt="" width="60" height="60">
      <span class="brand__txt">
        <strong><?= e($sito['nome']) ?></strong>
        <span><?= e($sito['sottotitolo']) ?></span>
      </span>
    </a>

    <input type="checkbox" id="menu" class="menu-toggle" aria-label="Apri menu">
    <label for="menu" class="burger" title="Menu"><span></span></label>

    <nav class="nav" aria-label="Navigazione principale">
      <a href="index.php#manifesto" class="<?= $paginaAttiva === 'home' ? 'is-active' : '' ?>">Il manifesto</a>
      <div class="nav__drop">
        <a href="index.php#punti" class="<?= is_int($paginaAttiva) ? 'is-active' : '' ?>">I sei punti</a>
        <div class="nav__menu">
          <?php foreach ($punti as $k => $q): ?>
            <a href="punto.php?n=<?= $k ?>"><?= e($q['titolo']) ?><i class="chev"></i></a>
          <?php endforeach; ?>
        </div>
      </div>
      <a href="comunicati.php" class="<?= $paginaAttiva === 'blog' ? 'is-active' : '' ?>">Comunicati</a>
      <a href="index.php#aderisci">Aderisci</a>
    </nav>
  </div>
</header>

<main id="contenuto">
