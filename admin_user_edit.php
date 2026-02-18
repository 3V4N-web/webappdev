<?php
require "db.php";
require "auth.php";
require_admin();

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) die("Invalid user.");

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) die("Not found.");

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $first = trim($_POST["first_name"] ?? "");
  $last  = trim($_POST["last_name"] ?? "");
  $job   = trim($_POST["job_title"] ?? "");
  $role  = (int)($_POST["access_level"] ?? 1);
  $newPass = $_POST["new_password"] ?? "";

  if ($email && $first && $last && $job && ($role === 1 || $role === 2)) {
    if ($newPass !== "") {
      $hash = password_hash($newPass, PASSWORD_DEFAULT);
      $up = $pdo->prepare("UPDATE users SET email=?, first_name=?, last_name=?, job_title=?, access_level=?, password_hash=? WHERE id=?");
      $up->execute([$email, $first, $last, $job, $role, $hash, $id]);
    } else {
      $up = $pdo->prepare("UPDATE users SET email=?, first_name=?, last_name=?, job_title=?, access_level=? WHERE id=?");
      $up->execute([$email, $first, $last, $job, $role, $id]);
    }
    header("Location: admin_users.php");
    exit;
  } else {
    $error = "Fill all fields (password optional).";
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit User</title></head>
<link rel="stylesheet" href="style.css">
<body>
  <div class="nav">
  <div class="nav-inner">
    <a class="brand" href="dashboard.php">
      <span class="brand-badge"></span>
      CPD Portal
    </a>

    <div class="nav-links">
      <a class="active" href="admin_user_edit.php">Users</a>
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
  <h1>Edit User</h1>
  <?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>

  <form method="post">
    <p>Email<br><input type="email" name="email" value="<?= htmlspecialchars($user["email"]) ?>" required></p>
    <p>First name<br><input name="first_name" value="<?= htmlspecialchars($user["first_name"]) ?>" required></p>
    <p>Last name<br><input name="last_name" value="<?= htmlspecialchars($user["last_name"]) ?>" required></p>
    <p>Job title<br><input name="job_title" value="<?= htmlspecialchars($user["job_title"]) ?>" required></p>
    <p>Role<br>
      <select name="access_level">
        <option value="1" <?= ((int)$user["access_level"]===1)?"selected":"" ?>>User</option>
        <option value="2" <?= ((int)$user["access_level"]===2)?"selected":"" ?>>Admin</option>
      </select>
    </p>
    <p>New password (optional)<br><input type="password" name="new_password"></p>
    <button type="submit">Save</button>
  </form>
</div>
</div>
</body>
</html>
