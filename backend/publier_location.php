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
    $superficie = htmlspecialchars ( $_POST['superficie']);
    $nombre_pieces = htmlspecialchars ( $_POST['nombre_pieces']);
    $loyer = htmlspecialchars ( $_POST['loyer']);

    $sql = "INSERT INTO locations ( utilisateurs_id,  image, titre, description, adresse, ville, zone, type_logement, superficie, nombre_pieces, loyer) VALUES (?, ?, ?, ?, ?, ?,?,?,?,?,?)";

    if  ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssssssssss", $utilisateurs_id,$image, $titre, $description,$adresse, $ville, $zone, $type_logement, $superficie, $nombre_pieces, $loyer);
    
    if ($stmt->execute()){
       header("Location: ../frontend/location.php");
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