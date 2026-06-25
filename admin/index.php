<?php
session_start();
require 'config.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result && password_verify($password, $result['password'])) {
        $_SESSION['admin_logged'] = true;
        header("Location: dashboard.php");
    } else {
        echo "Accès refusé.";
    }
}
?>
<form method="POST">
    <input type="text" name="username" placeholder="Admin" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button type="submit" name="login">Connexion</button>
</form>