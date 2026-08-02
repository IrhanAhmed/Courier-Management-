<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Customer ID is missing.");
}

$id = (int) $_GET['id'];

$result = mysqli_query($con, "SELECT * FROM customers WHERE id = $id");

if (mysqli_num_rows($result) == 0) {
    die("Customer not found.");
}

$sql = "DELETE FROM customers WHERE id = $id";

if (mysqli_query($con, $sql)) {
    header("Location: manage-customer.php");
    exit();
} else {
    echo "Error: " . mysqli_error($con);
}
?>  