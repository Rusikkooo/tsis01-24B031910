<?php
// Expects $page (index, education, projects, contact) from the page that includes it.
require_once __DIR__ . '/lang.php';
$pages = ['index', 'education', 'projects', 'contact'];
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= t("title.$page") ?> — <?= t('name') ?></title>
  <meta name="description" content="<?= t('meta.desc') ?>">
  <link rel="icon" href="data:,">
  <link rel="stylesheet" href="assets/css/style.css">
  <script>
    // Set the theme before the page paints, so there is no white flash in dark mode.
    try {
      var saved = localStorage.getItem('theme');
      document.documentElement.dataset.theme = saved || 'light'; // light is the main look, like the template
    } catch (e) {}
  </script>
</head>
<body class="page-<?= $page ?>">
  <a class="skip" href="#main"><?= t('skip') ?></a>
  <header class="top">
    <a class="brand" href="<?= url('index.php') ?>">
      <img src="assets/img/avatar.jpg" width="40" height="40" alt="<?= t('name') ?>">
      <span><?= t('name') ?></span>
    </a>

    <nav id="nav" class="nav" aria-label="<?= t('nav.label') ?>">
      <?php foreach ($pages as $p): ?>
        <a href="<?= url("$p.php") ?>"<?= $p === $page ? ' aria-current="page"' : '' ?>><?= t("nav.$p") ?></a>
      <?php endforeach; ?>
    </nav>

    <form class="langs" method="get" aria-label="<?= t('lang.label') ?>">
      <svg class="globe" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/></svg>
      <?php foreach (LANGS as $l): ?>
        <button name="lang" value="<?= $l ?>" data-testid="lang-<?= $l ?>" aria-pressed="<?= $l === $lang ? 'true' : 'false' ?>"><?= strtoupper($l) ?></button>
      <?php endforeach; ?>
    </form>

    <button type="button" class="theme" id="theme" aria-label="<?= t('theme.label') ?>">
      <span aria-hidden="true" class="sun">☀</span><span aria-hidden="true" class="moon">☾</span>
    </button>

    <button type="button" class="menu" data-testid="menu" aria-controls="nav" aria-expanded="false" aria-label="<?= t('menu') ?>">
      <span aria-hidden="true"></span>
    </button>
  </header>
  <main id="main">
