<?php
require_once("../includes/admin.php");
require_once("../config/database.php");

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id=?");
$stmt->execute([$id]);
$e = $stmt->fetch();

if(isset($_POST['update'])){

    $stmt = $pdo->prepare("
        UPDATE etudiants
        SET nom=?, prenom=?, age=?, email=?
        WHERE id=?
    ");

    $stmt->execute([
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['age'],
        $_POST['email'],
        $id
    ]);

    header("Location: liste.php");
    exit();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4 col-md-6">

<h2>Modifier étudiant</h2>

<form method="POST">

<input type="text" name="nom" value="<?= $e['nom'] ?>" class="form-control mb-2">

<input type="text" name="prenom" value="<?= $e['prenom'] ?>" class="form-control mb-2">

<input type="number" name="age" value="<?= $e['age'] ?>" class="form-control mb-2">

<input type="email" name="email" value="<?= $e['email'] ?>" class="form-control mb-2">

<button name="update" class="btn btn-warning w-100">Modifier</button>

</form>

</div>