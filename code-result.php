<?php
$page_title = 'Code Generation Result';
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

// Check if generation data exists
if (!isset($_SESSION['generated_code']) || !isset($_SESSION['generation_details'])) {
    $_SESSION['error'] = 'No generation data found. Please generate code first.';
    header('Location: code-generator.php');
    exit();
}

$generated_code = $_SESSION['generated_code'];
$generation_details = $_SESSION['generation_details'];

// Clear session data
unset($_SESSION['generated_code']);
unset($_SESSION['generation_details']);
?>

<?php require_once 'includes/header.php'; ?>

<section class="result-section">
    <div class="container">
        <div class="result-header">
            <div class="result-info">
                <h1><i class="fas fa-code"></i> Code Generated Successfully!</h1>
                <p>Your AI-generated code is ready to use</p>
            </div>
            <div class="result-meta">
                <span class="credits-used">
                    <i class="fas fa-coins"></i>
                    <?php echo $generation_details['credits_used']; ?> credits used
                </span>
                <span class="generation-time">
                    <i class="fas fa-clock"></i>
                    Generated just now
                </span>
            </div>
        </div>

        <div class="result-container">
            <!-- Generation Details -->
            <div class="generation-details-card">
                <h2>Generation Details</h2>
                <div class="details-grid">
                    <div class="detail-item">
                        <label>Language:</label>
                        <span><?php echo htmlspecialchars(ucfirst($generation_details['language'])); ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Framework:</label>
                        <span><?php echo htmlspecialchars(ucfirst($generation_details['framework'])); ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Type:</label>
                        <span><?php echo htmlspecialchars(ucfirst($generation_details['project_type'])); ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Prompt:</label>
                        <span><?php echo htmlspecialchars($generation_details['prompt']); ?></span>
                    </div>
                </div>
            </div>

            <!-- Generated Code -->
            <div class="code-display-card">
                <div class="code-header">
                    <h2>Generated Code</h2>
                    <div class="code-actions">
                        <button class="btn btn-small btn-primary" onclick="copyCode()">
                            <i class="fas fa-copy"></i>
                            Copy Code
                        </button>
                        <button class="btn btn-small btn-outline" onclick="downloadCode()">
                            <i class="fas fa-download"></i>
                            Download
                        </button>
                        <button class="btn btn-small btn-outline" onclick="shareCode()">
                            <i class="fas fa-share"></i>
                            Share
                        </button>
                    </div>
                </div>
                <div class="code-container">
                    <pre><code id="generatedCode"><?php echo htmlspecialchars($generated_code); ?></code></pre>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="result-actions">
            <div class="action-buttons">
                <a href="code-generator.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Generate More Code
                </a>
                <a href="dashboard.php" class="btn btn-outline">
                    <i class="fas fa-tachometer-alt"></i>
                    Back to Dashboard
                </a>
            </div>
            
            <div class="tips-section">
                <h3><i class="fas fa-lightbulb"></i> Tips for Using Generated Code</h3>
                <ul>
                    <li>Always review and test the generated code before using in production</li>
                    <li>Consider the specific requirements of your project and modify as needed</li>
                    <li>Ensure all dependencies and libraries are properly installed</li>
                    <li>Follow your team's coding standards and best practices</li>
                    <li>Keep your dependencies updated for security and performance</li>
                </ul>
            </div>
        </div>

        <!-- Related Tools -->
        <div class="related-tools">
            <h2>Try Other AI Tools</h2>
            <div class="tools-grid">
                <a href="image-generator.php" class="tool-card">
                    <div class="tool-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <h3>Image Generator</h3>
                    <p>Create stunning images from text descriptions</p>
                </a>
                
                <a href="text-generator.php" class="tool-card">
                    <div class="tool-icon">
                        <i class="fas fa-pen"></i>
                    </div>
                    <h3>Text Generator</h3>
                    <p>Generate content and creative ideas</p>
                </a>
                
                <a href="blueprint-generator.php" class="tool-card">
                    <div class="tool-icon">
                        <i class="fas fa-drafting-compass"></i>
                    </div>
                    <h3>App Blueprint</h3>
                    <p>Plan your next big project</p>
                </a>
                
                <a href="prompt-generator.php" class="tool-card">
                    <div class="tool-icon">
                        <i class="fas fa-magic"></i>
                    </div>
                    <h3>Prompt Generator</h3>
                    <p>Create optimized AI prompts</p>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.result-section {
    padding: 100px 0 50px;
    min-height: 100vh;
}

