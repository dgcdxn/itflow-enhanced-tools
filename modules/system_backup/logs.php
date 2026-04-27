<?php
require_once('../../includes/config.php');
require_once('../../includes/functions.php');
require_once('functions.php');

$page_title = "Istoric Backupuri";
require_once('../../includes/header.php');

$logs = array_reverse(getBackupLogs());
?>

<div class="container mt-4">
    <h2>Istoric backupuri</h2>

    <?php if (empty($logs)): ?>
        <div class="alert alert-secondary">Nu exista rulări inregistrate.</div>
    <?php else: ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Regula</th>
                    <th>Fisier</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Mesaj</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= htmlspecialchars($log['timestamp']); ?></td>
                        <td><?= htmlspecialchars($log['rule']); ?></td>
                        <td><?= htmlspecialchars($log['file']); ?></td>
                        <td><?= htmlspecialchars($log['email']); ?></td>
                        <td><?= htmlspecialchars($log['status']); ?></td>
                        <td><?= htmlspecialchars($log['error']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once('../../includes/footer.php'); ?>
