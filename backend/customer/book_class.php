<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $plan_id = $_POST['plan_id'];
    $trainer_id = !empty($_POST['trainer_id']) ? $_POST['trainer_id'] : null;
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];

    // Check for duplicate booking (prevent same time slot for same user)
    $stmt = $pdo->prepare("SELECT id FROM bookings WHERE user_id = ? AND booking_date = ? AND booking_time = ?");
    $stmt->execute([$user_id, $booking_date, $booking_time]);
    
    if ($stmt->rowCount() > 0) {
        $_SESSION['error'] = "You already have a booking for this date and time slot.";
        header("Location: ../../book.php");
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, plan_id, trainer_id, booking_date, booking_time) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $plan_id, $trainer_id, $booking_date, $booking_time]);
        
        $_SESSION['success'] = "Booking successful! Your class is scheduled and pending admin approval.";
        header("Location: ../../history.php");
        exit;
    } catch(PDOException $e) {
        $_SESSION['error'] = "Booking failed. Please try again.";
        header("Location: ../../book.php");
        exit;
    }
}
header("Location: ../../book.php");
exit;
?>
