<?php
    require 'db.php';

  $pdo->query("TRUNCATE TABLE payments"); 

    header('Location: index.php');
?>
