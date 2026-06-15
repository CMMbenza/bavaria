<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: logout.php');
    exit;
}

require_once '../config.php';

/*
|--------------------------------------------------------------------------
| Statistiques
|--------------------------------------------------------------------------
*/
$total = $pdo->query("
    SELECT COUNT(*) FROM participations
")->fetchColumn();

$hommes = $pdo->query("
    SELECT COUNT(*) FROM participations
    WHERE sexe='Homme'
")->fetchColumn();

$femmes = $pdo->query("
    SELECT COUNT(*) FROM participations
    WHERE sexe='Femme'
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| Participants
|--------------------------------------------------------------------------
*/
$stmt = $pdo->query("
    SELECT *
    FROM participations
    ORDER BY id DESC
");

$participants = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Administration Bavaria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        background: #f8f9fa;
    }

    .stat-card {
        border: none;
        border-radius: 15px;
    }

    .table thead {
        background: #212529;
        color: #fff;
    }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark shadow-sm">

        <div class="container-fluid">

            <span class="navbar-brand fw-bold">
                🍺 Bavaria Administration
            </span>

            <div>

                <span class="text-white me-3">
                    <?= htmlspecialchars($_SESSION['admin_username']) ?>
                </span>

                <a href="logout.php" class="btn btn-danger btn-sm">
                    Déconnexion
                </a>

            </div>

        </div>

    </nav>

    <div class="container py-4">

        <h2 class="mb-4">
            Tableau de bord
        </h2>

        <!-- Statistiques -->
        <div class="row g-4 mb-4">

            <div class="col-md-4">

                <div class="card stat-card shadow">

                    <div class="card-body text-center">

                        <h6>Total Participants</h6>

                        <h2 class="fw-bold text-primary">
                            <?= $total ?>
                        </h2>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card stat-card shadow">

                    <div class="card-body text-center">

                        <h6>Hommes</h6>

                        <h2 class="fw-bold text-success">
                            <?= $hommes ?>
                        </h2>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card stat-card shadow">

                    <div class="card-body text-center">

                        <h6>Femmes</h6>

                        <h2 class="fw-bold text-danger">
                            <?= $femmes ?>
                        </h2>

                    </div>

                </div>

            </div>

        </div>

        <!-- Tableau participants -->

        <div class="card shadow">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h5 class="mb-0">
                    Liste des participants
                </h5>

                <span class="badge bg-primary">
                    <?= count($participants) ?>
                </span>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>
                                <th>#</th>
                                <th>Prénom</th>
                                <th>Nom</th>
                                <th>Sexe</th>
                                <th>Âge</th>
                                <th>Saveur</th>
                                <th>Achat</th>
                                <th>Date</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if(count($participants)): ?>

                            <?php foreach($participants as $p): ?>

                            <tr>

                                <td><?= $p['id'] ?></td>

                                <td><?= htmlspecialchars($p['prenom']) ?></td>

                                <td><?= htmlspecialchars($p['nom']) ?></td>

                                <td><?= htmlspecialchars($p['sexe']) ?></td>

                                <td><?= $p['age'] ?></td>

                                <td><?= htmlspecialchars($p['saveur']) ?></td>

                                <td>

                                    <?php if($p['achat'] === 'oui'): ?>

                                    <span class="badge bg-success">
                                        Oui
                                    </span>

                                    <?php else: ?>

                                    <span class="badge bg-danger">
                                        Non
                                    </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?= date('d/m/Y H:i', strtotime($p['created_at'])) ?>
                                </td>

                            </tr>

                            <?php endforeach; ?>

                            <?php else: ?>

                            <tr>

                                <td colspan="8" class="text-center text-muted">

                                    Aucun participant enregistré.

                                </td>

                            </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</body>

</html>