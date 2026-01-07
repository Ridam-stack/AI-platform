<?php
$page_title = 'Admin Dashboard';
require_once '../config.php';

// Check if user is admin
if (!isAdmin()) {
    $_SESSION['error'] = 'Access denied. Admin privileges required.';
    header('Location: ../login.php');
    exit();
}

// Get dashboard statistics
$stats_sql = "SELECT 
    COUNT(DISTINCT u.id) as total_users,
    COUNT(DISTINCT CASE WHEN u.plan = 'free' THEN u.id END) as free_users,
    COUNT(DISTINCT CASE WHEN u.plan = 'Pro' THEN u.id END) as pro_users,
    COUNT(DISTINCT CASE WHEN u.plan = 'Master' THEN u.id END) as master_users,
    COUNT(DISTINCT CASE WHEN u.plan = 'Godly' THEN u.id END) as godly_users,
    COUNT(g.id) as total_generations,
    SUM(g.credits_used) as total_credits_consumed,
    COALESCE(SUM(t.amount), 0) as total_revenue,
    COUNT(DISTINCT CASE WHEN t.payment_status = 'completed' THEN t.id END) as completed_transactions
    FROM users u
    LEFT JOIN generations g ON u.id = g.user_id
    LEFT JOIN transactions t ON u.id = t.user_id AND t.payment_status = 'completed'";

$stats_result = $conn->query($stats_sql);
$stats = $stats_result->fetch_assoc();

// Get recent users
$recent_users_sql = "SELECT * FROM users ORDER BY created_at DESC LIMIT 10";
$recent_users_result = $conn->query($recent_users_sql);

// Get recent generations
$recent_generations_sql = "SELECT g.*, u.name, u.email 
                          FROM generations g 
                          JOIN users u ON g.user_id = u.id 
                          ORDER BY g.created_at DESC 
                          LIMIT 10";
$recent_generations_result = $conn->query($recent_generations_sql);

// Get recent transactions
$recent_transactions_sql = "SELECT t.*, u.name, u.email, p.name as plan_name
                           FROM transactions t
                           JOIN users u ON t.user_id = u.id
                           LEFT JOIN plans p ON t.plan_id = p.id
                           ORDER BY t.created_at DESC
                           LIMIT 10";
$recent_transactions_result = $conn->query($recent_transactions_sql);

// Get monthly revenue (last 6 months)
$monthly_revenue_sql = "SELECT 
                           DATE_FORMAT(created_at, '%Y-%m') as month,
                           SUM(amount) as revenue,
                           COUNT(*) as transactions
                           FROM transactions 
                           WHERE payment_status = 'completed' 
                           AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                           GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                           ORDER BY month ASC";
