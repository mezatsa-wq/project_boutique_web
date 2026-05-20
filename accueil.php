<?php 
    session_start();
    if(!isset($_SESSION['utilisateur_id'])){
        header("location:connection.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'accueil</title>
</head>
<body>
    <h1>Bienvenue dans votre espace, <?php echo htmlspecialchars($_SESSION['utilisateur_nom']); ?> 🎉</h1>
    <p>vous etes connecte avec l'adresse email suivante: <strong><?php echo htmlspecialchars($_SESSION['utilisateur_email']); ?></strong></p>
    <p>ceci est une page d'acceuil securiser , seuls les utilisateur connectees peuvent voir le contenu</p>
    <br>
    <a href="deconnection.php" style="color: red; font-weight:bold;">se deconnecter</a>
</body>
</html>