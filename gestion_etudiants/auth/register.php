<?php
require_once("../config/database.php");

$error = "";
$success = "";

if(isset($_POST['register'])){

    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = "user";

    if(empty($nom) || empty($email) || empty($password)){
        $error = "Tous les champs sont obligatoires";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Email invalide";
    }
    elseif(strlen($password) < 8){
        $error = "Mot de passe doit avoir 8 caractères minimum";
    }
    else{

        $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE email=?");
        $check->execute([$email]);

        if($check->rowCount() > 0){
            $error = "Email déjà utilisé";
        }else{

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO utilisateurs(nom,email,mot_de_passe,role)
                VALUES(?,?,?,?)
            ");

            $stmt->execute([$nom,$email,$hash,$role]);

            $success = "Inscription réussie";
        }
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">

<div class="container mt-5 col-md-5">

<h2>Register</h2>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form method="POST">

<input type="text" name="nom" class="form-control mb-2" placeholder="Nom">

<input type="email" name="email" class="form-control mb-2" placeholder="Email">

<input type="password" name="password" class="form-control mb-2" placeholder="Password">

<button name="register" class="btn btn-primary w-100">Register</button>

</form>
</div>