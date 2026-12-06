<?php
require_once("../includes/admin.php");
require_once("../config/database.php");

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM etudiants WHERE id=?");
$stmt->execute([$id]);

header("Location: liste.php");
exit();
?>