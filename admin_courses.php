<?php
require "db.php";
require "auth.php";
require_admin();

$courses = $pdo->query("SELECT * FROM courses ORDER BY course_date DESC")->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin Courses</title>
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
      <a class="active" href="admin_courses.php">Admin</a>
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
  <a href="logout.php">Logout</a>
  <h1>Admin: Courses</h1>
  <p>
    <a href="admin_course_create.php">+ Add Course</a> |
    <a href="admin_users.php">Manage Users</a> |
    <a href="courses.php">User View</a>
  </p>

  <?php if (!$courses): ?>
    <p>No courses.</p>
  <?php else: ?>
    <table class="table">
      <tr><th>Title</th><th>Date</th><th>Max</th><th>Actions</th></tr>
      <?php foreach ($courses as $c): ?>
        <tr>
          <td><?= htmlspecialchars($c["title"]) ?></td>
          <td><?= htmlspecialchars($c["course_date"]) ?></td>
          <td><?= (int)$c["max_attendees"] ?></td>
          <td>
            <a href="admin_course_edit.php?id=<?= (int)$c["id"] ?>">Edit</a> |
            <a href="admin_course_delete.php?id=<?= (int)$c["id"] ?>" onclick="return confirm('Delete?')">Delete</a> |
            <a href="admin_course_participants.php?id=<?= (int)$c["id"] ?>">Participants</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>
</div>
</body>
</html>
