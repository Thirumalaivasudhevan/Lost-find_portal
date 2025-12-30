<?php
$file = 'data.json';
$id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;

if ($id && $action) {
    $data = json_decode(file_get_contents($file), true);

    // Find item and update
    foreach ($data as $key => $item) {
        if ($item['id'] == $id) {
            if ($action === 'resolve') {
                $data[$key]['status'] = 'Resolved';
            } elseif ($action === 'delete') {
                array_splice($data, $key, 1); // Remove item
            }
            break;
        }
    }

    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

// Redirect back to admin
header("Location: admin.php");
exit();
?>