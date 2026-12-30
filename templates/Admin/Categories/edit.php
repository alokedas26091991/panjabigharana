<?php
/**
 * Admin Edit Category.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Category $category
 */
$this->assign('title', 'Edit Category');
?>
<div class="card">
  <div class="card-head">
    <h2>Edit Category: <?= h($category->name) ?></h2>
    <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/categories') ?>">← Back to Categories</a>
  </div>
  <?= $this->Form->create($category, ['type' => 'file', 'class' => 'admin-form']) ?>
    <div class="form-row">
      <?= $this->Form->control('name', ['label' => 'Category Name', 'required' => true]) ?>
    </div>
    <div class="form-row">
      <?= $this->Form->control('slug', ['label' => 'URL Slug', 'required' => true]) ?>
    </div>
    <div class="form-row">
      <?= $this->Form->control('bangla_name', ['label' => 'Bangla Subtitle (optional)']) ?>
    </div>
    <div class="form-row">
      <label for="banner-file">Upload New Banner Image (optional, JPG/PNG/WEBP)</label>
      <input id="banner-file" name="banner_file" type="file" accept="image/jpeg,image/png,image/webp">
      <small>Current banner key/path: <code><?= h((string)$category->banner) ?></code></small>
    </div>
    <div class="form-row">
      <?= $this->Form->control('description', ['label' => 'Description', 'type' => 'textarea', 'rows' => 3]) ?>
    </div>
    <div class="form-row">
      <?= $this->Form->control('sort_order', ['label' => 'Display Order', 'type' => 'number']) ?>
    </div>
    <div class="checkbox-row">
      <?= $this->Form->checkbox('is_active', ['id' => 'is-active']) ?>
      <label for="is-active">Active (visible on website)</label>
    </div>
    <div>
      <button class="btn" type="submit">Update Category</button>
    </div>
  <?= $this->Form->end() ?>
</div>
