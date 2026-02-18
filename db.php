<?php
// db.php
$host = "plesk.remote.ac";
$db   = "WS411347_WAD_Portfolio";
$user = "WS411347_WAD_Portfolio";
$pass = "WADPortfolio459.";

try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  die("DB connection failed.");
}
