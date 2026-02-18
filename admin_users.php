<?php
require "db.php";
require "auth.php";
require_admin();

$users = $pdo->query("
  SELECT id, email, first_name, last_name, job_title, access_level
  FROM users
  ORDER BY id DESC
")->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin Users</title>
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
      <a class="active" href="admin_users.php">Admin</a>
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
  <a href="admin_courses.php">← Courses</a> | <a href="logout.php">Logout</a>
  <h1>Admin: Users</h1>

  <p><a href="admin_user_create.php">+ Add User</a></p>

  <?php if (!$users): ?>
    <p>No users found.</p>
  <?php else: ?>
    <table class="table">
      <tr>
        <th>Name</th><th>Email</th><th>Job Title</th><th>Role</th><th>Actions</th>
      </tr>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u["first_name"] . " " . $u["last_name"]) ?></td>
          <td><?= htmlspecialchars($u["email"]) ?></td>
          <td><?= htmlspecialchars($u["job_title"]) ?></td>
          <td><?= ((int)$u["access_level"] === 2) ? "Admin" : "User" ?></td>
          <td>
            <a href="admin_user_edit.php?id=<?= (int)$u["id"] ?>">Edit</a> |
            <a href="admin_user_delete.php?id=<?= (int)$u["id"] ?>" onclick="return confirm('Delete this user?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>
</div>
</body>
</html>
