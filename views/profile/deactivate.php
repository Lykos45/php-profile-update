<?php include 'views/partials/header.php'; ?>
<h2>Confirm Deactivation</h2>
<p>Are you sure you want to deactivate <?= htmlspecialchars($user['username']) ?>?</p>

<form method="post" action="deactivate.php">
<input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
<button class="btn btn-danger">Confirm</button>
<a href="profile.php?id=<?= $user['id'] ?>" class="btn btn-secondary">Cancel</a>
</form>

<?php include 'views/partials/footer.php'; ?>