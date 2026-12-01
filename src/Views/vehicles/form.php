<section class="card">
  <h1><?= e($title) ?></h1>
  <form method="post" action="<?= e(url('vehicle-save')) ?>" novalidate data-validate>
    <?= App\Support\Csrf::field() ?>
    <input type="hidden" name="vehicle_id" value="<?= (int)($input['vehicle_id'] ?? 0) ?>">
    <label>Owner
      <select name="customer_id" required>
        <option value="">Choose a customer</option>
        <?php foreach ($customers as $c): ?>
          <option value="<?= (int)$c['customer_id'] ?>" <?= (string)$input['customer_id'] === (string)$c['customer_id'] ? 'selected' : '' ?>><?= e($c['full_name']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['customer_id'])): ?><span class="error"><?= e($errors['customer_id']) ?></span><?php endif; ?>
    </label>
    <label>Plate number
      <input name="plate_no" value="<?= e($input['plate_no']) ?>" required maxlength="15" placeholder="RAB 123 A">
      <?php if (isset($errors['plate_no'])): ?><span class="error"><?= e($errors['plate_no']) ?></span><?php endif; ?>
    </label>
    <label>Model
      <input name="model" value="<?= e($input['model']) ?>" required minlength="2" maxlength="60">
      <?php if (isset($errors['model'])): ?><span class="error"><?= e($errors['model']) ?></span><?php endif; ?>
    </label>
    <label>Year
      <input type="number" name="year" value="<?= e($input['year']) ?>" required min="1950" max="<?= (int)date('Y') + 1 ?>">
      <?php if (isset($errors['year'])): ?><span class="error"><?= e($errors['year']) ?></span><?php endif; ?>
    </label>
    <div class="actions"><button class="btn" type="submit">Save vehicle</button>
      <a class="btn btn-ghost" href="<?= e(url('vehicles')) ?>">Cancel</a></div>
  </form>
</section>
