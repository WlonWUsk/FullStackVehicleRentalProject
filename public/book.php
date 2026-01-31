<?php
require_once __DIR__ . "/../includes/header.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = "";
$id = intval($_GET['id'] ?? 0);

// Get vehicle data
$stmt = $conn->prepare("SELECT * FROM vehicles WHERE id = ? AND available = 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$vehicle = $result->fetch_assoc();
$stmt->close();

if (!$vehicle) {
    header("Location: index.php?msg=Vehicle not available");
    exit;
}

// Handle booking form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $start_date = $_POST["start_date"];
    $end_date = $_POST["end_date"];
    $user_id = $_SESSION['user_id'];
    
    // Validation
    if (empty($start_date) || empty($end_date)) {
        $error = "Please select both dates.";
    } elseif ($start_date >= $end_date) {
        $error = "End date must be after start date.";
    } elseif ($start_date < date('Y-m-d')) {
        $error = "Start date cannot be in the past.";
    } else {
        // Check availability again
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM bookings 
                                WHERE vehicle_id = ? 
                                AND ((start_date <= ? AND end_date >= ?) 
                                OR (start_date <= ? AND end_date >= ?)
                                OR (start_date >= ? AND end_date <= ?))");
        $stmt->bind_param("issssss", $id, $end_date, $start_date, $start_date, $start_date, $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        
        if ($row['count'] > 0) {
            $error = "Vehicle is not available for these dates.";
        } else {
            // Calculate total price
            $days = (strtotime($end_date) - strtotime($start_date)) / 86400;
            $total_price = $days * $vehicle['rent_price'];
            
            // Insert booking
            $stmt = $conn->prepare("INSERT INTO bookings (vehicle_id, user_id, start_date, end_date, total_price) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iissd", $id, $user_id, $start_date, $end_date, $total_price);
            
            if ($stmt->execute()) {
                header("Location: my_bookings.php?msg=Booking successful!");
                exit;
            } else {
                $error = "Failed to create booking.";
            }
            $stmt->close();
        }
    }
}
?>

<h2>📅 Book Vehicle</h2>

<?php if ($error): ?>
    <div class="message error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <h3><?php echo htmlspecialchars($vehicle['name']); ?></h3>
    <p><?php echo htmlspecialchars($vehicle['brand']); ?> | <?php echo htmlspecialchars($vehicle['type']); ?></p>
    <p class="vehicle-price">Rs. <?php echo number_format($vehicle['rent_price'], 2); ?>/day</p>
</div>

<div class="card">
    <h3>Booking Details</h3>
    
    <form method="POST" id="booking-form">
        <label>Start Date</label>
        <input type="date" name="start_date" id="start_date" required min="<?php echo date('Y-m-d'); ?>">
        
        <label>End Date</label>
        <input type="date" name="end_date" id="end_date" required min="<?php echo date('Y-m-d'); ?>">
        
        <!-- Ajax result will show here -->
        <div id="availability-result"></div>
        
        <button type="submit" id="submit-btn" class="btn btn-success" disabled>Confirm Booking</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<!-- Ajax Script for Auto-Check Availability -->
<script>
var vehicleId = <?php echo $id; ?>;
var rentPrice = <?php echo $vehicle['rent_price']; ?>;

var startDate = document.getElementById('start_date');
var endDate = document.getElementById('end_date');
var resultDiv = document.getElementById('availability-result');
var submitBtn = document.getElementById('submit-btn');

// Check when dates change
startDate.addEventListener('change', checkAvailability);
endDate.addEventListener('change', checkAvailability);

function checkAvailability() {
    // Only check if both dates are filled
    if (!startDate.value || !endDate.value) {
        resultDiv.innerHTML = '';
        submitBtn.disabled = true;
        return;
    }
    
    // Validate end date is after start date
    if (startDate.value >= endDate.value) {
        resultDiv.innerHTML = '<div class="unavailable-box">End date must be after start date</div>';
        submitBtn.disabled = true;
        return;
    }
    
    // Show loading message
    resultDiv.innerHTML = '<p>Checking availability...</p>';
    
    // Ajax request using Fetch API
    fetch('check_availability.php?vehicle_id=' + vehicleId + '&start_date=' + startDate.value + '&end_date=' + endDate.value)
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            if (data.available) {
                // Calculate days and total
                var start = new Date(startDate.value);
                var end = new Date(endDate.value);
                var days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
                var total = days * rentPrice;
                
                resultDiv.innerHTML = '<div class="available-box">' +
                    '✓ Available!<br>' +
                    'Duration: ' + days + ' days<br>' +
                    'Total Price: Rs. ' + total.toFixed(2) +
                    '</div>';
                submitBtn.disabled = false;
            } else {
                resultDiv.innerHTML = '<div class="unavailable-box">' +
                    '✗ Not Available<br>This vehicle is already booked for these dates.' +
                    '</div>';
                submitBtn.disabled = true;
            }
        })
        .catch(function(error) {
            resultDiv.innerHTML = '<div class="unavailable-box">Error checking availability</div>';
            submitBtn.disabled = true;
        });
}
</script>

<?php 
$conn->close();
require_once __DIR__ . "/../includes/footer.php"; 
?>
