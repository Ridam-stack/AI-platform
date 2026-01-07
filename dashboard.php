<?php
$page_title = 'Dashboard';
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

$user = getCurrentUser();

// Get user statistics
$stats_sql = "SELECT 
    COUNT(g.id) as total_generations,
    SUM(g.credits_used) as total_credits_used,
    COUNT(CASE WHEN g.type = 'code' THEN 1 END) as code_generations,
    COUNT(CASE WHEN g.type = 'image' THEN 1 END) as image_generations,
    COUNT(CASE WHEN g.type = 'blueprint' THEN 1 END) as blueprint_generations,
    COUNT(CASE WHEN g.type = 'text' THEN 1 END) as text_generations,
    COUNT(CASE WHEN g.type = 'prompt' THEN 1 END) as prompt_generations,
    MAX(g.created_at) as last_generation
    FROM generations g WHERE g.user_id = " . $user['id'];

$stats_result = $conn->query($stats_sql);
$stats = $stats_result->fetch_assoc();

// Get recent generations
$recent_sql = "SELECT g.*, DATE_FORMAT(g.created_at, '%M %d, %Y %h:%i %p') as formatted_date 
               FROM generations g 
               WHERE g.user_id = " . $user['id'] . " 
               ORDER BY g.created_at DESC 
               LIMIT 10";
$recent_result = $conn->query($recent_sql);

// Get plan details
$plan_sql = "SELECT * FROM plans WHERE name = '" . $user['plan'] . "' LIMIT 1";
$plan_result = $conn->query($plan_sql);
$plan = $plan_result->fetch_assoc();

