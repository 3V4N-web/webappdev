<?php
require "db.php";
require "auth.php";
require_admin();

$courseId = (int)($_GET["id"] ?? 0);
if ($courseId <= 0) die("Invalid course.");

$c = $pdo->prepare("SELECT * FROM courses WHERE id=?");
$c->execute([$courseId]);
$course = $c->fetch();
if (!$course) die("Not found.");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $userId = (int)($_POST["user_id"] ?? 0);
  if ($userId > 0) {
    $pdo->prepare("DELETE FROM enrolments WHERE course_id=? AND user_id=?")->execute([$courseId, $userId]);
  }
  header("Location: admin_course_participants.php?id=".$courseId);
  exit;
}

$stmt = $pdo->prepare("
  SELECT u.id, u.first_name, u.last_name, u.email, u.job_title, e.enrolled_at
  FROM enrolments e JOIN users u ON u.id = e.user_id
  WHERE e.course_id = ?
  ORDER BY e.enrolled_at ASC
");
$stmt->execute([$courseId]);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Participants</title>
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
      <a class="active" href="admin_course_particiants.php">Admin</a>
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
  <h1>Participants: <?= htmlspecialchars($course["title"]) ?></h1>

  <?php if (!$rows): ?>
    <p>No participants.</p>
  <?php else: ?>
    <table class="table">
      <tr><th>Name</th><th>Email</th><th>Job</th><th>Enrolled</th><th>Action</th></tr>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r["first_name"]." ".$r["last_name"]) ?></td>
          <td><?= htmlspecialchars($r["email"]) ?></td>
          <td><?= htmlspecialchars($r["job_title"]) ?></td>
          <td><?= htmlspecialchars($r["enrolled_at"]) ?></td>
          <td>
            <form method="post" style="display:inline;">
              <input type="hidden" name="user_id" value="<?= (int)$r["id"] ?>">
              <button type="submit" onclick="return confirm('Remove?')">Remove</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>
</div>
</body>
</html>
