<?php
    session_start();
    if(isset($_SESSION['utilisateur_id'])){
        header("Location:acceuil.php");
        exit();
    }
    require_once 'config.php';
    $message="";
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $email=htmlspecialchars(trim($_POST['email']));
        $password=trim($_POST['mot_de_passe']);
        if(!empty($email) && !empty($password)){
            try{
                $requette= $bdd->prepare("SELECT * FROM utilisateur WHERE email=?");
                $requette->execute([$email]);
                $utilisateur=$requette->fetch();
                if($utilisateur&& password_verify($password,$utilisateur['mot_de_passe'])){
                    $_SESSION['utilisateur_id']=$utilisateur['id'];
                    $_SESSION['utilisateur_nom']=$utilisateur['nom'];
                    $_SESSION['utilisateur_email']=$utilisateur['email'];
                    header("Location:accueil.php");
                    exit(); 
                }else{
                    $message="<p style='color:red;'>Identifiants incorrects.</p>";
                }
            }catch(Exception $e){
                $message="<p style= 'color:red;'>Une erreur est survenue:" . $e->getMessage()."</p>";
            }
        }else{
            $message="<p style='color:red;'>Veuillez remplir tous les champs.</p>";

        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>connection</title>
</head>
<body>
    <h2>se Connecter</h2>
    <?php echo $message ;?>
    <form action="connection.php" method="POST">
    <label for="email">adreese Email:</label><br>
    <input type="email" name="email" required><br><br>
    <label for="password">Mot de passe:</label><br>
    <input type="password" name="mot_de_passe" required><br><br>
    <button type="submit">S'inscrire</button>
   </form> 
    <p>pas encore de compte? <a href="inscription.php">Inscrivez-vous ici</a></p>
</body>
</html>
