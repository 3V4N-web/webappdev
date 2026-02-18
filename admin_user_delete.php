<?php
require "db.php";
require "auth.php";
require_admin();

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) die("Invalid user.");

$pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
header("Location: admin_users.php");
exit;
