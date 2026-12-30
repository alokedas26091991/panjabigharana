<?php
/**
 * Default layout matching the Punjabi Gharana static site shell.
 *
 * @var \App\View\AppView $this
 * @var string $pageTitle
 * @var string|null $currentPage
 * @var string|null $currentSlug
 * @var array<string, array<string, mixed>> $collections
 * @var array<int, array<string, string>> $storeLinks
 */
$base = $this->Url->build('/');
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= h($pageTitle ?? 'Punjabi Gharana | Singur, Aarambag & Tamluk') ?></title>
  <link rel="shortcut icon" href="<?= $this->Url->build('/assets/images/favicon-panjabi-gharana.png') ?>" type="image/x-icon">
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/vendor/aos.css') ?>">
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/topbar.css') ?>">
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/header.css') ?>">
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/finish.css') ?>">
  <?= $this->fetch('heroCss') ?>
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/vendor/bootstrap-containers.css') ?>">
  <?= $this->fetch('storyCss') ?>
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/collection.css') ?>">
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/editorial.css') ?>">
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/connect.css') ?>">
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/motion.css') ?>">
  <?= $this->fetch('pageHead') ?>
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/bengal.css?v=alpana2') ?>">
</head>

<body id="top">
  <div class="intro" aria-hidden="true"><img src="<?= $this->Url->build('/assets/images/logo.svg') ?>" alt="" fetchpriority="high"></div>
  <?= $this->element('header') ?>
  <main>
    <?= $this->fetch('content') ?>
  </main>
  <?= $this->element('footer') ?>
  <?= $this->fetch('welcomeDialog') ?>
  <script src="<?= $this->Url->build('/assets/menu.js') ?>"></script>
  <script src="<?= $this->Url->build('/assets/vendor/aos.js') ?>"></script>
  <script src="<?= $this->Url->build('/assets/vendor/wow.min.js') ?>"></script>
  <script src="<?= $this->Url->build('/assets/finish.js') ?>"></script>
  <?= $this->fetch('pageScripts') ?>
  <nav class="float-links" aria-label="Call or chat">
    <a href="tel:+919836116907" aria-label="Book Now by phone"><svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M4 3h4l2 5-2.6 2.4a16 16 0 0 0 6.2 6.2L16 14l5 2v4a2 2 0 0 1-2.2 2A19 19 0 0 1 2 5.2 2 2 0 0 1 4 3Z" />
      </svg>Book Now</a>
    <a href="https://wa.me/919836116907?text=Hello%20Punjabi%20Gharana%2C%20I%20would%20like%20to%20enquire%20about%20your%20collection."
      target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M3.6 17.3a10 10 0 1 1 3.2 3.2L2 22Z" />
        <path fill="currentColor" stroke="none"
          d="M8.3 6.5c-2.3 1-1.8 3.9.8 7 3 3.5 7.9 5.2 8.7 1.2l-3-1.6-1.4 1.4a10 10 0 0 1-3.9-3.7l1.3-1.4-1.3-3Z" />
      </svg>WhatsApp</a>
  </nav>
  <script src="<?= $this->Url->build('/assets/connect.js') ?>"></script>
  <script src="<?= $this->Url->build('/assets/motion.js' . (($currentPage ?? '') === 'contact' ? '?v=map2' : '')) ?>"></script>
</body>

</html>
