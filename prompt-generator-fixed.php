<?php
$page_title = 'AI Prompt Generator';
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

$user = getCurrentUser();

// Handle prompt generation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task = sanitize($_POST['task']);
    $ai_tool = sanitize($_POST['ai_tool']);
    $context = sanitize($_POST['context']);
    $credits_required = CREDITS_PROMPT_GENERATION;
    
    // Check if user has enough credits
    if ($user['credits'] < $credits_required) {
        $_SESSION['error'] = 'Insufficient credits. Please upgrade your plan to continue generating prompts.';
        header('Location: pricing.php');
        exit();
    }
    
    // Generate prompt using AI (mock implementation)
    $generated_prompt = generatePrompt($task, $ai_tool, $context);
    
    // Deduct credits
    if (deductCredits($user['id'], $credits_required)) {
        // Log generation
        logGeneration($user['id'], 'prompt', $task, $generated_prompt, $credits_required);
        
        $_SESSION['success'] = 'Prompt generated successfully! ' . $credits_required . ' credits deducted.';
        
        // Redirect to result page
        $_SESSION['generated_prompt'] = $generated_prompt;
        $_SESSION['generation_details'] = [
            'task' => $task,
            'ai_tool' => $ai_tool,
            'context' => $context,
            'credits_used' => $credits_required
        ];
        header('Location: prompt-result.php');
        exit();
    } else {
        $_SESSION['error'] = 'Failed to deduct credits. Please try again.';
    }
}

// Mock AI prompt generation function
function generatePrompt($task, $ai_tool, $context) {
    // In a real implementation, this would call OpenAI API or similar
    $templates = [
        'chatgpt' => [
            'coding' => "You are ChatGPT, a large language model trained to help with programming tasks. \n\nTask: {$task}\nContext: {$context}\n\nPlease provide:\n1. Clear, step-by-step solution\n2. Well-commented code\n3. Explanation of the approach\n4. Best practices and optimizations\n5. Potential edge cases to consider\n\nFocus on: Clean, efficient, and maintainable code with proper error handling.",
            'writing' => "You are ChatGPT, a creative writing assistant. \n\nTask: {$task}\nContext: {$context}\n\nPlease provide:\n1. Engaging and well-structured content\n2. Appropriate tone and style for the target audience\n3. Clear and concise language\n4. Creative elements that capture attention\n5. Call to action if applicable\n\nAim for: Professional, compelling content that achieves the communication goal.",
            'analysis' => "You are ChatGPT, an analytical assistant. \n\nTask: {$task}\nContext: {$context}\n\nPlease provide:\n1. Thorough analysis of the given information\n2. Key insights and patterns\n3. Data-driven conclusions\n4. Actionable recommendations\n5. Risk assessment and mitigation strategies\n\nFocus on: Comprehensive, accurate, and practical analysis."
        ],
        'midjourney' => [
            'art' => "Create a detailed Midjourney prompt for: {$task}\nContext: {$context}\n\nPrompt structure:\n/imagine prompt: [detailed description of the image] --ar 16:9 --v 6.0 --style [artistic style] --s [quality setting]\n\nInclude:\n- Subject and action\n- Art style and medium\n- Color palette and lighting\n- Composition and framing\n- Mood and atmosphere\n- Technical specifications",
            'design' => "Create a detailed Midjourney prompt for: {$task}\nContext: {$context}\n\nPrompt structure:\n/imagine prompt: [design concept description] --ar [aspect ratio] --v 6.0 --style [design style] --s [quality]\n\nInclude:\n- Design elements and layout\n- Color scheme and typography\n- Brand guidelines\n- Functional requirements\n- Aesthetic preferences\n- Technical specifications"
        ],
        'dall_e' => [
            'realistic' => "Create a detailed DALL-E prompt for: {$task}\nContext: {$context}\n\nPrompt structure:\nA [subject] [action] [setting] [lighting] [style] [composition]\n\nDetails to include:\n- Specific subject description\n- Action or pose\n- Environment and background\n- Lighting conditions\n- Art style and medium\n- Color palette\n- Composition and framing\n- Mood and atmosphere\n- Technical quality settings",
            'creative' => "Create a detailed DALL-E prompt for: {$task}\nContext: {$context}\n\nPrompt structure:\nA [creative concept] with [elements] in [style]\n\nInclude:\n- Surreal or fantastical elements\n- Unique color combinations\n- Abstract concepts\n- Symbolic meanings\n- Artistic influences\n- Emotional tone\n- Innovative techniques"
        ]
    ];
    
    if (isset($templates[$ai_tool][$task])) {
        return $templates[$ai_tool][$task];
    }
    
    return "Generated prompt for {$task} using {$ai_tool}\n\nContext: {$context}\n\n[AI-generated optimized prompt would appear here with specific formatting for the selected AI tool]";
}
?>

