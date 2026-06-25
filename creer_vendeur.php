<?php
session_start();
if (!isset($_SESSION['admin_logged'])) {
    header("Location: login.php");
    exit();
}
require 'config.php';

// Traitement de l'enregistrement classique
$message = "";
if (isset($_POST['valider'])) {
    $nom = $_POST['nom_vendeur'];
    $code = $_POST['code_vendeur'];

    $stmt = $conn->prepare("INSERT INTO vendeurs (nom_vendeur, code_vendeur) VALUES (?, ?)");
    if ($stmt->bind_param("ss", $nom, $code) && $stmt->execute()) {
        $message = "Succès : Vendeur $nom ajouté avec le code $code.";
    } else {
        $message = "Erreur : Ce code est déjà utilisé.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <h1>Création d'un vendeur</h1>
    <a href="dashboard.php">Retour au dashboard</a>
    <hr>

    <p style="color: green;"><?php echo $message; ?></p>

    <form method="POST">
        <label>Code vendeur :</label><br>
        <input type="text" name="code_vendeur" id="code_vendeur" readonly required style="background:#eee;">

        <button type="button" onclick="genererCode()">Générer le code</button>
        <br><br>

        <label>Nom du vendeur :</label><br>
        <input type="text" name="nom_vendeur" required>
        <br><br>

        <button type="submit" name="valider">Enregistrer le vendeur</button>
    </form>

    <script>
    function genererCode() {
        const caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        let code = '';
        for (let i = 0; i < 5; i++) {
            code += caracteres.charAt(Math.floor(Math.random() * caracteres.length));
        }
        // On injecte le code directement dans l'input
        document.getElementById('code_vendeur').value = code;
    }
    </script>
</body>

</html>