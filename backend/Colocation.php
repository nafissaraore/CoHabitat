<?php
session_start();

include 'connexion.php';

if (!isset($_SESSION['utilisateurs_id'])) {
    die("Accès non autorisé !");

    }


$utilisateurs_id = $_SESSION['utilisateurs_id'];


    $age = htmlspecialchars ($_POST['age']);
    $genre = htmlspecialchars ($_POST['genre']);
    $budget = htmlspecialchars ( $_POST['budget']);
    $zone_preferenc = htmlspecialchars ( $_POST['zone_preference']);
    $habitudes = htmlspecialchars ( $_POST['habitudes']);



    $sql = "INSERT INTO colocataires ( utilisateurs_id,  age, genre, budget, zone_preference, habitudes ) VALUES (?, ?, ?, ?, ?, ?)";

    if  ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssssss", $utilisateurs_id,$age, $genre, $budget,$zone_preference, $habitudes);
    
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