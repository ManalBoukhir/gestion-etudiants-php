<?php
require_once("../includes/auth.php");
require_once("../config/database.php");

$cours = $pdo->query("SELECT * FROM cours")->fetchAll();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4">

<h2>Cours</h2>

<?php if($_SESSION['role'] == 'admin'): ?>
<a href="ajouter.php" class="btn btn-primary mb-3">Ajouter cours</a>
<?php endif; ?>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Nom</th>
<th>Description</th>

<?php if($_SESSION['role'] == 'admin'): ?>
<th>Actions</th>
<?php endif; ?>
</tr>

<?php foreach($cours as $c): ?>
<tr>
<td><?= $c['id'] ?></td>
<td><?= $c['nom_cours'] ?></td>
<td><?= $c['description'] ?></td>

<?php if($_SESSION['role'] == 'admin'): ?>
<td>
<a href="modifier.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="supprimer.php?id=<?= $c['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
<?php endif; ?>

</tr>
<?php endforeach; ?>

</table>

</div>