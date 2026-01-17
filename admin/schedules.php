
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
  header("Location: ../auth/login.php");
  exit;
}

require_once("../config/db.php");

$msg = "";
$type = "ok";

/* buses dropdown */
$buses = $conn->query("SELECT bus_id, bus_name, route FROM buses ORDER BY bus_id DESC");

/* Add / Update schedule */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $bus_id = (int)($_POST["bus_id"] ?? 0);
  $travel_date = $_POST["travel_date"] ?? "";
  $departure_time = $_POST["departure_time"] ?? "";
  $seats = (int)($_POST["seats"] ?? 0);
  $price = (float)($_POST["price"] ?? 0);

  if ($bus_id<=0 || $travel_date==="" || $departure_time==="" || $seats<=0 || $price<=0) {
    $msg = "All fields are required.";
    $type = "err";
  } else {
    // Insert or update same bus/date
    $stmt = $conn->prepare("
      INSERT INTO schedules (bus_id, travel_date, departure_time, seats, price)
      VALUES (?, ?, ?, ?, ?)
      ON DUPLICATE KEY UPDATE
        departure_time = VALUES(departure_time),
        seats = VALUES(seats),
        price = VALUES(price)
    ");
    $stmt->bind_param("issid", $bus_id, $travel_date, $departure_time, $seats, $price);

    if ($stmt->execute()) {
      $msg = "Schedule saved (added/updated).";
      $type = "ok";
    } else {
      $msg = "Failed to save schedule.";
      $type = "err";
    }
    $stmt->close();
  }
}

/* List schedules */
$list = $conn->query("
  SELECT s.schedule_id, s.travel_date, s.departure_time, s.seats, s.price,
         b.bus_name, b.route, b.bus_id
  FROM schedules s
  JOIN buses b ON b.bus_id = s.bus_id
  ORDER BY s.travel_date DESC, s.schedule_id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin - Schedules</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">

  <div class="nav">
    <div class="brand"><div class="logo"></div><div>Admin Panel</div></div>
    <div class="nav-links">
      <a class="btn" href="buses.php">Back to Buses</a>
      <a class="btn danger" href="../auth/logout.php">Logout</a>
    </div>
  </div>

  <div class="hero">
    <h1>Manage Schedules</h1>
    <p>Add/update bus schedules by date.</p>
  </div>

  <?php if ($msg !== ""): ?>
    <div class="alert <?php echo $type === "ok" ? "ok" : "err"; ?>" style="margin-top:16px;">
      <?php echo htmlspecialchars($msg); ?>
    </div>
  <?php endif; ?>

  <div class="card" style="margin-top:16px;">
    <h2>Add / Update Schedule</h2>

    <form method="POST">
      <div class="form-row">
        <select name="bus_id" required>
          <option value="">Select Bus</option>
          <?php while($b = $buses->fetch_assoc()): ?>
            <option value="<?php echo $b["bus_id"]; ?>">
              <?php echo htmlspecialchars($b["bus_name"]." — ".$b["route"]); ?>
            </option>
          <?php endwhile; ?>
        </select>

        <input type="date" name="travel_date" required>
      </div>

      <div class="form-row" style="margin-top:12px;">
        <input type="time" name="departure_time" required>
        <input type="number" name="seats" min="1" placeholder="Seats" required>
      </div>

      <div class="form-row" style="margin-top:12px;">
        <input type="number" step="0.01" name="price" min="0.01" placeholder="Price" required>
        <div></div>
      </div>

      <div class="actions">
        <button class="btn primary" type="submit">Save Schedule</button>
      </div>
    </form>
  </div>

  <div class="card" style="margin-top:16px;">
    <h3>All Schedules</h3>
    <div class="table-wrap" style="margin-top:12px;">
      <table>
        <tr>
          <th>ID</th>
          <th>Bus</th>
          <th>Route</th>
          <th>Date</th>
          <th>Departure</th>
          <th>Seats</th>
          <th>Price</th>
        </tr>
        <?php if ($list && $list->num_rows > 0): ?>
          <?php while($r = $list->fetch_assoc()): ?>
            <tr>
              <td><?php echo $r["schedule_id"]; ?></td>
              <td><?php echo htmlspecialchars($r["bus_name"]); ?></td>
              <td><?php echo htmlspecialchars($r["route"]); ?></td>
              <td><?php echo $r["travel_date"]; ?></td>
              <td><?php echo $r["departure_time"]; ?></td>
              <td><?php echo $r["seats"]; ?></td>
              <td><?php echo $r["price"]; ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7" class="muted">No schedules found.</td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>

</div>
</body>
</html>