<?php
/**
 * Admin Categories list with soft-delete Trash & Restore support.
 *
 * @var \App\View\AppView $this
 * @var \Cake\ORM\ResultSet<\App\Model\Entity\Category> $categories
 * @var bool $showTrashed
 * @var int $trashedCount
 */
$this->assign('title', $showTrashed ? 'Categories (Trash)' : 'Categories');
?>
<div class="card">
  <div class="card-head">
    <h2><?= $showTrashed ? 'Deleted Categories (Trash)' : 'All Categories' ?></h2>
    <div class="actions-cell">
      <?php if ($showTrashed) : ?>
      <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/categories') ?>">← Active Categories</a>
      <?php else : ?>
      <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/categories?trashed=1') ?>">Trash (<?= h((string)$trashedCount) ?>)</a>
      <a class="btn" href="<?= $this->Url->build('/admin/categories/add') ?>">+ Add Category</a>
      <?php endif; ?>
    </div>
  </div>
  <table class="admin-table">
    <thead>
      <tr>
        <th>Order</th>
        <th>Name</th>
        <th>Bangla</th>
        <th>Slug</th>
        <th>Products</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $category) : ?>
      <tr>
        <td><?= h((string)$category->sort_order) ?></td>
        <td><strong><?= h($category->name) ?></strong></td>
        <td><?= h((string)$category->bangla_name) ?></td>
        <td><a href="<?= $this->Url->build('/' . $category->slug) ?>" target="_blank" rel="noopener">/<?= h($category->slug) ?></a></td>
        <td><a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'index', '?' => ['category_id' => $category->id]]) ?>"><?= count($category->products) ?> items</a></td>
        <td>
          <?php if ($showTrashed) : ?>
            <span class="badge badge-gray">Deleted</span>
          <?php else : ?>
            <?= $category->is_active ? '<span class="badge badge-green">Active</span>' : '<span class="badge badge-gray">Hidden</span>' ?>
          <?php endif; ?>
        </td>
        <td class="actions-cell">
          <?php if ($showTrashed) : ?>
          <?= $this->Form->postLink(
              'Restore',
              ['action' => 'restore', $category->id],
              ['class' => 'btn btn-secondary btn-sm']
          ) ?>
          <?php else : ?>
          <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/categories/edit/' . $category->id) ?>">Edit</a>
          <?= $this->Form->postLink(
              'Delete',
              ['action' => 'delete', $category->id],
              [
                  'confirm' => 'Move "' . $category->name . '" and its products to Trash?',
                  'class' => 'btn btn-danger btn-sm',
              ]
          ) ?>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (count($categories) === 0) : ?>
      <tr>
        <td colspan="7" style="text-align:center; color:var(--pg-muted); padding:24px;">No categories found.</td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
