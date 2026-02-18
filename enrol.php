<?php
require "db.php";
require "auth.php";
require_login();

if ($_SERVER["REQUEST_METHOD"] !== "POST") die("Invalid request.");

$userId = (int)$_SESSION["user_id"];
$courseId = isset($_POST["course_id"]) ? (int)$_POST["course_id"] : 0;
if ($courseId <= 0) die("Invalid course.");

// already enrolled?
$chk = $pdo->prepare("SELECT 1 FROM enrolments WHERE user_id=? AND course_id=?");
$chk->execute([$userId, $courseId]);
if ($chk->fetchColumn()) {
  header("Location: my-courses.php");
  exit;
}

// capacity check
$maxStmt = $pdo->prepare("SELECT max_attendees FROM courses WHERE id=?");
$maxStmt->execute([$courseId]);
$max = (int)$maxStmt->fetchColumn();
if (!$max) die("Course not found.");

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM enrolments WHERE course_id=?");
$countStmt->execute([$courseId]);
$booked = (int)$countStmt->fetchColumn();

if ($booked >= $max) die("Course is full.");

// enrol
$ins = $pdo->prepare("INSERT INTO enrolments (user_id, course_id) VALUES (?, ?)");
$ins->execute([$userId, $courseId]);

header("Location: my-courses.php");
exit;
