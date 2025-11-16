<div class='mb-3'>
<label>Username</label>
<input class='form-control' name='username' value='<?= htmlspecialchars($user['username'] ?? $post['username'] ?? '') ?>'>
<?php if(!empty($errors['username'])): ?><div class='text-danger small'><?= $errors['username'] ?></div><?php endif; ?>
</div>

<div class='mb-3'>
<label>Password</label>
<input class='form-control' name='password' value='<?= htmlspecialchars($user['password'] ?? $post['password'] ?? '') ?>'>
<?php if(!empty($errors['password'])): ?><div class='text-danger small'><?= $errors['password'] ?></div><?php endif; ?>
</div>