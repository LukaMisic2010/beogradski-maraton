<?php

require_once __DIR__ . '/functions.php';

if (!isset($pageTitle)) {
    $pageTitle = 'Belgrade Marathon Hub';
}

?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Belgrade Marathon Hub - Prijavi se i postani deo Beogradskog maratona.">

    <title><?= e($pageTitle) ?> | Belgrade Marathon</title>

    <script src="<?= e(appUrl('js/theme.js')) ?>"></script>
    <link rel="stylesheet" href="<?= e(appUrl('css/style.css')) ?>">

</head>

<body>

<header class="header">

    <div class="container navbar">

        <a href="<?= e(appUrl('index.php')) ?>" class="logo">
            BELGRADE<span>MARATHON</span>
        </a>

        <nav class="nav-links">

            <a href="<?= e(appUrl('index.php')) ?>"
               class="<?= isActivePage('index.php') ?>">
                Početna
            </a>

            <a href="<?= e(appUrl('trke.php')) ?>"
               class="<?= isActivePage('trke.php') ?>">
                Trke
            </a>

            <a href="<?= e(appUrl('prijava.php')) ?>"
               class="<?= isActivePage('prijava.php') ?>">
                Prijava
            </a>

            <a href="<?= e(appUrl('kontakt.php')) ?>"
               class="<?= isActivePage('kontakt.php') ?>">
                Kontakt
            </a>

        </nav>

        <div class="header-actions">
            <button type="button" class="theme-toggle" data-theme-toggle aria-label="Uključi svetlu temu" aria-pressed="false">☀ Svetla tema</button>
            <a href="<?= e(appUrl('prijava.php#prijavni-formular')) ?>" class="nav-button">
                Prijavi se
            </a>
        </div>

    </div>

</header>

<main>
