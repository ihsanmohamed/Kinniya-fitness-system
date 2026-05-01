<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    try {
        $stmt = $pdo->prepare("INSERT INTO messages (user_id, name, email, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $name, $email, $message]);
        
        $_SESSION['success'] = "Thank you! Your message has been sent successfully.";
        header("Location: ../../contact.php");
        exit;
    } catch(PDOException $e) {
        $_SESSION['error'] = "Something went wrong. Please try again.";
        header("Location: ../../contact.php");
        exit;
    }
}
header("Location: ../../contact.php");
exit;
?>
