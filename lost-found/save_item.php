<?php
// Config
$file = 'data.json';

// Get form data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $item_name = $_POST['item'] ?? '';
    $category = $_POST['category'] ?? '';
    $place = $_POST['place'] ?? '';
    $date = $_POST['date'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $description = $_POST['description'] ?? '';

    // Load existing data
    $current_data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    if (!$current_data) $current_data = [];

    // Create new item
    $new_id = count($current_data) + 1;
    $new_item = [
        'id' => $new_id,
        'type' => $type,
        'item' => $item_name,
        'category' => $category,
        'place' => $place,
        'description' => $description,
        'contact' => $contact,
        'status' => 'Pending',
        'date' => $date,
        'submitted_at' => date('Y-m-d H:i:s')
    ];

    // --- SMART MATCHING LOGIC ---
    $match_found = false;
    $target_type = ($type === 'Lost') ? 'Found' : 'Lost'; // Look for opposite
    
    foreach ($current_data as $existing) {
        // Simple fuzzy matching: Same category AND (Same place OR similar item name)
        // And opposite type (e.g., if I submit LOST, look for FOUND)
        if ($existing['status'] !== 'Resolved' && $existing['type'] === $target_type) {
            if ($existing['category'] === $category) {
                // Check place similarity (rudimentary contains check)
                if (stripos($existing['place'], $place) !== false || stripos($place, $existing['place']) !== false) {
                    $match_found = true;
                    break; 
                }
            }
        }
    }

    // Save
    $current_data[] = $new_item;
    file_put_contents($file, json_encode($current_data, JSON_PRETTY_PRINT));

    // Redirect with message
    $msg = "Item reported successfully!";
    if ($match_found) {
        $msg .= " WARNING: A possible match was found in our system! Please check the list.";
    }

    header("Location: index.html?msg=" . urlencode($msg));
    exit();
}
?>
