
<?php
session_start();

include '../../backend/connexion.php';

if (isset($_SESSION['utilisateurs_id'])) {
    header('Location: ../espace.php');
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
        <h2>Inscription</h2>
        <form action="../../backend/inscription.php" method="POST" >
            <input type="text" name="nom" placeholder="Noms" required>
            <input type="text" name="prenom" placeholder="Prénom" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="tel" name="telephone" placeholder="Téléphone" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe" required>

            <fieldset>
                <legend>Rôle</legend>
                <select name="role" id="role" required onchange="showProprietaireFields()">
                    <option value="" disabled selected>Choisir un rôle</option>
                    <option value="locataire">Locataire / Colocataire</option>
                    <option value="proprietaire">Propriétaire / Agence</option>
                </select>
            </fieldset>

            <div id="proprietaireFields" class="hidden-fields">
                <input type="text" name="adresse" placeholder="Adresse du propriétaire">
                <label for="documents">Documents justificatifs (identité, attestation...)</label>
                <input type="file" name="documents[]" multiple>
            </div>

            <button type="submit">S'inscrire</button>
            <div class=>
            <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
        </div>
        </form>
    </div>

    <script>
        function showProprietaireFields() {
            var role = document.getElementById("role").value;
            var fields = document.getElementById("proprietaireFields");
            if(role === "proprietaire") {
                fields.classList.remove("hidden-fields");
            } else {
                fields.classList.add("hidden-fields");
            }
        }
    </script>
</body>
</html>