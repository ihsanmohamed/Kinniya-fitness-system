<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../backend/config/db.php';

$trainers = $pdo->query("SELECT * FROM trainers")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Trainers | Admin | Kinniya Fitness</title>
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
                <li><a href="bookings.php"><i class="fas fa-calendar-check"></i> Bookings</a></li>
                <li><a href="plans.php"><i class="fas fa-tags"></i> Plans</a></li>
                <li><a href="trainers.php" class="active"><i class="fas fa-user-tie"></i> Trainers</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="../backend/auth/logout.php" style="color: var(--danger);"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <main class="admin-content animate-fade-in">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Manage Trainers</h2>
                <button class="btn btn-primary" onclick="document.getElementById('addTrainerModal').style.display='block'">
                    <i class="fas fa-plus"></i> Add New Trainer
                </button>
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
                                <th>Trainer Name</th>
                                <th>Specialty</th>
                                <th>Experience (Years)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($trainers as $trainer): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($trainer['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($trainer['specialty']); ?></td>
                                    <td><?php echo $trainer['experience_years']; ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <form action="../backend/admin/manage_trainers.php" method="POST" style="display: inline;">
                                                <input type="hidden" name="trainer_id" value="<?php echo $trainer['id']; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;" onclick="return confirm('Are you sure you want to delete this trainer?');"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if(empty($trainers)): ?>
                                <tr><td colspan="4" style="text-align: center;">No trainers available.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Trainer Modal -->
    <div id="addTrainerModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="document.getElementById('addTrainerModal').style.display='none'">&times;</span>
            <h3 style="margin-bottom: 1.5rem;">Add New Trainer</h3>
            <form action="../backend/admin/manage_trainers.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label>Trainer Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Specialty</label>
                    <input type="text" name="specialty" class="form-control" required placeholder="e.g. Yoga, Weightlifting">
                </div>
                <div class="form-group">
                    <label>Experience (Years)</label>
                    <input type="number" name="experience" class="form-control" required min="0">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Save Trainer</button>
            </form>
        </div>
    </div>

</body>
</html>
