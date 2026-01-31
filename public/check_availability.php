<?php
// Ajax endpoint - returns JSON
require_once __DIR__ . "/../config/db.php";

header('Content-Type: application/json');

$vehicle_id = intval($_GET['vehicle_id'] ?? 0);
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

// Validate input
if (!$vehicle_id || !$start_date || !$end_date) {
    echo json_encode(['available' => false]);
    exit;
}

// Check if vehicle is booked for these dates
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM bookings 
                        WHERE vehicle_id = ? 
                        AND ((start_date <= ? AND end_date >= ?) 
                        OR (start_date <= ? AND end_date >= ?)
                        OR (start_date >= ? AND end_date <= ?))");
$stmt->bind_param("issssss", $vehicle_id, $end_date, $start_date, $start_date, $start_date, $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

// Return JSON response
echo json_encode(['available' => ($row['count'] == 0)]);

$conn->close();
?>
