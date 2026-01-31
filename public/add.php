<?php
require_once __DIR__ . "/../includes/header.php";

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$error = "";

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
        // Insert vehicle using prepared statement
        $stmt = $conn->prepare("INSERT INTO vehicles (name, type, brand, rent_price, available) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdi", $name, $type, $brand, $rent_price, $available);
        
        if ($stmt->execute()) {
            header("Location: index.php?msg=Vehicle added successfully!");
            exit;
        } else {
            $error = "Failed to add vehicle.";
        }
        $stmt->close();
    }
}
?>

<h2>➕ Add New Vehicle</h2>

<?php if ($error): ?>
    <div class="message error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <form method="POST">
        <label>Vehicle Name</label>
        <input type="text" name="name" required placeholder="e.g., Honda City">
        
        <label>Type</label>
        <select name="type" required>
            <option value="">Select Type</option>
            <option value="Car">Car</option>
            <option value="SUV">SUV</option>
            <option value="Bike">Bike</option>
            <option value="Scooter">Scooter</option>
            <option value="Van">Van</option>
        </select>
        
        <label>Brand</label>
        <input type="text" name="brand" required placeholder="e.g., Honda">
        
        <label>Rent Price (Rs. per day)</label>
        <input type="number" name="rent_price" required min="1" step="0.01" placeholder="5000">
        
        <label>
            <input type="checkbox" name="available" checked> Available for Rent
        </label>
        
        <br><br>
        <button type="submit" class="btn btn-success">Add Vehicle</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php 
$conn->close();
require_once __DIR__ . "/../includes/footer.php"; 
?>
