<?php
require_once("../includes/admin.php");
require_once("../config/database.php");

$id = $_GET['id'];

$stmt = $pdo->prepare("
SELECT * FROM notes WHERE id=?
");
$stmt->execute([$id]);
$note = $stmt->fetch();

$etudiants = $pdo->query("SELECT * FROM etudiants")->fetchAll();
$cours = $pdo->query("SELECT * FROM cours")->fetchAll();

if(isset($_POST['update'])){

    $stmt = $pdo->prepare("
        UPDATE notes
        SET etudiant_id=?,
            cours_id=?,
            note=?
        WHERE id=?
    ");

    $stmt->execute([
        $_POST['etudiant_id'],
        $_POST['cours_id'],
        $_POST['note'],
        $id
    ]);

    header("Location: liste.php");
    exit();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4 col-md-6">

<h2>Modifier note</h2>

<form method="POST">

<select name="etudiant_id" class="form-control mb-2">

<?php foreach($etudiants as $e): ?>

<option value="<?= $e['id'] ?>"
<?= ($e['id'] == $note['etudiant_id']) ? 'selected' : '' ?>>

<?= $e['nom'] ?>

</option>

<?php endforeach; ?>

</select>

<select name="cours_id" class="form-control mb-2">

<?php foreach($cours as $c): ?>

<option value="<?= $c['id'] ?>"
<?= ($c['id'] == $note['cours_id']) ? 'selected' : '' ?>>

<?= $c['nom_cours'] ?>

</option>

<?php endforeach; ?>

</select>

<input type="number"
step="0.01"
name="note"
value="<?= $note['note'] ?>"
class="form-control mb-2">

<button class="btn btn-warning w-100" name="update">
Modifier
</button>

</form>

</div>