<?php
$page_title = 'User Profile';
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

$user = getCurrentUser();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $errors = [];
    
    // Validate name
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    // Validate email
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    // Check if email already exists (and is different from current)
    if ($email !== $user['email']) {
        $check_email = "SELECT id FROM users WHERE email = '$email' AND id != " . $user['id'];
        $result = $conn->query($check_email);
        if ($result->num_rows > 0) {
            $errors[] = 'Email already exists';
        }
    }
    
    // Validate password change if provided
    if (!empty($new_password)) {
        if (empty($current_password)) {
            $errors[] = 'Current password is required to change password';
        } elseif (!password_verify($current_password, $user['password'])) {
            $errors[] = 'Current password is incorrect';
        } elseif ($new_password !== $confirm_password) {
            $errors[] = 'New passwords do not match';
        } elseif (strlen($new_password) < 8) {
            $errors[] = 'New password must be at least 8 characters long';
        }
    }
    
    if (empty($errors)) {
        // Update user profile
        $update_sql = "UPDATE users SET name = '$name', email = '$email'";
        
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_sql .= ", password = '$hashed_password'";
        }
        
        $update_sql .= " WHERE id = " . $user['id'];
        
        if ($conn->query($update_sql)) {
            $_SESSION['success'] = 'Profile updated successfully!';
        } else {
            $errors[] = 'Failed to update profile. Please try again.';
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['error'] = implode('<br>', $errors);
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<section class="profile-section">
    <div class="container">
        <div class="profile-header">
            <h1>My Profile</h1>
            <p>Manage your account settings and preferences</p>
        </div>

        <div class="profile-container">
            <div class="profile-sidebar">
                <div class="profile-avatar">
                    <div class="avatar-placeholder">
                        <i class="fas fa-user"></i>
                    </div>
                    <button class="btn btn-outline btn-small">Change Avatar</button>
                </div>
                
                <div class="profile-info">
                    <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                    <div class="plan-badge <?php echo strtolower($user['plan']); ?>">
                        <?php echo ucfirst($user['plan']); ?> Plan
                    </div>
                    <div class="join-date">
                        <small>Member since <?php echo date('F j, Y', strtotime($user['created_at'])); ?></small>
                    </div>
                </div>
            </div>

            <div class="profile-main">
                <form method="POST" class="profile-form">
                    <h2>Personal Information</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                    </div>

                    <h2>Change Password</h2>
                    <p class="password-note">Leave blank if you don't want to change your password</p>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" id="current_password" name="current_password" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" id="new_password" name="new_password" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Save Changes
                        </button>
                        <button type="button" class="btn btn-outline" onclick="resetForm()">
                            <i class="fas fa-times"></i>
                            Cancel
                        </button>
                    </div>
                </form>

                <div class="profile-stats">
                    <h2>Account Statistics</h2>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-number"><?php echo number_format($user['credits']); ?></div>
                            <div class="stat-label">Available Credits</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">
                                <?php 
                                $gen_sql = "SELECT COUNT(*) as count FROM generations WHERE user_id = " . $user['id'];
                                $gen_result = $conn->query($gen_sql);
                                $gen_count = $gen_result->fetch_assoc()['count'];
                                echo number_format($gen_count);
                                ?>
                            </div>
                            <div class="stat-label">Total Generations</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">
                                <?php 
                                $trans_sql = "SELECT COUNT(*) as count FROM transactions WHERE user_id = " . $user['id'] . " AND payment_status = 'completed'";
                                $trans_result = $conn->query($trans_sql);
                                $trans_count = $trans_result->fetch_assoc()['count'];
                                echo number_format($trans_count);
                                ?>
                            </div>
                            <div class="stat-label">Completed Transactions</div>
                        </div>
                    </div>
                </div>

                <div class="profile-actions">
                    <h2>Account Actions</h2>
                    <div class="action-buttons">
                        <a href="usage.php" class="btn btn-outline">
                            <i class="fas fa-chart-line"></i>
                            View Usage History
                        </a>
                        <a href="billing.php" class="btn btn-outline">
                            <i class="fas fa-credit-card"></i>
                            Billing & Credits
                        </a>
                        <a href="pricing.php" class="btn btn-primary">
                            <i class="fas fa-crown"></i>
                            Upgrade Plan
                        </a>
                        <button class="btn btn-danger" onclick="confirmDeleteAccount()">
                            <i class="fas fa-trash"></i>
                            Delete Account
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.profile-section {
    padding: 100px 0 50px;
    min-height: 100vh;
}

.profile-header {
    text-align: center;
    margin-bottom: 40px;
}

.profile-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.profile-header p {
    color: var(--text-secondary);
    font-size: 1.1rem;
}

.profile-container {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 40px;
}

.profile-sidebar {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.profile-avatar {
    text-align: center;
}

.avatar-placeholder {
    width: 120px;
    height: 120px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.avatar-placeholder i {
    font-size: 3rem;
    color: white;
}

.profile-info {
    text-align: center;
}

.profile-info h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 10px;
}

.profile-info p {
    color: var(--text-secondary);
    font-size: 1rem;
    margin-bottom: 15px;
}

.plan-badge {
    display: inline-block;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.plan-badge.free {
    background: rgba(100, 100, 100, 0.1);
    color: var(--text-muted);
    border: 1px solid var(--dark-border);
}

.plan-badge.pro {
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary-color);
    border: 1px solid var(--primary-color);
}

.plan-badge.master {
    background: rgba(139, 92, 246, 0.1);
    color: #8b5cf6;
    border: 1px solid #8b5cf6;
}

.plan-badge.godly {
    background: rgba(245, 158, 11, 0.1);
    color: var(--accent-color);
    border: 1px solid var(--accent-color);
}

.join-date {
    color: var(--text-muted);
    font-size: 0.85rem;
}

.profile-main {
    display: flex;
    flex-direction: column;
    gap: 40px;
}

.profile-form h2 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--dark-border);
}

.password-note {
    color: var(--text-muted);
    font-size: 0.9rem;
    margin-bottom: 20px;
    font-style: italic;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 40px;
}

.stat-item {
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 8px;
    padding: 25px 20px;
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 8px;
}

.stat-label {
    font-size: 0.9rem;
    color: var(--text-secondary);
}

.profile-actions h2 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--dark-border);
}

.action-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn-danger {
    background: var(--error-color);
    color: white;
}

.btn-danger:hover {
    background: #dc2626;
}

@media (max-width: 768px) {
    .profile-container {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.profile-form');
    
    form.addEventListener('submit', function(e) {
        AIPlatform.showLoading(e.target.querySelector('button[type="submit"]'), 'Saving...');
    });
});

function resetForm() {
    document.querySelector('.profile-form').reset();
    // Reset to original values
    document.getElementById('name').value = '<?php echo htmlspecialchars($user['name']); ?>';
    document.getElementById('email').value = '<?php echo htmlspecialchars($user['email']); ?>';
}

function confirmDeleteAccount() {
    if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
        // In a real implementation, this would delete the account
        AIPlatform.showNotification('Account deletion feature coming soon', 'info');
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
