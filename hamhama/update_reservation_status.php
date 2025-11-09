<?php
session_start();
require_once("connect.php");

if (!isset($_SESSION['client']) || $_SESSION['client']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_res'], $_POST['new_statut'])) {
    $stmt = $conn->prepare("UPDATE reservation SET statut = ? WHERE id_res = ?");
    $stmt->execute([$_POST['new_statut'], $_POST['id_res']]);
}

header("Location: admin_dashboard.php");
exit();
