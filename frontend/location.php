<?php
session_start();
include '../backend/connexion.php';

$sql = "SELECT * FROM locations ORDER BY date_publication DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Annonces de Location</title>
    <link rel="stylesheet" href="styles/location.css"> 
</head>
<body>
     <?php include 'nav.php'; ?>


    <h2>Nos annonces de location</h2>

    <div class="annonces-container">
        <?php while ($row = $result->fetch_assoc()) : ?>
            <div class="annonce">
                <?php if (!empty($row['image'])) : ?>
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Image logement" style="width: 100%;">
                <?php endif; ?>

                <h3><?php echo htmlspecialchars($row['titre']); ?></h3>
                <p><strong>Adresse :</strong> <?php echo htmlspecialchars($row['adresse']) . ', ' . htmlspecialchars($row['ville']); ?></p>
                <p><strong>Zone :</strong> <?php echo htmlspecialchars($row['zone']); ?></p>
                <p><strong>Type :</strong> <?php echo htmlspecialchars($row['type_logement']); ?></p>
                <p><strong>Superficie :</strong> <?php echo htmlspecialchars($row['superficie']); ?> m²</p>
                <p><strong>Pièces :</strong> <?php echo htmlspecialchars($row['nombre_pieces']); ?></p>
                <p><strong>Loyer :</strong> <?php echo number_format($row['loyer'], 0, ',', ' '); ?> FCFA / mois</p>
                <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                
                <?php if (isset($_SESSION['utilisateurs_id'])): ?>
                    <a href="Confirmation.php?id=<?php echo $row['id']; ?>" class="btn">Réserver</a>
                <?php else: ?>
                    <p><a href="auth/connexion.php" class="btn">Connectez-vous pour réserver</a></p>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>

</body>
</html>
