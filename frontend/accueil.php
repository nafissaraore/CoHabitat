<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
      <link rel="stylesheet" href="styles/accueil.css">

    <title>Document</title>
</head>
<body>
      <?php include 'nav.php'; ?>

    <div class="container">
     
<div class="texte-sur-image">
      <h1>Bienvenue sur CoHabitat – Trouvez votre logement idéal</h1>
      <p>CCoHabitat facilite la recherche de logements en Côte d’Ivoire pour les étudiants, jeunes professionnels, familles et nouveaux arrivants. 
Recherchez des logements en location classique ou en colocation, trouvez des colocataires compatibles grâce à notre système de matching intelligent, et réservez en toute sécurité.
</p>

    </div>
        </div>
        <section class="logement">
  <h2>Découvrez nos types de logements</h2>
  <p class="acces">Accès rapide aux annonces de location et de colocation</p>

  <div class="cards-container">
    
    <div class="card">
      <img src="./image/maison4.jpg" alt="Location classique" style="width:100%">
      <div class="container2">
        <h3><b>Location classique</b></h3>
        <p>Trouvez des appartements ou maisons à louer, adaptés à votre budget et à vos besoins.</p>
        <a href="location.php" class="btn">Voir les annonces</a>
      </div>
    </div>

    <div class="card">
      <img src="./image/maison6.jpg" alt="Colocation" style="width:100%">
      <div class="container2">
        <h3><b>Colocation</b></h3>
        <p>Partagez un logement avec des colocataires compatibles grâce à notre système de matching intelligent.</p>
        <a href="colocation.php" class="btn">Voir les annonces</a>
      </div>
    </div>

  </div>
</section>
<section class="temoignages">
  <h2>Ils ont trouvé leur logement grâce à CoHabitat</h2>

  <div class="temoignages-container">
    
    <div class="temoignage-card">
      <p class="avis"></p>
      <p class="auteur"></p>
    </div>

    <div class="temoignage-card">
      <p class="avis"></p>
      <p class="auteur"> </p>
    </div>

    <div class="temoignage-card">
      <p class="avis"></p>
      <p class="auteur"></p>
    </div>

  </div>
</section>

<section class="cta">
  <div class="cta-content">
    <h2>Prêt à trouver votre futur logement ?</h2>
    <p>Rejoignez-nous dès maintenant et accédez aux meilleures offres de location et colocation.</p>
    <div class="cta-buttons">
      <a href="./auth/inscription.php" class="btn btn-primary">Créer un compte</a>
      <a href="./auth/connexion.php" class="btn btn-secondary">Se connecter</a>
    </div>
  </div>
</section>
<section class="stats">
  <h2>Pourquoi choisir notre plateforme ?</h2>
  <div class="stats-container">
    <div class="stat">
      <h3></h3>
      <p>Logements disponibles</p>
    </div>
    <div class="stat">
      <h3></h3>
      <p>Colocataires trouvés</p>
    </div>
    <div class="stat">
      <h3>✔️</h3>
      <p>Paiements sécurisés et système de matching intelligent</p>
    </div>
  </div>
</section>


    
</div>
</body>
</html>