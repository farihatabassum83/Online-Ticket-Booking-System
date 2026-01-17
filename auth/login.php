
<?php
session_start();
require_once("../config/db.php");

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $res = $stmt->get_result();

  if ($row = $res->fetch_assoc()) {
    if (password_verify($password, $row["password"])) {
      $_SESSION["user_id"] = $row["id"];
      $_SESSION["name"] = $row["name"];
      $_SESSION["role"] = $row["role"];
      header("Location: ../index.php");
      exit;
    } else $msg = "Wrong password!";
  } else $msg = "User not found!";
  $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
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
        <a class="btn primary" href="register.php">Register</a>
      </div>
    </div>

    <div class="card" style="margin-top:16px;">
      <h2>Login</h2>

      <?php if (!empty($msg)): ?>
        <div class="alert err"><?php echo htmlspecialchars($msg); ?></div>
      <?php endif; ?>

      <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>

        <div class="actions">
          <button class="btn primary" type="submit">Login</button>
          <a class="btn ghost" href="register.php">Create account</a>
        </div>
      </form>
    </div>

  </div>
</body>
</html>