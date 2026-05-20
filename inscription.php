<?php
    // echo "<pre>"; var_dump($_POST);
    // echo "</pre>";
    require_once 'config.php';
    $message="";
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $nom=htmlspecialchars(trim($_POST['nom']));
        $email=htmlspecialchars(trim($_POST['email']));
        $password=trim($_POST['mot_de_passe']);
        if(!empty($nom)&& !empty($email) && !empty($password)){
            $password_hache=password_hash($password,PASSWORD_BCRYPT);
            try{
                $requette=$bdd->prepare("INSERT INTO utilisateur(nom,email,mot_de_passe)VALUES (?,?,?)");
                $requette->execute([$nom,$email,$password_hache]);
                $message="<p style='color:green;'>Inscription reussie! Vous pouvez maintenant vous connecter.</p>";
                header("Location:accueil.php");

            }catch(Exception $e){
                $message="<p style='color:red;'>Cette adresse e-mail est deja utilise.</p>";
            }

        } else{
            $message="<p style='color:red;'>veuillez remplir tous les champs obligatoires.</p>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>
   <h2>Creer un compte</h2>
   <?php echo $message; ?>
   <form action="inscription.php" method="POST">
    <label for="nom">Nom d'utlisateur</label><br>
    <input type="text" name="nom" required><br><br>
    <label for="email">adreese Email:</label><br>
    <input type="email" name="email" required><br><br>
    <label for="password">Mot de passe:</label><br>
    <input type="password" name="mot_de_passe" required><br><br>
    <button type="submit">S'inscrire</button>
   </form> 
</body>
</html>