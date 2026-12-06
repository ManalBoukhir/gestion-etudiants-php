<?php
require_once("../includes/admin.php");
require_once("../config/database.php");

if(isset($_POST['add'])){

    $stmt = $pdo->prepare("
        INSERT INTO cours(nom_cours,description)
        VALUES(?,?)
    ");

    $stmt->execute([
        $_POST['nom_cours'],
        $_POST['description']
    ]);

    header("Location: liste.php");
    exit();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4 col-md-6">

<h2>Ajouter cours</h2>

<form method="POST">

<input type="text" name="nom_cours" class="form-control mb-2" placeholder="Nom cours">

<textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>

<button name="add" class="btn btn-success w-100">Ajouter</button>

</form>

</div>