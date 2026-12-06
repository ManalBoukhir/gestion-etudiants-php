<?php
require_once("includes/auth.php");
require_once("config/database.php");

$nbUsers = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
$nbEtudiants = $pdo->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();
$nbCours = $pdo->query("SELECT COUNT(*) FROM cours")->fetchColumn();
?>

<link rel="stylesheet" href="css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("includes/navbar.php"); ?>

<div class="container mt-4">

<h2>Welcome <?= $_SESSION['nom'] ?></h2>

<div class="row mt-4">

<div class="col-md-4">
<div class="card p-3">
<h4>Users</h4>
<h2><?= $nbUsers ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h4>Etudiants</h4>
<h2><?= $nbEtudiants ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h4>Cours</h4>
<h2><?= $nbCours ?></h2>
</div>
</div>

</div>
</div>