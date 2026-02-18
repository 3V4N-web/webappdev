<?php
session_start();

function require_login() {
  if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
  }
}

function require_admin() {
  require_login();
  if (!isset($_SESSION["access_level"]) || (int)$_SESSION["access_level"] < 2) {
    die("Forbidden");
  }
}
