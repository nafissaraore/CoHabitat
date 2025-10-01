<?php
session_start();
include '../backend/connexion.php';


$logement_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM locations WHERE id = ?");
$stmt->bind_param("i", $logement_id);
$stmt->execute();
$result = $stmt->get_result();

$logement = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail du logement</title> 
</head>
<body>
     <?php include 'nav.php'; ?>

<div class="detail-container">
    <h2><?php echo htmlspecialchars($logement['titre']); ?></h2>

    <?php if (!empty($logement['image'])): ?>
        <img src="<?php echo htmlspecialchars($logement['image']); ?>" alt="Image du logement" style="width: 100%; max-width: 500px;">
    <?php endif; ?>

    <p><strong>Adresse :</strong> <?php echo htmlspecialchars($logement['adresse']); ?>, <?php echo htmlspecialchars($logement['ville']); ?></p>
    <p><strong>Zone :</strong> <?php echo htmlspecialchars($logement['zone']); ?></p>
    <p><strong>Type :</strong> <?php echo htmlspecialchars($logement['type_logement']); ?></p>
    <p><strong>Superficie :</strong> <?php echo htmlspecialchars($logement['superficie']); ?> m²</p>
    <p><strong>Nombre de pièces :</strong> <?php echo htmlspecialchars($logement['nombre_pieces']); ?></p>
    <p><strong>Loyer :</strong> <?php echo number_format($logement['loyer'], 0, ',', ' '); ?> FCFA / mois</p>
    <p><strong>Description :</strong><br><?php echo nl2br(htmlspecialchars($logement['description'])); ?></p>

    <?php if (isset($_SESSION['utilisateurs_id'])): ?>
        <form action="../backend/reserver.php" method="POST">
            <input type="hidden" name="logement_id" value="<?php echo $logement['id']; ?>">
            <button type="submit" class="btn">Confirmer la réservation</button>
        </form>
       
    <?php endif; ?>
</div>

</body>
</html>
