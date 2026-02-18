<?php
require "auth.php";
require_login();

if ((int)$_SESSION["access_level"] >= 2) {
  header("Location: admin_courses.php");
} else {
  header("Location: courses.php");
}
exit;
