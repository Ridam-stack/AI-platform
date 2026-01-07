<?php
$page_title = 'Billing';
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

$user = getCurrentUser();

// Get user's billing history
$billing_sql = "SELECT t.*, p.name as plan_name 
                FROM transactions t 
                LEFT JOIN plans p ON t.plan_id = p.id 
                WHERE t.user_id = " . $user['id'] . " 
                ORDER BY t.created_at DESC";
$billing_result = $conn->query($billing_sql);

// Get current plan details
$plan_sql = "SELECT * FROM plans WHERE name = '" . $user['plan'] . "' LIMIT 1";
$plan_result = $conn->query($plan_sql);
$current_plan = $plan_result->fetch_assoc();

// Handle payment processing (mock)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_credits') {
        $amount = sanitize($_POST['amount']);
        $payment_method = sanitize($_POST['payment_method']);
        
        // Create transaction
        $transaction_sql = "INSERT INTO transactions (user_id, amount, payment_status, payment_method) 
                           VALUES ({$user['id']}, $amount, 'pending', '$payment_method')";
        
        if ($conn->query($transaction_sql)) {
            $_SESSION['success'] = 'Payment initiated. You will be redirected to payment gateway.';
            // In real implementation, redirect to payment gateway
            header('Location: billing.php?status=pending');
            exit();
        }
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<section class="billing-section">
    <div class="container">
        <div class="billing-header">
            <h1>Billing & Credits</h1>
            <p>Manage your subscription and add credits to your account</p>
        </div>

        <!-- Current Plan -->
        <div class="current-plan-card">
            <h2>Current Plan</h2>
            <div class="plan-info">
                <div class="plan-details">
                    <h3><?php echo htmlspecialchars($current_plan['name']); ?></h3>
                    <p class="plan-price">$<?php echo number_format($current_plan['price'], 2); ?>/month</p>
                    <p class="plan-credits"><?php echo number_format($current_plan['credits']); ?> credits/month</p>
                </div>
                <div class="plan-actions">
                    <a href="pricing.php" class="btn btn-primary">Upgrade Plan</a>
                    <a href="usage.php" class="btn btn-outline">View Usage</a>
                </div>
            </div>
        </div>

        <!-- Credit Balance -->
        <div class="credit-balance-card">
            <h2>Credit Balance</h2>
            <div class="balance-info">
                <div class="balance-amount">
                    <span class="amount"><?php echo number_format($user['credits']); ?></span>
                    <span class="label">Available Credits</span>
                </div>
                <div class="balance-status">
                    <?php if ($user['credits'] < 20): ?>
                        <span class="status-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            Low Credits - Consider adding more
                        </span>
                    <?php else: ?>
                        <span class="status-good">
                            <i class="fas fa-check-circle"></i>
                            Good Credit Balance
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Add Credits -->
        <div class="add-credits-card">
            <h2>Add Credits</h2>
            <form id="payment-form">
                <input type="hidden" name="action" value="create_payment_intent">
                
                <div class="payment-methods">
                    <h3>Select Payment Method</h3>
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="card" checked>
                            <div class="payment-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div class="payment-info">
                                <h4>Credit/Debit Card</h4>
                                <p>Secure payment via Stripe</p>
                                <div class="payment-badges">
                                    <span class="badge visa">Visa</span>
                                    <span class="badge mastercard">Mastercard</span>
                                    <span class="badge amex">Amex</span>
                                </div>
                            </div>
                        </label>
                        
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="paypal">
                            <div class="payment-icon">
                                <i class="fab fa-paypal"></i>
                            </div>
                            <div class="payment-info">
                                <h4>PayPal</h4>
                                <p>Pay with your PayPal account</p>
                                <div class="payment-badges">
                                    <span class="badge paypal">PayPal</span>
                                </div>
                            </div>
                        </label>
                        
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="bank">
                            <div class="payment-icon">
                                <i class="fas fa-university"></i>
                            </div>
                            <div class="payment-info">
                                <h4>Bank Transfer</h4>
                                <p>Direct bank deposit (24-48 hours)</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="card-section" id="card-section">
                    <h3>Card Information</h3>
                    <div class="card-element-container">
                        <div id="card-element">
                            <!-- Stripe Elements will be mounted here -->
                        </div>
                        <div id="card-errors" class="card-errors"></div>
                    </div>
                </div>

                <div class="plan-selection">
                    <h3>Select Plan</h3>
                    <select id="plan-select" name="plan_id" class="form-control" required>
                        <option value="">Choose a plan</option>
                    </select>
                </div>

                <div class="payment-summary">
                    <h3>Payment Summary</h3>
                    <div class="summary-details">
                        <div class="summary-item">
                            <label>Selected Plan:</label>
                            <span id="selected-plan">-</span>
                        </div>
                        <div class="summary-item">
                            <label>Amount:</label>
                            <span id="payment-amount">$0.00</span>
                        </div>
                        <div class="summary-item">
                            <label>Credits:</label>
                            <span id="credits-amount">0</span>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-large" id="submit-payment">
                        <i class="fas fa-lock"></i>
                        Secure Payment
                    </button>
                    <button type="button" class="btn btn-outline" onclick="window.history.back()">
                        <i class="fas fa-arrow-left"></i>
                        Back
                    </button>
                </div>
            </form>
        </div>

        <!-- Billing History -->
        <div class="billing-history-card">
            <h2>Billing History</h2>
            <div class="history-table">
                <?php if ($billing_result->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Method</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($transaction = $billing_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('M j, Y', strtotime($transaction['created_at'])); ?></td>
                                    <td>
                                        <?php echo $transaction['plan_name'] ? htmlspecialchars($transaction['plan_name']) . ' Plan' : 'Credit Purchase'; ?>
                                    </td>
                                    <td>$<?php echo number_format($transaction['amount'], 2); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $transaction['payment_status']; ?>">
                                            <?php echo ucfirst($transaction['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo ucfirst($transaction['payment_method']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="no-history">No billing history available</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
.billing-section {
    padding: 100px 0 50px;
    min-height: 100vh;
}

.billing-header {
    text-align: center;
    margin-bottom: 50px;
}

.billing-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.billing-header p {
    color: var(--text-secondary);
    font-size: 1.1rem;
}

.current-plan-card,
.credit-balance-card,
.add-credits-card,
.billing-history-card {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 40px;
    margin-bottom: 30px;
}

.current-plan-card h2,
.credit-balance-card h2,
.add-credits-card h2,
.billing-history-card h2 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 25px;
    color: var(--text-primary);
}

.plan-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
}

.plan-details h3 {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 10px;
}

.plan-price {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 5px;
}

.plan-credits {
    color: var(--text-secondary);
    font-size: 1rem;
}

.plan-actions {
    display: flex;
    gap: 15px;
}

.balance-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
}

.balance-amount {
    text-align: center;
}

.balance-amount .amount {
    display: block;
    font-size: 3rem;
    font-weight: 800;
    color: var(--primary-color);
    line-height: 1;
}

.balance-amount .label {
    display: block;
    color: var(--text-secondary);
    font-size: 1rem;
    margin-top: 10px;
}

.balance-status {
    text-align: right;
}

.status-warning {
    color: var(--warning-color);
    font-weight: 600;
}

.status-good {
    color: var(--success-color);
    font-weight: 600;
}

.credit-packages {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.package-option {
    background: var(--dark-bg);
    border: 2px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 25px 20px;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
}

.package-option:hover,
.package-option.selected {
    border-color: var(--primary-color);
    transform: translateY(-5px);
}

.package-option.featured {
    border-color: var(--accent-color);
    position: relative;
}

.package-option.featured::before {
    content: 'BEST VALUE';
    position: absolute;
    top: -12px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--accent-color);
    color: white;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 600;
}

.package-header h4 {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 10px;
}

.package-price {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--primary-color);
}

