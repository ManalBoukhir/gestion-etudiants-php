<?php
require_once("../includes/admin.php");
require_once("../config/database.php");

$id = $_GET['id'];

$pdo->prepare("DELETE FROM notes WHERE id=?")->execute([$id]);

header("Location: liste.php");
exit();
?>