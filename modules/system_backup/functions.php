<?php

function listBackups() {
    $path = __DIR__ . '/backups/';
    if (!is_dir($path)) {
        return [];
    }

    $files = glob($path . '*.zip');
    $backups = [];

    foreach ($files as $file) {
        $backups[] = [
            'name' => basename($file),
            'date' => date('Y-m-d H:i:s', filemtime($file))
        ];
    }

    return array_reverse($backups);
}

function addPathToZip($zip, $path, $baseInZip) {
    if (is_dir($path)) {
        $items = scandir($path);
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            addPathToZip($zip, $path . '/' . $item, $baseInZip . '/' . $item);
        }
        return;
    }

    if (file_exists($path)) {
        $zip->addFile($path, $baseInZip);
    }
}

function createBackupArchive($filename) {
    if (!class_exists('ZipArchive')) {
        return false;
    }

    $backupDir = __DIR__ . '/backups/';
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }

    $zipPath = $backupDir . $filename;
    $zip = new ZipArchive();

    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        return false;
    }

    $dbDump = tempnam(sys_get_temp_dir(), 'itflow_db_') . '.sql';
    $command = sprintf(
        'mysqldump -h%s -u%s -p%s %s > %s',
        escapeshellarg(DB_HOST),
        escapeshellarg(DB_USER),
        escapeshellarg(DB_PASS),
        escapeshellarg(DB_NAME),
        escapeshellarg($dbDump)
    );

    shell_exec($command);

    if (file_exists($dbDump)) {
        $zip->addFile($dbDump, 'database_backup.sql');
    }

    addPathToZip($zip, realpath(__DIR__ . '/../../includes/config.php'), 'includes/config.php');

    $uploadsPath = realpath(__DIR__ . '/../../uploads');
    if ($uploadsPath) {
        addPathToZip($zip, $uploadsPath, 'uploads');
    }

    $zip->close();

    if (file_exists($dbDump)) {
        unlink($dbDump);
    }

    return true;
}

function getRulesFile() {
    return __DIR__ . '/data/rules.json';
}

function getLogsFile() {
    return __DIR__ . '/data/logs.json';
}

function getSettingsFile() {
    return __DIR__ . '/data/settings.json';
}

function ensureDataFiles() {
    $dir = __DIR__ . '/data';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    foreach ([getRulesFile(), getLogsFile(), getSettingsFile()] as $file) {
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }
    }
}

function getBackupRules() {
    ensureDataFiles();
    $content = file_get_contents(getRulesFile());
    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}

function addBackupRule($rule) {
    $rules = getBackupRules();
    $rules[] = $rule;
    file_put_contents(getRulesFile(), json_encode($rules, JSON_PRETTY_PRINT));
}

function getBackupLogs() {
    ensureDataFiles();
    $content = file_get_contents(getLogsFile());
    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}

function logBackupRun($ruleName, $filename, $email, $status = 'OK', $error = '') {
    $logs = getBackupLogs();
    $logs[] = [
        'timestamp' => date('Y-m-d H:i:s'),
        'rule' => $ruleName,
        'file' => $filename,
        'email' => $email,
        'status' => $status,
        'error' => $error
    ];
    file_put_contents(getLogsFile(), json_encode($logs, JSON_PRETTY_PRINT));
}

function getKeepDays() {
    ensureDataFiles();
    $content = file_get_contents(getSettingsFile());
    $data = json_decode($content, true);
    return isset($data['keep_days']) ? (int)$data['keep_days'] : 30;
}

function setKeepDays($days) {
    ensureDataFiles();
    $data = ['keep_days' => max(1, (int)$days)];
    file_put_contents(getSettingsFile(), json_encode($data, JSON_PRETTY_PRINT));
}

function cleanupOldBackups() {
    $keepDays = getKeepDays();
    $backupDir = __DIR__ . '/backups/';
    if (!is_dir($backupDir)) {
        return 0;
    }

    $files = glob($backupDir . '*.zip');
    $deleted = 0;

    foreach ($files as $file) {
        $ageDays = (time() - filemtime($file)) / 86400;
        if ($ageDays > $keepDays) {
            unlink($file);
            $deleted++;
        }
    }

    if ($deleted > 0) {
        logBackupRun('AutoCleanup', '-', '-', 'OK', "Sterse $deleted fisiere mai vechi de $keepDays zile");
    }

    return $deleted;
}
