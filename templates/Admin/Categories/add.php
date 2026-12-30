<?php
/**
 * Admin Add Category.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Category $category
 */
$this->assign('title', 'Add Category');
?>
<div class="card">
  <div class="card-head">
    <h2>Add Category</h2>
    <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/categories') ?>">← Back to Categories</a>
  </div>
  <?= $this->Form->create($category, ['type' => 'file', 'class' => 'admin-form']) ?>
    <div class="form-row">
      <?= $this->Form->control('name', ['label' => 'Category Name', 'required' => true, 'placeholder' => 'e.g. Jamdani Varieties']) ?>
    </div>
    <div class="form-row">
      <?= $this->Form->control('slug', ['label' => 'URL Slug (optional)', 'required' => false, 'placeholder' => 'auto-generated if left blank']) ?>
    </div>
    <div class="form-row">
      <?= $this->Form->control('bangla_name', ['label' => 'Bangla Subtitle (optional)', 'placeholder' => 'e.g. জামদানি']) ?>
    </div>
    <div class="form-row">
      <label for="banner-file">Banner Image (optional, JPG/PNG/WEBP)</label>
      <input id="banner-file" name="banner_file" type="file" accept="image/jpeg,image/png,image/webp">
      <small>Leave empty to use default banner styling.</small>
    </div>
    <div class="form-row">
      <?= $this->Form->control('description', ['label' => 'Description', 'type' => 'textarea', 'rows' => 3]) ?>
    </div>
    <div class="form-row">
      <?= $this->Form->control('sort_order', ['label' => 'Display Order', 'type' => 'number', 'default' => 0]) ?>
    </div>
    <div class="checkbox-row">
      <?= $this->Form->checkbox('is_active', ['id' => 'is-active', 'checked' => true]) ?>
      <label for="is-active">Active (visible on website)</label>
    </div>
    <div>
      <button class="btn" type="submit">Save Category</button>
    </div>
  <?= $this->Form->end() ?>
</div>
