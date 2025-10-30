<?php
  require 'db.php';

  $reason = $_POST['reason'];
  $amount = $_POST['amount'];

  if (!empty($reason) && !empty($amount)) {
    $sql = "INSERT INTO payments (reason, amount, date) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$reason, $amount, date('Y-m-d H:i:s')]);
  }

  header('Location: index.php');
?>
