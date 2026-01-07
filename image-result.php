<?php
$page_title = 'Image Generation Result';
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

// Check if generation data exists
if (!isset($_SESSION['generated_image']) || !isset($_SESSION['generation_details'])) {
    $_SESSION['error'] = 'No generation data found. Please generate an image first.';
    header('Location: image-generator.php');
    exit();
}

$generated_image = $_SESSION['generated_image'];
$generation_details = $_SESSION['generation_details'];
$user = getCurrentUser();

// Clear session data
unset($_SESSION['generated_image']);
unset($_SESSION['generation_details']);
?>

<?php require_once 'includes/header.php'; ?>

<section class="result-section">
    <div class="container">
        <div class="result-header">
            <div class="result-info">
                <h1><i class="fas fa-image"></i> Image Generated Successfully!</h1>
                <p>Your AI-generated image is ready to download</p>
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
                        <label>Style:</label>
                        <span><?php echo htmlspecialchars(ucfirst($generation_details['style'])); ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Resolution:</label>
                        <span><?php echo htmlspecialchars($generation_details['resolution']); ?></span>
                    </div>
                    <div class="detail-item">
                        <label>Prompt:</label>
                        <span><?php echo htmlspecialchars($generation_details['prompt']); ?></span>
                    </div>
                </div>
            </div>

            <!-- Generated Image -->
            <div class="image-display-card">
                <div class="image-header">
                    <h2>Generated Image</h2>
                    <div class="image-actions">
                        <button class="btn btn-small btn-primary" onclick="downloadImage()">
                            <i class="fas fa-download"></i>
                            Download
                        </button>
                        <button class="btn btn-small btn-outline" onclick="shareImage()">
                            <i class="fas fa-share"></i>
                            Share
                        </button>
                        <button class="btn btn-small btn-outline" onclick="regenerateImage()">
                            <i class="fas fa-redo"></i>
                            Regenerate
                        </button>
                    </div>
                </div>
                <div class="image-container">
                    <img id="generatedImage" src="<?php echo htmlspecialchars($generated_image); ?>" alt="Generated image">
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="result-actions">
            <div class="action-buttons">
                <a href="image-generator.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Generate More Images
                </a>
                <a href="dashboard.php" class="btn btn-outline">
                    <i class="fas fa-tachometer-alt"></i>
                    Back to Dashboard
                </a>
            </div>
            
            <div class="tips-section">
                <h3><i class="fas fa-lightbulb"></i> Tips for Using Generated Images</h3>
                <ul class="tips-list">
                    <li>Download the image in high resolution for best quality</li>
                    <li>Use the image for personal or commercial projects</li>
                    <li>Consider the image style and composition for your use case</li>
                    <li>Share the image to get feedback from others</li>
                    <li>Generate variations by modifying the prompt slightly</li>
                    <li>Save your favorite prompts for future use</li>
                </ul>
            </div>
        </div>

        <!-- Related Tools -->
        <div class="related-tools">
            <h2>Try Other AI Tools</h2>
            <div class="tools-grid">
                <a href="code-generator.php" class="tool-card">
                    <div class="tool-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>Code Generator</h3>
                    <p>Generate clean, production-ready code</p>
                </a>
                
                <a href="text-generator.php" class="tool-card">
                    <div class="tool-icon">
                        <i class="fas fa-pen"></i>
                    </div>
                    <h3>Text Generator</h3>
                    <p>Create content and ideas</p>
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

.result-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 40px;
}

.image-display-card {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 30px;
}

.image-header h2 {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 25px;
    color: var(--text-primary);
}

.image-actions {
    display: flex;
    gap: 10px;
}

.image-container {
    background: var(--dark-bg);
    border: 1px solid var(--dark-border);
    border-radius: 8px;
    overflow: hidden;
    text-align: center;
    padding: 20px;
}

.image-container img {
    max-width: 100%;
    max-height: 500px;
    border-radius: 8px;
    box-shadow: var(--shadow-lg);
}

@media (max-width: 1024px) {
    .result-container {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .result-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .image-actions {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<script>
function downloadImage() {
    const imageUrl = document.getElementById('generatedImage').src;
    const link = document.createElement('a');
    link.href = imageUrl;
    link.download = 'ai-generated-image.jpg';
    link.target = '_blank';
    link.click();
    
    AIPlatform.showNotification('Image download started!', 'success');
}

function shareImage() {
    if (navigator.share) {
        const imageUrl = document.getElementById('generatedImage').src;
        navigator.share({
            title: 'AI Generated Image',
            text: 'Check out this image I created with AI!',
            url: window.location.href
        });
    } else {
        // Fallback for browsers that don't support Web Share API
        const text = 'Check out this AI-generated image: ' + window.location.href;
        navigator.clipboard.writeText(text);
        AIPlatform.showNotification('Image link copied to clipboard!', 'success');
    }
}

function regenerateImage() {
    window.location.href = 'image-generator.php';
}
</script>

<?php require_once 'includes/footer.php'; ?>
