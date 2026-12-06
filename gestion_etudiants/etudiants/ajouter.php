<?php
require_once("../includes/admin.php");
require_once("../config/database.php");

$error = "";

if(isset($_POST['add'])){

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];
    $email = $_POST['email'];

    if(empty($nom) || empty($prenom) || empty($email)){
        $error = "Champs obligatoires";
    }else{

        $stmt = $pdo->prepare("
            INSERT INTO etudiants(nom,prenom,age,email,created_by)
            VALUES(?,?,?,?,?)
        ");

        $stmt->execute([
            $nom,$prenom,$age,$email,$_SESSION['id']
        ]);

        header("Location: liste.php");
        exit();
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("../includes/navbar.php"); ?>

<div class="container mt-4 col-md-6">

<h2>Ajouter étudiant</h2>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

<input type="text" name="nom" class="form-control mb-2" placeholder="Nom">

<input type="text" name="prenom" class="form-control mb-2" placeholder="Prénom">

<input type="number" name="age" class="form-control mb-2" placeholder="Age">

<input type="email" name="email" class="form-control mb-2" placeholder="Email">

<button name="add" class="btn btn-success w-100">Ajouter</button>

</form>

</div>