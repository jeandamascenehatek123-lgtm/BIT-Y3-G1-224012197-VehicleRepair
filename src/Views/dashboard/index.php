<h1>Dashboard</h1>
<div class="stats">
  <?php if (App\Support\Auth::is('admin', 'mechanic')): ?>
  <div class="stat"><strong><?= (int)$customers ?></strong> customers</div>
  <?php endif; ?>
  <div class="stat"><strong><?= (int)$vehicles ?></strong> vehicles</div>
  <?php foreach ($statuses as $s => $n): ?>
    <div class="stat"><strong><?= (int)$n ?></strong> <?= e(str_replace('_', ' ', $s)) ?></div>
  <?php endforeach; ?>
</div>
<p class="actions">
  <a class="btn" href="<?= e(url('job-form')) ?>"><?= App\Support\Auth::is('customer') ? 'Book a repair' : 'Log a repair job' ?></a>
  <a class="btn btn-ghost" href="<?= e(url('vehicle-form')) ?>">Add a vehicle</a>
  <a class="btn btn-ghost" href="<?= e(url('customer-form')) ?>">Add a customer</a>
</p>
