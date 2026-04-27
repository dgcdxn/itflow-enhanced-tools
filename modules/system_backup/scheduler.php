<?php
require_once('../../includes/config.php');
require_once('../../includes/functions.php');
require_once('functions.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'cleanup_setting') {
        setKeepDays((int)($_POST['keep_days'] ?? 30));
        header('Location: scheduler.php?saved_cleanup=1');
        exit;
    }

    $rule = [
        'name' => trim($_POST['name'] ?? ''),
        'frequency' => trim($_POST['frequency'] ?? ''),
        'day' => trim($_POST['day'] ?? ''),
        'time' => trim($_POST['time'] ?? ''),
        'email' => trim($_POST['email'] ?? '')
    ];

    addBackupRule($rule);
    header('Location: scheduler.php?saved=1');
    exit;
}

$rules = getBackupRules();

$page_title = "Backup Scheduler";
require_once('../../includes/header.php');
?>

<div class="container mt-4">
    <h2>Programare backupuri automate</h2>

    <form method="post" class="border p-3 mb-4">
        <div class="mb-3">
            <label class="form-label">Nume regula</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Frecventa</label>
            <select name="frequency" class="form-control" required>
                <option value="daily">Zilnic</option>
                <option value="weekly">Saptamanal</option>
                <option value="monthly">Lunar</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Zi / Data</label>
            <input type="text" name="day" class="form-control" placeholder="Ex: monday sau 15">
        </div>

        <div class="mb-3">
            <label class="form-label">Ora</label>
            <input type="time" name="time" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email destinatar</label>
            <input type="email" name="email" class="form-control" placeholder="admin@firma.ro">
        </div>

        <button class="btn btn-primary">Adauga regula</button>
    </form>

    <hr>

    <h4>Curatare automata</h4>
    <form method="post" class="mb-4">
        <input type="hidden" name="action" value="cleanup_setting">
        <div class="mb-3">
            <label class="form-label">Pastrare backupuri (zile)</label>
            <input type="number" min="1" name="keep_days" class="form-control" value="<?= getKeepDays(); ?>">
        </div>
        <button class="btn btn-warning">Salveaza setarea</button>
    </form>

    <h4>Reguli existente</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nume</th>
                <th>Frecventa</th>
                <th>Zi / Data</th>
                <th>Ora</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rules as $rule): ?>
                <tr>
                    <td><?= htmlspecialchars($rule['name']); ?></td>
                    <td><?= htmlspecialchars($rule['frequency']); ?></td>
                    <td><?= htmlspecialchars($rule['day']); ?></td>
                    <td><?= htmlspecialchars($rule['time']); ?></td>
                    <td><?= htmlspecialchars($rule['email']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once('../../includes/footer.php'); ?>
