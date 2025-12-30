<?php
$data = json_decode(file_get_contents('data.json'), true);
if (!$data)
    $data = [];

// Reverse order to show newest first
$data = array_reverse($data);

// Search & Filter
$search = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';
$type_filter = $_GET['type'] ?? '';

$filtered_data = array_filter($data, function ($item) use ($search, $category_filter, $type_filter) {
    // 1. Status Check (Optional: Don't show resolved? Or show them differently?) 
    // Let's show all but maybe filter resolved if needed. For now show all.

    // 2. Search Text
    if ($search) {
        $term = strtolower($search);
        $in_item = strpos(strtolower($item['item']), $term) !== false;
        $in_desc = strpos(strtolower($item['description']), $term) !== false;
        $in_place = strpos(strtolower($item['place']), $term) !== false;
        if (!($in_item || $in_desc || $in_place))
            return false;
    }

    // 3. Category
    if ($category_filter && $item['category'] !== $category_filter)
        return false;

    // 4. Type
    if ($type_filter && $item['type'] !== $type_filter)
        return false;

    return true;
});
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Items - Lost & Found</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>

<body>
    <div class="container animate-fade">
        <header>
            <h1>📋 Recent Posts</h1>
            <div class="nav-links">
                <a href="index.html" class="btn btn-secondary">🏠 Home</a>
                <a href="list.php" class="btn btn-primary">Refresh List</a>
            </div>
        </header>

        <!-- Search & Filter Section -->
        <div class="card">
            <form method="GET" action="list.php" class="form-grid" style="grid-template-columns: 2fr 1fr 1fr auto;">
                <input type="text" name="search" class="form-control" placeholder="Search items, places..."
                    value="<?php echo htmlspecialchars($search); ?>">

                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    <option value="Documents" <?php if ($category_filter == 'Documents')
                        echo 'selected'; ?>>Documents
                    </option>
                    <option value="Electronics" <?php if ($category_filter == 'Electronics')
                        echo 'selected'; ?>>
                        Electronics</option>
                    <option value="Accessories" <?php if ($category_filter == 'Accessories')
                        echo 'selected'; ?>>
                        Accessories</option>
                    <option value="Clothing" <?php if ($category_filter == 'Clothing')
                        echo 'selected'; ?>>Clothing
                    </option>
                    <option value="Other" <?php if ($category_filter == 'Other')
                        echo 'selected'; ?>>Other</option>
                </select>

                <select name="type" class="form-control">
                    <option value="">All Types</option>
                    <option value="Lost" <?php if ($type_filter == 'Lost')
                        echo 'selected'; ?>>Lost</option>
                    <option value="Found" <?php if ($type_filter == 'Found')
                        echo 'selected'; ?>>Found</option>
                </select>

                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>

        <div class="items-grid">
            <?php if (empty($filtered_data)): ?>
                <div style="grid-column: 1/-1; text-align: center; color: white;">
                    <h3>No items found matching your criteria.</h3>
                </div>
            <?php endif; ?>

            <?php foreach ($filtered_data as $row): ?>
                <div class="item-card type-<?php echo $row['type']; ?>">
                    <span class="status-badge status-<?php echo $row['status']; ?>">
                        <?php echo $row['status']; ?>
                    </span>

                    <div class="item-header">
                        <h3><?php echo htmlspecialchars($row['item']); ?></h3>
                    </div>

                    <div class="item-meta">
                        <span>🏷️ <?php echo htmlspecialchars($row['type']); ?></span>
                        <span>📂 <?php echo htmlspecialchars($row['category']); ?></span>
                        <span>📍 <?php echo htmlspecialchars($row['place']); ?></span>
                    </div>

                    <div class="item-meta" style="color: #4b5563;">
                        <span>📅 <?php echo htmlspecialchars($row['date']); ?></span>
                    </div>

                    <div class="description">
                        <?php echo nl2br(htmlspecialchars($row['description'])); ?>
                    </div>

                    <?php if ($row['status'] !== 'Resolved'): ?>
                        <div class="contact-hint">
                            📞 Contact: <?php echo htmlspecialchars($row['contact']); ?>
                        </div>
                    <?php else: ?>
                        <div style="color: var(--success); font-weight: bold;">
                            ✅ Item Returned / Resolved
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>