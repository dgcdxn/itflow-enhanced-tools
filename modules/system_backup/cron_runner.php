<?php
require_once('functions.php');

date_default_timezone_set('UTC');

$currentTime = date('H:i');
$currentDayName = strtolower(date('l'));
$currentDayNumber = (int)date('j');

$rules = getBackupRules();

foreach ($rules as $rule) {
    $shouldRun = false;

    if (($rule['frequency'] ?? '') === 'daily' && ($rule['time'] ?? '') === $currentTime) {
        $shouldRun = true;
    }

    if (($rule['frequency'] ?? '') === 'weekly'
        && strtolower($rule['day'] ?? '') === $currentDayName
        && ($rule['time'] ?? '') === $currentTime) {
        $shouldRun = true;
    }

    if (($rule['frequency'] ?? '') === 'monthly'
        && (int)($rule['day'] ?? 0) === $currentDayNumber
        && ($rule['time'] ?? '') === $currentTime) {
        $shouldRun = true;
    }

    if ($shouldRun) {
        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $rule['name'] ?? 'backup_rule');
        $filename = 'auto_' . $safeName . '_' . date('Y-m-d_H-i') . '.zip';

        $success = createBackupArchive($filename);

        if ($success) {
            logBackupRun($rule['name'] ?? 'Unknown', $filename, $rule['email'] ?? '-', 'OK', '');
        } else {
            logBackupRun($rule['name'] ?? 'Unknown', $filename, $rule['email'] ?? '-', 'FAIL', 'Eroare la crearea backupului');
        }
    }
}

cleanupOldBackups();
