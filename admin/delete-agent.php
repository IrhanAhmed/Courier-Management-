<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/../connect.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Agent ID is missing.");
}

$id = (int) $_GET['id'];

$result = mysqli_query($con, "SELECT * FROM agents WHERE id = $id");

if (mysqli_num_rows($result) == 0) {
    die("Agent not found.");
}

$sql = "DELETE FROM agents WHERE id = $id";

if (mysqli_query($con, $sql)) {
    header("Location: manage-agent.php");
    exit();
} else {
    echo "Error: " . mysqli_error($con);
}
?>