<?php
require "db.php";
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $pass  = $_POST["password"] ?? "";

  $stmt = $pdo->prepare("SELECT id, password_hash, access_level FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($pass, $user["password_hash"])) {
    session_regenerate_id(true);
    $_SESSION["user_id"] = (int)$user["id"];
    $_SESSION["access_level"] = (int)$user["access_level"];

    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Invalid email or password.";
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="nav">
  <div class="nav-inner">
    <div class="brand">
      <span class="brand-badge"></span>
      CPD Portal
    </div>
  </div>
</div>
<div class="container">
  <div class="card">
  <h1>Login</h1>

  <?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <p>Email<br><input type="email" name="email" required></p>
    <p>Password<br><input type="password" name="password" required></p>
    <button type="submit">Login</button>
  </form>
</div>
</div>
</body>
</html>
