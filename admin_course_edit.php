<?php
require "db.php";
require "auth.php";
require_admin();

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) die("Invalid course.");

$stmt = $pdo->prepare("SELECT * FROM courses WHERE id=?");
$stmt->execute([$id]);
$course = $stmt->fetch();
if (!$course) die("Not found.");

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $title = trim($_POST["title"] ?? "");
  $date  = trim($_POST["course_date"] ?? "");
  $dur   = (int)($_POST["duration_minutes"] ?? 0);
  $max   = (int)($_POST["max_attendees"] ?? 0);
  $desc  = trim($_POST["description"] ?? "");

  if ($title && $date && $dur > 0 && $max > 0 && $desc) {
    $up = $pdo->prepare("UPDATE courses SET title=?, course_date=?, duration_minutes=?, max_attendees=?, description=? WHERE id=?");
    $up->execute([$title, $date, $dur, $max, $desc, $id]);
    header("Location: admin_courses.php");
    exit;
  }
  $error = "Fill all fields.";
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Course</title>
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
      <a class="active" href="admin_course_edit.php">Admin</a>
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
  <a href="admin_courses.php">← Back</a>
  <h1>Edit Course</h1>
  <?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>

  <form method="post">
    <p>Title<br><input name="title" value="<?= htmlspecialchars($course["title"]) ?>" required></p>
    <p>Date/Time<br><input name="course_date" value="<?= htmlspecialchars($course["course_date"]) ?>" required></p>
    <p>Duration<br><input type="number" name="duration_minutes" value="<?= (int)$course["duration_minutes"] ?>" required></p>
    <p>Max attendees<br><input type="number" name="max_attendees" value="<?= (int)$course["max_attendees"] ?>" required></p>
    <p>Description<br><textarea name="description" rows="5" required><?= htmlspecialchars($course["description"]) ?></textarea></p>
    <button type="submit">Save</button>
  </form>
</div>
</div>
</body>
</html>
