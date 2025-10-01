<?php
session_start();

include 'connexion.php';

if (!isset($_SESSION['utilisateurs_id'])) {
    die("Accès non autorisé !");

    
}
$utilisateurs_id = $_SESSION['utilisateurs_id'];

    $image = htmlspecialchars ( $_POST['image']);
    $titre = htmlspecialchars ($_POST['titre']);
    $description = htmlspecialchars ($_POST['description']);
    $adresse = htmlspecialchars ( $_POST['adresse']);
    $ville = htmlspecialchars ( $_POST['ville']);
    $zone = htmlspecialchars ( $_POST['zone']);
    $type_logement = htmlspecialchars ( $_POST['type_logement']);
    $nombre_places = htmlspecialchars ( $_POST['nombre_places']);
    $loyer_par_personne = htmlspecialchars ( $_POST['loyer_par_personne']);
    $regles = htmlspecialchars ( $_POST['regles']);

    $sql = "INSERT INTO colocations ( utilisateurs_id,  image, titre, description, adresse, ville, zone, type_logement, nombre_places, loyer_par_personne,  regles) VALUES (?, ?, ?, ?, ?, ?,?,?,?,?,?)";

    if  ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssssssssss", $utilisateurs_id,$image, $titre, $description,$adresse, $ville, $zone, $type_logement, $nombre_places, $loyer_par_personne, $regles);
    
    if ($stmt->execute()){
       header("Location: ../frontend/colocation.php");
    exit(); 
    }
    else{
        echo"erreur". $stmt->error;
    }
     $stmt->close();
    }
     else {
        echo "Erreur de préparation de la requête : " . $conn->error;
     }
    

    ?>