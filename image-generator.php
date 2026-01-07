<?php
$page_title = 'AI Image Generator';
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

$user = getCurrentUser();

// Handle image generation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prompt = sanitize($_POST['prompt']);
    $style = sanitize($_POST['style']);
    $resolution = sanitize($_POST['resolution']);
    $credits_required = CREDITS_IMAGE_GENERATION;
    
    // Check if user has enough credits
    if ($user['credits'] < $credits_required) {
        $_SESSION['error'] = 'Insufficient credits. Please upgrade your plan to continue generating images.';
        header('Location: pricing.php');
        exit();
    }
    
    // Generate image using AI (mock implementation)
    $generated_image = generateImage($prompt, $style, $resolution);
    
    // Deduct credits
    if (deductCredits($user['id'], $credits_required)) {
        // Log generation
        logGeneration($user['id'], 'image', $prompt, $generated_image, $credits_required);
        
        $_SESSION['success'] = 'Image generated successfully! ' . $credits_required . ' credits deducted.';
        
        // Redirect to result page
        $_SESSION['generated_image'] = $generated_image;
        $_SESSION['generation_details'] = [
            'prompt' => $prompt,
            'style' => $style,
            'resolution' => $resolution,
            'credits_used' => $credits_required
        ];
        header('Location: image-result.php');
        exit();
    } else {
        $_SESSION['error'] = 'Failed to deduct credits. Please try again.';
    }
}

// Mock AI image generation function
function generateImage($prompt, $style, $resolution) {
    // In a real implementation, this would call Stability AI or DALL-E API
    // For demo, return a placeholder image URL
    return "https://picsum.photos/seed/" . md5($prompt) . "/512/512.jpg";
}
?>

<?php require_once 'includes/header.php'; ?>

<section class="generator-section">
    <div class="container">
        <div class="generator-header">
            <div class="generator-info">
                <h1><i class="fas fa-image"></i> AI Image Generator</h1>
                <p>Create stunning images from text descriptions with AI</p>
            </div>
            <div class="credits-info">
                <span class="credits-required"><?php echo CREDITS_IMAGE_GENERATION; ?> credits</span>
                <span class="credits-available"><?php echo number_format($user['credits']); ?> available</span>
            </div>
        </div>

        <div class="generator-container">
            <form method="POST" class="generator-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="style" class="form-label">Art Style</label>
                        <select id="style" name="style" class="form-control" required>
                            <option value="">Select Style</option>
                            <option value="realistic">Realistic</option>
                            <option value="anime">Anime</option>
                            <option value="cyberpunk">Cyberpunk</option>
                            <option value="fantasy">Fantasy</option>
                            <option value="oil-painting">Oil Painting</option>
                            <option value="watercolor">Watercolor</option>
                            <option value="cartoon">Cartoon</option>
                            <option value="3d-render">3D Render</option>
                            <option value="logo">Logo Design</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="resolution" class="form-label">Resolution</label>
                        <select id="resolution" name="resolution" class="form-control" required>
                            <option value="">Select Resolution</option>
                            <option value="512x512">512x512 (Standard)</option>
                            <option value="768x768">768x768 (High)</option>
                            <option value="1024x1024">1024x1024 (Ultra)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="prompt" class="form-label">Describe your image</label>
                    <textarea id="prompt" name="prompt" class="form-control" rows="6" required 
                              placeholder="Example: A majestic lion sitting on a rock at sunset, photorealistic, detailed fur, dramatic lighting..."></textarea>
                    <div class="prompt-suggestions">
                        <span class="suggestions-label">Quick ideas:</span>
                        <button type="button" class="suggestion-btn" onclick="setPrompt('A futuristic city skyline at night with neon lights')">Futuristic City</button>
                        <button type="button" class="suggestion-btn" onclick="setPrompt('A cute robot playing with a kitten')">Robot & Kitten</button>
                        <button type="button" class="suggestion-btn" onclick="setPrompt('A serene mountain landscape with a lake')">Mountain Landscape</button>
                        <button type="button" class="suggestion-btn" onclick="setPrompt('A vintage steampunk airship')">Steampunk Airship</button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" id="enhance" name="enhance" checked>
                        <span class="checkmark"></span>
                        Auto-enhance quality
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="remove_background" name="remove_background">
                        <span class="checkmark"></span>
                        Remove background
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-large" id="generateBtn">
                        <i class="fas fa-image"></i>
                        Generate Image
                    </button>
                    <button type="button" class="btn btn-outline" onclick="clearForm()">
                        <i class="fas fa-times"></i>
                        Clear
                    </button>
                </div>
            </form>

            <div class="generator-sidebar">
                <div class="sidebar-section">
                    <h3>Style Examples</h3>
                    <div class="style-gallery">
                        <div class="style-example">
                            <img src="https://picsum.photos/seed/realistic/150/150.jpg" alt="Realistic">
                            <span>Realistic</span>
                        </div>
                        <div class="style-example">
                            <img src="https://picsum.photos/seed/anime/150/150.jpg" alt="Anime">
                            <span>Anime</span>
                        </div>
                        <div class="style-example">
                            <img src="https://picsum.photos/seed/cyberpunk/150/150.jpg" alt="Cyberpunk">
                            <span>Cyberpunk</span>
                        </div>
                        <div class="style-example">
                            <img src="https://picsum.photos/seed/fantasy/150/150.jpg" alt="Fantasy">
                            <span>Fantasy</span>
                        </div>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3>Recent Generations</h3>
                    <div class="recent-images">
                        <?php
                        $recent_sql = "SELECT * FROM generations WHERE user_id = " . $user['id'] . " AND type = 'image' ORDER BY created_at DESC LIMIT 4";
                        $recent_result = $conn->query($recent_sql);
                        if ($recent_result->num_rows > 0):
                            while ($gen = $recent_result->fetch_assoc()):
                        ?>
                        <div class="recent-image">
                            <img src="<?php echo $gen['result']; ?>" alt="Generated image">
                            <span><?php echo date('M j', strtotime($gen['created_at'])); ?></span>
                        </div>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <p class="no-recent">No recent images</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3>Tips</h3>
                    <ul class="tips-list">
                        <li>Be specific about details, colors, and mood</li>
                        <li>Use artistic style terms (e.g., "photorealistic", "oil painting")</li>
                        <li>Include lighting and camera angle descriptions</li>
                        <li>Specify if you want portrait or landscape orientation</li>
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

