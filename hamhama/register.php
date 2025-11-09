<?php
include 'connect.php';
require_once("secure.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = secure($_POST['name']);
    $prenom = secure($_POST['pn']);
    $adresse = secure($_POST['adresse']);
    $tel = secure($_POST['telephone']);
    $email = secure($_POST['email']);
    
    if(!filter_var($tel, FILTER_VALIDATE_INT)){
        $_SESSION['error'] = 'telephone number is invalide!';
        header("Location: inscription.php");
        exit();
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $_SESSION['error'] = 'the Email used is invalide!';
        header("Location: inscription.php");
        exit();
    }
    /*test if the mail is used before or no*/
    $stmt = $conn->prepare("SELECT * FROM client where email= :mail");
    $stmt-> bindParam(':mail',$email);
    $stmt->execute();
    $check_mail=$stmt->fetchALL(PDO::FETCH_ASSOC);
    if(count($check_mail)>0){
        $_SESSION['error'] = 'this email is already in use !';
        header("Location: inscription.php");
        exit();
    }
    


    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure password

    $stmt = $conn->prepare("INSERT INTO client (nom, prenom, adresse, tel, email, password) 
                            VALUES (:nom, :prenom, :adresse, :tel, :email, :password)");
    $success = $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':adresse' => $adresse,
        ':tel' => $tel,
        ':email' => $email,
        ':password' => $password
    ]);

    if ($success && $stmt->rowCount() > 0) {
        // Get the inserted client info
        $lastId = $conn->lastInsertId();
        $stmt = $conn->prepare("SELECT * FROM client WHERE id_client = :id");
        $stmt->bindParam(':id', $lastId);
        $stmt->execute();
        $client = $stmt->fetch(PDO::FETCH_ASSOC);

        $_SESSION['client'] = $client;
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['error'] = 'Inscription échouée.';
        header("Location: inscription.php");
        exit();
    }
}

?>
