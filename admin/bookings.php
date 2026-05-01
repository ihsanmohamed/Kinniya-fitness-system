<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../backend/config/db.php';

$bookings = $pdo->query("
    SELECT b.*, u.name as user_name, p.name as plan_name, t.name as trainer_name 
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN plans p ON b.plan_id = p.id
    LEFT JOIN trainers t ON b.trainer_id = t.id
    ORDER BY b.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings | Admin | Kinniya Fitness</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="nav-brand">
                <i class="fas fa-dumbbell"></i> Kinniya Fitness
            </div>
            <ul class="sidebar-menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="bookings.php" class="active"><i class="fas fa-calendar-check"></i> Bookings</a></li>
                <li><a href="plans.php"><i class="fas fa-tags"></i> Plans</a></li>
                <li><a href="trainers.php"><i class="fas fa-user-tie"></i> Trainers</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="../backend/auth/logout.php" style="color: var(--danger);"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <main class="admin-content animate-fade-in">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Manage Bookings</h2>
            </div>

            <div class="card">
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>
                <?php if(isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>User</th>
                                <th>Plan / Trainer</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($bookings as $booking): ?>
                                <tr>
                                    <td>#<?php echo str_pad($booking['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($booking['plan_name']); ?></strong><br>
                                        <small style="color: var(--text-muted);"><?php echo $booking['trainer_name'] ? "Trainer: " . htmlspecialchars($booking['trainer_name']) : "No Trainer"; ?></small>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?> <br> <?php echo date('h:i A', strtotime($booking['booking_time'])); ?></td>
                                    <td>
                                        <?php if($booking['status'] == 'Pending'): ?>
                                            <span class="badge badge-pending">Pending</span>
                                        <?php elseif($booking['status'] == 'Approved'): ?>
                                            <span class="badge badge-approved">Approved</span>
                                        <?php else: ?>
                                            <span class="badge badge-cancelled">Cancelled</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($booking['status'] == 'Pending'): ?>
                                        <div class="action-btns">
                                            <form action="../backend/admin/manage_bookings.php" method="POST">
                                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;" title="Approve"><i class="fas fa-check"></i></button>
                                            </form>
                                            <form action="../backend/admin/manage_bookings.php" method="POST">
                                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                                <input type="hidden" name="action" value="cancel">
                                                <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;" title="Cancel" onclick="return confirm('Are you sure you want to cancel this booking?');"><i class="fas fa-times"></i></button>
                                            </form>
                                        </div>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if(empty($bookings)): ?>
                                <tr><td colspan="6" style="text-align: center;">No bookings found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