// Check for low credits warning
$low_credits_warning = $user['credits'] < 20;
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="dashboard-section">
    <div class="container">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="welcome-section">
                <h1>Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <p>Ready to create something amazing with AI?</p>
            </div>
            <div class="credits-section">
                <div class="credits-display <?php echo $low_credits_warning ? 'low-credits' : ''; ?>">
                    <i class="fas fa-coins"></i>
                    <div class="credits-info">
                        <span class="credits-amount"><?php echo number_format($user['credits']); ?></span>
                        <span class="credits-label">Credits</span>
                    </div>
                </div>
                <a href="billing.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Add Credits
                </a>
            </div>
        </div>

        <?php if ($low_credits_warning): ?>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Low Credits Warning:</strong> You have less than 20 credits remaining. Upgrade your plan to continue generating content.
            <a href="pricing.php" class="btn btn-small">Upgrade Now</a>
        </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-grid">
                <a href="code-generator.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>Generate Code</h3>
                    <p>Create clean, production-ready code</p>
                    <span class="credit-cost"><?php echo CREDITS_CODE_GENERATION; ?> credits</span>
                </a>

                <a href="image-generator.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <h3>Generate Image</h3>
                    <p>Create stunning visuals from text</p>
                    <span class="credit-cost"><?php echo CREDITS_IMAGE_GENERATION; ?> credits</span>
                </a>

                <a href="text-generator.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-pen"></i>
                    </div>
                    <h3>Generate Text</h3>
                    <p>Create content and ideas</p>
                    <span class="credit-cost"><?php echo CREDITS_TEXT_GENERATION; ?> credits</span>
                </a>

                <a href="blueprint-generator.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-drafting-compass"></i>
                    </div>
                    <h3>App Blueprint</h3>
                    <p>Plan your next big project</p>
                    <span class="credit-cost"><?php echo CREDITS_BLUEPRINT_GENERATION; ?> credits</span>
                </a>

                <a href="prompt-generator.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-magic"></i>
                    </div>
                    <h3>Prompt Generator</h3>
                    <p>Create optimized AI prompts</p>
                    <span class="credit-cost"><?php echo CREDITS_PROMPT_GENERATION; ?> credits</span>
                </a>

                <a href="pricing.php" class="action-card upgrade">
                    <div class="action-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <h3>Upgrade Plan</h3>
                    <p>Unlock more features</p>
                    <span class="credit-cost">From $29.99</span>
                </a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-section">
            <h2>Your Statistics</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($stats['total_generations']); ?></h3>
                        <p>Total Generations</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($stats['total_credits_used'] ?: 0); ?></h3>
                        <p>Credits Used</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo htmlspecialchars($user['plan']); ?></h3>
                        <p>Current Plan</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['last_generation'] ? date('M j, Y', strtotime($stats['last_generation'])) : 'Never'; ?></h3>
                        <p>Last Generation</p>
                    </div>
                </div>
            </div>

            <!-- Generation Breakdown -->
            <div class="generation-breakdown">
                <h3>Generation Breakdown</h3>
                <div class="breakdown-grid">
                    <div class="breakdown-item">
                        <div class="breakdown-icon">
                            <i class="fas fa-code"></i>
                        </div>
                        <div class="breakdown-info">
                            <span class="breakdown-count"><?php echo number_format($stats['code_generations']); ?></span>
                            <span class="breakdown-label">Code</span>
                        </div>
                    </div>

                    <div class="breakdown-item">
                        <div class="breakdown-icon">
                            <i class="fas fa-image"></i>
                        </div>
                        <div class="breakdown-info">
                            <span class="breakdown-count"><?php echo number_format($stats['image_generations']); ?></span>
                            <span class="breakdown-label">Images</span>
                        </div>
                    </div>

                    <div class="breakdown-item">
                        <div class="breakdown-icon">
                            <i class="fas fa-pen"></i>
                        </div>
                        <div class="breakdown-info">
                            <span class="breakdown-count"><?php echo number_format($stats['text_generations']); ?></span>
                            <span class="breakdown-label">Text</span>
                        </div>
                    </div>

                    <div class="breakdown-item">
                        <div class="breakdown-icon">
                            <i class="fas fa-drafting-compass"></i>
                        </div>
                        <div class="breakdown-info">
                            <span class="breakdown-count"><?php echo number_format($stats['blueprint_generations']); ?></span>
                            <span class="breakdown-label">Blueprints</span>
                        </div>
                    </div>

                    <div class="breakdown-item">
                        <div class="breakdown-icon">
                            <i class="fas fa-magic"></i>
                        </div>
                        <div class="breakdown-info">
                            <span class="breakdown-count"><?php echo number_format($stats['prompt_generations']); ?></span>
                            <span class="breakdown-label">Prompts</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="recent-activity">
            <div class="section-header">
                <h2>Recent Activity</h2>
                <a href="usage.php" class="btn btn-outline">View All</a>
            </div>
            
            <div class="activity-list">
                <?php if ($recent_result->num_rows > 0): ?>
                    <?php while ($generation = $recent_result->fetch_assoc()): ?>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <?php
                                $icon_class = 'fas fa-question';
                                switch ($generation['type']) {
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
                            <div class="activity-content">
                                <h4><?php echo ucfirst($generation['type']); ?> Generation</h4>
                                <p><?php echo htmlspecialchars(substr($generation['prompt'], 0, 100)) . (strlen($generation['prompt']) > 100 ? '...' : ''); ?></p>
                                <span class="activity-date"><?php echo $generation['formatted_date']; ?></span>
                            </div>
                            <div class="activity-meta">
                                <span class="credits-used">-<?php echo $generation['credits_used']; ?> credits</span>
                                <button class="btn btn-small btn-outline" onclick="viewGeneration(<?php echo $generation['id']; ?>)">
                                    <i class="fas fa-eye"></i>
                                    View
                                </button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>No recent activity</h3>
                        <p>Start generating content to see your activity here</p>
                        <a href="code-generator.php" class="btn btn-primary">Get Started</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Plan Information -->
        <div class="plan-info">
            <h2>Your Current Plan</h2>
            <div class="plan-card current-plan">
                <div class="plan-header">
                    <h3><?php echo htmlspecialchars($user['plan']); ?> Plan</h3>
                    <?php if ($plan): ?>
                        <span class="plan-price">$<?php echo number_format($plan['price'], 2); ?>/month</span>
                    <?php endif; ?>
                </div>
                
                <?php if ($plan): ?>
                    <div class="plan-features">
                        <ul>
                            <li><i class="fas fa-check"></i> <?php echo number_format($plan['credits']); ?> credits per month</li>
                            <li><i class="fas fa-check"></i> <?php echo $plan['features']; ?></li>
                            <?php if ($plan['daily_limit']): ?>
                                <li><i class="fas fa-check"></i> <?php echo number_format($plan['daily_limit']); ?> daily limit</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <div class="plan-actions">
                    <a href="usage.php" class="btn btn-outline">View Usage</a>
                    <a href="pricing.php" class="btn btn-primary">Upgrade Plan</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Generation Modal -->
<div id="generationModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Generation Details</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Content will be loaded here -->
        </div>
    </div>
</div>

<style>
.dashboard-section {
    padding: 100px 0 50px;
    min-height: 100vh;
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    padding: 30px;
    background: var(--dark-surface);
    border-radius: var(--border-radius);
    border: 1px solid var(--dark-border);
}

.welcome-section h1 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 10px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.welcome-section p {
    color: var(--text-secondary);
    font-size: 1.1rem;
}

.credits-section {
    display: flex;
    align-items: center;
    gap: 20px;
}

.credits-display {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 25px;
    background: var(--dark-bg);
    border: 2px solid var(--dark-border);
    border-radius: 50px;
    transition: var(--transition);
}

.credits-display.low-credits {
    border-color: var(--warning-color);
    background: rgba(245, 158, 11, 0.1);
}

.credits-display i {
    font-size: 1.5rem;
    color: var(--accent-color);
}

.credits-display.low-credits i {
    color: var(--warning-color);
    animation: pulse 2s infinite;
}

.credits-info {
    display: flex;
    flex-direction: column;
}

.credits-amount {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
}

.credits-label {
    font-size: 0.9rem;
    color: var(--text-secondary);
}

.quick-actions {
    margin-bottom: 40px;
}

.quick-actions h2 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 25px;
    color: var(--text-primary);
}

