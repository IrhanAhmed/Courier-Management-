<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Courier ID is missing.");
}

$id = (int) $_GET['id'];

$result = mysqli_query($con, "SELECT * FROM couriers WHERE id = $id");

if (mysqli_num_rows($result) == 0) {
    die("Courier not found.");
}

$sql = "DELETE FROM couriers WHERE id = $id";

if (mysqli_query($con, $sql)) {
    header("Location: manage-courier.php");
    exit();
} else {
    echo "Error: " . mysqli_error($con);
}
?>