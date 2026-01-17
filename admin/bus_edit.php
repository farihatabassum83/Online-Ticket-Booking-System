
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

require_once("../config/db.php");

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) die("Invalid bus ID.");

/* Fetch bus */
$stmt = $conn->prepare("SELECT * FROM buses WHERE bus_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$bus = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$bus) die("Bus not found.");

$message = "";

/* Update bus */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bus_name = trim($_POST["bus_name"] ?? "");
    $route = trim($_POST["route"] ?? "");
    $departure_time = $_POST["departure_time"] ?? "";
    $seats = (int)($_POST["seats"] ?? 0);
    $price = (float)($_POST["price"] ?? 0);

    if ($bus_name !== "" && $route !== "" && $departure_time !== "" && $seats > 0 && $price > 0) {
        $stmt = $conn->prepare("
            UPDATE buses
            SET bus_name = ?, route = ?, departure_time = ?, seats = ?, price = ?
            WHERE bus_id = ?
        ");
        $stmt->bind_param("sssidi", $bus_name, $route, $departure_time, $seats, $price, $id);

        if ($stmt->execute()) {
            header("Location: buses.php");
            exit;
        } else {
            $message = "Update failed.";
        }
        $stmt->close();
    } else {
        $message = "All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Bus</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <div class="container">

    <div class="nav">
      <div class="brand">
        <div class="logo"></div>
        <div>Admin Panel</div>
      </div>
      <div class="nav-links">
        <a class="btn" href="buses.php">Back</a>
        <a class="btn danger" href="../auth/logout.php">Logout</a>
      </div>
    </div>

    <div class="hero">
      <h1>Edit Bus</h1>
      <p>Update bus information and save changes.</p>
      <div style="margin-top:10px;">
        <span class="badge">Bus ID: <?php echo $id; ?></span>
      </div>
    </div>

    <?php if ($message !== ""): ?>
      <div class="alert err" style="margin-top:16px;">
        <?php echo htmlspecialchars($message); ?>
      </div>
    <?php endif; ?>

    <div class="card" style="margin-top:16px;">
      <h2>Bus Details</h2>

      <form method="POST">
        <div class="form-row">
          <input type="text" name="bus_name" value="<?php echo htmlspecialchars($bus["bus_name"]); ?>" required>
          <input type="text" name="route" value="<?php echo htmlspecialchars($bus["route"]); ?>" required>
        </div>

        <div class="form-row" style="margin-top:12px;">
          <input type="time" name="departure_time" value="<?php echo $bus["departure_time"]; ?>" required>
          <input type="number" name="seats" min="1" value="<?php echo (int)$bus["seats"]; ?>" required>
        </div>

        <div class="form-row" style="margin-top:12px;">
          <input type="number" step="0.01" name="price" min="0.01" value="<?php echo (float)$bus["price"]; ?>" required>
          <div></div>
        </div>

        <div class="actions">
          <button class="btn primary" type="submit">Save Changes</button>
          <a class="btn" href="buses.php">Cancel</a>
        </div>
      </form>
    </div>

    <div class="footer">© <?php echo date("Y"); ?> Bus Ticket Booking • Admin</div>
  </div>
</body>
</html>