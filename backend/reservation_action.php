
<?php
session_start();
include '../backend/connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reservation_id'], $_POST['action'])) {
        $reservation_id = intval($_POST['reservation_id']);
        $action = $_POST['action'];

        if (in_array($action, ['acceptee', 'refusee'])) {
            $stmt = $conn->prepare("UPDATE reservations SET statut = ? WHERE id = ?");
            $stmt->bind_param("si", $action, $reservation_id);
            $stmt->execute();
        }
    }
}

header('Location: espace.php');
exit();