$monthly_revenue_result = $conn->query($monthly_revenue_sql);
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<section class="admin-section">
    <div class="container">
        <!-- Admin Header -->
        <div class="admin-header">
            <div class="admin-title">
                <h1><i class="fas fa-cog"></i> Admin Dashboard</h1>
                <p>Manage users, monitor usage, and track revenue</p>
            </div>
            <div class="action-buttons">
                <button class="btn btn-primary" onclick="openAddCreditsModal()">
                    <i class="fas fa-plus"></i>
                    Add Credits
                </button>
                <button class="btn btn-outline" onclick="openUserModal()">
                    <i class="fas fa-user-plus"></i>
                    Create User
                </button>
                <button class="btn btn-outline" onclick="exportData()">
                    <i class="fas fa-download"></i>
                    Export Data
                </button>
                <button class="btn btn-outline" onclick="openSettingsModal()">
                    <i class="fas fa-cog"></i>
                    Settings
                </button>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo number_format($stats['total_users']); ?></h3>
                    <p>Total Users</p>
                    <div class="stat-breakdown">
                        <span class="stat-item">
                            <i class="fas fa-user"></i>
                            <?php echo number_format($stats['free_users']); ?> Free
                        </span>
                        <span class="stat-item">
                            <i class="fas fa-crown"></i>
                            <?php echo number_format($stats['pro_users'] + $stats['master_users'] + $stats['godly_users']); ?> Paid
                        </span>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo number_format($stats['total_generations']); ?></h3>
                    <p>Total Generations</p>
                    <div class="stat-breakdown">
                        <span class="stat-item">
                            <i class="fas fa-coins"></i>
                            <?php echo number_format($stats['total_credits_consumed']); ?> Credits Used
                        </span>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-content">
                    <h3>$<?php echo number_format($stats['total_revenue'], 2); ?></h3>
                    <p>Total Revenue</p>
                    <div class="stat-breakdown">
                        <span class="stat-item">
                            <i class="fas fa-receipt"></i>
                            <?php echo number_format($stats['completed_transactions']); ?> Transactions
                        </span>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <div class="stat-content">
                    <h3>
                        <?php 
                        $avg_revenue_per_user = $stats['total_users'] > 0 ? $stats['total_revenue'] / $stats['total_users'] : 0;
                        echo '$' . number_format($avg_revenue_per_user, 2);
                        ?>
                    </h3>
                    <p>Avg Revenue/User</p>
                    <div class="stat-breakdown">
                        <span class="stat-item">
                            <i class="fas fa-percentage"></i>
                            <?php 
                            $conversion_rate = $stats['total_users'] > 0 ? (($stats['pro_users'] + $stats['master_users'] + $stats['godly_users']) / $stats['total_users']) * 100 : 0;
                            echo number_format($conversion_rate, 1); ?>% Conversion
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-section">
            <div class="chart-container">
                <h3>Monthly Revenue</h3>
                <div class="chart-wrapper">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
            
            <div class="chart-container">
                <h3>User Distribution</h3>
                <div class="chart-wrapper">
                    <canvas id="userChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="activity-section">
            <div class="activity-grid">
                <!-- Recent Users -->
                <div class="activity-card">
                    <div class="activity-header">
                        <h3><i class="fas fa-users"></i> Recent Users</h3>
                        <a href="users.php" class="btn btn-small btn-outline">View All</a>
                    </div>
                    <div class="activity-list">
                        <?php if ($recent_users_result->num_rows > 0): ?>
                            <?php while ($user = $recent_users_result->fetch_assoc()): ?>
                                <div class="activity-item">
                                    <div class="user-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="activity-info">
                                        <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                                        <span class="activity-meta">
                                            <?php echo ucfirst($user['plan']); ?> • 
                                            <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                        </span>
                                    </div>
                                    <div class="activity-actions">
                                        <span class="status-badge <?php echo $user['status']; ?>">
                                            <?php echo ucfirst($user['status']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="no-activity">No recent users</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Generations -->
                <div class="activity-card">
                    <div class="activity-header">
                        <h3><i class="fas fa-magic"></i> Recent Generations</h3>
                        <a href="generations.php" class="btn btn-small btn-outline">View All</a>
                    </div>
                    <div class="activity-list">
                        <?php if ($recent_generations_result->num_rows > 0): ?>
                            <?php while ($gen = $recent_generations_result->fetch_assoc()): ?>
                                <div class="activity-item">
                                    <div class="generation-icon">
                                        <?php
                                        $icon_class = 'fas fa-question';
                                        switch ($gen['type']) {
                                            case 'code':
                                                $icon_class = 'fas fa-code';
                                                break;
                                            case 'image':
                                                $icon_class = 'fas fa-image';
                                                break;
                                            case 'text':
                                                $icon_class = 'fas fa-pen';
                                                break;
                                            case 'blueprint':
                                                $icon_class = 'fas fa-drafting-compass';
                                                break;
                                            case 'prompt':
                                                $icon_class = 'fas fa-magic';
                                                break;
                                        }
                                        ?>
                                        <i class="<?php echo $icon_class; ?>"></i>
                                    </div>
                                    <div class="activity-info">
                                        <h4><?php echo ucfirst($gen['type']); ?> Generation</h4>
                                        <p><?php echo htmlspecialchars(substr($gen['prompt'], 0, 60)) . '...'; ?></p>
                                        <span class="activity-meta">
                                            <?php echo htmlspecialchars($gen['name']); ?> • 
                                            <?php echo date('M j, Y H:i', strtotime($gen['created_at'])); ?>
                                        </span>
                                    </div>
                                    <div class="activity-actions">
                                        <span class="credits-used">-<?php echo $gen['credits_used']; ?></span>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="no-activity">No recent generations</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="activity-card">
                    <div class="activity-header">
                        <h3><i class="fas fa-dollar-sign"></i> Recent Transactions</h3>
                        <a href="transactions.php" class="btn btn-small btn-outline">View All</a>
                    </div>
                    <div class="activity-list">
                        <?php if ($recent_transactions_result->num_rows > 0): ?>
                            <?php while ($trans = $recent_transactions_result->fetch_assoc()): ?>
                                <div class="activity-item">
                                    <div class="transaction-icon">
                                        <i class="fas fa-receipt"></i>
                                    </div>
                                    <div class="activity-info">
                                        <h4><?php echo htmlspecialchars($trans['plan_name'] ?: 'Credit Purchase'); ?></h4>
                                        <p><?php echo htmlspecialchars($trans['name']); ?></p>
                                        <span class="activity-meta">
                                            <?php echo date('M j, Y H:i', strtotime($trans['created_at'])); ?>
                                        </span>
                                    </div>
                                    <div class="activity-actions">
                                        <span class="transaction-amount <?php echo $trans['payment_status']; ?>">
                                            $<?php echo number_format($trans['amount'], 2); ?>
                                        </span>
                                        <span class="status-badge <?php echo $trans['payment_status']; ?>">
                                            <?php echo ucfirst($trans['payment_status']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="no-activity">No recent transactions</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions-section">
            <h3>Quick Actions</h3>
            <div class="quick-actions-grid">
                <button class="action-card" onclick="openAddCreditsModal()">
                    <i class="fas fa-coins"></i>
                    <h4>Add Credits</h4>
                    <p>Manually add credits to user accounts</p>
                </button>
                
                <button class="action-card" onclick="openUserModal()">
                    <i class="fas fa-user-plus"></i>
                    <h4>Create User</h4>
                    <p>Create a new user account</p>
                </button>
                
                <button class="action-card" onclick="exportData()">
                    <i class="fas fa-download"></i>
                    <h4>Export Data</h4>
                    <p>Download user and usage data</p>
                </button>
                
                <button class="action-card" onclick="openSettingsModal()">
                    <i class="fas fa-cog"></i>
                    <h4>Settings</h4>
                    <p>Configure platform settings</p>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Add Credits Modal -->
<div id="addCreditsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Credits to User</h3>
            <button class="modal-close" onclick="closeModal('addCreditsModal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="addCreditsForm">
                <div class="form-group">
                    <label for="userEmail" class="form-label">User Email</label>
                    <input type="email" id="userEmail" name="userEmail" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="creditAmount" class="form-label">Credit Amount</label>
                    <input type="number" id="creditAmount" name="creditAmount" class="form-control" min="1" required>
                </div>
                <div class="form-group">
                    <label for="creditReason" class="form-label">Reason</label>
                    <textarea id="creditReason" name="creditReason" class="form-control" rows="3" required></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Credits</button>
                    <button type="button" class="btn btn-outline" onclick="closeModal('addCreditsModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.admin-section {
    padding: 100px 0 50px;
    min-height: 100vh;
    background: var(--dark-bg);
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    padding: 30px;
    background: var(--dark-surface);
    border-radius: var(--border-radius);
    border: 1px solid var(--dark-border);
}

.admin-title h1 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 10px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.admin-title h1 i {
    margin-right: 15px;
}

.admin-title p {
    color: var(--text-secondary);
    font-size: 1.1rem;
}

.admin-actions {
    display: flex;
    gap: 15px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.stat-card {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 30px;
    display: flex;
    align-items: flex-start;
    gap: 20px;
    transition: var(--transition);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-color);
}

.stat-icon {
    width: 60px;
    height: 60px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.stat-icon i {
    font-size: 1.5rem;
    color: white;
}

.stat-content h3 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 5px;
}

.stat-content p {
    color: var(--text-secondary);
    font-size: 1rem;
    margin-bottom: 15px;
}

.stat-breakdown {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
    color: var(--text-muted);
}

.stat-item i {
    font-size: 0.8rem;
    color: var(--primary-color);
}

.charts-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.chart-container {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 30px;
}

.chart-container h3 {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 20px;
}

.chart-wrapper {
    height: 300px;
    position: relative;
}

.activity-section {
    margin-bottom: 40px;
}

.activity-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 30px;
}

