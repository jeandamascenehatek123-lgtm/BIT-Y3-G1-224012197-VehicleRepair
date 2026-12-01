<section class="card">
  <h1><?= e($title) ?></h1>
  <form method="post" action="<?= e(url('user-save')) ?>" novalidate data-validate>
    <?= App\Support\Csrf::field() ?>
    <input type="hidden" name="user_id" value="<?= (int)$input['user_id'] ?>">
    <label>Username
      <input name="username" value="<?= e($input['username']) ?>" required pattern="[A-Za-z0-9_]{3,30}" title="3-30 letters, digits or underscores" autocomplete="off">
      <?php if (isset($errors['username'])): ?><span class="error"><?= e($errors['username']) ?></span><?php endif; ?>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= e($input['email']) ?>" required maxlength="120" autocomplete="off">
      <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
    </label>
    <label>Role
      <select name="role" required <?= $isSelf ? 'disabled' : '' ?>>
        <?php foreach ($roles as $r): ?>
          <option value="<?= e($r) ?>" <?= $input['role'] === $r ? 'selected' : '' ?>><?= e($r) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if ($isSelf): ?><small class="muted">You cannot change your own role.</small><?php endif; ?>
      <?php if (isset($errors['role'])): ?><span class="error"><?= e($errors['role']) ?></span><?php endif; ?>
    </label>
    <label>New password <small class="muted">(leave empty to keep the current one)</small>
      <input type="password" name="password" minlength="8" autocomplete="new-password">
      <?php if (isset($errors['password'])): ?><span class="error"><?= e($errors['password']) ?></span><?php endif; ?>
    </label>
    <div class="actions"><button class="btn" type="submit">Save user</button>
      <a class="btn btn-ghost" href="<?= e(url('users')) ?>">Cancel</a></div>
  </form>
</section>
