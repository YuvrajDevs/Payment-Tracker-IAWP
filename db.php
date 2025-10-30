<?php
    $host = '127.0.0.1';
  $db_name = 'tracker_db';
  $username = 'root';
  $password = '';   

  try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  } catch(PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
  }
?>
