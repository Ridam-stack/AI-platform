<?php
$page_title = 'Register';
require_once 'config.php';

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long';
    }
    
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }
    
    // Check if email already exists
    $check_email = "SELECT id FROM users WHERE email = '$email'";
    $result = $conn->query($check_email);
    if ($result->num_rows > 0) {
        $errors[] = 'Email already exists';
    }
    
    if (empty($errors)) {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Get default plan
        $plan_query = "SELECT id FROM plans WHERE name = 'free' LIMIT 1";
        $plan_result = $conn->query($plan_query);
        $plan_id = $plan_result->fetch_assoc()['id'];
        
        // Insert user
        $insert_query = "INSERT INTO users (name, email, password, plan, credits, email_verified) 
                        VALUES ('$name', '$email', '$hashed_password', 'free', 100, FALSE)";
        
        if ($conn->query($insert_query)) {
            $user_id = $conn->insert_id;
            
            // Create JWT token
            $payload = [
                'user_id' => $user_id,
                'email' => $email,
                'plan' => 'free',
                'exp' => time() + JWT_EXPIRY
            ];
            
            $token = generateJWT($payload);
            
            // Set session
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_plan'] = 'free';
            
            // Set cookie
            setcookie('auth_token', $token, time() + JWT_EXPIRY, '/', '', false, true);
            
            $_SESSION['success'] = 'Registration successful! Welcome to AI Platform.';
            header('Location: dashboard.php');
            exit();
        } else {
            $errors[] = 'Registration failed. Please try again.';
        }
    }
    
    if (!empty($errors)) {
        $_SESSION['error'] = implode('<br>', $errors);
    }
}
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="auth-section">
    <div class="container">
        <div class="auth-container">
            <div class="auth-form-container">
                <div class="auth-header">
                    <h1>Create Account</h1>
                    <p>Join AI Platform and start creating amazing content with AI</p>
                </div>
                
                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" 
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                               required placeholder="Enter your full name">
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               required placeholder="Enter your email address">
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" 
                               required placeholder="Create a strong password (min 8 characters)">
                        <div class="password-strength" id="passwordStrength"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                               required placeholder="Confirm your password">
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="terms" name="terms" required>
                            <span class="checkmark"></span>
                            I agree to the <a href="terms.php">Terms of Service</a> and <a href="privacy.php">Privacy Policy</a>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large btn-full">
                        <i class="fas fa-user-plus"></i>
                        Create Account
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
                    <p>Already have an account? <a href="login.php">Sign In</a></p>
                </div>
            </div>
            
            <div class="auth-info">
                <div class="auth-info-content">
                    <h2>Why Join AI Platform?</h2>
                    <div class="features-list">
                        <div class="feature-item">
                            <i class="fas fa-rocket"></i>
                            <div>
                                <h3>Get Started Free</h3>
                                <p>100 free credits to test all our AI features</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-code"></i>
                            <div>
                                <h3>Generate Code</h3>
                                <p>Create clean, production-ready code in any language</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-image"></i>
                            <div>
                                <h3>Create Images</h3>
                                <p>Generate stunning visuals from text descriptions</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-lightbulb"></i>
                            <div>
                                <h3>Brainstorm Ideas</h3>
                                <p>Get creative ideas and business blueprints</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-shield-alt"></i>
                            <div>
                                <h3>Secure & Private</h3>
                                <p>Your data is encrypted and never shared</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-headset"></i>
                            <div>
                                <h3>24/7 Support</h3>
                                <p>Get help whenever you need it</p>
                            </div>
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
    background: var(--gradient-primary);
    padding: 60px 40px;
    display: flex;
    align-items: center;
}

.auth-info-content h2 {
    color: white;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 30px;
}

.features-list {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.feature-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    color: rgba(255, 255, 255, 0.9);
}

.feature-item i {
    font-size: 1.2rem;
    color: white;
    margin-top: 3px;
}

.feature-item h3 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 5px;
    color: white;
}

.feature-item p {
    font-size: 0.9rem;
    opacity: 0.9;
    line-height: 1.4;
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

.password-strength {
    margin-top: 8px;
    height: 4px;
    background: var(--dark-border);
    border-radius: 2px;
    overflow: hidden;
}

.password-strength-bar {
    height: 100%;
    transition: var(--transition);
    border-radius: 2px;
}

.strength-weak {
    width: 33%;
    background: var(--error-color);
}

.strength-medium {
    width: 66%;
    background: var(--warning-color);
}

.strength-strong {
    width: 100%;
    background: var(--success-color);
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
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordStrength = document.getElementById('passwordStrength');
    const form = document.querySelector('.auth-form');
    
    // Password strength checker
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;
        
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;
        
        passwordStrength.innerHTML = '';
        
        if (password.length > 0) {
            const bar = document.createElement('div');
            bar.className = 'password-strength-bar';
            
            if (strength <= 1) {
                bar.classList.add('strength-weak');
                passwordStrength.appendChild(bar);
            } else if (strength === 2) {
                bar.classList.add('strength-medium');
                passwordStrength.appendChild(bar);
            } else {
                bar.classList.add('strength-strong');
                passwordStrength.appendChild(bar);
            }
        }
    });
    
    // Confirm password validation
    confirmPasswordInput.addEventListener('input', function() {
        if (this.value !== passwordInput.value) {
            this.setCustomValidity('Passwords do not match');
        } else {
            this.setCustomValidity('');
        }
    });
    
    // Form submission
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        AIPlatform.showLoading(submitBtn, 'Creating Account...');
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
