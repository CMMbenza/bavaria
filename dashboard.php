<?php
session_start();
if (!isset($_SESSION['admin_logged'])) header("Location: login.php");
require 'config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard H-Event</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background: #f4f7f6; }
        .nav { background: #333; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .nav a { color: white; text-decoration: none; margin-right: 15px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: white; margin-bottom: 30px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f8f8f8; }
        h2 { margin-top: 30px; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="creer_vendeur.php">+ Ajouter Vendeur</a>
        <a href="logout.php" style="float:right;">Déconnexion</a>
    </div>

    <h1>Tableau de bord H-Event</h1>

    <div class="card">
        <h3>Statistiques globales</h3>
        <?php
        $count = $conn->query("SELECT COUNT(*) as total FROM participants")->fetch_assoc();
        echo "<p style='font-size: 20px; color: #2c3e50;'>Nombre total de fiches collectées : <strong>" . $count['total'] . "</strong></p>";
        ?>
    </div>

    <h2>Liste des vendeurs enregistrés</h2>
    <table>
        <thead>
            <tr>
                <th>Nom du vendeur</th>
                <th>Code unique</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $vendeurs = $conn->query("SELECT * FROM vendeurs ORDER BY nom_vendeur ASC");
            while($v = $vendeurs->fetch_assoc()) {
                echo "<tr>
                        <td>{$v['nom_vendeur']}</td>
                        <td><strong>{$v['code_vendeur']}</strong></td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>

    <h2>Dernières collectes</h2>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Saveur</th>
                <th>Vendeur (Code)</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $data = $conn->query("SELECT nom, prenom, saveur_choisie, code_vendeur, date_collecte 
                                 FROM participants ORDER BY id DESC LIMIT 10");
            while($row = $data->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['nom']}</td>
                        <td>{$row['prenom']}</td>
                        <td>{$row['saveur_choisie']}</td>
                        <td>{$row['code_vendeur']}</td>
                        <td>{$row['date_collecte']}</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>