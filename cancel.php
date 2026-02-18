<?php
require "db.php";
require "auth.php";
require_login();

if ($_SERVER["REQUEST_METHOD"] !== "POST") die("Invalid request.");

$userId = (int)$_SESSION["user_id"];
$courseId = (int)($_POST["course_id"] ?? 0);
if ($courseId <= 0) die("Invalid course.");

$stmt = $pdo->prepare("DELETE FROM enrolments WHERE user_id=? AND course_id=?");
$stmt->execute([$userId, $courseId]);

header("Location: my-courses.php");
exit;
