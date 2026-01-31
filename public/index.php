<?php
require_once __DIR__ . "/../includes/header.php";

// Get all vehicles
$sql = "SELECT * FROM vehicles ORDER BY id DESC";
$result = $conn->query($sql);
?>

<h2>🚗 Available Vehicles</h2>

<?php if (isset($_GET['msg'])): ?>
    <div class="message success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php endif; ?>

<div class="vehicle-grid">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="vehicle-card">
            <div class="vehicle-icon">
                <?php
                // Show icon based on type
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
                <?php elseif ($row['available'] && !isset($_SESSION['user_id'])): ?>
                    <a href="login.php" class="btn btn-success">Login to Book</a>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php 
$conn->close();
require_once __DIR__ . "/../includes/footer.php"; 
?>
