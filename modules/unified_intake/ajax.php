<?php
require_once('../../includes/config.php');

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'check_client') {
    $email = mysqli_real_escape_string($db, $_GET['email'] ?? '');
    $result = mysqli_query($db, "SELECT client_id, client_name FROM clients WHERE client_email = '$email' LIMIT 1");
    $row = $result ? mysqli_fetch_assoc($result) : null;
    echo json_encode(['exists' => (bool)$row, 'client' => $row]);
    exit;
}

if ($action === 'check_serial') {
    $serial = mysqli_real_escape_string($db, $_GET['serial'] ?? '');
    $result = mysqli_query($db, "SELECT asset_id, asset_name FROM assets WHERE asset_serial = '$serial' LIMIT 1");
    $row = $result ? mysqli_fetch_assoc($result) : null;
    echo json_encode(['exists' => (bool)$row, 'asset' => $row]);
    exit;
}

echo json_encode(['error' => 'Invalid action']);
