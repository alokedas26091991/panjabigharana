<?php
/**
 * Admin Edit Product.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 * @var array<int, string> $categories
 */
$this->assign('title', 'Edit Product');
?>
<div class="card">
  <div class="card-head">
    <h2>Edit Product: <?= h($product->name) ?></h2>
    <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/products') ?>">← Back to Products</a>
  </div>
  <?= $this->Form->create($product, ['type' => 'file', 'class' => 'admin-form']) ?>
    <div class="form-row">
      <?= $this->Form->control('category_id', ['label' => 'Category', 'options' => $categories, 'required' => true]) ?>
    </div>
    <div class="form-row">
      <?= $this->Form->control('name', ['label' => 'Product Name', 'required' => true]) ?>
    </div>
    <div class="form-row">
      <?= $this->Form->control('description', ['label' => 'Product Description', 'type' => 'textarea', 'rows' => 4]) ?>
    </div>
    <div class="form-row">
      <label for="image-file">Replace Product Image (optional, JPG/PNG/WEBP, max 5 MB)</label>
      <div class="preview-box" style="margin-bottom:8px;">
        <img id="image-preview" src="<?= $this->Url->build('/' . $product->image) ?>" alt="<?= h($product->name) ?>">
        <div>
          <strong>Current Image</strong><br>
          <small><code><?= h($product->image) ?></code></small>
        </div>
      </div>
      <input id="image-file" name="image_file" type="file" accept="image/jpeg,image/png,image/webp">
    </div>
    <div class="form-row">
      <?= $this->Form->control('sort_order', ['label' => 'Display Order', 'type' => 'number']) ?>
    </div>
    <div class="checkbox-row">
      <?= $this->Form->checkbox('is_featured', ['id' => 'is-featured']) ?>
      <label for="is-featured">Featured on Home Page ("Our Products" section)</label>
    </div>
    <div class="checkbox-row">
      <?= $this->Form->checkbox('is_active', ['id' => 'is-active']) ?>
      <label for="is-active">Active (visible on website)</label>
    </div>
    <div>
      <button class="btn" type="submit">Update Product</button>
    </div>
  <?= $this->Form->end() ?>
</div>
<script>
document.getElementById('image-file')?.addEventListener('change', function (e) {
  const file = e.target.files?.[0];
  if (!file) return;
  document.getElementById('image-preview').src = URL.createObjectURL(file);
});
</script>
