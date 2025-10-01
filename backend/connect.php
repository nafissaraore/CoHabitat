<?php
session_start();

include 'connexion.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = htmlspecialchars($_POST['email']);
    
    $password = $_POST['password']; 

    $stmt = $conn->prepare("SELECT id, mot_de_passe FROM utilisateurs WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['mot_de_passe'];

        if (password_verify($password, $hashed_password)) {
            $_SESSION['utilisateurs_id'] = $row['id'];
            header('Location: ../frontend/espace.php');
            exit(); 
        } else {
            echo 'Email ou mot de passe incorrect.';
        }
    } 
}
?>