.activity-card {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    overflow: hidden;
}

.activity-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 25px 30px;
    border-bottom: 1px solid var(--dark-border);
}

.activity-header h3 {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: 10px;
}

.activity-list {
    max-height: 400px;
    overflow-y: auto;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px 30px;
    border-bottom: 1px solid var(--dark-border);
    transition: var(--transition);
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-item:hover {
    background: var(--dark-bg);
}

.user-avatar,
.generation-icon,
.transaction-icon {
    width: 40px;
    height: 40px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.user-avatar i,
.generation-icon i,
.transaction-icon i {
    font-size: 1rem;
    color: white;
}

.activity-info {
    flex: 1;
}

.activity-info h4 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 5px;
}

.activity-info p {
    font-size: 0.9rem;
    color: var(--text-secondary);
    margin-bottom: 5px;
    line-height: 1.4;
}

.activity-meta {
    font-size: 0.85rem;
    color: var(--text-muted);
}

.activity-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 5px;
}

.credits-used {
    color: var(--error-color);
    font-weight: 600;
    font-size: 0.9rem;
}

.transaction-amount {
    font-weight: 600;
    font-size: 1rem;
}

.transaction-amount.completed {
    color: var(--success-color);
}

.transaction-amount.pending {
    color: var(--warning-color);
}

