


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
        <h2>Publier un logement</h2>
        <form action="../../backend/publier_colocation.php" method="POST" >

            <label for="image">Image du logement :</label>
            <input type="file" name="image">
            <input type="text" name="titre" placeholder="Titre" required>
            <textarea name="description" placeholder="Description"  required></textarea>
            <input type="text" name="adresse" placeholder="Adresse" required>
            <input type="text" name="ville" placeholder="Ville" required>
             <input type="text" name="zone" placeholder="Zone" required>
             <select name="type_logement" id="type_logement" required>
            <option value="" disabled selected>Choisir un type_logement</option>
            <option value="Appartement">Appartement</option>
            <option value="Maison">Maison</option>
            <option value="Studio">Studio</option>
            <option value="Chambre">Chambre</option>
        </select>
            <input type="number" name="nombre_places" placeholder="Nombre_places" required>
            <input type="number" name="loyer_par_personne" placeholder="Loyer_par_personne" required>
            <input type="text" name="regles" placeholder="Regles" required>


            <button type="submit">Publier</button>

        </form>
    </div>
