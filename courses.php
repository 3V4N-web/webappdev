<?php
require "db.php";
require "auth.php";
require_login();

$stmt = $pdo->query("
  SELECT c.*,
    (SELECT COUNT(*) FROM enrolments e WHERE e.course_id = c.id) AS booked
  FROM courses c
  WHERE c.course_date >= NOW()
  ORDER BY c.course_date ASC
");
$courses = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Courses</title>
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
      <a class="active" href="courses.php">Courses</a>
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
    <h1>Courses</h1>
    <p>Browse upcoming courses and view how many spaces are booked.</p>

    <?php if (!$courses): ?>
      <div class="notice">No upcoming courses.</div>
    <?php else: ?>
      <table class="table">
        <tr>
          <th>Course</th>
          <th>Date</th>
          <th>Duration</th>
          <th>Booked</th>
          <th></th>
        </tr>

        <?php foreach ($courses as $c): ?>
          <?php
            $booked = (int)$c["booked"];
            $max    = (int)$c["max_attendees"];
            $isFull = ($max > 0 && $booked >= $max);
          ?>
          <tr>
            <td>
              <strong><?= htmlspecialchars($c["title"]) ?></strong><br>
              <small><?= htmlspecialchars($c["description"]) ?></small>
            </td>

            <td><?= htmlspecialchars(date("d M Y H:i", strtotime($c["course_date"]))) ?></td>

            <td><?= (int)$c["duration_minutes"] ?> mins</td>

            <td>
              <span class="badge"><?= $booked ?>/<?= $max ?></span>
              <?php if ($isFull): ?>
                <span class="badge" style="border-color: rgba(255,107,107,.35); color:#ff6b6b;">Full</span>
              <?php endif; ?>
            </td>

            <td style="white-space:nowrap;">
  <?php if ($isFull): ?>
    <button class="btn" type="button" disabled style="opacity:.5; cursor:not-allowed;">Full</button>
  <?php else: ?>
    <a class="btn btn-primary" href="course.php?id=<?= (int)$c["id"] ?>">Enrol</a>
  <?php endif; ?>
</td>

          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
