
<?php
session_start();

include '../../backend/connexion.php';

if (isset($_SESSION['utilisateurs_id'])) {
    header('Location: ../colocation.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="inscription.css">
</head>
<body>


    <div class="form-container">
        <h2>Colocataire</h2>
        <form action="../../backend/Colocation.php" method="POST" >
            <input type="number" name="age" placeholder="Age" required>
             <select name="genre" id="genre" required>
            <option value="" disabled selected>Choisir un genre</option>
            <option value="Masculin">Masculin</option>
            <option value="Féminin">Féminin</option>
            <option value="Autre">Autre</option>
        </select>
            <input type="number" name="budget" placeholder="Budget" required>
            <input type="text" name="zone_preference" placeholder="Zone_Preference" required>
            <input type="text" name="habitudes" placeholder="Habitudes" required>
  
            <button type="submit">Colocataire</button>

        </form>
    </div>
