<?php
session_start();
include '../backend/connexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $expediteur_id = $_SESSION['utilisateurs_id'];
    $destinataire_id = intval($_POST['destinataire_id']);
    $logement_id = intval($_POST['logement_id']);
    $contenu = trim($_POST['contenu']);

    if ($contenu !== '') {
        $stmt = $conn->prepare("INSERT INTO messages (logement_id, expediteur_id, destinataire_id, contenu) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $logement_id, $expediteur_id, $destinataire_id, $contenu);
        $stmt->execute();
    }

    header("Location: ../frontend/messagerie.php?logement_id=$logement_id&utilisateur_id=$destinataire_id");
    exit();
}
?>
