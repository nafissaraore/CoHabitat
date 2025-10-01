<?php
session_start();
include '../backend/connexion.php';

if (!isset($_SESSION['utilisateurs_id'])) {
    header('Location: auth/connexion.php');
    exit();
}

$utilisateurs_id = $_SESSION['utilisateurs_id'];
$utilisateur_info = null;

$stmt = $conn->prepare("SELECT nom, prenom, email, telephone, role FROM utilisateurs WHERE id = ?");
$stmt->bind_param("i", $utilisateurs_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $utilisateur_info = $result->fetch_assoc();
} else {
    session_unset();
    session_destroy();
    header('Location: auth/connexion.php');
    exit();
}

$sql = "SELECT * FROM locations WHERE utilisateurs_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $utilisateurs_id);
$stmt->execute();
$logements = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace Personnel</title>
<link rel="stylesheet" href="styles/location.css">
    <link rel="stylesheet" href="styles/espace.css">
</head>
<body>
 <?php include 'nav.php'; ?>
<div class="profil-container">
    <?php if ($utilisateur_info): ?>
        <h1><?php echo htmlspecialchars($utilisateur_info['prenom']); ?></h1>

        <div class="info-group"><strong>Nom :</strong> <span><?php echo htmlspecialchars($utilisateur_info['nom']); ?></span></div>
        <div class="info-group"><strong>Prénom :</strong> <span><?php echo htmlspecialchars($utilisateur_info['prenom']); ?></span></div>
        <div class="info-group"><strong>Email :</strong> <span><?php echo htmlspecialchars($utilisateur_info['email']); ?></span></div>
        <div class="info-group"><strong>Téléphone :</strong> <span><?php echo htmlspecialchars($utilisateur_info['telephone']); ?></span></div>

        <div class="info-group">
            <strong></strong>
            <span>
            <?php
            $role = htmlspecialchars($utilisateur_info['role']);
            if ($role == 'locataire') {
                echo '<a href="location.php" class="btn">Locataire</a>';
                echo '<a href="auth/insccolocataire.php" class="btn">Colocataire</a>';
            } else {
                echo '<a href="auth/location.php" class="btn">Publier une location</a>';
                echo '<a href="auth/colocation.php" class="btn">Publier une colocation</a>';
            }
            ?>
            </span>
        </div>

    <?php else: ?>
        <p>Une erreur est survenue. Veuillez réessayer.</p>
    <?php endif; ?>
</div>
<?php if ($role == 'proprietaire') : ?>

<h2> Mes annonces de location</h2>

<div class="annonces-container">
    <?php while ($row = $logements->fetch_assoc()) : ?>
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
        </div>
    <?php endwhile; ?>
</div>
<?php endif; ?>

<?php if ($role == 'proprietaire') : ?>
    <h2> Réservations reçues</h2>

    <?php
    $sql = "
        SELECT 
            r.id AS reservation_id,
            r.date_reservation,
            r.statut,
            r.locataire_id,
            r.logement_id,
            u.nom AS u_nom,
            u.prenom AS u_prenom,
            u.email AS u_email,
            u.telephone AS loc_tel,
            l.titre AS logement_titre
        FROM reservations r
        JOIN utilisateurs u ON r.locataire_id = u.id
        JOIN locations l ON r.logement_id = l.id
        WHERE l.utilisateurs_id = ?
        ORDER BY r.date_reservation DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $utilisateurs_id);
    $stmt->execute();
    $reservations = $stmt->get_result();
    ?>

    <?php if ($reservations->num_rows > 0): ?>
        <div class="reservations-list">
            <?php while ($res = $reservations->fetch_assoc()): ?>
                <div class="reservation-item">
                    <p><strong>Logement :</strong> <?php echo htmlspecialchars($res['logement_titre']); ?></p>
                    <p><strong>Locataire :</strong> <?php echo htmlspecialchars($res['u_prenom'] . ' ' . $res['u_nom']); ?></p>
                    <p><strong>Contact :</strong> <?php echo htmlspecialchars($res['u_email'] . ' / ' . $res['loc_tel']); ?></p>
                    <p><strong>Date :</strong> <?php echo htmlspecialchars($res['date_reservation']); ?></p>
                    <p><strong>Statut :</strong> <?php echo htmlspecialchars($res['statut']); ?></p>

                    <?php if ($res['statut'] == 'en_attente'): ?>
                        <form action="../backend/reservation_action.php" method="POST" style="margin-top:10px;">
                            <input type="hidden" name="reservation_id" value="<?php echo $res['reservation_id']; ?>">
                            <button type="submit" name="action" value="acceptee"> Accepter</button>
                            <button type="submit" name="action" value="refusee"> Refuser</button>
                        </form>
                    <?php endif; ?>

                    <?php if ($res['statut'] === 'acceptee'): ?>
                        <a href="messagerie.php?logement_id=<?php echo $res['logement_id']; ?>&utilisateur_id=<?php echo $res['locataire_id']; ?>" class="btn">💬 Ouvrir la messagerie</a>
                    <?php endif; ?>
                </div>
                <hr>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>Aucune réservation reçue pour le moment.</p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($role == 'locataire') : ?>
    <h2>Mes réservations</h2>

    <?php
    $sql = "
        SELECT 
            r.id AS reservation_id,
            r.logement_id,
            r.date_reservation,
            r.statut,
            l.titre AS logement_titre,
            l.adresse,
            l.ville,
            u.nom AS proprietaire_nom,
            u.prenom AS proprietaire_prenom,
            u.telephone AS proprietaire_tel
        FROM reservations r
        JOIN locations l ON r.logement_id = l.id
        JOIN utilisateurs u ON l.utilisateurs_id = u.id
        WHERE r.locataire_id = ?
        ORDER BY r.date_reservation DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $utilisateurs_id);
    $stmt->execute();
    $reservations_locataire = $stmt->get_result();
    ?>

    <?php if ($reservations_locataire->num_rows > 0): ?>
        <div class="reservations-locataire">
            <?php while ($res = $reservations_locataire->fetch_assoc()): ?>
                <div class="reservation-item">
                    <p><strong>Logement :</strong> <?php echo htmlspecialchars($res['logement_titre']); ?> (<?php echo htmlspecialchars($res['adresse'] . ', ' . $res['ville']); ?>)</p>
                    <p><strong>Propriétaire :</strong> <?php echo htmlspecialchars($res['proprietaire_prenom'] . ' ' . $res['proprietaire_nom']); ?> (<?php echo htmlspecialchars($res['proprietaire_tel']); ?>)</p>
                    <p><strong>Date :</strong> <?php echo htmlspecialchars($res['date_reservation']); ?></p>
                    <p><strong>Statut :</strong> 
                        <?php
                            $statut = $res['statut'];
                            if ($statut == 'en_attente') {
                                echo " En attente";
                            } elseif ($statut == 'acceptee') {
                                echo " Acceptée";
                                ?>
                                <br>
                                <a href="messagerie.php?logement_id=<?php echo $res['logement_id']; ?>&utilisateur_id=<?php echo $utilisateurs_id; ?>" class="btn">💬 Ouvrir la messagerie</a>
                                <?php
                            } else {
                                echo " Refusée";
                            }
                        ?>
                    </p>
                </div>
                <hr>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>Vous n’avez effectué aucune réservation pour le moment.</p>
    <?php endif; ?>
<?php endif; ?>


</body>
</html>
