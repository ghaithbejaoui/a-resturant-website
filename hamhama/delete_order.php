<?php
session_start();
include 'connect.php';

if (isset($_POST['id_reservation']) && isset($_SESSION['client'])) {
    $id = $_POST['id_reservation'];
    $id_client = $_SESSION['client']['id_client'];

    $stmt = $conn->prepare("DELETE FROM reservation WHERE id_res = :id AND id_client = :client");
    $stmt->execute([':id' => $id, ':client' => $id_client]);
}

header("Location: myorder.php");
exit();
