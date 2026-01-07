<?php
$page_title = 'AI Text Generator';
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

$user = getCurrentUser();

// Handle text generation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prompt = sanitize($_POST['prompt']);
    $type = sanitize($_POST['type']);
    $tone = sanitize($_POST['tone']);
    $length = sanitize($_POST['length']);
    $credits_required = CREDITS_TEXT_GENERATION;
    
    // Check if user has enough credits
    if ($user['credits'] < $credits_required) {
        $_SESSION['error'] = 'Insufficient credits. Please upgrade your plan to continue generating text.';
        header('Location: pricing.php');
        exit();
    }
    
    // Generate text using AI (mock implementation)
    $generated_text = generateText($prompt, $type, $tone, $length);
    
    // Deduct credits
    if (deductCredits($user['id'], $credits_required)) {
        // Log generation
        logGeneration($user['id'], 'text', $prompt, $generated_text, $credits_required);
        
        $_SESSION['success'] = 'Text generated successfully! ' . $credits_required . ' credits deducted.';
        
        // Redirect to result page
        $_SESSION['generated_text'] = $generated_text;
        $_SESSION['generation_details'] = [
            'prompt' => $prompt,
            'type' => $type,
            'tone' => $tone,
            'length' => $length,
            'credits_used' => $credits_required
        ];
        header('Location: text-result.php');
        exit();
    } else {
        $_SESSION['error'] = 'Failed to deduct credits. Please try again.';
    }
}

// Mock AI text generation function
function generateText($prompt, $type, $tone, $length) {
    // In a real implementation, this would call OpenAI API or similar
    $templates = [
        'business' => [
            'idea' => "Business Idea: {$prompt}\n\nMarket Analysis:\n- Target market: [Describe target audience]\n- Competition: [Analyze competitors]\n- Revenue model: [Propose monetization]\n\nNext Steps:\n1. Market research\n2. MVP development\n3. Launch strategy\n4. Growth plan",
            'plan' => "Business Plan for {$prompt}\n\nExecutive Summary:\n[Provide overview of the business concept]\n\nProducts & Services:\n[Detail offerings]\n\nMarket Analysis:\n[Target market and competition]\n\nMarketing Strategy:\n[Promotion and sales approach]\n\nFinancial Projections:\n[Revenue and cost estimates]"
        ],
        'content' => [
            'blog' => "Blog Post: {$prompt}\n\nTitle: [Generate engaging title]\n\nIntroduction:\n[Hook reader with compelling opening]\n\nMain Points:\n1. [First key point with examples]\n2. [Second key point with data]\n3. [Third key point with insights]\n\nConclusion:\n[Summarize and call to action]\n\nSEO Keywords: [Relevant keywords]",
            'marketing' => "Marketing Copy for {$prompt}\n\nHeadline: [Attention-grabbing headline]\n\nSubheadline: [Supporting benefit statement]\n\nBody Copy:\n[Persuasive content highlighting features and benefits]\n\nCall to Action:\n[Clear, compelling CTA]\n\nContact Info:\n[Business contact details]"
        ],
        'creative' => [
            'story' => "Story: {$prompt}\n\n[Generate creative story with plot, characters, and setting]\n\nTheme: [Identify central theme]\n\nCharacters: [Develop character profiles]\n\nPlot: [Create engaging storyline]\n\nResolution: [Provide satisfying conclusion]",
            'script' => "Script: {$prompt}\n\n[Generate script format appropriate for video/podcast]\n\nOpening:\n[Hook and introduction]\n\nMain Content:\n[Structured content with key points]\n\nClosing:\n[Summary and call to action]"
        ]
    ];
    
    if (isset($templates[$type][$length])) {
        return $templates[$type][$length];
    }
    
    return "Generated content for: {$prompt}\n\nType: {$type}\nTone: {$tone}\nLength: {$length}\n\n[AI-generated content would appear here]";
}
?>

<?php require_once 'includes/header.php'; ?>

