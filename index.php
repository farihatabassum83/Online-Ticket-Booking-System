<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Bus Ticket Booking</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">

    <div class="nav">
      <div class="brand">
        <div class="logo"></div>
        <div>Bus Ticket</div>
      </div>

      <div class="nav-links">
        <?php if (isset($_SESSION["user_id"])): ?>
          <span class="badge">
            <?php echo htmlspecialchars($_SESSION["name"]); ?> • <?php echo htmlspecialchars($_SESSION["role"]); ?>
          </span>

          <a class="btn" href="users/my_tickets.php">My Tickets</a>

          <?php if (isset($_SESSION["role"]) && $_SESSION["role"] === "admin"): ?>
            <a class="btn primary" href="admin/buses.php">Admin Panel</a>
          <?php endif; ?>

          <a class="btn danger" href="auth/logout.php">Logout</a>
        <?php else: ?>
          <a class="btn" href="auth/login.php">Login</a>
          <a class="btn primary" href="auth/register.php">Register</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="hero">
      <h1>Bus Ticket Booking System</h1>
      <p>Search buses by route & date, book seats, and manage schedules (admin).</p>
      <div style="margin-top:10px;">
        <span class="badge">PHP</span>
        <span class="badge">MySQL</span>
        <span class="badge">XAMPP</span>
      </div>
    </div>

    <div class="grid">
      <div class="card">
        <h2>Search Bus</h2>
        <p class="muted">Enter route and travel date to see available buses.</p>

        <form action="users/search.php" method="GET">
          <div class="form-row">
            <input type="text" name="route" placeholder="Route (e.g. Dhaka - Chittagong)" required>
            <input type="date" name="date" required>
          </div>

          <div class="actions">
            <button class="btn primary" type="submit">Search</button>
            <?php if (isset($_SESSION["user_id"])): ?>
              <a class="btn ghost" href="users/my_tickets.php">View My Tickets</a>
            <?php else: ?>
              <a class="btn ghost" href="auth/login.php">Login to Book</a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <div class="card">
        <h3>How it works</h3>
        <ul class="muted">
          <li>Admin adds buses once (daily service).</li>
          <li>Users search by route & date.</li>
          <li>Seats availability is calculated from bookings.</li>
          <li>Users can view/cancel bookings from My Tickets.</li>
        </ul>

        <hr>

        <div class="alert ok">
          <b>Status:</b> Server running (Apache + MySQL)
        </div>
      </div>
    </div>

    <div class="footer">© <?php echo date("Y"); ?> Bus Ticket Booking • Built with PHP & MySQL</div>
  </div>
</body>
</html>