<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'ai_platform');
define('DB_USER', 'root');
define('DB_PASS', '');

// JWT Configuration
define('JWT_SECRET', 'your-super-secret-jwt-key-change-this-in-production');
define('JWT_EXPIRY', 86400); // 24 hours

// AI API Configuration
define('OPENAI_API_KEY', 'your-openai-api-key');
define('STABILITY_API_KEY', 'your-stability-api-key');

// Site Configuration
define('SITE_URL', 'http://localhost/all%20Ai%20features/');
define('SITE_NAME', 'AI Platform');
define('ADMIN_EMAIL', 'admin@aiplatform.com');

// Credit System Configuration
define('CREDITS_CODE_GENERATION', 5);
define('CREDITS_IMAGE_GENERATION', 10);
define('CREDITS_BLUEPRINT_GENERATION', 15);
define('CREDITS_TEXT_GENERATION', 3);
define('CREDITS_PROMPT_GENERATION', 2);

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session
session_start();

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper functions
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

function generateJWT($payload) {
    $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
    $payload = json_encode($payload);
    
    $headerEncoded = base64url_encode($header);
    $payloadEncoded = base64url_encode($payload);
    
    $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", JWT_SECRET, true);
    $signatureEncoded = base64url_encode($signature);
    
    return "$headerEncoded.$payloadEncoded.$signatureEncoded";
}

function verifyJWT($jwt) {
    $tokenParts = explode('.', $jwt);
    if (count($tokenParts) != 3) {
        return false;
    }
    
    $header = base64url_decode($tokenParts[0]);
    $payload = base64url_decode($tokenParts[1]);
    $signature = $tokenParts[2];
    
    $headerEncoded = base64url_encode($header);
    $payloadEncoded = base64url_encode($payload);
    
    $expectedSignature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", JWT_SECRET, true);
    $signatureEncoded = base64url_encode($expectedSignature);
    
    if ($signature !== $signatureEncoded) {
        return false;
    }
    
    $payloadData = json_decode($payload, true);
    if (isset($payloadData['exp']) && $payloadData['exp'] < time()) {
        return false;
    }
    
    return $payloadData;
}

function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decode($data) {
    return base64_decode(str_pad(strtr($data, '-_', '+/'), strlen($data) % 4, '=', STR_PAD_RIGHT));
}

function isLoggedIn() {
    if (isset($_SESSION['user_id'])) {
        return true;
    }
    
    if (isset($_COOKIE['auth_token'])) {
        $payload = verifyJWT($_COOKIE['auth_token']);
        if ($payload) {
            $_SESSION['user_id'] = $payload['user_id'];
            $_SESSION['user_email'] = $payload['email'];
            $_SESSION['user_plan'] = $payload['plan'];
            return true;
        }
    }
    
    return false;
}

function getCurrentUser() {
    if (isLoggedIn()) {
        global $conn;
        $user_id = $_SESSION['user_id'];
        $sql = "SELECT * FROM users WHERE id = $user_id";
        $result = $conn->query($sql);
        return $result->fetch_assoc();
    }
    return null;
}

function isAdmin() {
    $user = getCurrentUser();
    return $user && $user['role'] === 'admin';
}

function deductCredits($user_id, $amount) {
    global $conn;
    $sql = "UPDATE users SET credits = credits - $amount WHERE id = $user_id AND credits >= $amount";
    return $conn->query($sql);
}

function addCredits($user_id, $amount) {
    global $conn;
    $sql = "UPDATE users SET credits = credits + $amount WHERE id = $user_id";
    return $conn->query($sql);
}

function logGeneration($user_id, $type, $prompt, $result, $credits_used) {
    global $conn;
    $prompt = sanitize($prompt);
    $result = sanitize($result);
    $sql = "INSERT INTO generations (user_id, type, prompt, result, credits_used, created_at) 
            VALUES ($user_id, '$type', '$prompt', '$result', $credits_used, NOW())";
    return $conn->query($sql);
}
?>
