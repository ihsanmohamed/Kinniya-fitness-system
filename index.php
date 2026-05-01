<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kinniya Fitness Center | Achieve Your Goals</title>
    <meta name="description" content="Join Kinniya Fitness Center and transform your body with our professional trainers and state-of-the-art equipment.">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
            padding: 2rem 5%;
        }
        .hero-content {
            flex: 1;
            max-width: 600px;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }
        .hero-content p {
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
        }
        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
        }
        .hero-image img {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(16, 185, 129, 0.2);
        }
        .features {
            padding: 5rem 5%;
        }
        .feature-card {
            text-align: center;
            padding: 2rem;
        }
        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="nav-brand"><i class="fas fa-dumbbell"></i> Kinniya Fitness</a>
        <div class="nav-links">
            <a href="index.php" class="active">Home</a>
            <a href="plans.php">Plans</a>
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

    <div class="hero animate-fade-in">
        <div class="hero-content">
            <h1>Transform Your Body, Elevate Your Life</h1>
            <p>Welcome to Kinniya Fitness Center. Experience world-class equipment, expert trainers, and a community that pushes you to be your best.</p>
            <div style="display: flex; gap: 1rem;">
                <a href="register.php" class="btn btn-primary">Join Now</a>
                <a href="plans.php" class="btn btn-outline">View Plans</a>
            </div>
        </div>
        <div class="hero-image">
            <!-- Using a high-quality fitness image via unsplash source for premium feel -->
            <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1470&auto=format&fit=crop" alt="Gym Workout">
        </div>
    </div>

    <section class="features">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2>Why Choose Us?</h2>
            <p style="color: var(--text-muted);">We provide everything you need to reach your fitness goals.</p>
        </div>
        <div class="grid grid-3">
            <div class="card feature-card">
                <i class="fas fa-dumbbell feature-icon"></i>
                <h3>Modern Equipment</h3>
                <p style="color: var(--text-muted);">State-of-the-art machines and free weights to maximize your workout.</p>
            </div>
            <div class="card feature-card">
                <i class="fas fa-users feature-icon"></i>
                <h3>Expert Trainers</h3>
                <p style="color: var(--text-muted);">Professional guidance from certified trainers to ensure proper form and results.</p>
            </div>
            <div class="card feature-card">
                <i class="fas fa-calendar-check feature-icon"></i>
                <h3>Easy Booking</h3>
                <p style="color: var(--text-muted);">Seamless online class booking system tailored to your schedule.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Kinniya Fitness Center. All rights reserved.</p>
    </footer>

</body>
</html>
