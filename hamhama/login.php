<?php
session_start();
include 'connect.php';
include_once("secure.php");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = secure($_POST['name']);
    $password = secure($_POST['password']);
    
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $_SESSION['error'] = 'the Email used is invalide!';
        header("Location: inscription.php");
        exit();
    }


    $stmt = $conn->prepare("SELECT * FROM client WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $client = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($client && password_verify($password, $client['password'])) {
        $_SESSION['client'] = $client;
        $_SESSION['id_client'] = $client['id_client'];
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['error'] = 'Email ou mot de passe incorrect.';
        header("Location: inscription.php");
        exit();
    }
}
?>
