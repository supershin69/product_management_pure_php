<?php
require_once("../database/connection.php");

$id = $_GET['id'];
$sql_query = 'DELETE FROM category WHERE id=?';
$res = $pdo->prepare($sql_query);
$res->execute([$id]);

header("Location:./create.php");