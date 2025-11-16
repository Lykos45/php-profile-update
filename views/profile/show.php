<?php include 'views/partials/header.php'; ?>
<h2>User Profile</h2>
<table class='table'>
<tr><th>ID</th><td><?= htmlspecialchars($user['id']) ?></td></tr>
<tr><th>Username</th><td><?= htmlspecialchars($user['username']) ?></td></tr>
<tr><th>Password</th><td><?= htmlspecialchars($user['password']) ?></td></tr>
</table>

<a class='btn btn-warning' href='profile.php?edit&id=<?= $user['id'] ?>'>Edit</a>
<a class='btn btn-danger' href='deactivate.php?id=<?= $user['id'] ?>'>Deactivate</a>
<?php include 'views/partials/footer.php'; ?>