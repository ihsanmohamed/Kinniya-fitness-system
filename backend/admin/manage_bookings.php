<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../../login.php");
    exit;
}
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];

    if ($action == 'approve') {
        $status = 'Approved';
    } elseif ($action == 'cancel') {
        $status = 'Cancelled';
    } else {
        header("Location: ../../admin/bookings.php");
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$status, $booking_id]);
        
        $_SESSION['success'] = "Booking status updated successfully.";
    } catch(PDOException $e) {
        $_SESSION['error'] = "Failed to update booking status.";
    }
}
header("Location: ../../admin/bookings.php");
exit;
?>
