<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'backend/config/db.php';

$user_id = $_SESSION['user_id'];

$query = "
    SELECT b.*, p.name as plan_name, t.name as trainer_name 
    FROM bookings b
    JOIN plans p ON b.plan_id = p.id
    LEFT JOIN trainers t ON b.trainer_id = t.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Kinniya Fitness Center</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="nav-brand"><i class="fas fa-dumbbell"></i> Kinniya Fitness</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="plans.php">Plans</a>
            <a href="trainers.php">Trainers</a>
            <a href="contact.php">Contact</a>
            <a href="book.php">Book Class</a>
            <a href="history.php" class="active">My Bookings</a>
            <a href="backend/auth/logout.php" class="btn btn-outline" style="padding: 0.5rem 1rem;">Logout</a>
        </div>
    </nav>

    <div class="container animate-fade-in" style="padding-top: 4rem;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2>My Booking History</h2>
            <p style="color: var(--text-muted);">View your upcoming and past class bookings.</p>
        </div>

        <div class="card">
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if(count($bookings) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Plan</th>
                                <th>Trainer</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Booked On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($bookings as $booking): ?>
                                <tr>
                                    <td>#<?php echo str_pad($booking['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($booking['plan_name']); ?></td>
                                    <td><?php echo $booking['trainer_name'] ? htmlspecialchars($booking['trainer_name']) : 'None'; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($booking['booking_time'])); ?></td>
                                    <td>
                                        <?php if($booking['status'] == 'Pending'): ?>
                                            <span class="badge badge-pending">Pending</span>
                                        <?php elseif($booking['status'] == 'Approved'): ?>
                                            <span class="badge badge-approved">Approved</span>
                                        <?php else: ?>
                                            <span class="badge badge-cancelled">Cancelled</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 2rem;">
                    <i class="fas fa-calendar-times" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                    <h3>No Bookings Found</h3>
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem;">You haven't booked any classes yet.</p>
                    <a href="book.php" class="btn btn-primary">Book a Class Now</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Kinniya Fitness Center. All rights reserved.</p>
    </footer>

</body>
</html>
