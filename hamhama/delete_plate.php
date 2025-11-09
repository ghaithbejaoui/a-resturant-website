<?php
session_start();
require_once("connect.php");

if (!isset($_SESSION['client']) || $_SESSION['client']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_POST['id_plate'])) {
    $stmt = $conn->prepare("DELETE FROM plate WHERE id_plate = ?");
    $stmt->execute([$_POST['id_plate']]);
}

header("Location: admin_dashboard.php");
exit();
