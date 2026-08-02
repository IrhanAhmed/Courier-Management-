<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';

$date = trim($_GET['date'] ?? '');
$city = trim($_GET['city'] ?? '');

$sql = "SELECT
couriers.tracking_no,
sender.name AS sender_name,
sender.city AS sender_city,
receiver.name AS receiver_name,
receiver.city AS receiver_city,
agents.name AS agent_name,
couriers.courier_type,
couriers.booking_date,
couriers.status
FROM couriers
JOIN customers sender ON couriers.sender_id=sender.id
JOIN customers receiver ON couriers.receiver_id=receiver.id
JOIN agents ON couriers.agent_id=agents.id
WHERE 1=1";

$params = [];
$types = "";

if ($date != "") {
    $sql .= " AND couriers.booking_date=?";
    $params[] = $date;
    $types .= "s";
}

if ($city != "") {
    $sql .= " AND (sender.city=? OR receiver.city=?)";
    $params[] = $city;
    $params[] = $city;
    $types .= "ss";
}

$sql .= " ORDER BY couriers.id DESC";

$stmt = mysqli_prepare($con, $sql);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=courier-report-" . date("Y-m-d") . ".csv");

$output = fopen("php://output", "w");

fputcsv($output, [
    "Tracking No",
    "Sender",
    "Sender City",
    "Receiver",
    "Receiver City",
    "Agent",
    "Courier Type",
    "Booking Date",
    "Status"
]);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['tracking_no'],
        $row['sender_name'],
        $row['sender_city'],
        $row['receiver_name'],
        $row['receiver_city'],
        $row['agent_name'],
        $row['courier_type'],
        $row['booking_date'],
        $row['status']
    ]);
}

fclose($output);
mysqli_stmt_close($stmt);
exit();