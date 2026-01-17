<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

/* ===== Auth check ===== */
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

require_once("../config/db.php");

/* ===== Handle Add Bus ===== */
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bus_name = trim($_POST["bus_name"] ?? "");
    $route = trim($_POST["route"] ?? "");
    $departure_time = $_POST["departure_time"] ?? "";
    $seats = (int)($_POST["seats"] ?? 0);
    $price = (float)($_POST["price"] ?? 0);

    if ($bus_name && $route && $departure_time && $seats > 0 && $price > 0) {
        $stmt = $conn->prepare(
            "INSERT INTO buses (bus_name, route, departure_time, seats, price)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssid", $bus_name, $route, $departure_time, $seats, $price);
        $stmt->execute();
        $stmt->close();

        header("Location: buses.php");
        exit;
    } else {
        $message = "All fields are required.";
    }
}

/* ===== Fetch buses ===== */
$result = $conn->query("SELECT * FROM buses ORDER BY bus_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin - Bus Management</title>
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
      <a class="btn" href="../index.php">Home</a>
      <a class="btn danger" href="../auth/logout.php">Logout</a>
    </div>
  </div>

  <div class="hero">
    <h1>Bus Management</h1>
    <p>Add buses (daily service – no date needed).</p>
  </div>

  <?php if ($message): ?>
    <div class="alert err"><?php echo htmlspecialchars($message); ?></div>
  <?php endif; ?>

  <div class="card">
    <h2>Add New Bus</h2>

    <form method="POST">
      <div class="form-row">
        <input type="text" name="bus_name" placeholder="Bus Name" required>
        <input type="text" name="route" placeholder="Route" required>
      </div>

      <div class="form-row" style="margin-top:10px;">
        <input type="time" name="departure_time" required>
        <input type="number" name="seats" placeholder="Seats" min="1" required>
      </div>

      <div class="form-row" style="margin-top:10px;">
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <div></div>
      </div>

      <div class="actions">
        <button class="btn primary" type="submit">Add Bus</button>
      </div>
    </form>
  </div>

  <div class="card" style="margin-top:16px;">
    <h2>All Buses</h2>

    <div class="table-wrap">
      <table>
        <tr>
          <th>ID</th>
          <th>Bus</th>
          <th>Route</th>
          <th>Departure</th>
          <th>Seats</th>
          <th>Price</th>
          <th>Action</th>
        </tr>

        <?php while ($bus = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $bus["bus_id"]; ?></td>
            <td><?php echo htmlspecialchars($bus["bus_name"]); ?></td>
            <td><?php echo htmlspecialchars($bus["route"]); ?></td>
            <td><?php echo $bus["departure_time"]; ?></td>
            <td><?php echo $bus["seats"]; ?></td>
            <td><?php echo $bus["price"]; ?></td>
            <td>
              <a class="btn" href="bus_edit.php?id=<?php echo $bus['bus_id']; ?>">Edit</a>
              <a class="btn danger"
                 href="bus_delete.php?id=<?php echo $bus['bus_id']; ?>"
                 onclick="return confirm('Delete this bus?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>

      </table>
    </div>
  </div>

  <div class="footer">© <?php echo date("Y"); ?> Bus Ticket Booking</div>

</div>

</body>
</html>