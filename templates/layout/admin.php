<?php
/**
 * Admin Panel layout.
 *
 * @var \App\View\AppView $this
 * @var array<string, mixed>|null $adminUser
 */
$controller = $this->request->getParam('controller');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= h($this->fetch('title') ?: 'Admin Panel') ?> | Punjabi Gharana</title>
  <link rel="shortcut icon" href="<?= $this->Url->build('/assets/images/favicon-panjabi-gharana.png') ?>" type="image/x-icon">
  <link rel="stylesheet" href="<?= $this->Url->build('/assets/css/admin.css') ?>">
</head>
<body>
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div class="admin-brand">
        <img src="<?= $this->Url->build('/assets/images/logo.svg') ?>" alt="Punjabi Gharana">
        <span>Admin Panel</span>
      </div>
      <nav class="admin-nav" aria-label="Admin navigation">
        <a href="<?= $this->Url->build('/admin') ?>" class="<?= $controller === 'Dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="<?= $this->Url->build('/admin/categories') ?>" class="<?= $controller === 'Categories' ? 'active' : '' ?>">Categories</a>
        <a href="<?= $this->Url->build('/admin/products') ?>" class="<?= $controller === 'Products' ? 'active' : '' ?>">Products</a>
        <a href="<?= $this->Url->build('/admin/enquiries') ?>" class="<?= $controller === 'Enquiries' ? 'active' : '' ?>">Enquiries</a>
        <a href="<?= $this->Url->build('/admin/account') ?>" class="<?= $controller === 'Auth' ? 'active' : '' ?>">Account Settings</a>
      </nav>
      <div class="admin-sidebar-foot">
        <a href="<?= $this->Url->build('/') ?>" target="_blank" rel="noopener">View Live Website ↗</a>
        <a href="<?= $this->Url->build('/admin/logout') ?>">Sign Out</a>
      </div>
    </aside>
    <div class="admin-main">
      <header class="admin-topbar">
        <h1><?= h($this->fetch('title') ?: 'Dashboard') ?></h1>
        <div class="admin-user">
          <span>Signed in as <strong><?= h($adminUser['name'] ?? 'Admin') ?></strong></span>
        </div>
      </header>
      <div class="admin-content">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
      </div>
    </div>
  </div>
</body>
</html>
