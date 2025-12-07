<?php
try {
    // Connexion à la base de données
    $connexion = new PDO('mysql:host=127.0.0.1;dbname=users_base1', 'root', '');
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Si le formulaire est soumis
if (isset($_POST['valider'])) {
    // Vérification que tous les champs sont remplis
    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['password'])) {

        // Sécurisation des champs
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $email = htmlspecialchars($_POST['email']);
        $mdp = sha1($_POST['password']); // tu peux plus tard remplacer par password_hash()

        // Vérification de la longueur du mot de passe
        if (strlen($_POST['password']) < 7) {
            $message = "Votre mot de passe est trop court (au moins 7 caractères)";
        } elseif (strlen($nom) > 25 || strlen($prenom) > 50) {
            $message = "Votre nom ou prénom est trop long";
        } else {
            // Vérification si l'email existe déjà
            $testmail = $connexion->prepare("SELECT * FROM users WHERE email = ?");
            $testmail->execute(array($email));
            
            $controlmail= $testmail->rowCount();
            if ($controlmail== 0) {
                // Insertion de l'utilisateur
                $insertion = $connexion->prepare("INSERT INTO users (nom, prenom, email, password) VALUES (?, ?, ?, ?)");
                $insertion->execute(array($nom, $prenom, $email, $mdp));
                $message = "Votre compte a été créé avec succès !";
            } else {
                $message = "Oups ! L'adresse email est déjà utilisée.";
            }
        }
    } else {
        $message = "Veuillez remplir tous les champs";
    }
}
?>








<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'inscription </title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/all.min.css">
</head>
<body class="bg-light">
    <div class="container">
             <div class="row mt-5">
                 <div class="col-lg-4 bg.white m-auto rounded-top">
                     <h2 class="text-center">Inscription</h2>
                     <p class="text-center text-muted lead">Simple et rapide</p>

                     <form method="POST" action="">
                        <div class="input-group mb-3">
                           <span class="input-group-text"><i class="fa fa-user"></i></span>
                           <input type="text" name="nom" class="form-control" placeholder="Nom">
                        </div>

                        <div class="input-group mb-3">
                           <span class="input-group-text"><i class="fa fa-user"></i></span>
                           <input type="text" name="prenom" class="form-control" placeholder="Prenom">
                        </div>
                        <div class="input-group mb-3">
                           <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                           <input type="email" name="email" class="form-control" placeholder="E-mail">
                        </div>
                        <div class="input-group mb-3">
                           <span class="input-group-text"><i class="fa fa-lock"></i></span>
                           <input type="password" name="password" class="form-control" placeholder="Mot de passe">
                        </div>
                        <div class="d-grid">
                            <button type="buton" name="valider" class="btn btn-success">S'inscrire</button>
                            <p class="text-center text-muted"><i style="color: brown">
                                <?php 
                                if(isset($message)){
                                    echo $message. "<br/>";
                                }
                                 ?></i>
                                En cliquant sur <a href="">S'inscrire</a>, vous acceptez nos <a href="">Conditions général</a>, notre <a href="">Politique de confidentialités</a> et notre <a href="">Politiques d'utlisation</a> des cookies.</p>
                              <p class="text-center">Avez vous déjà un compte ?<a href="connexion.php">Connexion</a></p>
                        </div>
                    </form>
                </div>
                 </div>
             </div>
    


    <script src="js/bootstrap.bundle.js"  ></script>
</body>
</html>