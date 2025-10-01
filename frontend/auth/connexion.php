<?php
session_start();

include '../../backend/connexion.php';

if (isset($_SESSION['utilisateurs_id'])) {
    header('Location: ../espace.php');
    exit();
}
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="inscription.css">

<title>Connexion</title>
</head>
<body>

<div class="form-container">
  <h2>Connexion</h2>
  <form action="../../backend/connect.php" method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button type="submit">Se connecter</button>
    <div class=>
            <p>Pas de compte ? <a href="inscription.php">Se connecter</a></p>
        </div>
  </form>
  
</div>

</body>
</html>
