<?php
session_start();
require_once 'backend/config/db.php';

$stmt = $pdo->query("SELECT * FROM plans ORDER BY price ASC");
$plans = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Plans | Kinniya Fitness Center</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .plan-card {
            text-align: center;
            padding: 3rem 2rem;
            position: relative;
            overflow: hidden;
        }
        .plan-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 1.5rem 0;
        }
        .plan-duration {
            font-size: 1rem;
            color: var(--text-muted);
            font-weight: normal;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="nav-brand"><i class="fas fa-dumbbell"></i> Kinniya Fitness</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="plans.php" class="active">Plans</a>
            <a href="trainers.php">Trainers</a>
            <a href="contact.php">Contact</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="book.php">Book Class</a>
                <a href="history.php">My Bookings</a>
                <a href="backend/auth/logout.php" class="btn btn-outline" style="padding: 0.5rem 1rem;">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline" style="padding: 0.5rem 1rem;">Login</a>
                <a href="register.php" class="btn btn-primary" style="padding: 0.5rem 1rem;">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container animate-fade-in" style="padding-top: 4rem;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2>Choose Your Plan</h2>
            <p style="color: var(--text-muted);">Find the perfect membership for your fitness goals.</p>
        </div>

        <div class="grid grid-3">
            <?php foreach($plans as $plan): ?>
            <div class="card plan-card">
                <h3><?php echo htmlspecialchars($plan['name']); ?></h3>
                <div class="plan-price">
                    Rs. <?php echo number_format($plan['price']); ?>
                    <span class="plan-duration">/ <?php echo $plan['duration_months']; ?> month(s)</span>
                </div>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">
                    <?php echo htmlspecialchars($plan['description']); ?>
                </p>
                <a href="book.php?plan_id=<?php echo $plan['id']; ?>" class="btn btn-primary" style="width: 100%;">Select Plan</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Kinniya Fitness Center. All rights reserved.</p>
    </footer>

</body>
</html>
