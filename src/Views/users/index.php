<?php use App\Support\Auth; ?>
<h1>Users</h1>
<div class="table-wrap">
<table>
  <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): $self = (int)$u['user_id'] === Auth::id(); if ($self) continue; ?>
    <tr>
      <td><?= e($u['username']) ?><?= $self ? ' <small class="muted">(you)</small>' : '' ?></td>
      <td><?= e($u['email']) ?></td>
      <td><span class="badge"><?= e($u['role']) ?></span></td>
      <td><?= e($u['created_at']) ?></td>
      <td class="row-actions">
        <a class="btn btn-ghost btn-sm" href="<?= e(url('user-form', ['id' => $u['user_id']])) ?>">Edit</a>
        <?php if (!$self) { $route = 'user-delete'; $id = $u['user_id']; $label = $u['username']; require __DIR__ . '/../partials/delete_form.php'; } ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
