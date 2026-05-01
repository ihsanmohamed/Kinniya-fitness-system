<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Kinniya Fitness Center</title>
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
            <a href="contact.php" class="active">Contact</a>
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
            <h2>Contact Us</h2>
            <p style="color: var(--text-muted);">We'd love to hear from you. Send us a message.</p>
        </div>

        <div class="grid grid-2">
            <div class="card">
                <h3>Get in Touch</h3>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">Fill out the form and our team will get back to you within 24 hours.</p>
                
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <i class="fas fa-map-marker-alt" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                    <div>
                        <strong>Address</strong>
                        <p style="color: var(--text-muted);">123 Fitness Street, Kinniya, Sri Lanka</p>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <i class="fas fa-phone" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                    <div>
                        <strong>Phone</strong>
                        <p style="color: var(--text-muted);">+94 77 123 4567</p>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <i class="fas fa-envelope" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                    <div>
                        <strong>Email</strong>
                        <p style="color: var(--text-muted);">info@kinniyafitness.com</p>
                    </div>
                </div>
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

                <form action="backend/customer/contact_submit.php" method="POST">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" name="name" id="name" class="form-control" required value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea name="message" id="message" rows="5" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Kinniya Fitness Center. All rights reserved.</p>
    </footer>

</body>
</html>
