<?php
require "db.php";
require "auth.php";
require_login();

$courseId = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($courseId <= 0) die("Invalid course.");

$stmt = $pdo->prepare("
  SELECT c.*,
    (SELECT COUNT(*) FROM enrolments e WHERE e.course_id = c.id) AS booked
  FROM courses c
  WHERE c.id = ?
");
$stmt->execute([$courseId]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$course) die("Course not found.");

$userId = (int)$_SESSION["user_id"];

$chk = $pdo->prepare("SELECT 1 FROM enrolments WHERE user_id=? AND course_id=?");
$chk->execute([$userId, $courseId]);
$isEnrolled = (bool)$chk->fetchColumn();

$booked = (int)$course["booked"];
$max    = (int)$course["max_attendees"];
$isFull = ($max > 0 && $booked >= $max);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($course["title"]) ?></title>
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
    <h1><?= htmlspecialchars($course["title"]) ?></h1>

    <p>
      <span class="badge">📅 <?= htmlspecialchars(date("d M Y H:i", strtotime($course["course_date"]))) ?></span>
      <span class="badge">⏱ <?= (int)$course["duration_minutes"] ?> mins</span>
      <span class="badge">👥 <?= $booked ?>/<?= $max ?> booked</span>
      <?php if ($isFull): ?>
        <span class="badge" style="border-color: rgba(255,107,107,.35); color:#ff6b6b;">Full</span>
      <?php endif; ?>
    </p>

    <h2>Description</h2>
    <p><?= nl2br(htmlspecialchars($course["description"])) ?></p>

    <hr style="border:0;border-top:1px solid rgba(255,255,255,.1);margin:16px 0;">

    <?php if ($isEnrolled): ?>
      <div class="notice ok">You are already enrolled on this course.</div>
    <?php elseif ($isFull): ?>
      <div class="notice bad">This course is full.</div>
    <?php else: ?>
      <form method="post" action="enrol.php">
        <input type="hidden" name="course_id" value="<?= (int)$courseId ?>">
        <button class="btn btn-primary" type="submit">Enrol</button>
      </form>
    <?php endif; ?>

  </div>
</div>

</body>
</html>
