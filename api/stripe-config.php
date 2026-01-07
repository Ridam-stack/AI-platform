<?php
// Stripe configuration and initialization
require_once '../../config.php';

// Set content type to JSON
header('Content-Type: application/json');

// Stripe API configuration
$stripe_config = [
    'publishable_key' => 'pk_test_your_stripe_publishable_key', // Replace with your Stripe test key
    'secret_key' => 'sk_test_your_stripe_secret_key', // Replace with your Stripe secret key
    'webhook_secret' => 'whsec_your_webhook_secret', // Replace with your webhook secret
    'success_url' => SITE_URL . 'payment-process.php',
    'cancel_url' => SITE_URL . 'billing.php?status=cancelled',
    'webhook_url' => SITE_URL . 'api/payment-webhook.php'
];

// Create payment intent
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $response = ['success' => false, 'error' => 'Invalid action'];
    
    switch ($_POST['action']) {
        case 'create_payment_intent':
            $response = createPaymentIntent();
            break;
        case 'confirm_payment':
            $response = confirmPayment();
            break;
    }
    
    echo json_encode($response);
    exit();
}

function createPaymentIntent() {
    global $stripe_config, $conn;
    
    $plan_id = sanitize($_POST['plan_id']);
    $amount = sanitize($_POST['amount']);
    
    // Get plan details
    $plan_sql = "SELECT * FROM plans WHERE id = $plan_id AND is_active = TRUE";
    $plan_result = $conn->query($plan_sql);
    $plan = $plan_result->fetch_assoc();
    
    if (!$plan) {
        return ['success' => false, 'error' => 'Invalid plan'];
    }
    
    // Convert amount to cents for Stripe
    $amount_cents = $amount * 100;
    
    // Create payment intent
    $payment_intent_data = [
        'amount' => $amount_cents,
        'currency' => 'usd',
        'payment_method_types' => ['card'],
        'confirmation_method' => 'automatic',
        'confirm_url' => $stripe_config['success_url'] . '?plan_id=' . $plan_id . '&amount=' . $amount,
        'cancel_url' => $stripe_config['cancel_url'],
        'metadata' => [
            'plan_id' => $plan_id,
            'plan_name' => $plan['name'],
            'amount' => $amount,
            'transaction_id' => 'txn_' . uniqid() . '_' . time()
        ]
    ];
    
    // In real implementation, you would use Stripe SDK here
    // For demo, return mock response
    return [
        'success' => true,
        'client_secret' => 'pi_test_' . uniqid() . '_secret_' . uniqid(),
        'payment_intent_id' => 'pi_test_' . uniqid()
    ];
}

function confirmPayment() {
    // In real implementation, this would confirm the payment with Stripe
    // For demo, return success
    return [
        'success' => true,
        'message' => 'Payment confirmed successfully'
    ];
}

// Get payment methods
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_payment_methods') {
    $payment_methods = [
        'card' => [
            'id' => 'card',
            'name' => 'Credit/Debit Card',
            'icon' => 'credit-card',
            'enabled' => true
        ],
        'paypal' => [
            'id' => 'paypal',
            'name' => 'PayPal',
            'icon' => 'paypal',
            'enabled' => true
        ],
        'bank' => [
            'id' => 'bank',
            'name' => 'Bank Transfer',
            'icon' => 'university',
            'enabled' => true
        ]
    ];
    
    echo json_encode(['success' => true, 'methods' => $payment_methods]);
    exit();
}

// Get plans
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_plans') {
    $plans_sql = "SELECT * FROM plans WHERE is_active = TRUE ORDER BY price ASC";
    $plans_result = $conn->query($plans_sql);
    
    $plans = [];
    while ($plan = $plans_result->fetch_assoc()) {
        $plans[] = [
            'id' => $plan['id'],
            'name' => $plan['name'],
            'price' => (float)$plan['price'],
            'credits' => (int)$plan['credits'],
            'features' => $plan['features']
        ];
    }
    
    echo json_encode(['success' => true, 'plans' => $plans]);
    exit();
}
?>
