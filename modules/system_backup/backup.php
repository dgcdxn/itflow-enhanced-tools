<?php
require_once('../../includes/config.php');
require_once('../../includes/functions.php');
require_once('functions.php');

$page_title = "System Backup";
require_once('../../includes/header.php');

if (isset($_GET['success'])) {
    echo '<div class="container mt-3"><div class="alert alert-success">Backup creat cu succes.</div></div>';
}
?>

<div class="container mt-4">
    <h2>Backup manual</h2>

    <form method="post" action="run_backup.php" class="mb-4">
        <button type="submit" class="btn btn-primary">Creeaza backup</button>
    </form>

    <h4>Backupuri existente</h4>

    <ul class="list-group">
        <?php foreach (listBackups() as $backup): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>
                    <?= htmlspecialchars($backup['name']); ?>
                    <small class="text-muted ms-2"><?= htmlspecialchars($backup['date']); ?></small>
                </span>
                <a class="btn btn-sm btn-success" href="backups/<?= urlencode($backup['name']); ?>">Descarca</a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<?php require_once('../../includes/footer.php'); ?>
