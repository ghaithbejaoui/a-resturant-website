<?php
session_start();
require_once("connect.php");

if (!isset($_SESSION['id_client'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_plate'])) {
    $id_client = $_SESSION['id_client'];
    $date_res = date("Y-m-d H:i:s");
    $statut = "en attente";

    foreach ($_POST['id_plate'] as $id_plate) {
        $qte_key = "qte_plate_" . intval($id_plate);
        $qte_plate = isset($_POST[$qte_key]) ? intval($_POST[$qte_key]) : 1;

        // Get the price of the plate
        $stmt = $conn->prepare("SELECT prix_plate, prix_special, category FROM plate WHERE id_plate = ?");
        $stmt->execute([$id_plate]);
        $plate = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($plate) {
            $price = ($plate['category'] == 'special') ? $plate['prix_special'] : $plate['prix_plate'];
            $prix_total = $price * $qte_plate;

            // Insert into reservation with prix_total
            $stmt = $conn->prepare("INSERT INTO reservation (date_res, statut, id_plate, id_client, qte_plate, prix_total) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$date_res, $statut, $id_plate, $id_client, $qte_plate, $prix_total]);
        }
    }

    header("Location: myorder.php?success=1");
    exit;
}
?>


