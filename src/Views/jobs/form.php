<?php $priv = App\Support\Auth::is('admin', 'mechanic'); ?>
<section class="card">
  <h1><?= e($title) ?></h1>
  <form method="post" action="<?= e(url('job-save')) ?>" novalidate data-validate>
    <?= App\Support\Csrf::field() ?>
    <input type="hidden" name="job_id" value="<?= (int)($input['job_id'] ?? 0) ?>">
    <label>Vehicle
      <select name="vehicle_id" required>
        <option value="">Choose a vehicle</option>
        <?php foreach ($vehicles as $v): ?>
          <option value="<?= (int)$v['vehicle_id'] ?>" <?= (string)$input['vehicle_id'] === (string)$v['vehicle_id'] ? 'selected' : '' ?>><?= e($v['plate_no'] . ' - ' . $v['model']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['vehicle_id'])): ?><span class="error"><?= e($errors['vehicle_id']) ?></span><?php endif; ?>
    </label>
    <label>Problem / work description
      <textarea name="description" rows="4" required minlength="5" maxlength="1000"><?= e($input['description']) ?></textarea>
      <?php if (isset($errors['description'])): ?><span class="error"><?= e($errors['description']) ?></span><?php endif; ?>
    </label>
    <?php if ($priv): ?>
    <label>Mechanic
      <select name="mechanic_id">
        <option value="">Unassigned</option>
        <?php foreach ($mechanics as $m): ?>
          <option value="<?= (int)$m['user_id'] ?>" <?= (string)$input['mechanic_id'] === (string)$m['user_id'] ? 'selected' : '' ?>><?= e($m['username']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['mechanic_id'])): ?><span class="error"><?= e($errors['mechanic_id']) ?></span><?php endif; ?>
    </label>
    <label>Cost (RWF)
      <input type="number" name="cost" value="<?= e($input['cost']) ?>" min="0" step="0.01" required>
      <?php if (isset($errors['cost'])): ?><span class="error"><?= e($errors['cost']) ?></span><?php endif; ?>
    </label>
    <label>Status
      <select name="status" required>
        <?php foreach ($statuses as $s): ?>
          <option value="<?= e($s) ?>" <?= $input['status'] === $s ? 'selected' : '' ?>><?= e(str_replace('_', ' ', $s)) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['status'])): ?><span class="error"><?= e($errors['status']) ?></span><?php endif; ?>
    </label>
    <?php endif; ?>
    <div class="actions"><button class="btn" type="submit"><?= $priv ? 'Save job' : 'Book repair' ?></button>
      <a class="btn btn-ghost" href="<?= e(url('jobs')) ?>">Cancel</a></div>
  </form>
</section>
