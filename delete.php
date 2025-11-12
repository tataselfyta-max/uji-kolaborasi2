<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
?>

<?php
$id = $_GET['id'];
$sql = "DELETE FROM agenda WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: dashboard.php");
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>
