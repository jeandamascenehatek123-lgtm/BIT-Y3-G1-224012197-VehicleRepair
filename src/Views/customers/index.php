<?php use App\Support\Auth; ?>
<div class="page-head"><h1>Customers</h1><a class="btn" href="<?= e(url('customer-form')) ?>">New customer</a></div>
<div class="table-wrap">
<table>
  <thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($customers as $c): ?>
    <tr>
      <td><?= e($c['full_name']) ?></td><td><?= e($c['phone']) ?></td><td><?= e($c['email']) ?></td>
      <td class="row-actions">
        <a class="btn btn-ghost btn-sm" href="<?= e(url('customer-form', ['id' => $c['customer_id']])) ?>">Edit</a>
        <?php if (Auth::is('admin')) { $route = 'customer-delete'; $id = $c['customer_id']; $label = $c['full_name']; require __DIR__ . '/../partials/delete_form.php'; } ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$customers): ?><tr><td colspan="4" class="empty">No customers yet. Add the first one.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
