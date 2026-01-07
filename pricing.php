<?php
$page_title = 'Pricing Plans';
require_once 'config.php';

// Get all plans
$plans_sql = "SELECT * FROM plans WHERE is_active = TRUE ORDER BY price ASC";
$plans_result = $conn->query($plans_sql);

// Handle plan upgrade
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['plan_id'])) {
    if (!isLoggedIn()) {
        $_SESSION['redirect'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit();
    }
    
    $plan_id = sanitize($_POST['plan_id']);
    $user = getCurrentUser();
    
    // Get plan details
    $plan_sql = "SELECT * FROM plans WHERE id = $plan_id AND is_active = TRUE";
    $plan_result = $conn->query($plan_sql);
    $plan = $plan_result->fetch_assoc();
    
    if ($plan) {
        // Create transaction record
        $transaction_sql = "INSERT INTO transactions (user_id, plan_id, amount, payment_status, payment_method) 
                           VALUES ({$user['id']}, $plan_id, {$plan['price']}, 'pending', 'stripe')";
        
        if ($conn->query($transaction_sql)) {
            $transaction_id = $conn->insert_id;
            
            // In a real implementation, you would redirect to Stripe/PayPal here
            $_SESSION['success'] = 'Redirecting to payment gateway... (Transaction ID: ' . $transaction_id . ')';
            
            // For demo purposes, we'll just simulate successful payment
            if ($plan['price'] == 0) {
                // Free plan - upgrade immediately
                $update_sql = "UPDATE users SET plan = '{$plan['name']}', credits = credits + {$plan['credits']} WHERE id = {$user['id']}";
                $conn->query($update_sql);
                
                // Update transaction
                $conn->query("UPDATE transactions SET payment_status = 'completed' WHERE id = $transaction_id");
                
                $_SESSION['success'] = 'Successfully upgraded to ' . $plan['name'] . ' plan!';
                header('Location: dashboard.php');
                exit();
            } else {
                // Paid plan - redirect to billing (in real app, this would be payment gateway)
                $_SESSION['pending_plan'] = $plan_id;
                $_SESSION['transaction_id'] = $transaction_id;
                header('Location: billing.php');
                exit();
            }
        }
    }
}
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<section class="pricing-section">
    <div class="container">
        <!-- Pricing Header -->
        <div class="pricing-header">
            <h1>Choose Your Perfect Plan</h1>
            <p>Unlock the full potential of AI-powered content creation with our flexible pricing plans</p>
            
            <div class="billing-toggle">
                <span>Monthly</span>
                <label class="switch">
                    <input type="checkbox" id="billingToggle">
                    <span class="slider"></span>
                </label>
                <span>Annual <span class="badge">Save 20%</span></span>
            </div>
        </div>

        <!-- Pricing Cards -->
        <div class="pricing-grid">
            <?php while ($plan = $plans_result->fetch_assoc()): ?>
            <div class="pricing-card <?php echo $plan['name'] === 'Pro' ? 'featured' : ''; ?>">
                <?php if ($plan['name'] === 'Pro'): ?>
                <div class="popular-badge">Most Popular</div>
                <?php endif; ?>
                
                <div class="plan-header">
                    <h3><?php echo htmlspecialchars($plan['name']); ?></h3>
                    <div class="price">
                        <span class="currency">$</span>
                        <span class="amount"><?php echo number_format($plan['price'], 2); ?></span>
                        <span class="period">/month</span>
                    </div>
                    <p class="plan-description"><?php echo htmlspecialchars($plan['features']); ?></p>
                </div>
                
                <div class="plan-features">
                    <ul>
                        <li>
                            <i class="fas fa-check"></i>
                            <span><strong><?php echo number_format($plan['credits']); ?></strong> credits per month</span>
                        </li>
                        <?php if ($plan['daily_limit']): ?>
                        <li>
                            <i class="fas fa-check"></i>
                            <span><strong><?php echo number_format($plan['daily_limit']); ?></strong> daily generations</span>
                        </li>
                        <?php endif; ?>
                        <li>
                            <i class="fas fa-check"></i>
                            <span>Basic AI models</span>
                        </li>
                        <?php if ($plan['price'] > 0): ?>
                        <li>
                            <i class="fas fa-check"></i>
                            <span>No watermarks</span>
                        </li>
                        <li>
                            <i class="fas fa-check"></i>
                            <span>Priority support</span>
                        </li>
                        <?php endif; ?>
                        <?php if ($plan['price'] >= 99.99): ?>
                        <li>
                            <i class="fas fa-check"></i>
                            <span>Advanced AI models</span>
                        </li>
                        <li>
                            <i class="fas fa-check"></i>
                            <span>API access</span>
                        </li>
                        <?php endif; ?>
                        <?php if ($plan['price'] >= 299.99): ?>
                        <li>
                            <i class="fas fa-check"></i>
                            <span>Unlimited generations</span>
                        </li>
                        <li>
                            <i class="fas fa-check"></i>
                            <span>Early access to new features</span>
                        </li>
                        <li>
                            <i class="fas fa-check"></i>
                            <span>Dedicated account manager</span>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="plan-action">
                    <?php if (isLoggedIn()): ?>
                        <?php 
                        $current_user = getCurrentUser();
                        if ($current_user['plan'] === $plan['name']): 
                        ?>
                        <button class="btn btn-secondary" disabled>
                            <i class="fas fa-check"></i>
                            Current Plan
                        </button>
                        <?php else: ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
                            <button type="submit" class="btn <?php echo $plan['name'] === 'Pro' ? 'btn-primary' : 'btn-outline'; ?> btn-large">
                                <?php echo $plan['price'] > 0 ? 'Upgrade Now' : 'Get Started'; ?>
                            </button>
                        </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="register.php?plan=<?php echo $plan['id']; ?>" class="btn <?php echo $plan['name'] === 'Pro' ? 'btn-primary' : 'btn-outline'; ?> btn-large">
                            <?php echo $plan['price'] > 0 ? 'Get Started' : 'Sign Up Free'; ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Feature Comparison -->
        <div class="feature-comparison">
            <h2>Compare All Features</h2>
            <div class="comparison-table">
                <div class="comparison-header">
                    <div class="feature-name">Feature</div>
                    <div class="plan-col">Free</div>
                    <div class="plan-col featured">Pro</div>
                    <div class="plan-col">Master</div>
                    <div class="plan-col">Godly</div>
                </div>
                
                <div class="comparison-row">
                    <div class="feature-name">Monthly Credits</div>
                    <div class="plan-col">100</div>
                    <div class="plan-col featured">2,000</div>
                    <div class="plan-col">10,000</div>
                    <div class="plan-col">50,000</div>
                </div>
                
                <div class="comparison-row">
                    <div class="feature-name">Daily Limit</div>
                    <div class="plan-col">50</div>
                    <div class="plan-col featured">500</div>
                    <div class="plan-col">2,000</div>
                    <div class="plan-col">Unlimited</div>
                </div>
                
                <div class="comparison-row">
                    <div class="feature-name">AI Models</div>
                    <div class="plan-col">Basic</div>
                    <div class="plan-col featured">Advanced</div>
                    <div class="plan-col">Premium</div>
                    <div class="plan-col">All Models</div>
                </div>
                
                <div class="comparison-row">
                    <div class="feature-name">Image Watermarks</div>
                    <div class="plan-col"><i class="fas fa-times text-danger"></i></div>
                    <div class="plan-col featured"><i class="fas fa-check text-success"></i></div>
                    <div class="plan-col"><i class="fas fa-check text-success"></i></div>
                    <div class="plan-col"><i class="fas fa-check text-success"></i></div>
                </div>
                
                <div class="comparison-row">
                    <div class="feature-name">API Access</div>
                    <div class="plan-col"><i class="fas fa-times text-danger"></i></div>
                    <div class="plan-col featured"><i class="fas fa-times text-danger"></i></div>
                    <div class="plan-col"><i class="fas fa-check text-success"></i></div>
                    <div class="plan-col"><i class="fas fa-check text-success"></i></div>
                </div>
                
                <div class="comparison-row">
                    <div class="feature-name">Priority Queue</div>
                    <div class="plan-col"><i class="fas fa-times text-danger"></i></div>
                    <div class="plan-col featured"><i class="fas fa-check text-success"></i></div>
                    <div class="plan-col"><i class="fas fa-check text-success"></i></div>
                    <div class="plan-col"><i class="fas fa-check text-success"></i></div>
                </div>
                
                <div class="comparison-row">
                    <div class="feature-name">Support</div>
                    <div class="plan-col">Community</div>
                    <div class="plan-col featured">Priority</div>
                    <div class="plan-col">Premium</div>
                    <div class="plan-col">Dedicated</div>
                </div>
                
                <div class="comparison-row">
                    <div class="feature-name">Early Access</div>
                    <div class="plan-col"><i class="fas fa-times text-danger"></i></div>
                    <div class="plan-col featured"><i class="fas fa-times text-danger"></i></div>
                    <div class="plan-col"><i class="fas fa-times text-danger"></i></div>
                    <div class="plan-col"><i class="fas fa-check text-success"></i></div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="faq-section">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <h3>How do credits work?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Credits are consumed each time you generate content. Different AI tools consume different amounts of credits based on complexity and resource usage. Code generation uses 5 credits, image generation uses 10 credits, blueprint generation uses 15 credits, text generation uses 3 credits, and prompt generation uses 2 credits.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <h3>Can I change my plan anytime?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! You can upgrade or downgrade your plan at any time. When upgrading, you'll be charged the prorated difference immediately. When downgrading, the change will take effect at the start of your next billing cycle.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <h3>Do unused credits roll over?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Credits reset at the beginning of each billing cycle. However, Pro plans and above get a 20% credit rollover bonus, and Master/Godly plans get 50% rollover. Free plan credits do not roll over.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <h3>What payment methods do you accept?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We accept all major credit cards (Visa, MasterCard, American Express), PayPal, and bank transfers for enterprise accounts. All payments are processed securely through Stripe.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <h3>Is there a free trial for paid plans?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! All new users start with 100 free credits on the Free plan. You can also try any paid plan with a 7-day free trial - no credit card required for the trial period.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="cta-section">
            <h2>Ready to Get Started?</h2>
            <p>Join thousands of creators using AI Platform to bring their ideas to life</p>
            <div class="cta-buttons">
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn btn-primary btn-large">Go to Dashboard</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary btn-large">Start Free Trial</a>
                <?php endif; ?>
                <a href="contact.php" class="btn btn-outline btn-large">Contact Sales</a>
            </div>
        </div>
    </div>
</section>

<style>
.pricing-section {
    padding: 100px 0 50px;
    background: linear-gradient(135deg, var(--dark-bg) 0%, #1a1f3a 100%);
}

.pricing-header {
    text-align: center;
    margin-bottom: 60px;
}

.pricing-header h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 20px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.pricing-header p {
    font-size: 1.2rem;
    color: var(--text-secondary);
    margin-bottom: 40px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.billing-toggle {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    font-size: 1.1rem;
    color: var(--text-primary);
}

.billing-toggle .badge {
    background: var(--success-color);
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-left: 5px;
}

.switch {
    position: relative;
    display: inline-block;
    width: 60px;
    height: 30px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--dark-border);
    transition: var(--transition);
    border-radius: 30px;
}

.slider:before {
    position: absolute;
    content: "";
    height: 22px;
    width: 22px;
    left: 4px;
    bottom: 4px;
    background: white;
    transition: var(--transition);
    border-radius: 50%;
}

input:checked + .slider {
    background: var(--primary-color);
}

input:checked + .slider:before {
    transform: translateX(30px);
}

.pricing-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-bottom: 80px;
}

.pricing-card {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 40px 30px;
    position: relative;
    transition: var(--transition);
}

.pricing-card.featured {
    border-color: var(--primary-color);
    transform: scale(1.05);
    box-shadow: 0 0 30px rgba(99, 102, 241, 0.3);
}

.pricing-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
}

