<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'backend/config/db.php';

$plans = $pdo->query("SELECT * FROM plans")->fetchAll();
$trainers = $pdo->query("SELECT * FROM trainers")->fetchAll();

$selected_plan = isset($_GET['plan_id']) ? $_GET['plan_id'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Class | Kinniya Fitness Center</title>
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
            <a href="book.php" class="active">Book Class</a>
            <a href="history.php">My Bookings</a>
            <a href="backend/auth/logout.php" class="btn btn-outline" style="padding: 0.5rem 1rem;">Logout</a>
        </div>
    </nav>

    <div class="container animate-fade-in" style="padding-top: 4rem;">
        <div style="max-width: 600px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h2>Book Your Fitness Class</h2>
                <p style="color: var(--text-muted);">Secure your spot and start your journey.</p>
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

                <form action="backend/customer/book_class.php" method="POST">
                    <div class="form-group">
                        <label for="plan_id">Select Plan</label>
                        <select name="plan_id" id="plan_id" class="form-control" required>
                            <option value="">-- Choose a Plan --</option>
                            <?php foreach($plans as $plan): ?>
                                <option value="<?php echo $plan['id']; ?>" <?php echo $selected_plan == $plan['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($plan['name']); ?> (Rs. <?php echo number_format($plan['price']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="trainer_id">Select Trainer (Optional)</label>
                        <select name="trainer_id" id="trainer_id" class="form-control">
                            <option value="">-- No Trainer --</option>
                            <?php foreach($trainers as $trainer): ?>
                                <option value="<?php echo $trainer['id']; ?>">
                                    <?php echo htmlspecialchars($trainer['name']); ?> (<?php echo htmlspecialchars($trainer['specialty']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="booking_date">Date</label>
                        <input type="date" name="booking_date" id="booking_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="booking_time">Time Slot</label>
                        <select name="booking_time" id="booking_time" class="form-control" required>
                            <option value="">-- Choose Time --</option>
                            <option value="06:00:00">06:00 AM - 08:00 AM</option>
                            <option value="08:00:00">08:00 AM - 10:00 AM</option>
                            <option value="16:00:00">04:00 PM - 06:00 PM</option>
                            <option value="18:00:00">06:00 PM - 08:00 PM</option>
                            <option value="20:00:00">08:00 PM - 10:00 PM</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Confirm Booking</button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Kinniya Fitness Center. All rights reserved.</p>
    </footer>

</body>
</html>
