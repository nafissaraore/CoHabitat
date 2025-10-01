<?php
session_start();
include '../backend/connexion.php';


$utilisateurs_id = $_SESSION['utilisateurs_id'];
$logement_id = isset($_GET['logement_id']) ? intval($_GET['logement_id']) : 0;
$autre_utilisateur_id = isset($_GET['utilisateur_id']) ? intval($_GET['utilisateur_id']) : 0;

if ($logement_id == 0 || $autre_utilisateur_id == 0) {
    die("Paramètres manquants.");
}


$stmt = $conn->prepare("SELECT nom, prenom, role FROM utilisateurs WHERE id = ?");
$stmt->bind_param("i", $utilisateurs_id);
$stmt->execute();
$result = $stmt->get_result();
$utilisateur_actuel = $result->fetch_assoc();

$stmt = $conn->prepare("SELECT nom, prenom, role FROM utilisateurs WHERE id = ?");
$stmt->bind_param("i", $autre_utilisateur_id);
$stmt->execute();
$result = $stmt->get_result();
$autre_utilisateur = $result->fetch_assoc();


$stmt = $conn->prepare("SELECT titre, utilisateurs_id FROM locations WHERE id = ?");
$stmt->bind_param("i", $logement_id);
$stmt->execute();
$result = $stmt->get_result();
$logement = $result->fetch_assoc();

if (!$logement) {
    die("Logement introuvable.");
}

$proprietaire_id = $logement['utilisateurs_id'];
$est_proprietaire = ($utilisateurs_id == $proprietaire_id);
$est_locataire = ($utilisateurs_id != $proprietaire_id); 

if ($est_proprietaire) {
    $destinataire_id = $autre_utilisateur_id;
} else {
    $destinataire_id = $proprietaire_id;
}

$stmt = $conn->prepare("UPDATE messages SET lu = 1 WHERE logement_id = ? AND destinataire_id = ? AND expediteur_id = ?");
$stmt->bind_param("iii", $logement_id, $utilisateurs_id, $destinataire_id);
$stmt->execute();

$sql = "
    SELECT 
        m.id,
        m.contenu,
        m.date_envoi,
        m.expediteur_id,
        m.lu,
        u.prenom,
        u.nom
    FROM messages m
    JOIN utilisateurs u ON m.expediteur_id = u.id
    WHERE m.logement_id = ?
    AND (
        (m.expediteur_id = ? AND m.destinataire_id = ?)
        OR
        (m.expediteur_id = ? AND m.destinataire_id = ?)
    )
    ORDER BY m.date_envoi ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiii", $logement_id, $utilisateurs_id, $destinataire_id, $destinataire_id, $utilisateurs_id);
$stmt->execute();
$messages = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie - <?php echo htmlspecialchars($logement['titre']); ?></title>
          <link rel="stylesheet" href="styles/messagerie.css">

  
      
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">
            <div>
                <h2><?php echo htmlspecialchars($autre_utilisateur['prenom'] . ' ' . $autre_utilisateur['nom']); ?></h2>
                <p>Logement: <?php echo htmlspecialchars($logement['titre']); ?></p>
            </div>
            <a href="espace.php" class="back-btn">← Retour</a>
        </div>

        <div class="messages-container" id="messagesContainer">
            <?php if ($messages->num_rows > 0): ?>
                <?php while ($msg = $messages->fetch_assoc()): ?>
                    <?php $est_expediteur = ($msg['expediteur_id'] == $utilisateurs_id); ?>
                    <div class="message <?php echo $est_expediteur ? 'sent' : 'received'; ?>">
                        <div class="message-bubble">
                            <?php if (!$est_expediteur): ?>
                                <div class="sender-name"><?php echo htmlspecialchars($msg['prenom']); ?></div>
                            <?php endif; ?>
                            <div><?php echo nl2br(htmlspecialchars($msg['contenu'])); ?></div>
                            <div class="message-info">
                                <?php 
                                $date = new DateTime($msg['date_envoi']);
                                echo $date->format('d/m/Y à H:i');
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-messages">Aucun message pour le moment. Commencez la conversation !</div>
            <?php endif; ?>
        </div>

        <form class="input-container" action="../backend/envoyer_message.php" method="POST" id="messageForm">
            <input type="hidden" name="logement_id" value="<?php echo $logement_id; ?>">
            <input type="hidden" name="destinataire_id" value="<?php echo $destinataire_id; ?>">
            <textarea 
                name="contenu" 
                id="messageInput" 
                placeholder="Écrivez votre message..." 
                rows="1"
                required
            ></textarea>
            <button type="submit" class="send-btn">Envoyer</button>
        </form>
    </div>

    <script>
        const messagesContainer = document.getElementById('messagesContainer');
        if (messagesContainer) {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        const textarea = document.getElementById('messageInput');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 100) + 'px';
            });
        }

        const messageForm = document.getElementById('messageForm');
        if (textarea && messageForm) {
            textarea.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    messageForm.submit();
                }
            });
        }

        setInterval(function() {
            location.reload();
        }, 5000);
    </script>
</body>
</html>