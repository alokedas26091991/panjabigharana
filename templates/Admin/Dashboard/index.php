<?php
/**
 * Admin Dashboard view.
 *
 * @var \App\View\AppView $this
 * @var int $totalCategories
 * @var int $activeCategories
 * @var int $totalProducts
 * @var int $featuredProducts
 * @var \Cake\ORM\ResultSet<\App\Model\Entity\Product> $recentProducts
 */
$this->assign('title', 'Dashboard');
?>
<div class="stats-grid">
  <div class="stat-card">
    <small>Total Categories</small>
    <strong><?= h((string)$totalCategories) ?></strong>
  </div>
  <div class="stat-card">
    <small>Active Categories</small>
    <strong><?= h((string)$activeCategories) ?></strong>
  </div>
  <div class="stat-card">
    <small>Total Products</small>
    <strong><?= h((string)$totalProducts) ?></strong>
  </div>
  <div class="stat-card">
    <small>Featured on Home</small>
    <strong><?= h((string)$featuredProducts) ?></strong>
  </div>
  <div class="stat-card">
    <small>New Enquiries</small>
    <strong><a href="<?= $this->Url->build('/admin/enquiries?status=new') ?>" style="color:inherit;"><?= h((string)$newEnquiries) ?></a></strong>
  </div>
</div>

<div class="card">
  <div class="card-head">
    <h2>Recent Products</h2>
    <div class="actions-cell">
      <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/categories/add') ?>">+ Add Category</a>
      <a class="btn btn-sm" href="<?= $this->Url->build('/admin/products/add') ?>">+ Add Product</a>
    </div>
  </div>
  <table class="admin-table">
    <thead>
      <tr>
        <th>Image</th>
        <th>Product Name</th>
        <th>Category</th>
        <th>Featured</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($recentProducts as $product) : ?>
      <tr>
        <td><img class="thumb" src="<?= $this->Url->build('/' . $product->image) ?>" alt="<?= h($product->name) ?>"></td>
        <td><strong><?= h($product->name) ?></strong></td>
        <td><?= h($product->category->name ?? '') ?></td>
        <td><?= $product->is_featured ? '<span class="badge badge-gold">Featured</span>' : '—' ?></td>
        <td><?= $product->is_active ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-gray">Hidden</span>' ?></td>
        <td class="actions-cell">
          <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/products/edit/' . $product->id) ?>">Edit</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