<?php require_once 'includes/header.php'; ?>

<section class="generator-section">
    <div class="container">
        <div class="generator-header">
            <div class="generator-info">
                <h1><i class="fas fa-magic"></i> AI Prompt Generator</h1>
                <p>Create optimized prompts for any AI tool to get better results</p>
            </div>
            <div class="credits-info">
                <span class="credits-required"><?php echo CREDITS_PROMPT_GENERATION; ?> credits</span>
                <span class="credits-available"><?php echo number_format($user['credits']); ?> available</span>
            </div>
        </div>

        <div class="generator-container">
            <form method="POST" class="generator-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="ai_tool" class="form-label">AI Tool</label>
                        <select id="ai_tool" name="ai_tool" class="form-control" required>
                            <option value="">Select AI Tool</option>
                            <optgroup label="Text Generation">
                                <option value="chatgpt">ChatGPT</option>
                                <option value="claude">Claude</option>
                                <option value="gemini">Gemini</option>
                            </optgroup>
                            <optgroup label="Image Generation">
                                <option value="midjourney">Midjourney</option>
                                <option value="dall_e">DALL-E</option>
                                <option value="stable_diffusion">Stable Diffusion</option>
                            </optgroup>
                            <optgroup label="Specialized">
                                <option value="copilot">GitHub Copilot</option>
                                <option value="bard">Google Bard</option>
                                <option value="perplexity">Perplexity</option>
                            </optgroup>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="task" class="form-label">Task Type</label>
                        <select id="task" name="task" class="form-control" required>
                            <option value="">Select Task Type</option>
                            <optgroup label="ChatGPT Tasks">
                                <option value="coding">Programming/Coding</option>
                                <option value="writing">Creative Writing</option>
                                <option value="analysis">Data Analysis</option>
                                <option value="marketing">Marketing Copy</option>
                                <option value="learning">Educational Content</option>
                            </optgroup>
                            <optgroup label="Midjourney Tasks">
                                <option value="art">Art Generation</option>
                                <option value="design">Design Creation</option>
                                <option value="photo">Photography</option>
                                <option value="illustration">Illustration</option>
                            </optgroup>
                            <optgroup label="DALL-E Tasks">
                                <option value="realistic">Realistic Images</option>
                                <option value="creative">Creative Concepts</option>
                                <option value="abstract">Abstract Art</option>
                                <option value="technical">Technical Diagrams</option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="context" class="form-label">Additional Context</label>
                    <textarea id="context" name="context" class="form-control" rows="4" 
                              placeholder="Provide any additional context, requirements, or constraints that will help generate a better prompt..."></textarea>
                    <div class="prompt-suggestions">
                        <span class="suggestions-label">Quick contexts:</span>
                        <button type="button" class="suggestion-btn" onclick="setContext('Professional business application for enterprise clients')">Enterprise App</button>
                        <button type="button" class="suggestion-btn" onclick="setContext('Creative social media content for Gen Z audience')">Gen Z Social</button>
                        <button type="button" class="suggestion-btn" onclick="setContext('Technical documentation for software developers')">Developer Docs</button>
                        <button type="button" class="suggestion-btn" onclick="setContext('Educational content for high school students')">Education Content</button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" id="include_examples" name="include_examples" checked>
                        <span class="checkmark"></span>
                        Include examples
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="include_constraints" name="include_constraints" checked>
                        <span class="checkmark"></span>
                        Include constraints
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="include_formatting" name="include_formatting" checked>
                        <span class="checkmark"></span>
                        Include formatting
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-large" id="generateBtn">
                        <i class="fas fa-magic"></i>
                        Generate Prompt
                    </button>
                    <button type="button" class="btn btn-outline" onclick="clearForm()">
                        <i class="fas fa-times"></i>
                        Clear
                    </button>
                </div>
            </form>

            <div class="generator-sidebar">
                <div class="sidebar-section">
                    <h3>Prompt Engineering Tips</h3>
                    <div class="tips-grid">
                        <div class="tip-card">
                            <h4>Be Specific</h4>
                            <p>Include detailed descriptions of what you want</p>
                        </div>
                        <div class="tip-card">
                            <h4>Set Context</h4>
                            <p>Provide background information and constraints</p>
                        </div>
                        <div class="tip-card">
                            <h4>Use Examples</h4>
                            <p>Show the AI what good output looks like</p>
                        </div>
                        <div class="tip-card">
                            <h4>Iterate</h4>
                            <p>Refine prompts based on results</p>
                        </div>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3>Prompt Templates</h3>
                    <div class="template-list">
                        <div class="template-item" onclick="loadTemplate('chatgpt', 'coding')">
                            <h4>Code Generation</h4>
                            <p>Optimized for programming tasks</p>
                        </div>
                        <div class="template-item" onclick="loadTemplate('midjourney', 'art')">
                            <h4>Art Creation</h4>
                            <p>Perfect for artistic image generation</p>
                        </div>
                        <div class="template-item" onclick="loadTemplate('chatgpt', 'writing')">
                            <h4>Creative Writing</h4>
                            <p>For content creation and storytelling</p>
                        </div>
                        <div class="template-item" onclick="loadTemplate('dall_e', 'realistic')">
                            <h4>Realistic Images</h4>
                            <p>Detailed prompts for photorealistic results</p>
                        </div>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3>Recent Prompts</h3>
                    <div class="recent-prompts">
                        <?php
                        $recent_sql = "SELECT * FROM generations WHERE user_id = " . $user['id'] . " AND type = 'prompt' ORDER BY created_at DESC LIMIT 3";
                        $recent_result = $conn->query($recent_sql);
                        if ($recent_result->num_rows > 0):
                            while ($gen = $recent_result->fetch_assoc()):
                        ?>
                        <div class="recent-prompt">
                            <h4><?php echo htmlspecialchars(substr($gen['prompt'], 0, 25)) . '...'; ?></h4>
                            <p><?php echo htmlspecialchars(substr($gen['result'], 0, 80)) . '...'; ?></p>
                            <span><?php echo date('M j, Y', strtotime($gen['created_at'])); ?></span>
                        </div>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <p class="no-recent">No recent prompts</p>
                        <?php endif; ?>
                    </div>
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

