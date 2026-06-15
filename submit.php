<?php

require_once 'config.php';

header('Content-Type: application/json; charset=UTF-8');

/*
|--------------------------------------------------------------------------
| Vérification de la méthode
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Vérification CSRF
|--------------------------------------------------------------------------
*/
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    echo json_encode([
        'success' => false,
        'message' => 'Session expirée. Veuillez actualiser la page.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Fonction nettoyage
|--------------------------------------------------------------------------
*/
function clean($value)
{
    return trim(strip_tags($value));
}

/*
|--------------------------------------------------------------------------
| Récupération des données
|--------------------------------------------------------------------------
*/
$prenom  = clean($_POST['prenom'] ?? '');
$nom     = clean($_POST['nom'] ?? '');
$sexe    = clean($_POST['sexe'] ?? '');
$age     = (int)($_POST['age'] ?? 0);
$saveur  = clean($_POST['saveur'] ?? '');
$feedback = trim($_POST['feedback'] ?? '');
$achat   = clean($_POST['achat'] ?? '');
$code_pos   = clean($_POST['code_pos'] ?? '');

/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/
$errors = [];

if (empty($prenom)) {
    $errors[] = "Le prénom est obligatoire.";
}

if (empty($nom)) {
    $errors[] = "Le nom est obligatoire.";
}

if (!in_array($sexe, ['Homme', 'Femme', 'Autre'])) {
    $errors[] = "Sexe invalide.";
}

if ($age < 18 || $age > 120) {
    $errors[] = "Âge invalide.";
}

$saveursAutorisees = [
    'Bavaria Smalt Apple',
    'Bavaria Smalt Pineapple',
    'Bavaria Smalt Strawberry',
    'Bavaria Original 0.0%',
    'Bavaria Citron',
    'Bavaria Orange',
    'Bavaria Pêche',
    'Bavaria Ice'
];

if (!in_array($saveur, $saveursAutorisees)) {
    $errors[] = "Saveur invalide.";
}

if (!in_array($achat, ['oui', 'non'])) {
    $errors[] = "Veuillez indiquer si vous avez acheté le produit.";
}

if (!empty($errors)) {
    echo json_encode([
        'success' => false,
        'message' => implode('<br>', $errors)
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Anti-spam : 1 participation par IP / jour
|--------------------------------------------------------------------------
*/
// try {

//     $stmt = $pdo->prepare("
//         SELECT id
//         FROM participations
//         WHERE ip_address = ?
//         AND DATE(created_at) = CURDATE()
//         LIMIT 1
//     ");

//     $stmt->execute([
//         $_SERVER['REMOTE_ADDR']
//     ]);

//     if ($stmt->fetch()) {

//         echo json_encode([
//             'success' => false,
//             'message' => 'Vous avez déjà participé aujourd’hui.'
//         ]);
//         exit;
//     }

// } catch (Exception $e) {

//     echo json_encode([
//         'success' => false,
//         'message' => 'Erreur de vérification.'
//     ]);
//     exit;
// }

/*
|--------------------------------------------------------------------------
| Enregistrement
|--------------------------------------------------------------------------
*/
try {

    $stmt = $pdo->prepare("
        INSERT INTO participations
        (
            prenom,
            nom,
            sexe,
            age,
            saveur,
            feedback,
            achat,
            ip_address,
            user_agent,
            created_at
        )
        VALUES
        (
            :prenom,
            :nom,
            :sexe,
            :age,
            :saveur,
            :feedback,
            :achat,
            :ip,
            :ua,
            NOW()
        )
    ");

    $stmt->execute([
        ':prenom'  => $prenom,
        ':nom'     => $nom,
        ':sexe'    => $sexe,
        ':age'     => $age,
        ':saveur'  => $saveur,
        ':feedback'=> $feedback,
        ':achat'   => $achat,
        ':ip'      => $_SERVER['REMOTE_ADDR'],
        // ':ua'      => $_SERVER['HTTP_USER_AGENT'] ?? ''
        ':ua'      => $code_pos
    ]);

    /*
    |--------------------------------------------------------------------------
    | Régénération du token CSRF
    |--------------------------------------------------------------------------
    */
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    echo json_encode([
        'success' => true,
        'message' => 'Merci ! Votre participation a été enregistrée avec succès.'
    ]);

} catch (PDOException $e) {

    // En production :
    // error_log($e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Une erreur est survenue lors de l’enregistrement.'
    ]);
}