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
        $specialty = filter_var($_POST['specialty'], FILTER_SANITIZE_STRING);
        $experience = $_POST['experience'];

        try {
            $stmt = $pdo->prepare("INSERT INTO trainers (name, specialty, experience_years) VALUES (?, ?, ?)");
            $stmt->execute([$name, $specialty, $experience]);
            $_SESSION['success'] = "Trainer added successfully.";
        } catch(PDOException $e) {
            $_SESSION['error'] = "Failed to add trainer.";
        }
    } elseif ($action == 'delete') {
        $trainer_id = $_POST['trainer_id'];
        try {
            $stmt = $pdo->prepare("DELETE FROM trainers WHERE id = ?");
            $stmt->execute([$trainer_id]);
            $_SESSION['success'] = "Trainer deleted successfully.";
        } catch(PDOException $e) {
            $_SESSION['error'] = "Failed to delete trainer.";
        }
    }
}
header("Location: ../../admin/trainers.php");
exit;
?>
