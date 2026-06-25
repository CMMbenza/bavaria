<?php
session_start();
require 'config.php';

$message = "";
$showModal = false; // Variable pour contrôler l'affichage du modal

// 1. Vérification du code vendeur
if (isset($_POST['valider_code'])) {
    $code = $_POST['code_saisi'];
    $stmt = $conn->prepare("SELECT nom_vendeur FROM vendeurs WHERE code_vendeur = ?");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $_SESSION['vendeur_code'] = $code;
    } else {
        $message = "Code invalide. Veuillez réessayer.";
    }
}

// 2. Traitement de la fiche de collecte
if (isset($_POST['envoyer_fiche'])) {
    $stmt = $conn->prepare("INSERT INTO participants (nom, post_nom, prenom, tranche_age, adresse, telephone, saveur_choisie, observation, code_vendeur) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $_POST['nom'], $_POST['post_nom'], $_POST['prenom'], $_POST['tranche_age'], $_POST['adresse'], $_POST['telephone'], $_POST['saveur_choisie'], $_POST['observation'], $_SESSION['vendeur_code']);
    
    if ($stmt->execute()) {
        $showModal = true; // Déclenche le modal
    } else {
        $message = "Erreur lors de l'enregistrement.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <title>H-Event - Collecte</title>
    <style>
    /* Style simple pour le modal */
    .modal {
        display: <?php echo $showModal ? 'block': 'none';
        ?>;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background-color: #fff;
        margin: 15% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        text-align: center;
        border-radius: 10px;
    }
    </style>
</head>

<body>

    <div class="modal" id="successModal">
        <div class="modal-content">
            <h2 style="color: green;">Fiche enregistrée avec succès !</h2>
            <button onclick="document.getElementById('successModal').style.display='none'">OK</button>
        </div>
    </div>

    <?php if (!isset($_SESSION['vendeur_code'])): ?>
    <h2>Connexion Vendeur</h2>
    <p style="color:red;"><?php echo $message; ?></p>
    <form method="POST">
        <input type="text" name="code_saisi" placeholder="Votre code vendeur (5 car.)" required maxlength="5">
        <button type="submit" name="valider_code">Accéder au formulaire</button>
    </form>

    <?php else: ?>
    <h2>8U/FICHE COLLECTE</h2>
    <p>Vendeur connecté : <?php echo $_SESSION['vendeur_code']; ?> | <a href="?logout=true">Déconnexion</a></p>

    <form method="POST">
        <input type="text" name="nom" placeholder="Nom" required><br>
        <input type="text" name="post_nom" placeholder="Post-nom"><br>
        <input type="text" name="prenom" placeholder="Prénom"><br>
        <select name="tranche_age">
            <option value="0-12 ans">0-12 ans</option>
            <option value="13-18 ans">13-18 ans</option>
            <option value="19-35 ans">19-35 ans</option>
            <option value="36-50 ans">36-50 ans</option>
            <option value="50 ans et plus">50 ans et plus</option>
        </select><br>
        <input type="text" name="adresse" placeholder="Adresse email"><br>
        <input type="text" name="telephone" placeholder="Téléphone"><br>

        <label>Saveur préférée :</label><br>
        <select name="saveur_choisie">
            <option>Pomme grande</option>
            <option>Ginger line</option>
            <option>Lemon</option>
            <option>Fraise</option>
            <option>Pêche</option>
            <option>Pomme</option>
        </select><br>

        <textarea name="observation" placeholder="Observation"></textarea><br>
        <button type="submit" name="envoyer_fiche">Enregistrer la fiche</button>
    </form>
    <?php endif; ?>

    <?php if (isset($_GET['logout'])) { session_destroy(); header("Location: index.php"); } ?>
</body>

</html>