<section class="card">
  <h1><?= e($title) ?></h1>
  <form method="post" action="<?= e(url('customer-save')) ?>" novalidate data-validate>
    <?= App\Support\Csrf::field() ?>
    <input type="hidden" name="customer_id" value="<?= (int)($input['customer_id'] ?? 0) ?>">
    <label>Full name
      <input name="full_name" value="<?= e($input['full_name']) ?>" required minlength="2" maxlength="100">
      <?php if (isset($errors['full_name'])): ?><span class="error"><?= e($errors['full_name']) ?></span><?php endif; ?>
    </label>
    <label>Phone
      <input name="phone" value="<?= e($input['phone']) ?>" required pattern="\+?[0-9 ]{7,15}" title="Example: +250788123456">
      <?php if (isset($errors['phone'])): ?><span class="error"><?= e($errors['phone']) ?></span><?php endif; ?>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= e($input['email']) ?>" required maxlength="120">
      <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
    </label>
    <div class="actions"><button class="btn" type="submit">Save customer</button>
      <a class="btn btn-ghost" href="<?= e(url('dashboard')) ?>">Cancel</a></div>
  </form>
</section>