.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

.action-card {
    display: block;
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 30px;
    text-decoration: none;
    color: var(--text-primary);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.action-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gradient-primary);
    transform: scaleX(0);
    transition: transform 0.3s;
}

.action-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-color);
}

.action-card:hover::before {
    transform: scaleX(1);
}

.action-card.upgrade::before {
    background: var(--gradient-accent);
}

.action-icon {
    width: 60px;
    height: 60px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
}

.action-card.upgrade .action-icon {
    background: var(--gradient-accent);
}

.action-icon i {
    font-size: 1.5rem;
    color: white;
}

.action-card h3 {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 10px;
}

.action-card p {
    color: var(--text-secondary);
    margin-bottom: 15px;
    line-height: 1.5;
}

.credit-cost {
    display: inline-block;
    background: var(--dark-bg);
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    color: var(--text-muted);
    border: 1px solid var(--dark-border);
}

.stats-section {
    margin-bottom: 40px;
}

.stats-section h2 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 25px;
    color: var(--text-primary);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.stat-card {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
}

.stat-icon {
    width: 50px;
    height: 50px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon i {
    font-size: 1.2rem;
    color: white;
}

.stat-content h3 {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 5px;
}

.stat-content p {
    color: var(--text-secondary);
    font-size: 0.9rem;
}

.generation-breakdown {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 30px;
}

.generation-breakdown h3 {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 25px;
    color: var(--text-primary);
}

.breakdown-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
}

.breakdown-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    background: var(--dark-bg);
    border-radius: 10px;
    border: 1px solid var(--dark-border);
}

.breakdown-icon {
    width: 40px;
    height: 40px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.breakdown-icon i {
    font-size: 1rem;
    color: white;
}

.breakdown-count {
    display: block;
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--text-primary);
}

.breakdown-label {
    font-size: 0.85rem;
    color: var(--text-secondary);
}

.recent-activity {
    margin-bottom: 40px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.section-header h2 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
}

.activity-list {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    overflow: hidden;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px 25px;
    border-bottom: 1px solid var(--dark-border);
    transition: var(--transition);
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-item:hover {
    background: var(--dark-bg);
}

.activity-icon {
    width: 45px;
    height: 45px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.activity-icon i {
    font-size: 1.1rem;
    color: white;
}

.activity-content {
    flex: 1;
}

.activity-content h4 {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 5px;
}

.activity-content p {
    color: var(--text-secondary);
    font-size: 0.9rem;
    margin-bottom: 5px;
    line-height: 1.4;
}

.activity-date {
    font-size: 0.85rem;
    color: var(--text-muted);
}

.activity-meta {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
}

.credits-used {
    color: var(--error-color);
    font-weight: 600;
    font-size: 0.9rem;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 3rem;
    color: var(--text-muted);
    margin-bottom: 20px;
}

.empty-state h3 {
    font-size: 1.3rem;
    color: var(--text-primary);
    margin-bottom: 10px;
}

.empty-state p {
    color: var(--text-secondary);
    margin-bottom: 25px;
}

.plan-info h2 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 25px;
    color: var(--text-primary);
}

.plan-card {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 30px;
}

.current-plan {
    border-color: var(--primary-color);
    box-shadow: 0 0 20px rgba(99, 102, 241, 0.2);
}

.plan-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.plan-header h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
}

