<?php
require_once("../includes/admin.php");
require_once("../config/database.php");

$etudiants = $pdo->query("SELECT * FROM etudiants")->fetchAll();
$cours = $pdo->query("SELECT * FROM cours")->fetchAll();

if(isset($_POST['add'])){

    $stmt = $pdo->prepare("
        INSERT INTO notes(etudiant_id,cours_id,note)
        VALUES(?,?,?)
    ");

    $stmt->execute([
        $_POST['etudiant_id'],
        $_POST['cours_id'],
        $_POST['note']
    ]);

    header("Location: liste.php");
    exit();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4 col-md-6">

<h2>Ajouter note</h2>

<form method="POST">

<select name="etudiant_id" class="form-control mb-2">
<?php foreach($etudiants as $e): ?>
<option value="<?= $e['id'] ?>"><?= $e['nom'] ?></option>
<?php endforeach; ?>
</select>

<select name="cours_id" class="form-control mb-2">
<?php foreach($cours as $c): ?>
<option value="<?= $c['id'] ?>"><?= $c['nom_cours'] ?></option>
<?php endforeach; ?>
</select>

<input type="number" step="0.01" name="note" class="form-control mb-2" placeholder="Note">

<button name="add" class="btn btn-success w-100">Ajouter</button>

</form>

</div>