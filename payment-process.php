<?php
$page_title = 'Payment Processing';
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to process payment.';
    header('Location: login.php');
    exit();
}

$user = getCurrentUser();

// Handle payment processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan_id = sanitize($_POST['plan_id']);
    $payment_method = sanitize($_POST['payment_method']);
    $amount = sanitize($_POST['amount']);
    
    // Get plan details
    $plan_sql = "SELECT * FROM plans WHERE id = $plan_id AND is_active = TRUE";
    $plan_result = $conn->query($plan_sql);
    $plan = $plan_result->fetch_assoc();
    
    if (!$plan) {
        $_SESSION['error'] = 'Invalid plan selected.';
        header('Location: billing.php');
        exit();
    }
    
    // Create transaction record
    $transaction_sql = "INSERT INTO transactions (user_id, plan_id, amount, payment_status, payment_method, transaction_id) 
                       VALUES ({$user['id']}, $plan_id, {$amount}, 'pending', '$payment_method', '" . uniqid('txn_' . time()) . "')";
    
    if ($conn->query($transaction_sql)) {
        $transaction_id = $conn->insert_id;
        
        // In a real implementation, you would integrate with actual payment gateway here
        // For demo purposes, we'll simulate successful payment
        
        if ($payment_method === 'stripe') {
            // Simulate Stripe payment processing
            $payment_result = processStripePayment($amount, $transaction_id);
        } elseif ($payment_method === 'paypal') {
            // Simulate PayPal payment processing
            $payment_result = processPayPalPayment($amount, $transaction_id);
        } else {
            // Simulate bank transfer
            $payment_result = processBankTransfer($amount, $transaction_id);
        }
        
        if ($payment_result['success']) {
            // Update transaction status
            $update_sql = "UPDATE transactions SET payment_status = 'completed', transaction_id = '{$payment_result['transaction_id']}' WHERE id = $transaction_id";
            $conn->query($update_sql);
            
            // Update user plan and credits
            $update_user_sql = "UPDATE users SET plan = '{$plan['name']}', credits = credits + {$plan['credits']} WHERE id = {$user['id']}";
            $conn->query($update_user_sql);
            
            $_SESSION['success'] = 'Payment successful! Your plan has been upgraded to ' . $plan['name'] . '.';
            header('Location: billing.php?status=success');
        } else {
            // Update transaction status to failed
            $update_sql = "UPDATE transactions SET payment_status = 'failed' WHERE id = $transaction_id";
            $conn->query($update_sql);
            
            $_SESSION['error'] = 'Payment failed: ' . $payment_result['error'];
            header('Location: billing.php?status=failed');
        }
        exit();
    }
}

// Mock payment processing functions
function processStripePayment($amount, $transaction_id) {
    // In real implementation, this would use Stripe API
    // For demo, simulate success
    return [
        'success' => true,
        'transaction_id' => 'ch_' . uniqid() . '_' . time()
    ];
}

function processPayPalPayment($amount, $transaction_id) {
    // In real implementation, this would use PayPal API
    // For demo, simulate success
    return [
        'success' => true,
        'transaction_id' => 'PAYID_' . uniqid() . '_' . time()
    ];
}

function processBankTransfer($amount, $transaction_id) {
    // In real implementation, this would show bank transfer instructions
    // For demo, simulate success after manual verification
    return [
        'success' => true,
        'transaction_id' => 'BANK_' . uniqid() . '_' . time()
    ];
}
?>

<?php require_once 'includes/header.php'; ?>

<section class="payment-section">
    <div class="container">
        <div class="payment-header">
            <h1>Payment Processing</h1>
            <p>Processing your payment securely...</p>
        </div>

        <div class="payment-container">
            <div class="payment-loader">
                <div class="spinner"></div>
                <p>Connecting to payment gateway...</p>
            </div>
            
            <div class="payment-info">
                <h3>Payment Details</h3>
                <div class="payment-details">
                    <div class="detail-item">
                        <label>Amount:</label>
                        <span>$<?php echo number_format($_POST['amount'] ?? 0, 2); ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Method:</label>
                        <span><?php echo ucfirst($_POST['payment_method'] ?? 'Unknown'); ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Status:</label>
                        <span class="status-processing">Processing</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.payment-section {
    padding: 100px 0 50px;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.payment-header {
    text-align: center;
    margin-bottom: 40px;
}

.payment-header h1 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 15px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.payment-header p {
    color: var(--text-secondary);
    font-size: 1.1rem;
}

.payment-container {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 40px;
    max-width: 500px;
    width: 100%;
}

.payment-loader {
    text-align: center;
    margin-bottom: 30px;
}

.payment-loader .spinner {
    width: 50px;
    height: 50px;
    border: 4px solid var(--primary-color);
    border-top: 4px solid var(--primary-light);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 20px;
}

.payment-info h3 {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 20px;
}

.payment-details {
    background: var(--dark-bg);
    border-radius: 8px;
    padding: 20px;
}

.detail-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.detail-item:last-child {
    margin-bottom: 0;
}

.detail-item label {
    font-weight: 600;
    color: var(--text-secondary);
}

.detail-item span {
    font-weight: 700;
    color: var(--text-primary);
}

.status-processing {
    color: var(--warning-color);
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@media (max-width: 768px) {
    .payment-container {
        margin: 20px;
        padding: 30px 20px;
    }
}
</style>

<script>
// Auto-redirect after 5 seconds for demo purposes
setTimeout(() => {
    window.location.href = 'billing.php?status=success';
}, 5000);
</script>

<?php require_once 'includes/footer.php'; ?>