.transaction-amount.failed {
    color: var(--error-color);
}

.status-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-badge.active {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success-color);
}

.status-badge.suspended {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning-color);
}

.status-badge.banned {
    background: rgba(239, 68, 68, 0.1);
    color: var(--error-color);
}

.status-badge.completed {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success-color);
}

.status-badge.pending {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning-color);
}

.status-badge.failed {
    background: rgba(239, 68, 68, 0.1);
    color: var(--error-color);
}

.no-activity {
    text-align: center;
    padding: 40px;
    color: var(--text-muted);
    font-style: italic;
}

.quick-actions-section {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 30px;
}

.quick-actions-section h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 25px;
}

.quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.action-card {
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 25px;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
    border: none;
    color: var(--text-primary);
}

.action-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-color);
}

.action-card i {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 15px;
}

.action-card h4 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 10px;
}

.action-card p {
    font-size: 0.9rem;
    color: var(--text-secondary);
    line-height: 1.4;
}

/* Modal styles */
.modal {
    display: none;
    position: fixed;
    z-index: 2000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
}

.modal-content {
    background: var(--dark-surface);
    margin: 5% auto;
    padding: 0;
    border-radius: var(--border-radius);
    width: 90%;
    max-width: 500px;
    max-height: 80vh;
    overflow-y: auto;
    border: 1px solid var(--dark-border);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 25px 30px;
    border-bottom: 1px solid var(--dark-border);
}

.modal-header h3 {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--text-primary);
}

.modal-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    color: var(--text-secondary);
    cursor: pointer;
    padding: 5px;
    transition: var(--transition);
}

.modal-close:hover {
    color: var(--text-primary);
}

.modal-body {
    padding: 30px;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 25px;
}

@media (max-width: 768px) {
    .admin-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .admin-actions {
        width: 100%;
        justify-content: center;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .charts-section,
    .activity-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .activity-item {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
    
    .activity-actions {
        align-items: center;
        flex-direction: row;
        gap: 10px;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeCharts();
    initializeModals();
});

function initializeCharts() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueData = <?php 
        $data = [];
        while ($row = $monthly_revenue_result->fetch_assoc()) {
            $data[] = [
                'month' => $row['month'],
                'revenue' => (float)$row['revenue'],
                'transactions' => (int)$row['transactions']
            ];
        }
        echo json_encode($data);
    ?>;
    
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: revenueData.map(d => d.month),
            datasets: [{
                label: 'Revenue ($)',
                data: revenueData.map(d => d.revenue),
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { color: '#f1f5f9' }
                }
            },
            scales: {
                y: {
                    ticks: { color: '#94a3b8' },
                    grid: { color: '#334155' }
                },
                x: {
                    ticks: { color: '#94a3b8' },
                    grid: { color: '#334155' }
                }
            }
        }
    });
    
    // User Distribution Chart
    const userCtx = document.getElementById('userChart').getContext('2d');
    new Chart(userCtx, {
        type: 'doughnut',
        data: {
            labels: ['Free', 'Pro', 'Master', 'Godly'],
            datasets: [{
                data: [
                    <?php echo $stats['free_users']; ?>,
                    <?php echo $stats['pro_users']; ?>,
                    <?php echo $stats['master_users']; ?>,
                    <?php echo $stats['godly_users']; ?>
                ],
                backgroundColor: [
                    '#64748b',
                    '#6366f1',
                    '#8b5cf6',
                    '#f59e0b'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#f1f5f9' }
                }
            }
        }
    });
}

function initializeModals() {
    // Add credits form
    document.getElementById('addCreditsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        
        AIPlatform.showLoading(submitBtn, 'Adding Credits...');
        
        fetch('../api/admin/add-credits.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                AIPlatform.showNotification('Credits added successfully!', 'success');
                closeModal('addCreditsModal');
                this.reset();
                refreshStats();
            } else {
                AIPlatform.showNotification(data.message || 'Failed to add credits', 'error');
            }
        })
        .catch(error => {
            AIPlatform.showNotification('Error adding credits', 'error');
        })
        .finally(() => {
            AIPlatform.hideLoading(submitBtn);
        });
    });
}

function refreshStats() {
    location.reload();
}

function openAddCreditsModal() {
    document.getElementById('addCreditsModal').style.display = 'block';
}

function openUserModal() {
    AIPlatform.showNotification('User creation modal coming soon', 'info');
}

function exportData() {
    AIPlatform.showNotification('Data export feature coming soon', 'info');
}

function openSettingsModal() {
    AIPlatform.showNotification('Settings panel coming soon', 'info');
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
