<?php
include('db_connect.php');

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $sql = "DELETE FROM posts WHERE id = $id";
  $conn->query($sql);
}

header("Location: index.php");
?>
