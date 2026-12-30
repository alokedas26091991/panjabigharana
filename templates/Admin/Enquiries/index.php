<?php
/**
 * Admin Enquiries list with pagination (20 per page), filters, and soft-delete Trash.
 *
 * @var \App\View\AppView $this
 * @var \Cake\ORM\ResultSet<\App\Model\Entity\Enquiry> $enquiries
 * @var string $kindFilter
 * @var string $statusFilter
 * @var string $search
 * @var bool $showTrashed
 * @var int $trashedCount
 */
$this->assign('title', $showTrashed ? 'Enquiries (Trash)' : 'Enquiries');
?>
<div class="card">
  <div class="card-head">
    <h2><?= $showTrashed ? 'Deleted Enquiries (Trash)' : 'Customer Enquiries' ?></h2>
    <div class="actions-cell">
      <?php if ($showTrashed) : ?>
      <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/enquiries') ?>">← Active Enquiries</a>
      <?php else : ?>
      <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/enquiries?trashed=1') ?>">Trash (<?= h((string)$trashedCount) ?>)</a>
      <?php endif; ?>
    </div>
  </div>

  <form class="filter-bar" method="get" action="<?= $this->Url->build('/admin/enquiries') ?>">
    <?php if ($showTrashed) : ?>
    <input type="hidden" name="trashed" value="1">
    <?php endif; ?>
    <select name="kind" aria-label="Filter by type">
      <option value="">All Types</option>
      <option value="quick"<?= $kindFilter === 'quick' ? ' selected' : '' ?>>Quick Enquiry</option>
      <option value="contact"<?= $kindFilter === 'contact' ? ' selected' : '' ?>>Contact Form</option>
    </select>
    <select name="status" aria-label="Filter by status">
      <option value="">All Statuses</option>
      <option value="new"<?= $statusFilter === 'new' ? ' selected' : '' ?>>New</option>
      <option value="contacted"<?= $statusFilter === 'contacted' ? ' selected' : '' ?>>Contacted</option>
      <option value="closed"<?= $statusFilter === 'closed' ? ' selected' : '' ?>>Closed</option>
    </select>
    <input type="text" name="q" value="<?= h($search) ?>" placeholder="Search name, phone, email, product…">
    <button class="btn btn-secondary btn-sm" type="submit">Filter</button>
    <?php if ($kindFilter !== '' || $statusFilter !== '' || $search !== '') : ?>
    <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/enquiries' . ($showTrashed ? '?trashed=1' : '')) ?>">Reset</a>
    <?php endif; ?>
  </form>

  <table class="admin-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Date</th>
        <th>Type</th>
        <th>Customer</th>
        <th>Interest / Store</th>
        <th>Email Sent</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($enquiries as $enquiry) : ?>
      <tr>
        <td>#<?= h((string)$enquiry->id) ?></td>
        <td><?= h($enquiry->created ? $enquiry->created->format('d M Y, h:i A') : '') ?></td>
        <td><?= $enquiry->kind === 'quick' ? 'Quick' : 'Contact' ?></td>
        <td>
          <strong><?= h($enquiry->name) ?></strong><br>
          <small><?= h($enquiry->phone) ?><?= $enquiry->email ? ' · ' . h($enquiry->email) : '' ?></small>
        </td>
        <td>
          <?= h((string)($enquiry->interest ?: $enquiry->store ?: '—')) ?>
          <?php if ($enquiry->message) : ?>
          <br><small style="color:#5d534b;"><?= h(\Cake\Utility\Text::truncate($enquiry->message, 55)) ?></small>
          <?php endif; ?>
        </td>
        <td><?= $enquiry->email_sent ? '<span class="badge badge-green">Sent</span>' : '<span class="badge badge-gray">Pending</span>' ?></td>
        <td>
          <?php if ($showTrashed) : ?>
            <span class="badge badge-gray">Deleted</span>
          <?php elseif ($enquiry->status === 'new') : ?>
            <span class="badge badge-gold">New</span>
          <?php elseif ($enquiry->status === 'contacted') : ?>
            <span class="badge badge-green">Contacted</span>
          <?php else : ?>
            <span class="badge badge-gray">Closed</span>
          <?php endif; ?>
        </td>
        <td class="actions-cell">
          <?php if ($showTrashed) : ?>
          <?= $this->Form->postLink(
              'Restore',
              ['action' => 'restore', $enquiry->id],
              ['class' => 'btn btn-secondary btn-sm']
          ) ?>
          <?php else : ?>
          <a class="btn btn-secondary btn-sm" href="<?= $this->Url->build('/admin/enquiries/view/' . $enquiry->id) ?>">View</a>
          <?= $this->Form->postLink(
              'Delete',
              ['action' => 'delete', $enquiry->id],
              [
                  'confirm' => 'Move Enquiry #' . $enquiry->id . ' to Trash?',
                  'class' => 'btn btn-danger btn-sm',
              ]
          ) ?>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (count($enquiries) === 0) : ?>
      <tr>
        <td colspan="8" style="text-align:center; color:var(--pg-muted); padding:24px;">No enquiries found.</td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <?php if ($this->Paginator->hasPage(2)) : ?>
  <nav class="pagination-bar" aria-label="Enquiries pagination">
    <div class="pagination-info">
      <?= $this->Paginator->counter('Showing {{start}}–{{end}} of {{count}} enquiries (Page {{page}} of {{pages}})') ?>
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
      <?= $this->Paginator->counter('Showing {{count}} enquiry(s)') ?>
    </div>
  </div>
  <?php endif; ?>
</div>
