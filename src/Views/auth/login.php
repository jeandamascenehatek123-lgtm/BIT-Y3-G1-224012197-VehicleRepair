<section class="card narrow">
  <h1>Log in</h1>
  <?php if (!empty($errors['login'])): ?><p class="error" role="alert"><?= e($errors['login']) ?></p><?php endif; ?>
  <form method="post" action="<?= e(url('login')) ?>" novalidate data-validate>
    <?= App\Support\Csrf::field() ?>
    <label>Username
      <input name="username" value="<?= e($input['username'] ?? '') ?>" required autocomplete="username" autofocus>
    </label>
    <label>Password
      <input type="password" name="password" required autocomplete="current-password">
    </label>
    <button class="btn" type="submit">Log in</button>
  </form>
  <p class="muted">No account yet? <a href="<?= e(url('register')) ?>">Create one</a>.</p>
</section>
