<?php
  
  require 'db.php';

  $id = $_GET['id'];

  if (!empty($id)) {
    $sql = "DELETE FROM payments WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
  }

  
  header('Location: index.php');
?>
