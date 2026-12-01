<?php use App\Support\Auth; ?>
<div class="page-head"><h1>Repair jobs</h1>
  <a class="btn" href="<?= e(url('job-form')) ?>"><?= Auth::is('customer') ? 'Book a repair' : 'Log a job' ?></a></div>

<form method="get" action="index.php" class="search">
  <input type="hidden" name="route" value="jobs">
  <label class="sr-only" for="status">Filter by status</label>
  <select id="status" name="status" onchange="this.form.submit()">
    <option value="">All statuses</option>
    <?php foreach (App\Models\RepairJob::STATUSES as $s): ?>
      <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e(str_replace('_', ' ', $s)) ?></option>
    <?php endforeach; ?>
  </select>
  <noscript><button class="btn btn-ghost" type="submit">Filter</button></noscript>
</form>

<div class="table-wrap">
<table>
  <thead><tr><th>#</th><th>Vehicle</th><th>Description</th><th>Mechanic</th><th>Cost (RWF)</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($jobs as $j): ?>
    <tr>
      <td><?= (int)$j['job_id'] ?></td>
      <td><?= e($j['plate_no']) ?><br><small class="muted"><?= e($j['model']) ?></small></td>
      <td><?= e($j['description']) ?></td>
      <td><?= $j['mechanic'] ? e($j['mechanic']) : '<span class="muted">Unassigned</span>' ?></td>
      <td><?= e(number_format((float)$j['cost'], 0)) ?></td>
      <td><span class="badge badge-<?= e($j['status']) ?>"><?= e(str_replace('_', ' ', $j['status'])) ?></span></td>
      <td class="row-actions">
        <?php if (Auth::is('admin', 'mechanic')): ?>
          <a class="btn btn-ghost btn-sm" href="<?= e(url('job-form', ['id' => $j['job_id']])) ?>">Edit</a>
        <?php endif; ?>
        <?php if (Auth::is('admin')) { $route = 'job-delete'; $id = $j['job_id']; $label = 'job #' . $j['job_id']; require __DIR__ . '/../partials/delete_form.php'; } ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$jobs): ?><tr><td colspan="7" class="empty">No repair jobs here yet.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
