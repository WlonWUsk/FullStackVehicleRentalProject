<?php
require_once __DIR__ . "/../includes/header.php";

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$error = "";
$id = intval($_GET['id'] ?? 0);

// Get vehicle data
$stmt = $conn->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$vehicle = $result->fetch_assoc();
$stmt->close();

if (!$vehicle) {
    header("Location: index.php?msg=Vehicle not found");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $type = trim($_POST["type"]);
    $brand = trim($_POST["brand"]);
    $rent_price = floatval($_POST["rent_price"]);
    $available = isset($_POST["available"]) ? 1 : 0;
    
    // Validation
    if (empty($name) || empty($type) || empty($brand) || $rent_price <= 0) {
        $error = "All fields are required and price must be greater than 0.";
    } else {
        // Update vehicle using prepared statement
        $stmt = $conn->prepare("UPDATE vehicles SET name = ?, type = ?, brand = ?, rent_price = ?, available = ? WHERE id = ?");
        $stmt->bind_param("sssdii", $name, $type, $brand, $rent_price, $available, $id);
        
        if ($stmt->execute()) {
            header("Location: index.php?msg=Vehicle updated successfully!");
            exit;
        } else {
            $error = "Failed to update vehicle.";
        }
        $stmt->close();
    }
}
?>

<h2>✏️ Edit Vehicle</h2>

<?php if ($error): ?>
    <div class="message error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <form method="POST">
        <label>Vehicle Name</label>
        <input type="text" name="name" required value="<?php echo htmlspecialchars($vehicle['name']); ?>">
        
        <label>Type</label>
        <select name="type" required>
            <option value="Car" <?php echo $vehicle['type'] == 'Car' ? 'selected' : ''; ?>>Car</option>
            <option value="SUV" <?php echo $vehicle['type'] == 'SUV' ? 'selected' : ''; ?>>SUV</option>
            <option value="Bike" <?php echo $vehicle['type'] == 'Bike' ? 'selected' : ''; ?>>Bike</option>
            <option value="Scooter" <?php echo $vehicle['type'] == 'Scooter' ? 'selected' : ''; ?>>Scooter</option>
            <option value="Van" <?php echo $vehicle['type'] == 'Van' ? 'selected' : ''; ?>>Van</option>
        </select>
        
        <label>Brand</label>
        <input type="text" name="brand" required value="<?php echo htmlspecialchars($vehicle['brand']); ?>">
        
        <label>Rent Price (Rs. per day)</label>
        <input type="number" name="rent_price" required min="1" step="0.01" value="<?php echo $vehicle['rent_price']; ?>">
        
        <label>
            <input type="checkbox" name="available" <?php echo $vehicle['available'] ? 'checked' : ''; ?>> Available for Rent
        </label>
        
        <br><br>
        <button type="submit" class="btn btn-primary">Update Vehicle</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php 
$conn->close();
require_once __DIR__ . "/../includes/footer.php"; 
?>
