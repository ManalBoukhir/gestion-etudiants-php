<?php
require_once("../includes/auth.php");
require_once("../config/database.php");

$notes = $pdo->query("
SELECT n.id,
       e.nom AS etudiant,
       c.nom_cours,
       n.note
FROM notes n
JOIN etudiants e ON n.etudiant_id = e.id
JOIN cours c ON n.cours_id = c.id
")->fetchAll();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4">

<h2>Notes</h2>

<?php if($_SESSION['role']=='admin'): ?>
<a href="ajouter.php" class="btn btn-primary mb-3">Ajouter note</a>
<?php endif; ?>

<table class="table table-bordered">

<tr>
<th>Etudiant</th>
<th>Cours</th>
<th>Note</th>

<?php if($_SESSION['role']=='admin'): ?>
<th>Actions</th>
<?php endif; ?>
</tr>

<?php foreach($notes as $n): ?>
<tr>
<td><?= $n['etudiant'] ?></td>
<td><?= $n['nom_cours'] ?></td>
<td><?= $n['note'] ?></td>

<?php if($_SESSION['role']=='admin'): ?>
<td>
<a href="modifier.php?id=<?= $n['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="supprimer.php?id=<?= $n['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
<?php endif; ?>

</tr>
<?php endforeach; ?>

</table>

</div>