.pricing-card.featured:hover {
    transform: scale(1.05) translateY(-5px);
}

.popular-badge {
    position: absolute;
    top: -15px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--gradient-primary);
    color: white;
    padding: 8px 24px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
}

.plan-header {
    text-align: center;
    margin-bottom: 30px;
}

.plan-header h3 {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 15px;
}

.price {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 5px;
    margin-bottom: 15px;
}

.currency {
    font-size: 1.5rem;
    color: var(--primary-color);
    font-weight: 600;
}

.amount {
    font-size: 3.5rem;
    font-weight: 800;
    color: var(--primary-color);
    line-height: 1;
}

.period {
    font-size: 1.2rem;
    color: var(--text-secondary);
}

.plan-description {
    color: var(--text-secondary);
    font-size: 1rem;
}

.plan-features ul {
    list-style: none;
    margin-bottom: 30px;
}

.plan-features li {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid var(--dark-border);
    color: var(--text-secondary);
}

.plan-features li:last-child {
    border-bottom: none;
}

.plan-features i {
    color: var(--success-color);
    font-size: 1rem;
    flex-shrink: 0;
}

.plan-action {
    text-align: center;
}

.plan-action .btn {
    width: 100%;
}

.feature-comparison {
    margin-bottom: 80px;
}

.feature-comparison h2 {
    text-align: center;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 50px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.comparison-table {
    background: var(--dark-surface);
    border-radius: var(--border-radius);
    overflow: hidden;
    border: 1px solid var(--dark-border);
}

.comparison-header {
    display: grid;
    grid-template-columns: 2fr repeat(4, 1fr);
    background: var(--gradient-primary);
    color: white;
    font-weight: 600;
}

.comparison-header > div {
    padding: 20px;
    text-align: center;
}

.comparison-header > div:first-child {
    text-align: left;
}

.comparison-header .featured {
    background: rgba(255, 255, 255, 0.1);
}

.comparison-row {
    display: grid;
    grid-template-columns: 2fr repeat(4, 1fr);
    border-bottom: 1px solid var(--dark-border);
}

.comparison-row:last-child {
    border-bottom: none;
}

.comparison-row > div {
    padding: 20px;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
}

.comparison-row > div:first-child {
    text-align: left;
    justify-content: flex-start;
    font-weight: 500;
    color: var(--text-primary);
}

.comparison-row .featured {
    background: rgba(99, 102, 241, 0.1);
}

.text-success {
    color: var(--success-color) !important;
}

.text-danger {
    color: var(--error-color) !important;
}

.faq-section {
    margin-bottom: 80px;
}

.faq-section h2 {
    text-align: center;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 50px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.faq-list {
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    margin-bottom: 15px;
    overflow: hidden;
}

.faq-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 25px 30px;
    cursor: pointer;
    transition: var(--transition);
}

.faq-question:hover {
    background: var(--dark-bg);
}

.faq-question h3 {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
}

.faq-question i {
    color: var(--primary-color);
    transition: var(--transition);
}

.faq-item.active .faq-question i {
    transform: rotate(180deg);
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out;
}

.faq-answer p {
    padding: 0 30px 25px;
    color: var(--text-secondary);
    line-height: 1.6;
    margin: 0;
}

.faq-item.active .faq-answer {
    max-height: 500px;
}

.cta-section {
    text-align: center;
    padding: 60px 40px;
    background: var(--gradient-primary);
    border-radius: var(--border-radius);
    margin-bottom: 40px;
}

.cta-section h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: white;
    margin-bottom: 20px;
}

