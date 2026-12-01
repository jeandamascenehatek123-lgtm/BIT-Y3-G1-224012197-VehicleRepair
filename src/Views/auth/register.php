<section class="card narrow">
  <h1>Create account</h1>
  <form method="post" action="<?= e(url('register')) ?>" novalidate data-validate>
    <?= App\Support\Csrf::field() ?>
    <label>Username
      <input name="username" value="<?= e($input['username'] ?? '') ?>" required pattern="[A-Za-z0-9_]{3,30}" title="3-30 letters, digits or underscores" autocomplete="username">
      <?php if (isset($errors['username'])): ?><span class="error"><?= e($errors['username']) ?></span><?php endif; ?>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= e($input['email'] ?? '') ?>" required autocomplete="email">
      <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
    </label>
    <label>Password
      <input type="password" name="password" required minlength="8" autocomplete="new-password">
      <?php if (isset($errors['password'])): ?><span class="error"><?= e($errors['password']) ?></span><?php endif; ?>
    </label>
    <label>Confirm password
      <input type="password" name="confirm" required autocomplete="new-password">
      <?php if (isset($errors['confirm'])): ?><span class="error"><?= e($errors['confirm']) ?></span><?php endif; ?>
    </label>
    <button class="btn" type="submit">Create account</button>
  </form>
  <p class="muted">Already registered? <a href="<?= e(url('login')) ?>">Log in</a>.</p>
</section>
