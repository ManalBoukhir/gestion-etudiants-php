<?php
session_start();
require_once("../config/database.php");

$error = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // 1. Validation empty fields
    if(empty($email) || empty($password)){
        $error = "Tous les champs sont obligatoires";
    }else{

        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if($user && password_verify($password, $user['mot_de_passe'])){

                session_regenerate_id(true);

                $_SESSION['id'] = $user['id'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['role'] = $user['role'];

                header("Location: ../dashboard.php");
                exit();

        }else{
            $error = "Email ou mot de passe incorrect";
        }
    }
}
?>

<link rel="stylesheet" href="../css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5 col-md-5">

    <div class="card p-4">

        <h3 class="text-center mb-3">Login</h3>

        <?php if($error): ?>
            <div class="alert alert-danger">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="email"
                   name="email"
                   class="form-control mb-2"
                   placeholder="Email"
                   required>

            <input type="password"
                   name="password"
                   class="form-control mb-3"
                   placeholder="Password"
                   required>

            <button name="login"
                    class="btn btn-success w-100">
                Login
            </button>

        </form>

    </div>

</div>