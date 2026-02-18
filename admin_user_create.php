<?php
require "db.php";
require "auth.php";
require_admin();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $pass  = $_POST["password"] ?? "";
  $first = trim($_POST["first_name"] ?? "");
  $last  = trim($_POST["last_name"] ?? "");
  $job   = trim($_POST["job_title"] ?? "");
  $role  = (int)($_POST["access_level"] ?? 1);

  if ($email && $pass && $first && $last && $job && ($role === 1 || $role === 2)) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    try {
      $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, first_name, last_name, job_title, access_level)
                             VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->execute([$email, $hash, $first, $last, $job, $role]);
      header("Location: admin_users.php");
      exit;
    } catch (PDOException $e) {
      $error = "Email already exists.";
    }
  } else {
    $error = "Fill all fields.";
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Add User</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="nav">
  <div class="nav-inner">
    <a class="brand" href="dashboard.php">
      <span class="brand-badge"></span>
      CPD Portal
    </a>

    <div class="nav-links">
      <a class="active" href="admin_user_create.php">Users</a>
      <a href="courses.php">Courses</a>
      <a href="my-courses.php">My Courses</a>

      <?php if (isset($_SESSION["access_level"]) && (int)$_SESSION["access_level"] >= 2): ?>
        <a href="admin_courses.php">Admin</a>
        <a href="admin_users.php">Users</a>
      <?php endif; ?>

      <a href="logout.php">Logout</a>
    </div>
  </div>
</div>
<div class="container">
  <div class="card">
  <a href="admin_users.php">← Back</a>
  <h1>Add User</h1>
  <?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>

  <form method="post">
    <p>Email<br><input type="email" name="email" required></p>
    <p>Password<br><input type="password" name="password" required></p>
    <p>First name<br><input name="first_name" required></p>
    <p>Last name<br><input name="last_name" required></p>
    <p>Job title<br><input name="job_title" required></p>
    <p>Role<br>
      <select name="access_level">
        <option value="1">User</option>
        <option value="2">Admin</option>
      </select>
    </p>
    <button type="submit">Create</button>
  </form>
</div>
</div>
</body>
</html>
