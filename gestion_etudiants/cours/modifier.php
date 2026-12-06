<?php
require_once("../includes/admin.php");
require_once("../config/database.php");

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM cours WHERE id=?");
$stmt->execute([$id]);
$c = $stmt->fetch();

if(isset($_POST['update'])){

    $stmt = $pdo->prepare("
        UPDATE cours
        SET nom_cours=?, description=?
        WHERE id=?
    ");

    $stmt->execute([
        $_POST['nom_cours'],
        $_POST['description'],
        $id
    ]);

    header("Location: liste.php");
    exit();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4 col-md-6">

<h2>Modifier cours</h2>

<form method="POST">

<input type="text" name="nom_cours" value="<?= $c['nom_cours'] ?>" class="form-control mb-2">

<textarea name="description" class="form-control mb-2"><?= $c['description'] ?></textarea>

<button name="update" class="btn btn-warning w-100">Modifier</button>

</form>

</div>