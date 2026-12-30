<?php
/**
 * Admin Add Product.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 * @var array<int, string> $categories
 */
$this->assign('title', 'Add Product');
?>
<div class="card">
  <div class="card-head">
    <h2>Add Product</h2>
    <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/products') ?>">← Back to Products</a>
  </div>
  <?= $this->Form->create($product, ['type' => 'file', 'class' => 'admin-form']) ?>
    <div class="form-row">
      <?= $this->Form->control('category_id', ['label' => 'Category', 'options' => $categories, 'empty' => '— Select a category —', 'required' => true]) ?>
    </div>
    <div class="form-row">
      <?= $this->Form->control('name', ['label' => 'Product Name', 'required' => true, 'placeholder' => 'e.g. Jamdani Varieties · 05']) ?>
    </div>
    <div class="form-row">
      <?= $this->Form->control('description', ['label' => 'Product Description', 'type' => 'textarea', 'rows' => 4, 'placeholder' => 'Describe fabric, embroidery work, colours, and sizing details…']) ?>
    </div>
    <div class="form-row">
      <label for="image-file">Product Image (JPG, PNG, or WEBP, max 5 MB)</label>
      <input id="image-file" name="image_file" type="file" accept="image/jpeg,image/png,image/webp" required>
      <div class="preview-box" id="preview-wrap" style="display:none; margin-top:8px;">
        <img id="image-preview" alt="Selected product preview">
        <small>New image preview</small>
      </div>
    </div>
    <div class="form-row">
      <?= $this->Form->control('sort_order', ['label' => 'Display Order', 'type' => 'number', 'default' => 0]) ?>
    </div>
    <div class="checkbox-row">
      <?= $this->Form->checkbox('is_featured', ['id' => 'is-featured']) ?>
      <label for="is-featured">Featured on Home Page ("Our Products" section)</label>
    </div>
    <div class="checkbox-row">
      <?= $this->Form->checkbox('is_active', ['id' => 'is-active', 'checked' => true]) ?>
      <label for="is-active">Active (visible on website)</label>
    </div>
    <div>
      <button class="btn" type="submit">Save Product</button>
    </div>
  <?= $this->Form->end() ?>
</div>
<script>
document.getElementById('image-file')?.addEventListener('change', function (e) {
  const file = e.target.files?.[0];
  if (!file) return;
  const wrap = document.getElementById('preview-wrap');
  const img = document.getElementById('image-preview');
  img.src = URL.createObjectURL(file);
  wrap.style.display = 'flex';
});
</script>
