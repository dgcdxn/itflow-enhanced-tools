<?php

function getAllClients() {
    global $db;
    $result = mysqli_query($db, "SELECT client_id, client_name FROM clients ORDER BY client_name ASC");
    if (!$result) {
        return [];
    }
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function createClient($data) {
    global $db;

    $name = mysqli_real_escape_string($db, $data['client_name'] ?? '');
    $email = mysqli_real_escape_string($db, $data['client_email'] ?? '');

    mysqli_query($db, "INSERT INTO clients (client_name, client_email) VALUES ('$name', '$email')");
    return mysqli_insert_id($db);
}

function createAsset($data, $client_id) {
    global $db;

    $name = mysqli_real_escape_string($db, $data['asset_name'] ?? '');
    $serial = mysqli_real_escape_string($db, $data['asset_serial'] ?? '');

    mysqli_query($db, "INSERT INTO assets (asset_client_id, asset_name, asset_serial) VALUES ($client_id, '$name', '$serial')");
    return mysqli_insert_id($db);
}

function createTicket($data, $client_id, $asset_id = null) {
    global $db;

    $subject = mysqli_real_escape_string($db, $data['ticket_subject'] ?? '');
    $description = mysqli_real_escape_string($db, $data['ticket_description'] ?? '');

    $asset_value = $asset_id ? (int)$asset_id : 'NULL';

    mysqli_query(
        $db,
        "INSERT INTO tickets (ticket_client_id, ticket_asset_id, ticket_subject, ticket_details)
         VALUES ($client_id, $asset_value, '$subject', '$description')"
    );

    return mysqli_insert_id($db);
}
