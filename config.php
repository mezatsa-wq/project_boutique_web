<?php
    $host= 'localhost';
    $db_name='boutique_php';
    $username='root';
    $password='';
    try{
        $bdd=new PDO("mysql:host=$host;dbname=$db_name",$username,$password);
        $bdd->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);//force PDO a lever une exception une alertrer claire des qu'une requete sql comporte une erreur(indispensable pour les debogage)
    }catch(Exception $e){
        die("Erreur de conncetion a la base de donnees :" . $e->getMessage());
    }
?>