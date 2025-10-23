<?php require_once("../database/connection.php"); ?>

<?php
  try {
    $id = $_GET['id'];
    $delete_query = 'DELETE FROM product WHERE id=?';
    $delete_data = $pdo->prepare($delete_query);
    $delete_data->execute([$id]);
    header("Location:./list.php");
    exit();
    
  } catch(PDOException $e) {
    echo "Database error" . $e;
  }
  
?>