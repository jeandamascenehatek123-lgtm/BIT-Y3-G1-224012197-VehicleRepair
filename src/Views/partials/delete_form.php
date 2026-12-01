<?php /** @var string $route @var int $id @var string $label */ ?>
<form method="post" action="<?= e(url($route)) ?>" class="inline js-confirm" data-confirm="Delete <?= e($label) ?>? This cannot be undone.">
  <?= \App\Support\Csrf::field() ?>
  <input type="hidden" name="id" value="<?= (int)$id ?>">
  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
</form>
