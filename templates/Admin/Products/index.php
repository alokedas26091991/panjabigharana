<?php
/**
 * Admin Products list with pagination (20 per page) and soft-delete Trash & Restore.
 *
 * @var \App\View\AppView $this
 * @var \Cake\ORM\ResultSet<\App\Model\Entity\Product> $products
 * @var array<int, string> $categories
 * @var string|null $categoryFilter
 * @var string $search
 * @var bool $showTrashed
 * @var int $trashedCount
 */
$this->assign('title', $showTrashed ? 'Products (Trash)' : 'Products');
?>
<div class="card">
  <div class="card-head">
    <h2><?= $showTrashed ? 'Deleted Products (Trash)' : 'All Products' ?></h2>
    <div class="actions-cell">
      <?php if ($showTrashed) : ?>
      <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/products') ?>">← Active Products</a>
      <?php else : ?>
      <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/products?trashed=1') ?>">Trash (<?= h((string)$trashedCount) ?>)</a>
      <a class="btn" href="<?= $this->Url->build('/admin/products/add') ?>">+ Add Product</a>
      <?php endif; ?>
    </div>
  </div>

  <form class="filter-bar" method="get" action="<?= $this->Url->build('/admin/products') ?>">
    <?php if ($showTrashed) : ?>
    <input type="hidden" name="trashed" value="1">
    <?php endif; ?>
    <select name="category_id" aria-label="Filter by category">
      <option value="">All Categories</option>
      <?php foreach ($categories as $id => $name) : ?>
      <option value="<?= h((string)$id) ?>"<?= (string)$categoryFilter === (string)$id ? ' selected' : '' ?>><?= h($name) ?></option>
      <?php endforeach; ?>
    </select>
    <input type="text" name="q" value="<?= h($search) ?>" placeholder="Search product name or description…">
    <button class="btn btn-secondary btn-sm" type="submit">Filter</button>
    <?php if ($categoryFilter || $search !== '') : ?>
    <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/products' . ($showTrashed ? '?trashed=1' : '')) ?>">Reset</a>
    <?php endif; ?>
  </form>

  <table class="admin-table">
    <thead>
      <tr>
        <th>Image</th>
        <th>Product Name</th>
        <th>Category</th>
        <th>Description</th>
        <th>Featured</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $product) : ?>
      <tr>
        <td><img class="thumb" src="<?= $this->Url->build('/' . $product->image) ?>" alt="<?= h($product->name) ?>"></td>
        <td><strong><?= h($product->name) ?></strong></td>
        <td><?= h($product->category->name ?? '') ?></td>
        <td style="max-width:260px; color:#5d534b;"><?= h(\Cake\Utility\Text::truncate((string)$product->description, 70)) ?></td>
        <td><?= $product->is_featured ? '<span class="badge badge-gold">Featured</span>' : '—' ?></td>
        <td>
          <?php if ($showTrashed) : ?>
            <span class="badge badge-gray">Deleted</span>
          <?php else : ?>
            <?= $product->is_active ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-gray">Hidden</span>' ?>
          <?php endif; ?>
        </td>
        <td class="actions-cell">
          <?php if ($showTrashed) : ?>
          <?= $this->Form->postLink(
              'Restore',
              ['action' => 'restore', $product->id],
              ['class' => 'btn btn-secondary btn-sm']
          ) ?>
          <?php else : ?>
          <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/products/edit/' . $product->id) ?>">Edit</a>
          <?= $this->Form->postLink(
              'Delete',
              ['action' => 'delete', $product->id],
              [
                  'confirm' => 'Move "' . $product->name . '" to Trash?',
                  'class' => 'btn btn-danger btn-sm',
              ]
          ) ?>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (count($products) === 0) : ?>
      <tr>
        <td colspan="7" style="text-align:center; color:var(--pg-muted); padding:24px;">No products found.</td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <?php if ($this->Paginator->hasPage(2)) : ?>
  <nav class="pagination-bar" aria-label="Products pagination">
    <div class="pagination-info">
      <?= $this->Paginator->counter('Showing {{start}}–{{end}} of {{count}} products (Page {{page}} of {{pages}})') ?>
    </div>
    <ul class="pagination">
      <?= $this->Paginator->first('« First') ?>
      <?= $this->Paginator->prev('‹ Prev') ?>
      <?= $this->Paginator->numbers(['modulus' => 4]) ?>
      <?= $this->Paginator->next('Next ›') ?>
      <?= $this->Paginator->last('Last »') ?>
    </ul>
  </nav>
  <?php else : ?>
  <div class="pagination-bar">
    <div class="pagination-info">
      <?= $this->Paginator->counter('Showing {{count}} product(s)') ?>
    </div>
  </div>
  <?php endif; ?>
</div>
