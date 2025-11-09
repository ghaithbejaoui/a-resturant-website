<?php
session_start();
require_once("connect.php");

if (!isset($_SESSION['client']) || $_SESSION['client']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_POST['id_res'])) {
    $stmt = $conn->prepare("DELETE FROM reservation WHERE id_res = ?");
    $stmt->execute([$_POST['id_res']]);
}

header("Location: admin_dashboard.php");
exit();
