<?php
require "db.php";
require "auth.php";
require_login();

$userId = (int)$_SESSION["user_id"];

$stmt = $pdo->prepare("
  SELECT c.*
  FROM enrolments e
  JOIN courses c ON c.id = e.course_id
  WHERE e.user_id = ?
  ORDER BY c.course_date ASC
");
$stmt->execute([$userId]);
$courses = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>My Courses</title>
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
      <a class="active" href="my-courses.php">My Courses</a>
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
<a href="courses.php">Courses</a> | <a href="logout.php">Logout</a>
  <h1>My Courses</h1>

  <?php if (!$courses): ?>
    <p>You are not enrolled on any courses.</p>
  <?php else: ?>
    <ul>
      <?php foreach ($courses as $c): ?>
        <li>
          <b><?= htmlspecialchars($c["title"]) ?></b>
          — <?= htmlspecialchars($c["course_date"]) ?>

          <form method="post" action="cancel.php" style="display:inline;">
            <input type="hidden" name="course_id" value="<?= (int)$c["id"] ?>">
            <button type="submit">Cancel</button>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
</div>
</body>
</html>
