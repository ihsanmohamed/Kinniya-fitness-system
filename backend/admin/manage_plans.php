<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../../login.php");
    exit;
}
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action == 'add') {
        $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
        $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
        $price = $_POST['price'];
        $duration = $_POST['duration'];

        try {
            $stmt = $pdo->prepare("INSERT INTO plans (name, description, price, duration_months) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $duration]);
            $_SESSION['success'] = "Plan added successfully.";
        } catch(PDOException $e) {
            $_SESSION['error'] = "Failed to add plan.";
        }
    } elseif ($action == 'delete') {
        $plan_id = $_POST['plan_id'];
        try {
            $stmt = $pdo->prepare("DELETE FROM plans WHERE id = ?");
            $stmt->execute([$plan_id]);
            $_SESSION['success'] = "Plan deleted successfully.";
        } catch(PDOException $e) {
            $_SESSION['error'] = "Failed to delete plan.";
        }
    }
}
header("Location: ../../admin/plans.php");
exit;
?>
