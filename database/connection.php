<?php

$serverName = "localhost";
$username = "root";
$password = "";

try {
  $pdo = new PDO("mysql:host=$serverName;dbname=php_mini_project", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  //echo "Database successfully connected";
} catch(PDOException $e) {
  echo "Connection failed..." . $e;
}