.package-details {
    margin-top: 15px;
}

.package-credits {
    display: block;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 5px;
}

.package-bonus {
    color: var(--success-color);
    font-weight: 600;
    font-size: 0.9rem;
}

.payment-section {
    background: var(--dark-bg);
    border-radius: var(--border-radius);
    padding: 30px;
}

.history-table {
    overflow-x: auto;
}

.history-table table {
    width: 100%;
    border-collapse: collapse;
}

.history-table th,
.history-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid var(--dark-border);
}

.history-table th {
    background: var(--dark-bg);
    color: var(--text-primary);
    font-weight: 600;
}

.history-table td {
    color: var(--text-secondary);
}

.no-history {
    text-align: center;
    color: var(--text-muted);
    font-style: italic;
    padding: 40px;
}

@media (max-width: 768px) {
    .plan-info,
    .balance-info {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .credit-packages {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .plan-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .history-table {
        font-size: 0.9rem;
    }
}
</style>

<script>
function selectPackage(amount, price) {
    document.getElementById('customAmount').value = amount;
    
    // Update selected state
    document.querySelectorAll('.package-option').forEach(pkg => {
        pkg.classList.remove('selected');
    });
    event.currentTarget.classList.add('selected');
}
</script>

<script src="https://js.stripe.com/v3/"></script>
<script src="assets/js/payment.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize payment processor
    if (window.paymentProcessor) {
        window.paymentProcessor.initialize().then(() => {
            console.log('Payment system initialized');
        }).catch(error => {
            console.error('Payment system initialization failed:', error);
        });
    }
    
    // Package selection functionality
    window.selectPackage = function(amount, credits) {
        document.getElementById('customAmount').value = amount;
        document.getElementById('customAmount').dispatchEvent(new Event('change'));
        
        // Update summary
        document.getElementById('payment-amount').textContent = '$' + amount.toFixed(2);
        document.getElementById('credits-amount').textContent = credits;
    };
    
    // Payment method selection
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            // Show/hide relevant sections
            const cardSection = document.getElementById('card-section');
            const customAmountSection = document.querySelector('.payment-section');
            
            if (this.value === 'card' && cardSection) {
                cardSection.style.display = 'block';
                customAmountSection.style.display = 'none';
            } else {
                if (cardSection) cardSection.style.display = 'none';
                if (customAmountSection) customAmountSection.style.display = 'block';
            }
        });
    });
    
    // Plan selection
    const planSelect = document.getElementById('plan-select');
    if (planSelect) {
        planSelect.addEventListener('change', function() {
            const selectedPlan = this.options[this.selectedIndex];
            if (selectedPlan) {
                document.getElementById('selected-plan').textContent = selectedPlan.text;
                document.getElementById('payment-amount').textContent = '$' + selectedPlan.dataset.price;
                document.getElementById('credits-amount').textContent = selectedPlan.dataset.credits;
            }
        });
    }
    
    // Handle URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    
    if (status === 'success') {
        AIPlatform.showNotification('Payment successful! Your account has been upgraded.', 'success');
    } else if (status === 'failed') {
        AIPlatform.showNotification('Payment failed. Please try again or contact support.', 'error');
    } else if (status === 'cancelled') {
        AIPlatform.showNotification('Payment cancelled. No charges were made.', 'info');
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
