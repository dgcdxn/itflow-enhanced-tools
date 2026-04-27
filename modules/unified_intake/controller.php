<?php
require_once('../../includes/config.php');
require_once('../../includes/functions.php');
require_once('functions.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$client_id = !empty($_POST['client_id'])
    ? (int) $_POST['client_id']
    : createClient($_POST);

$asset_id = !empty($_POST['asset_name'])
    ? createAsset($_POST, $client_id)
    : null;

$ticket_id = createTicket($_POST, $client_id, $asset_id);

header("Location: ../../tickets/view_ticket.php?ticket_id={$ticket_id}");
exit;
