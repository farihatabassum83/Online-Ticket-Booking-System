
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) session_start();
require_once("../config/db.php");

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST["name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  if ($name === "" || $email === "" || $password === "") {
    $msg = "All fields are required.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $msg = "Invalid email format.";
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
    $stmt->bind_param("sss", $name, $email, $hash);

    if ($stmt->execute()) {
      header("Location: login.php");
      exit;
    } else {
      $msg = "Registration failed. Email may already exist.";
    }
    $stmt->close();
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Create Account</title>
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
        <a class="btn primary" href="login.php">Login</a>
      </div>
    </div>

    <div class="hero">
      <h1>Create Account</h1>
      <p>Register to search buses, book tickets, and manage your bookings.</p>
      <div style="margin-top:10px;">
        <span class="badge">Secure password hashing</span>
        <span class="badge">Prepared statements</span>
      </div>
    </div>

    <?php if ($msg !== ""): ?>
      <div class="alert err" style="margin-top:16px;">
        <?php echo htmlspecialchars($msg); ?>
      </div>
    <?php endif; ?>

    <div class="card" style="margin-top:16px;">
      <h2>Sign Up</h2>
      <p class="muted">Fill in the details below to create an account.</p>

      <form method="POST">
        <div class="form-row">
          <input type="text" name="name" placeholder="Full Name" required>
          <input type="email" name="email" placeholder="Email Address" required>
        </div>

        <div class="form-row" style="margin-top:12px;">
          <input type="password" name="password" placeholder="Password" required>
          <div></div>
        </div>

        <div class="actions">
          <button class="btn primary" type="submit">Create Account</button>
          <a class="btn ghost" href="login.php">Already have an account?</a>
        </div>
      </form>
    </div>

    <div class="footer">© <?php echo date("Y"); ?> Bus Ticket Booking</div>
  </div>
</body>
</html>s