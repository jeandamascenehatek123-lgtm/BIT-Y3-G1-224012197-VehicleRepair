<?php use App\Support\{Auth, Csrf}; ?>
<div class="page-head"><h1>Vehicles</h1><a class="btn" href="<?= e(url('vehicle-form')) ?>">New vehicle</a></div>

<form method="get" action="index.php" class="search" role="search">
  <input type="hidden" name="route" value="vehicles">
  <label class="sr-only" for="vehicle-search">Search vehicles</label>
  <input id="vehicle-search" type="search" name="q" value="<?= e($q) ?>" placeholder="Search by plate, model or owner" maxlength="60" autocomplete="off">
  <button class="btn btn-ghost" type="submit">Search</button>
</form>
<p id="search-status" class="muted" role="status" aria-live="polite"></p>

<div class="table-wrap">
<table id="vehicle-table"
       data-api="<?= e(url('api-vehicles')) ?>"
       data-csrf="<?= e(Csrf::token()) ?>"
       data-can-edit="<?= Auth::is('admin', 'mechanic') ? '1' : '0' ?>"
       data-can-delete="<?= Auth::is('admin') ? '1' : '0' ?>"
       data-edit-url="<?= e(url('vehicle-form')) ?>&amp;id="
       data-delete-url="<?= e(url('vehicle-delete')) ?>">
  <thead><tr><th>Plate</th><th>Model</th><th>Year</th><th>Owner</th><th>Actions</th></tr></thead>
  <tbody id="vehicle-body">
  <?php foreach ($vehicles as $v): ?>
    <tr>
      <td><?= e($v['plate_no']) ?></td><td><?= e($v['model']) ?></td><td><?= e($v['year']) ?></td><td><?= e($v['owner']) ?></td>
      <td class="row-actions">
        <?php if (Auth::is('admin', 'mechanic')): ?>
          <a class="btn btn-ghost btn-sm" href="<?= e(url('vehicle-form', ['id' => $v['vehicle_id']])) ?>">Edit</a>
        <?php endif; ?>
        <?php if (Auth::is('admin')) { $route = 'vehicle-delete'; $id = $v['vehicle_id']; $label = $v['plate_no']; require __DIR__ . '/../partials/delete_form.php'; } ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$vehicles): ?><tr><td colspan="5" class="empty">No vehicles match. Try a different search or add a vehicle.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
