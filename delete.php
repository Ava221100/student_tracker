<?php

include 'includes/database.php';

$id = $_GET['id'];

$query = "DELETE FROM courses WHERE id = :id";

$statement = $db->prepare($query);
$statement->bindValue(':id', $id);
$statement->execute();

header("Location: index.php");

?>