.generator-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    padding: 30px;
    background: var(--dark-surface);
    border-radius: var(--border-radius);
    border: 1px solid var(--dark-border);
}

.generator-info h1 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 10px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.generator-info h1 i {
    margin-right: 15px;
}

.generator-info p {
    color: var(--text-secondary);
    font-size: 1.1rem;
}

.credits-info {
    text-align: right;
}

.credits-required {
    display: block;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 5px;
}

.credits-available {
    font-size: 0.9rem;
    color: var(--text-secondary);
}

.generator-container {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 30px;
}

.generator-form {
    background: var(--dark-surface);
    border: 1px solid var(--dark-border);
    border-radius: var(--border-radius);
    padding: 40px;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.style-gallery {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.style-example {
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
}

.style-example:hover {
    transform: scale(1.05);
}

.style-example img {
    width: 100%;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 8px;
}

.style-example span {
    font-size: 0.9rem;
    color: var(--text-secondary);
}

.recent-images {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.recent-image {
    text-align: center;
}

.recent-image img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 8px;
}

.recent-image span {
    font-size: 0.8rem;
    color: var(--text-muted);
}

.no-recent {
    text-align: center;
    color: var(--text-muted);
    font-style: italic;
    padding: 20px 0;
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
    
    .style-gallery,
    .recent-images {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.generator-form');
    const generateBtn = document.getElementById('generateBtn');
    const creditsAvailable = <?php echo $user['credits']; ?>;
    const creditsRequired = <?php echo CREDITS_IMAGE_GENERATION; ?>;
    
    form.addEventListener('submit', function(e) {
        if (creditsAvailable < creditsRequired) {
            e.preventDefault();
            if (confirm('You don\'t have enough credits. Would you like to upgrade your plan?')) {
                window.location.href = 'pricing.php';
            }
            return;
        }
        
        AIPlatform.showLoading(generateBtn, 'Generating Image...');
    });
});

function setPrompt(text) {
    document.getElementById('prompt').value = text;
}

function clearForm() {
    document.querySelector('.generator-form').reset();
}
</script>

<?php require_once 'includes/footer.php'; ?>
