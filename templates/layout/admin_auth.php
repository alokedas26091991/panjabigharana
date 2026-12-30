<?php
/**
 * Admin authentication layout.
 *
 * @var \App\View\AppView $this
 */
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Sign In | Punjabi Gharana</title>
  <link rel="shortcut icon" href="<?= $this->Url->build('/assets/images/favicon-panjabi-gharana.png') ?>" type="image/x-icon">
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/admin.css') ?>">
</head>
<body>
  <main class="auth-wrap">
    <?= $this->fetch('content') ?>
  </main>
</body>
</html>
