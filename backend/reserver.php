<?php
session_start();
include '../backend/connexion.php';

if (!isset($_SESSION['utilisateurs_id'])) {
    header('Location: connexion.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['logement_id'])) {
    $logement_id = intval($_POST['logement_id']);
    $utilisateur_id = $_SESSION['utilisateurs_id'];

    $check = $conn->prepare("SELECT id FROM reservations WHERE logement_id = ? AND locataire_id = ?");
    $check->bind_param("ii", $logement_id, $utilisateur_id);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        echo "Vous avez déjà réservé ce logement.";
        exit;
    }

    $insert = $conn->prepare("INSERT INTO reservations (logement_id, locataire_id, date_reservation, statut) VALUES (?, ?, NOW(), 'en_attente')");
    $insert->bind_param("ii", $logement_id, $utilisateur_id);

    if ($insert->execute()) {
        echo " Réservation effectuée avec succès !";
        echo '<br><a href="../frontend/espace.php">Retour à mon espace</a>';
    } else {
        echo " Une erreur est survenue. Veuillez réessayer.";
    }

} else {
    echo "Requête invalide.";
}
?>
