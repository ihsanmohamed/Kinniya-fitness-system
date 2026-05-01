<?php
session_start();
require_once 'backend/config/db.php';

$stmt = $pdo->query("SELECT * FROM trainers");
$trainers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Trainers | Kinniya Fitness Center</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .trainer-card {
            text-align: center;
            padding: 2rem;
        }
        .trainer-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--primary-color);
            margin: 0 auto 1.5rem;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="nav-brand"><i class="fas fa-dumbbell"></i> Kinniya Fitness</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="plans.php">Plans</a>
            <a href="trainers.php" class="active">Trainers</a>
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
            <h2>Meet Our Trainers</h2>
            <p style="color: var(--text-muted);">Professional guidance to help you achieve your goals.</p>
        </div>

        <div class="grid grid-3">
            <?php foreach($trainers as $trainer): ?>
            <div class="card trainer-card">
                <div class="trainer-img">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3><?php echo htmlspecialchars($trainer['name']); ?></h3>
                <p style="color: var(--primary-color); font-weight: 500; margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($trainer['specialty']); ?>
                </p>
                <p style="color: var(--text-muted);">
                    <i class="fas fa-star" style="color: #f59e0b;"></i> <?php echo $trainer['experience_years']; ?> Years Experience
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Kinniya Fitness Center. All rights reserved.</p>
    </footer>

</body>
</html>
