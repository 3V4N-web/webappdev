<?php
require "db.php";
require "auth.php";
require_admin();

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) die("Invalid course.");

$pdo->prepare("DELETE FROM courses WHERE id=?")->execute([$id]);
header("Location: admin_courses.php");
exit;
