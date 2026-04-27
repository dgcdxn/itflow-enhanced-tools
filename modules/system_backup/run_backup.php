<?php
require_once('functions.php');

$filename = 'backup_' . date('Y-m-d_H-i-s') . '.zip';
$status = createBackupArchive($filename);

if ($status) {
    header('Location: backup.php?success=1');
    exit;
}

header('Location: backup.php?error=1');
exit;
