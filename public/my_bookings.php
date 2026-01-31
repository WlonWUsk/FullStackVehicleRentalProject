<?php
require_once __DIR__ . "/../includes/header.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user's bookings
$stmt = $conn->prepare("SELECT b.*, v.name as vehicle_name, v.type as vehicle_type 
                        FROM bookings b 
                        JOIN vehicles v ON b.vehicle_id = v.id 
                        WHERE b.user_id = ? 
                        ORDER BY b.created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>📋 My Bookings</h2>

<?php if (isset($_GET['msg'])): ?>
    <div class="message success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php endif; ?>

<div class="card">
    <?php if ($result->num_rows == 0): ?>
        <p>You have no bookings yet. <a href="index.php">Browse vehicles</a></p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Vehicle</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Total Price</th>
                <th>Booked On</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td>
                        <?php echo htmlspecialchars($row['vehicle_name']); ?><br>
                        <small><?php echo htmlspecialchars($row['vehicle_type']); ?></small>
                    </td>
                    <td><?php echo date('d M, Y', strtotime($row['start_date'])); ?></td>
                    <td><?php echo date('d M, Y', strtotime($row['end_date'])); ?></td>
                    <td>Rs. <?php echo number_format($row['total_price'], 2); ?></td>
                    <td><?php echo date('d M, Y', strtotime($row['created_at'])); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</div>

<?php 
$stmt->close();
$conn->close();
require_once __DIR__ . "/../includes/footer.php"; 
?>
