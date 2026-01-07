<?php
$page_title = 'AI Blueprint Generator';
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

$user = getCurrentUser();

// Handle blueprint generation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idea = sanitize($_POST['idea']);
    $industry = sanitize($_POST['industry']);
    $platform = sanitize($_POST['platform']);
    $credits_required = CREDITS_BLUEPRINT_GENERATION;
    
    // Check if user has enough credits
    if ($user['credits'] < $credits_required) {
        $_SESSION['error'] = 'Insufficient credits. Please upgrade your plan to continue generating blueprints.';
        header('Location: pricing.php');
        exit();
    }
    
    // Generate blueprint using AI (mock implementation)
    $generated_blueprint = generateBlueprint($idea, $industry, $platform);
    
    // Deduct credits
    if (deductCredits($user['id'], $credits_required)) {
        // Log generation
        logGeneration($user['id'], 'blueprint', $idea, $generated_blueprint, $credits_required);
        
        $_SESSION['success'] = 'Blueprint generated successfully! ' . $credits_required . ' credits deducted.';
        
        // Redirect to result page
        $_SESSION['generated_blueprint'] = $generated_blueprint;
        $_SESSION['generation_details'] = [
            'idea' => $idea,
            'industry' => $industry,
            'platform' => $platform,
            'credits_used' => $credits_required
        ];
        header('Location: blueprint-result.php');
        exit();
    } else {
        $_SESSION['error'] = 'Failed to deduct credits. Please try again.';
    }
}

// Mock AI blueprint generation function
function generateBlueprint($idea, $industry, $platform) {
    // In a real implementation, this would call OpenAI API or similar
    return json_encode([
        'app_name' => ucfirst($idea),
        'description' => "A revolutionary {$idea} application for the {$industry} industry",
        'features' => [
            'User authentication and profiles',
            'Real-time collaboration tools',
            'Advanced analytics dashboard',
            'Push notifications',
            'Multi-platform support'
        ],
        'tech_stack' => [
            'frontend' => $platform === 'web' ? 'React.js, TypeScript, Tailwind CSS' : 'React Native, TypeScript',
            'backend' => 'Node.js, Express, MongoDB',
            'database' => 'MongoDB with Redis caching',
            'infrastructure' => 'AWS, Docker, Kubernetes',
            'apis' => 'RESTful API, GraphQL'
        ],
        'database_schema' => [
            'users' => ['id', 'email', 'password_hash', 'profile_data', 'created_at'],
            'projects' => ['id', 'user_id', 'name', 'description', 'status', 'created_at'],
            'collaborations' => ['id', 'project_id', 'user_id', 'role', 'permissions', 'created_at']
        ],
        'monetization' => [
            'freemium' => [
                'basic_features' => 'Free tier with limited functionality',
                'limitations' => '5 projects, 3 collaborators per project',
                'price' => '$0/month'
            ],
            'pro' => [
                'premium_features' => 'Unlimited projects, advanced analytics, priority support',
                'target_audience' => 'Professional teams and power users',
                'price' => '$29.99/month'
            ],
            'enterprise' => [
                'business_features' => 'Custom integrations, dedicated support, SLA guarantee',
                'target_audience' => 'Large organizations',
                'price' => 'Custom pricing'
            ]
        ],
        'development_roadmap' => [
            'phase_1' => 'MVP with core features (3 months)',
            'phase_2' => 'Beta testing and feedback (1 month)',
            'phase_3' => 'Public launch and marketing (1 month)',
            'phase_4' => 'Scale and expand features (ongoing)'
        ]
    ]);
}
?>

<?php require_once 'includes/header.php'; ?>

