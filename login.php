<?php
$page_title = 'Login';
require_once 'config.php';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);
    
    // Validation
    $errors = [];
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    }
    
    if (empty($errors)) {
        // Check user
        $sql = "SELECT * FROM users WHERE email = '$email' AND status = 'active'";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Create JWT token
                $payload = [
                    'user_id' => $user['id'],
                    'email' => $user['email'],
                    'plan' => $user['plan'],
                    'exp' => time() + ($remember ? JWT_EXPIRY * 30 : JWT_EXPIRY) // 30 days if remember
                ];
                
                $token = generateJWT($payload);
                
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_plan'] = $user['plan'];
                
                // Set cookie
                $expiry = time() + ($remember ? JWT_EXPIRY * 30 : JWT_EXPIRY);
                setcookie('auth_token', $token, $expiry, '/', '', false, true);
                
                // Log login
                $log_sql = "INSERT INTO admin_logs (admin_id, action, details) 
                           VALUES ({$user['id']}, 'User Login', 'User logged in from IP: {$_SERVER['REMOTE_ADDR']}')";
                $conn->query($log_sql);
                
                $_SESSION['success'] = 'Welcome back! You have successfully logged in.';
                
                // Redirect to intended page or dashboard
                $redirect = isset($_SESSION['redirect']) ? $_SESSION['redirect'] : 'dashboard.php';
                unset($_SESSION['redirect']);
                header('Location: ' . $redirect);
                exit();
            } else {
                $errors[] = 'Invalid email or password';
            }
        } else {
            $errors[] = 'Invalid email or password';
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['error'] = implode('<br>', $errors);
    }
}

// If user is already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="auth-section">
    <div class="container">
        <div class="auth-container">
            <div class="auth-form-container">
                <div class="auth-header">
                    <h1>Welcome Back</h1>
                    <p>Sign in to your AI Platform account</p>
                </div>
                
                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               required placeholder="Enter your email address" autocomplete="email">
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="password-input-container">
                            <input type="password" id="password" name="password" class="form-control" 
                                   required placeholder="Enter your password" autocomplete="current-password">
                            <button type="button" class="password-toggle" id="passwordToggle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group-options">
                        <label class="checkbox-label">
                            <input type="checkbox" id="remember" name="remember">
                            <span class="checkmark"></span>
                            Remember me for 30 days
                        </label>
                        <a href="forgot-password.php" class="forgot-password">Forgot password?</a>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large btn-full">
                        <i class="fas fa-sign-in-alt"></i>
                        Sign In
                    </button>
                </form>
                
                <div class="auth-divider">
                    <span>OR</span>
                </div>
                
                <div class="social-auth">
                    <button class="btn btn-outline btn-full">
                        <i class="fab fa-google"></i>
                        Continue with Google
                    </button>
                    <button class="btn btn-outline btn-full">
                        <i class="fab fa-github"></i>
                        Continue with GitHub
                    </button>
                </div>
                
                <div class="auth-footer">
                    <p>Don't have an account? <a href="register.php">Sign Up</a></p>
                </div>
            </div>
            
            <div class="auth-info">
                <div class="auth-info-content">
                    <h2>Welcome Back to AI Platform</h2>
                    <p style="color: rgba(255, 255, 255, 0.9; margin-bottom: 30px;">
                        Continue your creative journey with our powerful AI tools
                    </p>
                    <div class="stats-preview">
                        <div class="stat-item">
                            <div class="stat-number" id="userCredits">0</div>
                            <div class="stat-label">Available Credits</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number" id="userGenerations">0</div>
                            <div class="stat-label">Total Generations</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number" id="userPlan">Free</div>
                            <div class="stat-label">Current Plan</div>
                        </div>
                    </div>
                    <div class="recent-activity">
                        <h3>Quick Access</h3>
                        <div class="quick-links">
                            <a href="code-generator.php">
                                <i class="fas fa-code"></i>
                                Code Generator
                            </a>
                            <a href="image-generator.php">
                                <i class="fas fa-image"></i>
                                Image Generator
                            </a>
                            <a href="text-generator.php">
                                <i class="fas fa-pen"></i>
                                Text Generator
                            </a>
                            <a href="blueprint-generator.php">
                                <i class="fas fa-drafting-compass"></i>
                                Blueprint Generator
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.auth-section {
    min-height: 100vh;
    padding: 100px 0 50px;
    background: linear-gradient(135deg, var(--dark-bg) 0%, #1a1f3a 100%);
    display: flex;
    align-items: center;
}

.auth-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    max-width: 1000px;
    margin: 0 auto;
    background: var(--dark-surface);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.auth-form-container {
    padding: 60px 40px;
}

.auth-header {
    text-align: center;
    margin-bottom: 40px;
}

.auth-header h1 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 10px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.auth-header p {
    color: var(--text-secondary);
    font-size: 1rem;
}

.auth-form {
    margin-bottom: 30px;
}

.btn-full {
    width: 100%;
    justify-content: center;
}

.form-group-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.forgot-password {
    color: var(--primary-color);
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
}

.forgot-password:hover {
    text-decoration: underline;
}

.password-input-container {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: var(--text-muted);
    cursor: pointer;
    padding: 5px;
    transition: var(--transition);
}

.password-toggle:hover {
    color: var(--primary-color);
}

.auth-divider {
    text-align: center;
    margin: 30px 0;
    position: relative;
}

.auth-divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: var(--dark-border);
}