.result-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    padding: 30px;
    background: var(--dark-surface);
    border-radius: var(--border-radius);
    border: 1px solid var(--dark-border);
}

.result-info h1 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 10px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.result-info p {
    color: var(--text-secondary);
    font-size: 1.1rem;
}

.result-meta {
    display: flex;
    gap: 20px;
}

.credits-used,
.generation-time {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-secondary);
    font-weight: 500;
}

.credits-used i {
    color: var(--accent-color);
}

.result-container {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 30px;
    margin-bottom: 40px;
}

.generation-details-card,
.code-display-card {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 30px;
}

.generation-details-card h2,
.code-display-card h2 {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 25px;
    color: var(--text-primary);
}

.details-grid {
    display: grid;
    gap: 15px;
}

.detail-item {
    display: flex;
    justify-content: space-between;
    padding: 15px;
    background: var(--dark-bg);
    border-radius: 8px;
    border: 1px solid var(--dark-border);
}

.detail-item label {
    font-weight: 600;
    color: var(--text-secondary);
}

.detail-item span {
    color: var(--text-primary);
    text-align: right;
    max-width: 60%;
    word-break: break-word;
}

.code-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.code-actions {
    display: flex;
    gap: 10px;
}

.code-container {
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 8px;
    overflow: hidden;
}

.code-container pre {
    margin: 0;
    padding: 20px;
    overflow-x: auto;
    background: transparent;
    color: var(--text-primary);
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
    font-size: 14px;
    line-height: 1.5;
}

.result-actions {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 40px;
    margin-bottom: 40px;
}

.action-buttons {
    display: flex;
    gap: 20px;
    margin-bottom: 40px;
    justify-content: center;
}

.tips-section h3 {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 20px;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: 10px;
}

.tips-section ul {
    list-style: none;
}

.tips-section li {
    position: relative;
    padding-left: 25px;
    margin-bottom: 12px;
    color: var(--text-secondary);
    line-height: 1.5;
}

.tips-section li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: var(--success-color);
    font-weight: bold;
}

.related-tools {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 40px;
}

.related-tools h2 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 30px;
    color: var(--text-primary);
    text-align: center;
}

.tools-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.tool-card {
    display: block;
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 25px;
    text-align: center;
    text-decoration: none;
    color: var(--text-primary);
    transition: var(--transition);
}

.tool-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-color);
}

.tool-icon {
    width: 60px;
    height: 60px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.tool-icon i {
    font-size: 1.5rem;
    color: white;
}

.tool-card h3 {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 10px;
}

.tool-card p {
    color: var(--text-secondary);
    line-height: 1.4;
}

@media (max-width: 768px) {
    .result-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .result-container {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .tools-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<script>
function copyCode() {
    const codeElement = document.getElementById('generatedCode');
    const codeText = codeElement.textContent;
    
    navigator.clipboard.writeText(codeText).then(() => {
        AIPlatform.showNotification('Code copied to clipboard!', 'success');
    }).catch(err => {
        AIPlatform.showNotification('Failed to copy code', 'error');
    });
}

function downloadCode() {
    const code = document.getElementById('generatedCode').textContent;
    const blob = new Blob([code], { type: 'text/plain' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'generated-code.txt';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
    
    AIPlatform.showNotification('Code downloaded successfully!', 'success');
}

function shareCode() {
    // Simple share functionality - in real app, this would open a share modal
    if (navigator.share) {
        navigator.share({
            title: 'AI Generated Code',
            text: 'Check out this code I generated with AI!',
            url: window.location.href
        });
    } else {
        AIPlatform.showNotification('Share link copied to clipboard!', 'success');
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
