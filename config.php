<?php
// config.php
$host = 'localhost';
$db   = 'kugu2744_bav';
$user = 'kugu2744_bav';
$pass = 'lCE=hH?zueLq2Mx}';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
?>