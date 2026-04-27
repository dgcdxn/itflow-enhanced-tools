<?php
require_once('../../includes/config.php');
require_once('../../includes/functions.php');
require_once('functions.php');

$page_title = "Creare Client + Asset + Ticket";
require_once('../../includes/header.php');
?>

<div class="container mt-4">
    <h2>Creare rapida - Client, Asset si Ticket</h2>

    <form action="controller.php" method="post" id="unifiedForm">
        <fieldset class="border p-3 mb-3">
            <legend class="w-auto px-2">Client</legend>

            <div class="mb-3">
                <label class="form-label">Client existent</label>
                <select name="client_id" class="form-control">
                    <option value="">-- Creeaza client nou --</option>
                    <?php foreach (getAllClients() as $client): ?>
                        <option value="<?= (int)$client['client_id']; ?>">
                            <?= htmlspecialchars($client['client_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nume companie</label>
                <input type="text" name="client_name" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="client_email" class="form-control">
            </div>
        </fieldset>

        <fieldset class="border p-3 mb-3">
            <legend class="w-auto px-2">Asset</legend>

            <div class="mb-3">
                <label class="form-label">Nume asset</label>
                <input type="text" name="asset_name" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Serial</label>
                <input type="text" name="asset_serial" class="form-control">
            </div>
        </fieldset>

        <fieldset class="border p-3 mb-3">
            <legend class="w-auto px-2">Ticket</legend>

            <div class="mb-3">
                <label class="form-label">Subiect</label>
                <input type="text" name="ticket_subject" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descriere</label>
                <textarea name="ticket_description" class="form-control" rows="5" required></textarea>
            </div>
        </fieldset>

        <button type="submit" class="btn btn-primary">Creeaza tot</button>
    </form>
</div>

<?php require_once('../../includes/footer.php'); ?>
