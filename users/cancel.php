
<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}
require_once("../config/db.php");

$user_id = (int)$_SESSION["user_id"];
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) die("Invalid booking ID.");

$stmt = $conn->prepare("UPDATE bookings SET status='cancelled' WHERE booking_id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$stmt->close();

header("Location: my_tickets.php");
exit;