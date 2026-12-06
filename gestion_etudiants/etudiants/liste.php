<?php
require_once("../includes/auth.php");
require_once("../config/database.php");

$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
}

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

if($search != ""){
    $stmt = $pdo->prepare("
        SELECT * FROM etudiants
        WHERE nom LIKE ?
        LIMIT $start,$limit
    ");
    $stmt->execute(["%$search%"]);
    $etudiants = $stmt->fetchAll();

    $count = $pdo->prepare("
        SELECT COUNT(*) FROM etudiants
        WHERE nom LIKE ?
    ");
    $count->execute(["%$search%"]);
    $total = $count->fetchColumn();

}else{
    $etudiants = $pdo->query("
        SELECT * FROM etudiants
        LIMIT $start,$limit
    ")->fetchAll();

    $total = $pdo->query("
        SELECT COUNT(*) FROM etudiants
    ")->fetchColumn();
}

$pages = ceil($total / $limit);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4">

<h2>Liste des étudiants</h2>

<?php if($_SESSION['role'] == 'admin'): ?>
<a href="ajouter.php" class="btn btn-primary mb-3">Ajouter</a>
<?php endif; ?>

<form method="GET" class="mb-3">
<input type="text" name="search" class="form-control" placeholder="Recherche..." value="<?= $search ?>">
</form>

<table class="table table-bordered table-striped">
<tr>
<th>ID</th>
<th>Nom</th>
<th>Prénom</th>
<th>Age</th>
<th>Email</th>
<th>Actions</th>
</tr>

<?php foreach($etudiants as $e): ?>
<tr>
<td><?= $e['id'] ?></td>
<td><?= $e['nom'] ?></td>
<td><?= $e['prenom'] ?></td>
<td><?= $e['age'] ?></td>
<td><?= $e['email'] ?></td>

<td>
<?php if($_SESSION['role'] == 'admin'): ?>
<a href="modifier.php?id=<?= $e['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="supprimer.php?id=<?= $e['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>

</table>

<nav>
<ul class="pagination">
<?php for($i=1;$i<=$pages;$i++): ?>
<li class="page-item">
<a class="page-link" href="?page=<?= $i ?>&search=<?= $search ?>">
<?= $i ?>
</a>
</li>
<?php endfor; ?>
</ul>
</nav>

</div>
