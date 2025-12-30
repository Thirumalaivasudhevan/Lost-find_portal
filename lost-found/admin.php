<?php
$data = json_decode(file_get_contents('data.json'), true);
if (!$data)
    $data = [];

// Reverse to show new first
$data = array_reverse($data);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Lost & Found</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        .container {
            max-width: 1400px;
        }
    </style>
</head>

<body>
    <div class="container animate-fade">
        <header>
            <h1>🔐 Admin Dashboard</h1>
            <div class="nav-links">
                <a href="index.html" class="btn btn-secondary">🏠 Home</a>
                <a href="list.php" class="btn btn-secondary">📋 Public List</a>
            </div>
        </header>

        <div class="card">
            <h3>Manage Items</h3>
            <p style="margin-bottom: 1rem; color: #666;">Here you can mark items as resolved or remove spam entries.</p>

            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Status</th>
                            <th>Type</th>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Contact</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $row): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $row['status']; ?>"
                                        style="position: static;">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo $row['type']; ?></td>
                                <td><?php echo htmlspecialchars($row['item']); ?></td>
                                <td><?php echo $row['category']; ?></td>
                                <td><?php echo htmlspecialchars($row['place']); ?></td>
                                <td><?php echo htmlspecialchars($row['contact']); ?></td>
                                <td><?php echo htmlspecialchars($row['date']); ?></td>
                                <td class="admin-actions">
                                    <?php if ($row['status'] === 'Pending'): ?>
                                        <a href="update_status.php?id=<?php echo $row['id']; ?>&action=resolve"
                                            class="btn-resolve" style="text-decoration:none; display:inline-block;">✔
                                            Resolve</a>
                                    <?php endif; ?>
                                    <a href="update_status.php?id=<?php echo $row['id']; ?>&action=delete"
                                        class="btn-delete" style="text-decoration:none; display:inline-block;"
                                        onclick="return confirm('Are you sure you want to delete this item?');">🗑
                                        Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>