<section class="generator-section">
    <div class="container">
        <div class="generator-header">
            <div class="generator-info">
                <h1><i class="fas fa-pen"></i> AI Text Generator</h1>
                <p>Create compelling content, business ideas, and creative writing with AI</p>
            </div>
            <div class="credits-info">
                <span class="credits-required"><?php echo CREDITS_TEXT_GENERATION; ?> credits</span>
                <span class="credits-available"><?php echo number_format($user['credits']); ?> available</span>
            </div>
        </div>

        <div class="generator-container">
            <form method="POST" class="generator-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="type" class="form-label">Content Type</label>
                        <select id="type" name="type" class="form-control" required>
                            <option value="">Select Type</option>
                            <optgroup label="Business">
                                <option value="business">Business Content</option>
                            </optgroup>
                            <optgroup label="Content">
                                <option value="content">Marketing & Content</option>
                            </optgroup>
                            <optgroup label="Creative">
                                <option value="creative">Creative Writing</option>
                            </optgroup>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="length" class="form-label">Format</label>
                        <select id="length" name="length" class="form-control" required>
                            <option value="">Select Format</option>
                            <optgroup label="Business">
                                <option value="idea">Business Idea</option>
                                <option value="plan">Business Plan</option>
                            </optgroup>
                            <optgroup label="Content">
                                <option value="blog">Blog Post</option>
                                <option value="marketing">Marketing Copy</option>
                                <option value="social">Social Media Post</option>
                            </optgroup>
                            <optgroup label="Creative">
                                <option value="story">Short Story</option>
                                <option value="script">Script</option>
                                <option value="poem">Poem</option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tone" class="form-label">Tone</label>
                        <select id="tone" name="tone" class="form-control" required>
                            <option value="">Select Tone</option>
                            <option value="professional">Professional</option>
                            <option value="casual">Casual</option>
                            <option value="friendly">Friendly</option>
                            <option value="persuasive">Persuasive</option>
                            <option value="humorous">Humorous</option>
                            <option value="formal">Formal</option>
                            <option value="creative">Creative</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="audience" class="form-label">Target Audience</label>
                        <select id="audience" name="audience" class="form-control">
                            <option value="">Select Audience</option>
                            <option value="general">General</option>
                            <option value="technical">Technical</option>
                            <option value="business">Business</option>
                            <option value="consumers">Consumers</option>
                            <option value="students">Students</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="prompt" class="form-label">Describe what you want to create</label>
                    <textarea id="prompt" name="prompt" class="form-control" rows="6" required 
                              placeholder="Example: Write a blog post about the benefits of AI in small businesses, targeting business owners who are hesitant about adopting new technology..."></textarea>
                    <div class="prompt-suggestions">
                        <span class="suggestions-label">Quick prompts:</span>
                        <button type="button" class="suggestion-btn" onclick="setPrompt('Create a business plan for a sustainable coffee shop')">Coffee Shop Plan</button>
                        <button type="button" class="suggestion-btn" onclick="setPrompt('Write marketing copy for a new mobile app launch')">App Launch Copy</button>
                        <button type="button" class="suggestion-btn" onclick="setPrompt('Generate a short story about time travel')">Time Travel Story</button>
                        <button type="button" class="suggestion-btn" onclick="setPrompt('Create a blog post about productivity tips')">Productivity Blog</button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" id="include_emoji" name="include_emoji">
                        <span class="checkmark"></span>
                        Include emojis
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="include_hashtags" name="include_hashtags" checked>
                        <span class="checkmark"></span>
                        Include hashtags
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-large" id="generateBtn">
                        <i class="fas fa-pen"></i>
                        Generate Text
                    </button>
                    <button type="button" class="btn btn-outline" onclick="clearForm()">
                        <i class="fas fa-times"></i>
                        Clear
                    </button>
                </div>
            </form>

            <div class="generator-sidebar">
                <div class="sidebar-section">
                    <h3>Content Templates</h3>
                    <div class="template-list">
                        <div class="template-item" onclick="loadTemplate('business', 'idea')">
                            <h4>Business Idea</h4>
                            <p>Generate innovative business concepts</p>
                        </div>
                        <div class="template-item" onclick="loadTemplate('content', 'blog')">
                            <h4>Blog Post</h4>
                            <p>Create engaging blog content</p>
                        </div>
                        <div class="template-item" onclick="loadTemplate('content', 'marketing')">
                            <h4>Marketing Copy</h4>
                            <p>Persuasive marketing content</p>
                        </div>
                        <div class="template-item" onclick="loadTemplate('creative', 'story')">
                            <h4>Creative Story</h4>
                            <p>Engaging narrative content</p>
                        </div>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3>Recent Generations</h3>
                    <div class="recent-text">
                        <?php
                        $recent_sql = "SELECT * FROM generations WHERE user_id = " . $user['id'] . " AND type = 'text' ORDER BY created_at DESC LIMIT 3";
                        $recent_result = $conn->query($recent_sql);
                        if ($recent_result->num_rows > 0):
                            while ($gen = $recent_result->fetch_assoc()):
                        ?>
                        <div class="recent-item">
                            <h4><?php echo htmlspecialchars(substr($gen['prompt'], 0, 30)) . '...'; ?></h4>
                            <p><?php echo htmlspecialchars(substr($gen['result'], 0, 100)) . '...'; ?></p>
                            <span><?php echo date('M j, Y', strtotime($gen['created_at'])); ?></span>
                        </div>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <p class="no-recent">No recent text generations</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3>Tips</h3>
                    <ul class="tips-list">
                        <li>Be specific about your target audience</li>
                        <li>Include key points you want covered</li>
                        <li>Specify desired length and format</li>
                        <li>Provide context about your brand/voice</li>
                        <li>Include examples of preferred style</li>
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