<section class="generator-section">
    <div class="container">
        <div class="generator-header">
            <div class="generator-info">
                <h1><i class="fas fa-drafting-compass"></i> AI Blueprint Generator</h1>
                <p>Transform your ideas into detailed app blueprints with tech stack and monetization plans</p>
            </div>
            <div class="credits-info">
                <span class="credits-required"><?php echo CREDITS_BLUEPRINT_GENERATION; ?> credits</span>
                <span class="credits-available"><?php echo number_format($user['credits']); ?> available</span>
            </div>
        </div>

        <div class="generator-container">
            <form method="POST" class="generator-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="industry" class="form-label">Industry</label>
                        <select id="industry" name="industry" class="form-control" required>
                            <option value="">Select Industry</option>
                            <option value="technology">Technology</option>
                            <option value="healthcare">Healthcare</option>
                            <option value="finance">Finance</option>
                            <option value="education">Education</option>
                            <option value="ecommerce">E-commerce</option>
                            <option value="social">Social Media</option>
                            <option value="gaming">Gaming</option>
                            <option value="productivity">Productivity</option>
                            <option value="entertainment">Entertainment</option>
                            <option value="travel">Travel</option>
                            <option value="food">Food & Restaurant</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="platform" class="form-label">Target Platform</label>
                        <select id="platform" name="platform" class="form-control" required>
                            <option value="">Select Platform</option>
                            <option value="web">Web Application</option>
                            <option value="mobile">Mobile App</option>
                            <option value="desktop">Desktop Software</option>
                            <option value="hybrid">Hybrid (Web + Mobile)</option>
                            <option value="api">API/Service</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="idea" class="form-label">App Idea</label>
                    <textarea id="idea" name="idea" class="form-control" rows="6" required 
                              placeholder="Example: A collaborative workspace platform for remote teams with real-time document editing, video conferencing, and project management tools..."></textarea>
                    <div class="prompt-suggestions">
                        <span class="suggestions-label">Popular ideas:</span>
                        <button type="button" class="suggestion-btn" onclick="setIdea('AI-powered task management system')">Task Manager</button>
                        <button type="button" class="suggestion-btn" onclick="setIdea('Social media analytics dashboard')">Analytics Dashboard</button>
                        <button type="button" class="suggestion-btn" onclick="setIdea('Online learning platform')">Education Platform</button>
                        <button type="button" class="suggestion-btn" onclick="setIdea('Fitness tracking app')">Fitness Tracker</button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" id="include_database" name="include_database" checked>
                        <span class="checkmark"></span>
                        Include database design
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="include_api" name="include_api" checked>
                        <span class="checkmark"></span>
                        Include API documentation
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="include_security" name="include_security" checked>
                        <span class="checkmark"></span>
                        Include security plan
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-large" id="generateBtn">
                        <i class="fas fa-drafting-compass"></i>
                        Generate Blueprint
                    </button>
                    <button type="button" class="btn btn-outline" onclick="clearForm()">
                        <i class="fas fa-times"></i>
                        Clear
                    </button>
                </div>
            </form>

            <div class="generator-sidebar">
                <div class="sidebar-section">
                    <h3>Blueprint Components</h3>
                    <div class="components-list">
                        <div class="component-item">
                            <i class="fas fa-sitemap"></i>
                            <h4>Features</h4>
                            <p>Core functionality list</p>
                        </div>
                        <div class="component-item">
                            <i class="fas fa-cogs"></i>
                            <h4>Tech Stack</h4>
                            <p>Technology recommendations</p>
                        </div>
                        <div class="component-item">
                            <i class="fas fa-database"></i>
                            <h4>Database Schema</h4>
                            <p>Data structure design</p>
                        </div>
                        <div class="component-item">
                            <i class="fas fa-dollar-sign"></i>
                            <h4>Monetization</h4>
                            <p>Revenue strategy</p>
                        </div>
                        <div class="component-item">
                            <i class="fas fa-route"></i>
                            <h4>Development Roadmap</h4>
                            <p>Timeline and phases</p>
                        </div>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3>Recent Blueprints</h3>
                    <div class="recent-blueprints">
                        <?php
                        $recent_sql = "SELECT * FROM generations WHERE user_id = " . $user['id'] . " AND type = 'blueprint' ORDER BY created_at DESC LIMIT 3";
                        $recent_result = $conn->query($recent_sql);
                        if ($recent_result->num_rows > 0):
                            while ($gen = $recent_result->fetch_assoc()):
                        ?>
                        <div class="recent-blueprint">
                            <h4><?php echo htmlspecialchars(substr($gen['prompt'], 0, 30)) . '...'; ?></h4>
                            <span><?php echo date('M j, Y', strtotime($gen['created_at'])); ?></span>
                        </div>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <p class="no-recent">No recent blueprints</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3>Tips</h3>
                    <ul class="tips-list">
                        <li>Be specific about your target users</li>
                        <li>Consider scalability from the start</li>
                        <li>Think about monetization early</li>
                        <li>Research competitors and market fit</li>
                        <li>Include technical constraints and requirements</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.generator-section {
    padding: 100px 0 50px;
    min-height: 100vh;
}

.components-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.component-item {
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 8px;
    padding: 20px;
    text-align: center;
}

.component-item i {
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-bottom: 10px;
}

.component-item h4 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 5px;
}

.component-item p {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin: 0;
}

.recent-blueprints {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.recent-blueprint {
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 8px;
    padding: 15px;
}

.recent-blueprint h4 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.recent-blueprint span {
    font-size: 0.8rem;
    color: var(--text-muted);
}

@media (max-width: 1024px) {
    .generator-container {
        grid-template-columns: 1fr;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .components-list {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .generator-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .credits-info {
        text-align: center;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.generator-form');
    const generateBtn = document.getElementById('generateBtn');
    const creditsAvailable = <?php echo $user['credits']; ?>;
    const creditsRequired = <?php echo CREDITS_BLUEPRINT_GENERATION; ?>;
    
    form.addEventListener('submit', function(e) {
        if (creditsAvailable < creditsRequired) {
            e.preventDefault();
            if (confirm('You don\'t have enough credits. Would you like to upgrade your plan?')) {
                window.location.href = 'pricing.php';
            }
            return;
        }
        
        AIPlatform.showLoading(generateBtn, 'Generating Blueprint...');
    });
});

function setIdea(text) {
    document.getElementById('idea').value = text;
}

function clearForm() {
    document.querySelector('.generator-form').reset();
}
</script>

<?php require_once 'includes/footer.php'; ?>
