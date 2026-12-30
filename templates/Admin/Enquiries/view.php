<?php
/**
 * Admin Enquiry detail & status update view.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Enquiry $enquiry
 */
$this->assign('title', 'Enquiry #' . $enquiry->id);
?>
<div class="card">
  <div class="card-head">
    <h2>Enquiry #<?= h((string)$enquiry->id) ?> — <?= h($enquiry->name) ?></h2>
    <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/enquiries') ?>">← Back to Enquiries</a>
  </div>

  <table class="admin-table" style="margin-bottom:24px;">
    <tbody>
      <tr><th style="width:180px;">Type</th><td><?= $enquiry->kind === 'quick' ? 'Quick Enquiry' : 'Contact Form' ?></td></tr>
      <tr><th>Submitted</th><td><?= h($enquiry->created ? $enquiry->created->format('d M Y, h:i:s A') : '') ?></td></tr>
      <tr><th>Customer Name</th><td><strong><?= h($enquiry->name) ?></strong></td></tr>
      <tr><th>Phone</th><td><a href="tel:<?= h($enquiry->phone) ?>"><?= h($enquiry->phone) ?></a></td></tr>
      <tr><th>Email</th><td><?= $enquiry->email ? '<a href="mailto:' . h($enquiry->email) . '">' . h($enquiry->email) . '</a>' : '—' ?></td></tr>
      <tr><th>Product / Interest</th><td><?= h((string)($enquiry->interest ?: '—')) ?></td></tr>
      <tr><th>Preferred Store</th><td><?= h((string)($enquiry->store ?: '—')) ?></td></tr>
      <tr><th>Message</th><td style="white-space:pre-wrap;"><?= h((string)($enquiry->message ?: '—')) ?></td></tr>
      <tr><th>Email Notification</th><td><?= $enquiry->email_sent ? '<span class="badge badge-green">Delivered to info@panjabigharana.in</span>' : '<span class="badge badge-gray">Not sent / failed</span>' ?></td></tr>
      <tr><th>IP Address</th><td><code><?= h((string)($enquiry->ip_address ?: '—')) ?></code></td></tr>
    </tbody>
  </table>

  <?= $this->Form->create($enquiry, ['class' => 'admin-form']) ?>
    <div class="form-row">
      <?= $this->Form->control('status', [
          'label' => 'Update Status',
          'options' => [
              'new' => 'New',
              'contacted' => 'Contacted',
              'closed' => 'Closed',
          ],
      ]) ?>
    </div>
    <div>
      <button class="btn" type="submit">Update Status</button>
    </div>
  <?= $this->Form->end() ?>
</div>
