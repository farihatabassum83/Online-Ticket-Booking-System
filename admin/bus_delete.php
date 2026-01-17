<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
  header("Location: ../auth/login.php");
  exit;
}
require_once("../config/db.php");
?>

<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
  header("Location: ../auth/login.php");
  exit;
}
require_once("../config/db.php");

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) die("Invalid ID");

$stmt = $conn->prepare("DELETE FROM buses WHERE bus_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: buses.php");
exit;