.auth-divider span {
    background: var(--dark-surface);
    padding: 0 20px;
    color: var(--text-muted);
    position: relative;
    z-index: 1;
}

.social-auth {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 30px;
}

.auth-footer {
    text-align: center;
    color: var(--text-secondary);
}

.auth-footer a {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
}

.auth-footer a:hover {
    text-decoration: underline;
}

.auth-info {
    background: var(--gradient-secondary);
    padding: 60px 40px;
    display: flex;
    align-items: center;
}

.auth-info-content h2 {
    color: white;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 20px;
}

.stats-preview {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 40px;
}

.stat-item {
    text-align: center;
    padding: 20px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    backdrop-filter: blur(10px);
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: white;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.8);
}

.recent-activity h3 {
    color: white;
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 20px;
}

.quick-links {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.quick-links a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    transition: var(--transition);
    font-size: 0.9rem;
}

.quick-links a:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-2px);
}

.quick-links i {
    font-size: 1.1rem;
    color: white;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    color: var(--text-secondary);
    font-size: 0.9rem;
}

.checkbox-label input[type="checkbox"] {
    display: none;
}

.checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid var(--dark-border);
    border-radius: 4px;
    position: relative;
    transition: var(--transition);
}

.checkbox-label input[type="checkbox"]:checked + .checkmark {
    background: var(--primary-color);
    border-color: var(--primary-color);
}

.checkbox-label input[type="checkbox"]:checked + .checkmark::after {
    content: '✓';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: white;
    font-size: 12px;
    font-weight: bold;
}

@media (max-width: 968px) {
    .auth-container {
        grid-template-columns: 1fr;
        max-width: 500px;
    }
    
    .auth-info {
        display: none;
    }
    
    .auth-form-container {
        padding: 40px 30px;
    }
}

@media (max-width: 480px) {
    .auth-form-container {
        padding: 30px 20px;
    }
    
    .auth-header h1 {
        font-size: 1.5rem;
    }
    
    .form-group-options {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .stats-preview {
        grid-template-columns: 1fr;
    }
    
    .quick-links {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const passwordToggle = document.getElementById('passwordToggle');
    const form = document.querySelector('.auth-form');
    
    // Password visibility toggle
    passwordToggle.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
    
    // Form submission
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        AIPlatform.showLoading(submitBtn, 'Signing In...');
    });
    
    // Load user stats if email is entered
    const emailInput = document.getElementById('email');
    let debounceTimer;
    
    emailInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const email = this.value;
        
        if (email && email.includes('@')) {
            debounceTimer = setTimeout(() => {
                loadUserStats(email);
            }, 500);
        }
    });
    
    function loadUserStats(email) {
        fetch(`api/get-user-stats.php?email=${encodeURIComponent(email)}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('userCredits').textContent = data.credits || '0';
                    document.getElementById('userGenerations').textContent = data.generations || '0';
                    document.getElementById('userPlan').textContent = data.plan || 'Free';
                }
            })
            .catch(error => {
                console.log('User stats not available');
            });
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
