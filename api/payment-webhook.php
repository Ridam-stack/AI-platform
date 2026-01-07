<?php
// Payment webhook handler for Stripe/PayPal
require_once '../../config.php';

// Get JSON input
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit();
}

// Log webhook received
$log_data = [
    'received_at' => date('Y-m-d H:i:s'),
    'data' => $data,
    'raw_input' => $json
];

$log_file = 'payment-webhooks.log';
file_put_contents($log_file, json_encode($log_data) . "\n", FILE_APPEND);

// Handle different webhook events
if (isset($data['type'])) {
    switch ($data['type']) {
        case 'payment_intent.succeeded':
            handleSuccessfulPayment($data);
            break;
        case 'payment_intent.payment_failed':
            handleFailedPayment($data);
            break;
        case 'invoice.payment_succeeded':
            handleSuccessfulPayment($data);
            break;
        case 'checkout.session.completed':
            handleSuccessfulPayment($data);
            break;
    }
}

function handleSuccessfulPayment($data) {
    global $conn;
    
    // Extract payment details
    $payment_intent = $data['data']['object'] ?? $data['object'];
    $transaction_id = $payment_intent['metadata']['transaction_id'] ?? null;
    $amount = $payment_intent['amount'] / 100; // Convert from cents
    $customer_email = $payment_intent['receipt_email'] ?? null;
    
    if ($transaction_id) {
        // Update transaction status
        $update_sql = "UPDATE transactions SET payment_status = 'completed', transaction_id = '{$payment_intent['id']}', amount = $amount WHERE transaction_id = '$transaction_id'";
        $conn->query($update_sql);
        
        // Get transaction details to update user
        $trans_sql = "SELECT t.*, p.name as plan_name, p.credits as plan_credits FROM transactions t LEFT JOIN plans p ON t.plan_id = p.id WHERE t.transaction_id = '$transaction_id'";
        $trans_result = $conn->query($trans_sql);
        $transaction = $trans_result->fetch_assoc();
        
        if ($transaction) {
            // Update user plan and add credits
            $update_user_sql = "UPDATE users SET plan = '{$transaction['plan_name']}', credits = credits + {$transaction['plan_credits']} WHERE id = {$transaction['user_id']}";
            $conn->query($update_user_sql);
            
            // Send confirmation email (in real implementation)
            sendPaymentConfirmation($transaction['user_id'], $transaction);
        }
    }
    
    // Respond to webhook
    http_response_code(200);
    echo json_encode(['status' => 'success']);
}

function handleFailedPayment($data) {
    global $conn;
    
    $payment_intent = $data['data']['object'] ?? $data['object'];
    $transaction_id = $payment_intent['metadata']['transaction_id'] ?? null;
    
    if ($transaction_id) {
        // Update transaction status
        $update_sql = "UPDATE transactions SET payment_status = 'failed' WHERE transaction_id = '$transaction_id'";
        $conn->query($update_sql);
    }
    
    // Respond to webhook
    http_response_code(200);
    echo json_encode(['status' => 'failed']);
}

function sendPaymentConfirmation($user_id, $transaction) {
    // In real implementation, send email confirmation
    // For demo, just log it
    $confirmation_data = [
        'user_id' => $user_id,
        'transaction_id' => $transaction['transaction_id'],
        'amount' => $transaction['amount'],
        'plan' => $transaction['plan_name'],
        'credits' => $transaction['plan_credits'],
        'sent_at' => date('Y-m-d H:i:s')
    ];
    
    $log_file = 'payment-confirmations.log';
    file_put_contents($log_file, json_encode($confirmation_data) . "\n", FILE_APPEND);
}
?>
