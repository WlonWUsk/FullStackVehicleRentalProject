<?php
require_once __DIR__ . "/../includes/header.php";

$vehicles = [];
$searched = false;

if (isset($_GET['search'])) {
    $searched = true;
    $keyword = trim($_GET['keyword'] ?? '');
    $type = trim($_GET['type'] ?? '');
    $max_price = floatval($_GET['max_price'] ?? 0);
    
    // Build search query
    $sql = "SELECT * FROM vehicles WHERE 1=1";
    $params = [];
    $types = "";
    
    if (!empty($keyword)) {
        $sql .= " AND (name LIKE ? OR brand LIKE ?)";
        $keyword_param = "%$keyword%";
        $params[] = $keyword_param;
        $params[] = $keyword_param;
        $types .= "ss";
    }
    
    if (!empty($type)) {
        $sql .= " AND type = ?";
        $params[] = $type;
        $types .= "s";
    }
    
    if ($max_price > 0) {
        $sql .= " AND rent_price <= ?";
        $params[] = $max_price;
        $types .= "d";
    }
    
    $stmt = $conn->prepare($sql);
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $vehicles[] = $row;
    }
    $stmt->close();
}
?>

<h2>🔍 Search Vehicles</h2>

<div class="card">
    <form method="GET" class="search-form">
        <div>
            <label>Keyword</label>
            <input type="text" name="keyword" placeholder="Name or brand..." value="<?php echo htmlspecialchars($_GET['keyword'] ?? ''); ?>">
        </div>
        
        <div>
            <label>Type</label>
            <select name="type">
                <option value="">All Types</option>
                <option value="Car" <?php echo ($_GET['type'] ?? '') == 'Car' ? 'selected' : ''; ?>>Car</option>
                <option value="SUV" <?php echo ($_GET['type'] ?? '') == 'SUV' ? 'selected' : ''; ?>>SUV</option>
                <option value="Bike" <?php echo ($_GET['type'] ?? '') == 'Bike' ? 'selected' : ''; ?>>Bike</option>
                <option value="Scooter" <?php echo ($_GET['type'] ?? '') == 'Scooter' ? 'selected' : ''; ?>>Scooter</option>
                <option value="Van" <?php echo ($_GET['type'] ?? '') == 'Van' ? 'selected' : ''; ?>>Van</option>
            </select>
        </div>
        
        <div>
            <label>Max Price (Rs.)</label>
            <input type="number" name="max_price" placeholder="e.g., 10000" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
        </div>
        
        <div>
            <label>&nbsp;</label>
            <button type="submit" name="search" class="btn btn-primary">Search</button>
        </div>
    </form>
</div>

<?php if ($searched): ?>
    <h3>Search Results (<?php echo count($vehicles); ?> found)</h3>
    
    <?php if (empty($vehicles)): ?>
        <div class="card">
            <p>No vehicles found matching your search.</p>
        </div>
    <?php else: ?>
        <div class="vehicle-grid">
            <?php foreach ($vehicles as $row): ?>
                <div class="vehicle-card">
                    <div class="vehicle-icon">
                        <?php
                        $icons = ['Car' => '🚗', 'SUV' => '🚙', 'Bike' => '🏍️', 'Scooter' => '🛵', 'Van' => '🚐'];
                        echo isset($icons[$row['type']]) ? $icons[$row['type']] : '🚗';
                        ?>
                    </div>
                    <div class="vehicle-info">
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p><?php echo htmlspecialchars($row['brand']); ?> | <?php echo htmlspecialchars($row['type']); ?></p>
                        <p class="<?php echo $row['available'] ? 'available' : 'unavailable'; ?>">
                            <?php echo $row['available'] ? '✓ Available' : '✗ Not Available'; ?>
                        </p>
                        <div class="vehicle-price">Rs. <?php echo number_format($row['rent_price'], 2); ?>/day</div>
                    </div>
                    <div class="vehicle-actions">
                        <?php if ($row['available'] && isset($_SESSION['user_id'])): ?>
                            <a href="book.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Book</a>
                        <?php elseif ($row['available']): ?>
                            <a href="login.php" class="btn btn-success">Login to Book</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php 
$conn->close();
require_once __DIR__ . "/../includes/footer.php"; 
?>
