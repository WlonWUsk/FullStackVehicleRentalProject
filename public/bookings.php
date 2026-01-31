<?php
require_once __DIR__ . "/../includes/header.php";

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// Get all bookings with user and vehicle info
$sql = "SELECT b.*, v.name as vehicle_name, v.type as vehicle_type, u.name as user_name, u.email as user_email 
        FROM bookings b 
        JOIN vehicles v ON b.vehicle_id = v.id 
        JOIN users u ON b.user_id = u.id 
        ORDER BY b.created_at DESC";
$result = $conn->query($sql);
?>

<h2>📋 All Bookings (Admin)</h2>

<?php if (isset($_GET['msg'])): ?>
    <div class="message success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php endif; ?>

<div class="card">
    <?php if ($result->num_rows == 0): ?>
        <p>No bookings yet.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Vehicle</th>
                <th>Customer</th>
                <th>Dates</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td>
                        <?php echo htmlspecialchars($row['vehicle_name']); ?><br>
                        <small><?php echo htmlspecialchars($row['vehicle_type']); ?></small>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($row['user_name']); ?><br>
                        <small><?php echo htmlspecialchars($row['user_email']); ?></small>
                    </td>
                    <td>
                        <?php echo date('d M, Y', strtotime($row['start_date'])); ?> -<br>
                        <?php echo date('d M, Y', strtotime($row['end_date'])); ?>
                    </td>
                    <td>Rs. <?php echo number_format($row['total_price'], 2); ?></td>
                    <td>
                        <a href="delete_booking.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this booking?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</div>

<?php 
$conn->close();
require_once __DIR__ . "/../includes/footer.php"; 
?>