.cta-section p {
    font-size: 1.2rem;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 40px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.cta-section .btn-outline {
    border-color: white;
    color: white;
}

.cta-section .btn-outline:hover {
    background: white;
    color: var(--primary-color);
}

@media (max-width: 1024px) {
    .comparison-header,
    .comparison-row {
        grid-template-columns: 1fr;
    }
    
    .comparison-header > div,
    .comparison-row > div {
        text-align: left;
        border-bottom: 1px solid var(--dark-border);
    }
    
    .comparison-header .featured,
    .comparison-row .featured {
        background: transparent;
    }
}

@media (max-width: 768px) {
    .pricing-header h1 {
        font-size: 2rem;
    }
    
    .pricing-grid {
        grid-template-columns: 1fr;
    }
    
    .pricing-card.featured {
        transform: scale(1);
    }
    
    .billing-toggle {
        flex-direction: column;
        gap: 10px;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .faq-question {
        padding: 20px;
    }
    
    .faq-question h3 {
        font-size: 1.1rem;
    }
    
    .cta-section h2 {
        font-size: 2rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Billing toggle functionality
    const billingToggle = document.getElementById('billingToggle');
    const priceElements = document.querySelectorAll('.amount');
    
    billingToggle.addEventListener('change', function() {
        const isAnnual = this.checked;
        
        priceElements.forEach(element => {
            const monthlyPrice = parseFloat(element.textContent);
            if (isAnnual) {
                const annualPrice = monthlyPrice * 12 * 0.8; // 20% discount
                element.textContent = annualPrice.toFixed(2);
                document.querySelector('.period').textContent = '/year';
            } else {
                // Reset to original monthly prices (you'd need to store these)
                location.reload(); // Simple solution for demo
            }
        });
    });
});

function toggleFAQ(element) {
    const faqItem = element.parentElement;
    const isActive = faqItem.classList.contains('active');
    
    // Close all FAQ items
    document.querySelectorAll('.faq-item').forEach(item => {
        item.classList.remove('active');
    });
    
    // Open clicked item if it wasn't active
    if (!isActive) {
        faqItem.classList.add('active');
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
