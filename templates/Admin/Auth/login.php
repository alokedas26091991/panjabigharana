<?php
/**
 * Admin login view.
 *
 * @var \App\View\AppView $this
 */
?>
<div class="auth-card">
  <img class="logo" src="<?= $this->Url->build('/assets/images/logo.svg') ?>" alt="Punjabi Gharana">
  <h1>Admin Panel</h1>
  <p class="sub">Sign in to manage categories and products.</p>
  <?= $this->Flash->render() ?>
  <?= $this->Form->create(null, ['class' => 'admin-form']) ?>
    <div class="form-row">
      <label for="username">Username</label>
      <input id="username" name="username" type="text" required autofocus autocomplete="username">
    </div>
    <div class="form-row">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required autocomplete="current-password">
    </div>
    <button class="btn" type="submit" style="justify-content:center;">Sign In</button>
  <?= $this->Form->end() ?>
</div>
