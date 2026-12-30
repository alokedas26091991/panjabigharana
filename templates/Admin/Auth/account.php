<?php
/**
 * Admin Account Settings view (update name, username, and password).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\AdminUser $user
 */
$this->assign('title', 'Account Settings');
?>
<div class="card">
  <div class="card-head">
    <h2>Account Settings</h2>
  </div>
  <?= $this->Form->create($user, ['class' => 'admin-form']) ?>
    <div class="form-row">
      <?= $this->Form->control('name', ['label' => 'Display Name', 'required' => true]) ?>
    </div>
    <div class="form-row">
      <?= $this->Form->control('username', ['label' => 'Username', 'required' => true, 'autocomplete' => 'username']) ?>
    </div>
    <hr style="border:0; border-top:1px solid var(--pg-border); margin:6px 0;">
    <div class="form-row">
      <label for="current-password">Current Password <small>(required to save any changes)</small></label>
      <input id="current-password" name="current_password" type="password" required autocomplete="current-password">
    </div>
    <div class="form-row">
      <label for="new-password">New Password <small>(leave blank to keep current password)</small></label>
      <input id="new-password" name="new_password" type="password" minlength="6" autocomplete="new-password">
    </div>
    <div class="form-row">
      <label for="confirm-password">Confirm New Password</label>
      <input id="confirm-password" name="confirm_password" type="password" minlength="6" autocomplete="new-password">
    </div>
    <div>
      <button class="btn" type="submit">Update Account</button>
    </div>
  <?= $this->Form->end() ?>
</div>