.generator-container {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 30px;
}

.template-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.template-item {
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 8px;
    padding: 20px;
    cursor: pointer;
    transition: var(--transition);
}

.template-item:hover {
    border-color: var(--primary-color);
    transform: translateY(-2px);
}

.template-item h4 {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.template-item p {
    font-size: 0.9rem;
    color: var(--text-secondary);
    margin: 0;
}

.recent-text {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.recent-item {
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 8px;
    padding: 15px;
}

.recent-item h4 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.recent-item p {
    font-size: 0.9rem;
    color: var(--text-secondary);
    margin-bottom: 8px;
    line-height: 1.4;
}

.recent-item span {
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
    const creditsRequired = <?php echo CREDITS_TEXT_GENERATION; ?>;
    
    form.addEventListener('submit', function(e) {
        if (creditsAvailable < creditsRequired) {
            e.preventDefault();
            if (confirm('You don\'t have enough credits. Would you like to upgrade your plan?')) {
                window.location.href = 'pricing.php';
            }
            return;
        }
        
        AIPlatform.showLoading(generateBtn, 'Generating Text...');
    });
});

function setPrompt(text) {
    document.getElementById('prompt').value = text;
}

function loadTemplate(type, format) {
    document.getElementById('type').value = type;
    document.getElementById('length').value = format;
    
    // Update format options based on type
    updateFormatOptions(type);
}

function updateFormatOptions(type) {
    const lengthSelect = document.getElementById('length');
    const currentValue = lengthSelect.value;
    
    let options = '';
    
    if (type === 'business') {
        options = `
            <option value="">Select Format</option>
            <option value="idea">Business Idea</option>
            <option value="plan">Business Plan</option>
        `;
    } else if (type === 'content') {
        options = `
            <option value="">Select Format</option>
            <option value="blog">Blog Post</option>
            <option value="marketing">Marketing Copy</option>
            <option value="social">Social Media Post</option>
        `;
    } else if (type === 'creative') {
        options = `
            <option value="">Select Format</option>
            <option value="story">Short Story</option>
            <option value="script">Script</option>
            <option value="poem">Poem</option>
        `;
    }
    
    lengthSelect.innerHTML = options;
    lengthSelect.value = currentValue;
}

function clearForm() {
    document.querySelector('.generator-form').reset();
}
</script>

<?php require_once 'includes/footer.php'; ?>
