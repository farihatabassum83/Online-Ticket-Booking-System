
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once("../config/db.php");

$user_id = (int)$_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT 
        b.booking_id, b.travel_date, b.seats_booked, b.status, b.booked_at,
        bs.bus_name, bs.route, bs.departure_time, bs.price
    FROM bookings b
    JOIN buses bs ON bs.bus_id = b.bus_id
    WHERE b.user_id = ?
    ORDER BY b.booking_id DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Tickets</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <div class="container">

    <div class="nav">
      <div class="brand">
        <div class="logo"></div>
        <div>Bus Ticket</div>
      </div>
      <div class="nav-links">
        <a class="btn" href="../index.php">Home</a>
        <a class="btn primary" href="search.php?route=&date=<?php echo date('Y-m-d'); ?>">Search</a>
        <a class="btn danger" href="../auth/logout.php">Logout</a>
      </div>
    </div>

    <div class="hero">
      <h1>My Tickets</h1>
      <p>
        View your booking history and cancel active tickets.
      </p>
      <div style="margin-top:10px;">
        <span class="badge"><?php echo htmlspecialchars($_SESSION["name"] ?? "User"); ?></span>
        <span class="badge">User ID: <?php echo $user_id; ?></span>
      </div>
    </div>

    <div class="card" style="margin-top:16px;">
      <h3>Booking History</h3>
      <p class="muted">Latest bookings appear first.</p>

      <div class="table-wrap" style="margin-top:12px;">
        <table>
          <tr>
            <th>Booking ID</th>
            <th>Bus</th>
            <th>Route</th>
            <th>Date</th>
            <th>Departure</th>
            <th>Seats</th>
            <th>Price</th>
            <th>Status</th>
            <th>Action</th>
          </tr>

          <?php if ($res && $res->num_rows > 0): ?>
            <?php while($row = $res->fetch_assoc()): ?>
              <tr>
                <td><?php echo $row["booking_id"]; ?></td>
                <td><?php echo htmlspecialchars($row["bus_name"]); ?></td>
                <td><?php echo htmlspecialchars($row["route"]); ?></td>
                <td><?php echo $row["travel_date"]; ?></td>
                <td><?php echo $row["departure_time"]; ?></td>
                <td><?php echo $row["seats_booked"]; ?></td>
                <td><?php echo $row["price"]; ?></td>
                <td>
                  <?php if ($row["status"] === "booked"): ?>
                    <span class="badge" style="border-color: rgba(34,197,94,0.35); background: rgba(34,197,94,0.10); color: rgba(255,255,255,0.88);">
                      BOOKED
                    </span>
                  <?php else: ?>
                    <span class="badge" style="border-color: rgba(255,107,107,0.35); background: rgba(255,107,107,0.10); color: rgba(255,255,255,0.88);">
                      CANCELLED
                    </span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($row["status"] === "booked"): ?>
                    <a class="btn danger" href="cancel.php?id=<?php echo $row['booking_id']; ?>"
                       onclick="return confirm('Cancel this ticket?')">
                      Cancel
                    </a>
                  <?php else: ?>
                    <span class="muted">-</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="9" class="muted">No bookings found.</td>
            </tr>
          <?php endif; ?>
        </table>
      </div>

      <div class="actions" style="margin-top:14px;">
        <a class="btn primary" href="../index.php">Book New Ticket</a>
        <a class="btn" href="../auth/logout.php">Logout</a>
      </div>
    </div>

    <div class="footer">© <?php echo date("Y"); ?> Bus Ticket Booking</div>
  </div>
</body>
</html>