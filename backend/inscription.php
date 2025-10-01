<?php
include 'connexion.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars ($_POST['nom']);
    $prenom = htmlspecialchars ($_POST['prenom']);
    $email = htmlspecialchars ( $_POST['email']);
    $telephone = htmlspecialchars ( $_POST['telephone']);
    $password = ( $_POST['password']);
    $confirm_password = ($_POST['confirm_password']);
    $role = htmlspecialchars(trim($_POST['role']));
    $adresse = isset($_POST['adresse']) ? htmlspecialchars(trim( $_POST['adresse'])) : NULL;

    if ($password !== $confirm_password) {
        die("Les mots de passe ne correspondent pas !");
    }
    
     
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
$sql = "SELECT * FROM utilisateurs WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows > 0) {
    echo "Cet email est déjà utilisé.";
} else {
    

    $sql = "INSERT INTO utilisateurs ( nom, prenom, email, telephone, mot_de_passe, role, adresse ) VALUES (?, ?, ?, ?, ?, ?, ?)";

    if  ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssssss", $nom, $prenom, $email,$telephone, $hashed_password, $role, $adresse );
    
    if ($stmt->execute()){
       header("Location: ../frontend/auth/connexion.php");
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
    }
}
    ?>