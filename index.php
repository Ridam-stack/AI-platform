<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Generate Code, Images & Ideas with One AI Platform</h1>
            <p class="hero-subtitle">Unlock your creative potential with our comprehensive AI suite. From code to images, from ideas to blueprints - everything you need in one powerful platform.</p>
            <div class="hero-buttons">
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                    <a href="pricing.php" class="btn btn-secondary">Upgrade Plan</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary">Get Started Free</a>
                    <a href="pricing.php" class="btn btn-secondary">View Pricing</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-visual">
            <div class="floating-cards">
                <div class="card card-code">
                    <i class="fas fa-code"></i>
                    <span>Code Generation</span>
                </div>
                <div class="card card-image">
                    <i class="fas fa-image"></i>
                    <span>Image Creation</span>
                </div>
                <div class="card card-blueprint">
                    <i class="fas fa-drafting-compass"></i>
                    <span>App Blueprints</span>
                </div>
                <div class="card card-prompt">
                    <i class="fas fa-magic"></i>
                    <span>Prompt Engineering</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features">
    <div class="container">
        <h2 class="section-title">Powerful AI Tools at Your Fingertips</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-code"></i>
                </div>
                <h3>AI Code Generator</h3>
                <p>Generate clean, production-ready code in any programming language with AI assistance. From simple functions to complex applications.</p>
                <ul>
                    <li>Multiple programming languages</li>
                    <li>Framework-specific code</li>
                    <li>Best practices included</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-image"></i>
                </div>
                <h3>AI Image Generator</h3>
                <p>Create stunning images from text descriptions. Choose from various styles and resolutions to bring your vision to life.</p>
                <ul>
                    <li>Multiple art styles</li>
                    <li>High-resolution output</li>
                    <li>Customizable parameters</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h3>AI Text & Idea Generator</h3>
                <p>Generate creative content, business ideas, marketing copy, and more with our advanced text AI.</p>
                <ul>
                    <li>Business ideas</li>
                    <li>Content writing</li>
                    <li>Marketing copy</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-drafting-compass"></i>
                </div>
                <h3>AI App Blueprint Generator</h3>
                <p>Transform your ideas into detailed app blueprints with tech stack recommendations, database schemas, and monetization plans.</p>
                <ul>
                    <li>Technical architecture</li>
                    <li>Database design</li>
                    <li>Monetization strategy</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-magic"></i>
                </div>
                <h3>AI Prompt Generator</h3>
                <p>Create optimized prompts for any AI tool. Get better results by engineering perfect prompts every time.</p>
                <ul>
                    <li>Optimized prompts</li>
                    <li>Multiple AI platforms</li>
                    <li>Better results guaranteed</li>
                </ul>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <h3>Smart Credit System</h3>
                <p>Flexible credit-based pricing. Pay only for what you use with transparent credit consumption across all features.</p>
                <ul>
                    <li>Fair pricing</li>
                    <li>No hidden fees</li>
                    <li>Flexible plans</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Preview Section -->
<section class="pricing-preview">
    <div class="container">
        <h2 class="section-title">Choose Your Plan</h2>
        <div class="pricing-grid">
            <div class="pricing-card">
                <h3>Free</h3>
                <div class="price">$0<span>/month</span></div>
                <ul>
                    <li>100 credits/month</li>
                    <li>Basic AI models</li>
                    <li>Watermarked images</li>
                    <li>Community support</li>
                </ul>
                <a href="register.php" class="btn btn-outline">Get Started</a>
            </div>
            
            <div class="pricing-card featured">
                <div class="badge">Most Popular</div>
                <h3>Pro</h3>
                <div class="price">$29.99<span>/month</span></div>
                <ul>
                    <li>2,000 credits/month</li>
                    <li>Advanced AI models</li>
                    <li>No watermarks</li>
                    <li>Priority support</li>
                </ul>
                <a href="register.php" class="btn btn-primary">Start Free Trial</a>
            </div>
            
            <div class="pricing-card">
                <h3>Master</h3>
                <div class="price">$99.99<span>/month</span></div>
                <ul>
                    <li>10,000 credits/month</li>
                    <li>Premium AI models</li>
                    <li>Priority queue</li>
                    <li>API access</li>
                </ul>
                <a href="register.php" class="btn btn-outline">Get Started</a>
            </div>
            
            <div class="pricing-card">
                <h3>Godly</h3>
                <div class="price">$299.99<span>/month</span></div>
                <ul>
                    <li>50,000 credits/month</li>
                    <li>All AI features</li>
                    <li>Early access to new tools</li>
                    <li>Dedicated support</li>
                </ul>
                <a href="register.php" class="btn btn-outline">Contact Sales</a>
            </div>
        </div>
        <div class="pricing-cta">
            <a href="pricing.php" class="btn btn-secondary">View All Features</a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
    <div class="container">
        <h2 class="section-title">What Our Users Say</h2>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p>"This platform has revolutionized my development workflow. The AI code generator saves me hours every day!"</p>
                <div class="author">
                    <img src="https://picsum.photos/seed/user1/50/50.jpg" alt="User">
                    <div>
                        <h4>Sarah Johnson</h4>
                        <p>Full Stack Developer</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p>"The image generator is incredible! I create all my marketing visuals here now. The quality is unmatched."</p>
                <div class="author">
                    <img src="https://picsum.photos/seed/user2/50/50.jpg" alt="User">
                    <div>
                        <h4>Mike Chen</h4>
                        <p>Marketing Manager</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p>"The app blueprint generator helped me plan my startup perfectly. It gave me a complete roadmap to success!"</p>
                <div class="author">
                    <img src="https://picsum.photos/seed/user3/50/50.jpg" alt="User">
                    <div>
                        <h4>Emily Davis</h4>
                        <p>Startup Founder</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta">
    <div class="container">
        <h2>Ready to Supercharge Your Creativity?</h2>
        <p>Join thousands of users who are already creating amazing things with AI.</p>
        <div class="cta-buttons">
            <?php if (isLoggedIn()): ?>
                <a href="dashboard.php" class="btn btn-primary btn-large">Go to Dashboard</a>
            <?php else: ?>
                <a href="register.php" class="btn btn-primary btn-large">Start Free Today</a>
            <?php endif; ?>
            <a href="pricing.php" class="btn btn-outline btn-large">Compare Plans</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
