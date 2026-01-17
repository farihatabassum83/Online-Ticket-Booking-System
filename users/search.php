<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once("../config/db.php");

$route = trim($_GET["route"] ?? "");
$date  = $_GET["date"] ?? "";

$buses = [];
$message = "";

if ($route === "" || $date === "") {
    $message = "Please enter route and date.";
} else {
    $stmt = $conn->prepare("SELECT * FROM buses WHERE route LIKE ? ORDER BY departure_time ASC");
    $like = "%" . $route . "%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $stmt2 = $conn->prepare("
            SELECT COALESCE(SUM(seats_booked), 0) AS booked
            FROM bookings
            WHERE bus_id = ? AND travel_date = ? AND status = 'booked'
        ");
        $stmt2->bind_param("is", $row["bus_id"], $date);
        $stmt2->execute();
        $bookedRow = $stmt2->get_result()->fetch_assoc();
        $stmt2->close();

        $booked = (int)$bookedRow["booked"];
        $available = (int)$row["seats"] - $booked;
        if ($available < 0) $available = 0;

        $row["available_seats"] = $available;
        $buses[] = $row;
    }
    $stmt->close();

    if (count($buses) === 0) $message = "No buses found for this route.";
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Search Results</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">

  <div class="nav">
    <div class="brand"><div class="logo"></div><div>Bus Ticket</div></div>
    <div class="nav-links">
      <a class="btn" href="../index.php">Home</a>
      <a class="btn" href="my_tickets.php">My Tickets</a>
      <a class="btn danger" href="../auth/logout.php">Logout</a>
    </div>
  </div>

  <div class="hero">
    <h1>Search Results</h1>
    <p>Daily bus service. Availability is calculated from bookings for the selected date.</p>
    <div style="margin-top:10px;">
      <span class="badge">Route: <?php echo htmlspecialchars($route); ?></span>
      <span class="badge">Date: <?php echo htmlspecialchars($date); ?></span>
    </div>
  </div>

  <?php if ($message !== ""): ?>
    <div class="alert err" style="margin-top:16px;"><?php echo htmlspecialchars($message); ?></div>
  <?php endif; ?>

  <div class="card" style="margin-top:16px;">
    <h3>Available Buses</h3>

    <div class="table-wrap" style="margin-top:12px;">
      <table>
        <tr>
          <th>ID</th>
          <th>Bus</th>
          <th>Route</th>
          <th>Departure</th>
          <th>Price</th>
          <th>Total Seats</th>
          <th>Available</th>
          <th>Action</th>
        </tr>

        <?php if (count($buses) > 0): ?>
          <?php foreach ($buses as $bus): ?>
            <tr>
              <td><?php echo $bus["bus_id"]; ?></td>
              <td><?php echo htmlspecialchars($bus["bus_name"]); ?></td>
              <td><?php echo htmlspecialchars($bus["route"]); ?></td>
              <td><?php echo $bus["departure_time"]; ?></td>
              <td><?php echo $bus["price"]; ?></td>
              <td><?php echo $bus["seats"]; ?></td>
              <td><?php echo $bus["available_seats"]; ?></td>
              <td>
                <?php if ($bus["available_seats"] > 0): ?>
                  <a class="btn primary"
                     href="book.php?bus_id=<?php echo $bus['bus_id']; ?>&date=<?php echo urlencode($date); ?>">
                    Book
                  </a>
                <?php else: ?>
                  <span class="badge" style="border-color: rgba(255,107,107,0.35); background: rgba(255,107,107,0.10);">
                    Sold Out
                  </span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="8" class="muted">No results.</td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>

</div>
</body>
</html>