.plan-price {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--primary-color);
}

.plan-features ul {
    list-style: none;
    margin-bottom: 30px;
}

.plan-features li {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 0;
    color: var(--text-secondary);
    border-bottom: 1px solid var(--dark-border);
}

.plan-features li:last-child {
    border-bottom: none;
}

.plan-features i {
    color: var(--success-color);
}

.plan-actions {
    display: flex;
    gap: 15px;
}

/* Modal */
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
    max-width: 600px;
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

@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
    }
}

@media (max-width: 768px) {
    .dashboard-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .credits-section {
        width: 100%;
        justify-content: center;
    }
    
    .action-grid,
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .section-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .activity-item {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .activity-meta {
        align-items: center;
        flex-direction: row;
        gap: 15px;
    }
    
    .plan-header {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
    
    .plan-actions {
        flex-direction: column;
    }
    
    .breakdown-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-update credits every 30 seconds
    setInterval(updateCredits, 30000);
    
    // Initialize tooltips
    initializeTooltips();
});

function updateCredits() {
    fetch('api/get-credits.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                AIPlatform.updateCreditsDisplay(data.credits);
            }
        })
        .catch(error => console.error('Error updating credits:', error));
}

function viewGeneration(generationId) {
    const modal = document.getElementById('generationModal');
    const modalBody = document.getElementById('modalBody');
    
    modalBody.innerHTML = '<div class="spinner"></div>';
    modal.style.display = 'block';
    
    fetch(`api/get-generation.php?id=${generationId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                modalBody.innerHTML = `
                    <div class="generation-details">
                        <div class="detail-item">
                            <label>Type:</label>
                            <span>${data.generation.type}</span>
                        </div>
                        <div class="detail-item">
                            <label>Credits Used:</label>
                            <span>${data.generation.credits_used}</span>
                        </div>
                        <div class="detail-item">
                            <label>Date:</label>
                            <span>${new Date(data.generation.created_at).toLocaleString()}</span>
                        </div>
                        <div class="detail-item">
                            <label>Prompt:</label>
                            <p>${data.generation.prompt}</p>
                        </div>
                        <div class="detail-item">
                            <label>Result:</label>
                            <div class="result-content">
                                ${data.generation.type === 'image' ? 
                                    `<img src="${data.generation.result}" alt="Generated image" style="max-width: 100%; border-radius: 8px;">` :
                                    `<pre><code>${data.generation.result}</code></pre>`
                                }
                            </div>
                        </div>
                        <div class="modal-actions">
                            <button class="btn btn-primary" onclick="copyToClipboard('${data.generation.result.replace(/'/g, "\\'")}')">
                                <i class="fas fa-copy"></i> Copy Result
                            </button>
                            ${data.generation.type !== 'image' ? 
                                `<button class="btn btn-outline" onclick="downloadFile('${data.generation.result.replace(/'/g, "\\'")}', 'generation.${data.generation.type === 'code' ? 'txt' : 'md'}')">
                                    <i class="fas fa-download"></i> Download
                                </button>` : ''
                            }
                        </div>
                    </div>
                `;
            } else {
                modalBody.innerHTML = '<p>Error loading generation details</p>';
            }
        })
        .catch(error => {
            modalBody.innerHTML = '<p>Error loading generation details</p>';
            console.error('Error:', error);
        });
}

function closeModal() {
    document.getElementById('generationModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('generationModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
}

function initializeTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
            
            setTimeout(() => tooltip.classList.add('show'), 10);
        });
        
        element.addEventListener('mouseleave', function() {
            const tooltip = document.querySelector('.tooltip');
            if (tooltip) {
                tooltip.remove();
            }
        });
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
