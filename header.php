<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#21182B">
  <title><?= e($pageTitle ?? 'FIND IT') ?> — Campus Lost &amp; Found</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body>
  <header class="site-header">
    <div class="container nav-wrap">
      <a class="brand" href="<?= e(base_url('index.php')) ?>" aria-label="FIND IT home">
        <span class="brand-mark"><span></span></span>
        <span>FIND <strong>IT</strong></span>
      </a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
      <nav id="main-nav" class="main-nav" aria-label="Main navigation">
        <a href="<?= e(base_url('index.php')) ?>">Home</a>
        <a href="<?= e(base_url('report-lost.php')) ?>">Report Lost</a>
        <a href="<?= e(base_url('report-found.php')) ?>">Report Found</a>
        <a href="<?= e(base_url('search.php')) ?>">Search Items</a>
        <?php if (is_logged_in()): ?>
          <a class="nav-action" href="<?= e(base_url('student/dashboard.php')) ?>">Dashboard</a>
        <?php else: ?>
          <a class="nav-action" href="<?= e(base_url('login.php')) ?>">Sign in</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main>
