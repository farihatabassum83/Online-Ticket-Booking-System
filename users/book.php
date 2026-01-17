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
$bus_id  = isset($_GET["bus_id"]) ? (int)$_GET["bus_id"] : 0;
$date    = $_GET["date"] ?? "";

if ($bus_id <= 0 || $date === "") {
    die("Invalid booking request.");
}

/* Fetch bus */
$stmt = $conn->prepare("SELECT * FROM buses WHERE bus_id = ?");
$stmt->bind_param("i", $bus_id);
$stmt->execute();
$bus = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$bus) die("Bus not found.");

/* Availability for selected date */
$stmt2 = $conn->prepare("
    SELECT COALESCE(SUM(seats_booked), 0) AS booked
    FROM bookings
    WHERE bus_id = ? AND travel_date = ? AND status = 'booked'
");
$stmt2->bind_param("is", $bus_id, $date);
$stmt2->execute();
$row = $stmt2->get_result()->fetch_assoc();
$stmt2->close();

$booked = (int)$row["booked"];
$available = (int)$bus["seats"] - $booked;
if ($available < 0) $available = 0;

$message = "";
$payment_method = "Cash on Counter";

/* Booking submit */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $seats_booked = (int)($_POST["seats_booked"] ?? 0);

    if ($seats_booked <= 0) {
        $message = "Invalid number of seats.";
    } elseif ($seats_booked > $available) {
        $message = "Not enough available seats.";
    } else {
        $stmt3 = $conn->prepare("
            INSERT INTO bookings (user_id, bus_id, travel_date, seats_booked, payment_method, status)
            VALUES (?, ?, ?, ?, ?, 'booked')
        ");
        $stmt3->bind_param("iisis", $user_id, $bus_id, $date, $seats_booked, $payment_method);

        if ($stmt3->execute()) {
            header("Location: my_tickets.php");
            exit;
        } else {
            $message = "Booking failed. Try again.";
        }
        $stmt3->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Book Ticket</title>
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
      <a class="btn" href="my_tickets.php">My Tickets</a>
      <a class="btn danger" href="../auth/logout.php">Logout</a>
    </div>
  </div>

  <div class="hero">
    <h1>Book Ticket</h1>
    <p>Payment method: <b>Cash on Counter</b></p>
    <div style="margin-top:10px;">
      <span class="badge">Date: <?php echo htmlspecialchars($date); ?></span>
      <span class="badge">Available: <?php echo $available; ?></span>
    </div>
  </div>

  <?php if ($message !== ""): ?>
    <div class="alert err" style="margin-top:16px;">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <div class="card" style="margin-top:16px;">
    <h2>Bus Details</h2>
    <ul class="muted">
      <li><b>Bus:</b> <?php echo htmlspecialchars($bus["bus_name"]); ?></li>
      <li><b>Route:</b> <?php echo htmlspecialchars($bus["route"]); ?></li>
      <li><b>Departure:</b> <?php echo $bus["departure_time"]; ?></li>
      <li><b>Price per seat:</b> <?php echo $bus["price"]; ?></li>
      <li><b>Payment:</b> <?php echo htmlspecialchars($payment_method); ?></li>
    </ul>

    <?php if ($available > 0): ?>
      <form method="POST">
        <div class="form-row">
          <input type="number"
                 name="seats_booked"
                 min="1"
                 max="<?php echo $available; ?>"
                 placeholder="Seats to book"
                 required>
          <div></div>
        </div>

        <div class="actions">
          <button class="btn primary" type="submit">Confirm Booking</button>
          <a class="btn ghost" href="../index.php">Cancel</a>
        </div>
      </form>
    <?php else: ?>
      <div class="alert err">Sold out for this date.</div>
    <?php endif; ?>
  </div>

  <div class="footer">© <?php echo date("Y"); ?> Bus Ticket Booking</div>
</div>
</body>
</html>