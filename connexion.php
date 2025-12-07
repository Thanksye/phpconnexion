<?php   
$connexion = new PDO('mysql:host=127.0.0.1;dbname=users_base1','root','');
// if($connexion){
//     echo "valider";
// }
if(isset($_POST['valider'])){
    if(!empty($_POST['email']) AND !empty($_POST['password'])){
        $email = htmlspecialchars($_POST['email']);
        $password = sha1($_POST['password']);
        // Preparation de la requete a la base de donne
        $req = $connexion->prepare("SELECT * FROM users WHERE email =? AND password = ?");
        $req->execute(array($email,$password));
        // compter le resultat obtenu
        $cpt = $req->rowCount();
        // si il y a dans la base de donne les deux elements entrer par l'utlisateur c'est que le compte a ete trouve si non le contraire
        if($cpt==1){
            $message = "Votre compe a bien ete trouve";
        }else{
            $message = "Désole , nous ne trouvons pas ce compte";
        }
     } else{
            $message="Veuillez remplir tous les champs";

        }
    }
    

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de connexion  </title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/all.min.css">
</head>
<body class="bg-light">
    <div class="container">
             <div class="row mt-5">
                 <div class="col-lg-4 bg.white m-auto rounded-top">
                     <h2 class="text-center">Connexion</h2>
                     <p class="text-center text-muted lead">Se connecter à www</p>

                     
                     <form method="POST" action="">
                        <div class="input-group mb-3">
                           <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                           <input type="email" name="email" class="form-control" placeholder="E-mail">
                        </div>
                        <div class="input-group mb-3">
                           <span class="input-group-text"><i class="fa fa-lock"></i></span>
                           <input type="password" name="password" class="form-control" placeholder="Mot de passe">
                        </div>
                        <div class="d-grid">
                            <button type="buton" name="valider" class="btn btn-success">Se Connecter</button>
                              <p class="text-center">
                                <i style="color:purple" >
                                    <?php
                                    if(isset($message)){
                                        echo $message. "<br/>";
                                    }
                                    
                                    ?>

                                </i>
                                
                              
                              N'avez vous pas de compte ?<a href="inscription.php">Inscription</a></p>
                        </div>
                    </form>
                </div>
                 </div>
             </div>
    


    <script src="js/bootstrap.bundle.js"  ></script>
</body>
</html>