<?php include 'views/partials/header.php'; ?>
<h2>Edit Profile</h2>
<form method='post' action='profile.php'>
<input type='hidden' name='id' value='<?= htmlspecialchars($user['id']) ?>'>
<?php include 'views/profile/partials/form-fields.php'; ?>
<button class='btn btn-primary'>Save</button>
<a href='profile.php?id=<?= $user['id'] ?>' class='btn btn-secondary'>Cancel</a>
</form>
<?php include 'views/partials/footer.php'; ?>