.tips-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.tip-card {
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 8px;
    padding: 20px;
    text-align: center;
}

.tip-card h4 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--primary-color);
    margin-bottom: 10px;
}

.tip-card p {
    font-size: 0.9rem;
    color: var(--text-secondary);
    margin: 0;
    line-height: 1.4;
}

.recent-prompts {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.recent-prompt {
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 8px;
    padding: 15px;
}

.recent-prompt h4 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.recent-prompt p {
    font-size: 0.9rem;
    color: var(--text-secondary);
    margin-bottom: 8px;
    line-height: 1.4;
}

.recent-prompt span {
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
    
    .tips-grid {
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
    const creditsRequired = <?php echo CREDITS_PROMPT_GENERATION; ?>;
    
    form.addEventListener('submit', function(e) {
        if (creditsAvailable < creditsRequired) {
            e.preventDefault();
            if (confirm('You don\'t have enough credits. Would you like to upgrade your plan?')) {
                window.location.href = 'pricing.php';
            }
            return;
        }
        
        AIPlatform.showLoading(generateBtn, 'Generating Prompt...');
    });
});

function setContext(text) {
    document.getElementById('context').value = text;
}

function loadTemplate(aiTool, task) {
    document.getElementById('ai_tool').value = aiTool;
    document.getElementById('task').value = task;
    
    // Update task options based on AI tool
    updateTaskOptions(aiTool);
}

function updateTaskOptions(aiTool) {
    const taskSelect = document.getElementById('task');
    const currentValue = taskSelect.value;
    
    let options = '';
    
    if (aiTool === 'chatgpt') {
        options = `
            <option value="">Select Task Type</option>
            <option value="coding">Programming/Coding</option>
            <option value="writing">Creative Writing</option>
            <option value="analysis">Data Analysis</option>
            <option value="marketing">Marketing Copy</option>
            <option value="learning">Educational Content</option>
        `;
    } else if (aiTool === 'midjourney') {
        options = `
            <option value="">Select Task Type</option>
            <option value="art">Art Generation</option>
            <option value="design">Design Creation</option>
            <option value="photo">Photography</option>
            <option value="illustration">Illustration</option>
        `;
    } else if (aiTool === 'dall_e') {
        options = `
            <option value="">Select Task Type</option>
            <option value="realistic">Realistic Images</option>
            <option value="creative">Creative Concepts</option>
            <option value="abstract">Abstract Art</option>
            <option value="technical">Technical Diagrams</option>
        `;
    }
    
    taskSelect.innerHTML = options;
    taskSelect.value = currentValue;
}

function clearForm() {
    document.querySelector('.generator-form').reset();
}
</script>

<?php require_once 'includes/footer.php'; ?>
