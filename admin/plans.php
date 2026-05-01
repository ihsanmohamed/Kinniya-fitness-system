<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../backend/config/db.php';

$plans = $pdo->query("SELECT * FROM plans ORDER BY price ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Plans | Admin | Kinniya Fitness</title>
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
                <li><a href="plans.php" class="active"><i class="fas fa-tags"></i> Plans</a></li>
                <li><a href="trainers.php"><i class="fas fa-user-tie"></i> Trainers</a></li>
                <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="../backend/auth/logout.php" style="color: var(--danger);"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <main class="admin-content animate-fade-in">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Manage Fitness Plans</h2>
                <button class="btn btn-primary" onclick="document.getElementById('addPlanModal').style.display='block'">
                    <i class="fas fa-plus"></i> Add New Plan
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
                                <th>Plan Name</th>
                                <th>Description</th>
                                <th>Price (Rs.)</th>
                                <th>Duration (Months)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($plans as $plan): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($plan['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($plan['description']); ?></td>
                                    <td><?php echo number_format($plan['price']); ?></td>
                                    <td><?php echo $plan['duration_months']; ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <form action="../backend/admin/manage_plans.php" method="POST" style="display: inline;">
                                                <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;" onclick="return confirm('Are you sure you want to delete this plan?');"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if(empty($plans)): ?>
                                <tr><td colspan="5" style="text-align: center;">No plans available.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Plan Modal -->
    <div id="addPlanModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="document.getElementById('addPlanModal').style.display='none'">&times;</span>
            <h3 style="margin-bottom: 1.5rem;">Add New Plan</h3>
            <form action="../backend/admin/manage_plans.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label>Plan Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" required rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Price (Rs.)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Duration (Months)</label>
                    <input type="number" name="duration" class="form-control" required min="1">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Save Plan</button>
            </form>
        </div>
    </div>

</body>
</html>
